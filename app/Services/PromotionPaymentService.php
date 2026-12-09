<?php

namespace App\Services;

use App\Models\Business;
use App\Models\PaymentNotification;
use App\Models\Promotion;
use App\Models\PromotionPackage;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config as MidtransConfig;
use Midtrans\CoreApi;
use Midtrans\Snap;
use Midtrans\Transaction as MidtransTransactionApi;
use RuntimeException;

class PromotionPaymentService
{
    public function createTransaction(
        User $user,
        Business $business,
        PromotionPackage $package,
        string $gateway,
        array $promoInput = []
    ): Transaction {
        $isSimulation = $gateway === Transaction::GATEWAY_SIMULATION;
        $orderId = 'RANUSA-' . now()->format('Ymd') . '-' . strtoupper(Str::random(8));
        $exactAmount = (int) $package->price;

        return DB::transaction(function () use ($user, $business, $package, $gateway, $isSimulation, $orderId, $promoInput, $exactAmount) {
            $transaction = Transaction::query()->create([
                'order_id' => $orderId,
                'user_id' => $user->id,
                'business_id' => $business->id,
                'promotion_package_id' => $package->id,
                'amount' => $exactAmount,
                'payment_gateway' => $gateway,
                'is_simulation' => $isSimulation,
                'payment_method' => 'qris',
                'status' => Transaction::STATUS_PENDING,
                'qris_url' => $gateway === Transaction::GATEWAY_QRIS_MANUAL ? $this->resolveManualQrisPath($exactAmount) : null,
                'expired_at' => now()->addHours(24),
                'payload_snapshot' => [
                    'promo_title' => $promoInput['title'] ?? $package->name,
                    'discount_text' => $promoInput['discount_text'] ?? null,
                    'promo_description' => $promoInput['promo_description'] ?? null,
                    'terms_conditions' => $promoInput['terms_conditions'] ?? null,
                    'base_amount' => $exactAmount,
                ],
            ]);

            if ($gateway === Transaction::GATEWAY_MIDTRANS_QRIS) {
                $this->configureMidtrans();
                $provisioned = $this->provisionMidtransPayment($transaction, $user, $business, $package);

                $snapshot = array_merge($transaction->payload_snapshot ?? [], $provisioned['snapshot_extra']);

                $transaction->update([
                    'qris_url' => $provisioned['qris_url'],
                    'snap_token' => $provisioned['snap_token'],
                    'snap_redirect_url' => $provisioned['snap_redirect_url'],
                    'expired_at' => $provisioned['expired_at'],
                    'payload_snapshot' => $snapshot,
                ]);
            }

            return $transaction;
        });
    }

    public function refreshMidtransSnapToken(Transaction $transaction): Transaction
    {
        if ($transaction->payment_gateway !== Transaction::GATEWAY_MIDTRANS_QRIS) {
            throw new RuntimeException('Hanya transaksi Midtrans yang dapat dimuat ulang sesi pembayarannya.');
        }

        if ($transaction->isPaid()) {
            return $transaction;
        }

        $this->configureMidtrans();

        $transaction->loadMissing(['user', 'business', 'package']);
        $newOrderId = 'RANUSA-' . now()->format('Ymd') . '-' . strtoupper(Str::random(8));

        $cloneForParams = clone $transaction;
        $cloneForParams->order_id = $newOrderId;

        $provisioned = $this->provisionMidtransPayment(
            $cloneForParams,
            $transaction->user,
            $transaction->business,
            $transaction->package
        );

        $snapshot = array_merge($transaction->payload_snapshot ?? [], $provisioned['snapshot_extra']);

        $transaction->update([
            'order_id' => $newOrderId,
            'qris_url' => $provisioned['qris_url'],
            'snap_token' => $provisioned['snap_token'],
            'snap_redirect_url' => $provisioned['snap_redirect_url'],
            'status' => Transaction::STATUS_PENDING,
            'expired_at' => $provisioned['expired_at'],
            'payload_snapshot' => $snapshot,
        ]);

        return $transaction->fresh(['promotion', 'package', 'business', 'paymentNotifications']);
    }

    public function syncMidtransTransactionStatus(Transaction $transaction): Transaction
    {
        if ($transaction->payment_gateway !== Transaction::GATEWAY_MIDTRANS_QRIS) {
            throw new RuntimeException('Transaksi ini tidak menggunakan API Midtrans.');
        }

        $this->configureMidtrans();

        try {
            $statusObj = (object) MidtransTransactionApi::status($transaction->order_id);
        } catch (\Throwable $e) {
            if (str_contains($e->getMessage(), '404') || str_contains($e->getMessage(), "doesn't exist")) {
                throw new RuntimeException('Pembayaran belum dipilih/diselesaikan di popup Midtrans. Silakan klik "Bayar Sekarang dengan Midtrans" terlebih dahulu.', 0, $e);
            }

            throw new RuntimeException('Gagal memeriksa status ke Midtrans: ' . $e->getMessage(), 0, $e);
        }
        $transactionStatus = (string) ($statusObj->transaction_status ?? 'pending');
        $fraudStatus = (string) ($statusObj->fraud_status ?? '');
        $grossAmount = (string) ($statusObj->gross_amount ?? $transaction->amount);
        $paymentType = (string) ($statusObj->payment_type ?? 'qris');

        if ((int) round((float) $grossAmount) !== (int) $transaction->amount) {
            throw new RuntimeException('Nominal pembayaran Midtrans tidak cocok dengan tagihan transaksi.');
        }

        $mappedStatus = $this->mapMidtransStatus($transactionStatus, $fraudStatus);

        DB::transaction(function () use ($transaction, $statusObj, $transactionStatus, $fraudStatus, $grossAmount, $paymentType, $mappedStatus) {
            $alreadyLoggedSameState = PaymentNotification::query()
                ->where('transaction_id', $transaction->id)
                ->where('transaction_status', $transactionStatus)
                ->where('payment_type', $paymentType)
                ->exists();

            if (! $alreadyLoggedSameState) {
                PaymentNotification::query()->create([
                    'transaction_id' => $transaction->id,
                    'order_id' => $transaction->order_id,
                    'transaction_status' => $transactionStatus,
                    'fraud_status' => $fraudStatus,
                    'payment_type' => $paymentType,
                    'gross_amount' => $grossAmount,
                    'signature_key' => 'MIDTRANS-API-STATUS-SYNC',
                    'is_signature_valid' => true,
                    'is_processed' => true,
                    'raw_payload' => (array) $statusObj,
                    'processed_at' => now(),
                ]);
            }

            if (! $transaction->isPaid()) {
                $transaction->update([
                    'status' => $mappedStatus,
                    'payment_method' => $paymentType,
                    'paid_at' => $mappedStatus === Transaction::STATUS_PAID ? now() : $transaction->paid_at,
                ]);

                if ($mappedStatus === Transaction::STATUS_PAID) {
                    $this->activatePromotionFromTransaction($transaction);
                }
            }
        });

        return $transaction->fresh(['promotion', 'package', 'business', 'paymentNotifications']);
    }

    public function handleMidtransWebhook(array $payload): array
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');
        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? '');
        $paymentType = (string) ($payload['payment_type'] ?? 'qris');

        $transaction = Transaction::query()->where('order_id', $orderId)->first();

        $serverKey = trim((string) config('midtrans.server_key'));
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        $isSignatureValid = $serverKey !== '' && $signatureKey !== '' && hash_equals($expectedSignature, $signatureKey);

        $notification = PaymentNotification::query()->create([
            'transaction_id' => $transaction?->id,
            'order_id' => $orderId,
            'transaction_status' => $transactionStatus,
            'fraud_status' => $fraudStatus,
            'payment_type' => $paymentType,
            'gross_amount' => $grossAmount,
            'signature_key' => $signatureKey,
            'is_signature_valid' => $isSignatureValid,
            'is_processed' => false,
            'raw_payload' => $payload,
        ]);

        if (! $isSignatureValid) {
            return ['ok' => false, 'code' => 403, 'message' => 'Invalid signature'];
        }

        if (! $transaction) {
            return ['ok' => false, 'code' => 404, 'message' => 'Transaction not found'];
        }

        if ((int) round((float) $grossAmount) !== (int) $transaction->amount) {
            return ['ok' => false, 'code' => 422, 'message' => 'Gross amount mismatch'];
        }

        if ($transaction->isPaid()) {
            $notification->update([
                'is_processed' => true,
                'processed_at' => now(),
            ]);

            return ['ok' => true, 'code' => 200, 'message' => 'Already processed (idempotent)'];
        }

        DB::transaction(function () use ($transaction, $notification, $transactionStatus, $fraudStatus) {
            $mappedStatus = $this->mapMidtransStatus($transactionStatus, $fraudStatus);

            $transaction->update([
                'status' => $mappedStatus,
                'paid_at' => $mappedStatus === Transaction::STATUS_PAID ? now() : $transaction->paid_at,
            ]);

            if ($mappedStatus === Transaction::STATUS_PAID) {
                $this->activatePromotionFromTransaction($transaction);
            }

            $notification->update([
                'is_processed' => true,
                'processed_at' => now(),
            ]);
        });

        return ['ok' => true, 'code' => 200, 'message' => 'Webhook processed'];
    }

    public function verifyManualQrisTransaction(Transaction $transaction, User $admin, bool $approve, ?string $note = null): Transaction
    {
        if ($transaction->payment_gateway !== Transaction::GATEWAY_QRIS_MANUAL) {
            throw new RuntimeException('Hanya transaksi QRIS manual DBI TECH yang dapat diverifikasi oleh Admin.');
        }

        if ($transaction->isPaid()) {
            return $transaction;
        }

        DB::transaction(function () use ($transaction, $admin, $approve, $note) {
            $targetStatus = $approve ? Transaction::STATUS_PAID : Transaction::STATUS_FAILED;

            $snapshot = $transaction->payload_snapshot ?? [];
            $snapshot['admin_verification_note'] = $note;

            $transaction->update([
                'status' => $targetStatus,
                'paid_at' => $approve ? now() : null,
                'verified_by' => $admin->id,
                'verified_at' => now(),
                'payload_snapshot' => $snapshot,
            ]);

            PaymentNotification::query()->create([
                'transaction_id' => $transaction->id,
                'order_id' => $transaction->order_id,
                'transaction_status' => $approve ? 'settlement' : 'deny',
                'fraud_status' => 'accept',
                'payment_type' => 'qris_dbi_tech',
                'gross_amount' => number_format($transaction->amount, 2, '.', ''),
                'signature_key' => 'ADMIN-VERIFIED-' . $admin->id,
                'is_signature_valid' => true,
                'is_processed' => true,
                'raw_payload' => [
                    'verified_by' => $admin->id,
                    'approved' => $approve,
                    'note' => $note,
                ],
                'processed_at' => now(),
            ]);

            if ($approve) {
                $this->activatePromotionFromTransaction($transaction);
            }
        });

        return $transaction->fresh(['promotion', 'package', 'business', 'paymentNotifications']);
    }

    public function processSimulationPayment(Transaction $transaction, string $outcome): Transaction
    {
        if (! $transaction->is_simulation) {
            throw new RuntimeException('Transaksi ini tidak berada pada mode simulasi.');
        }

        if ($transaction->isPaid()) {
            return $transaction;
        }

        $targetStatus = match ($outcome) {
            'paid' => Transaction::STATUS_PAID,
            'expired' => Transaction::STATUS_EXPIRED,
            'cancelled' => Transaction::STATUS_CANCELLED,
            default => Transaction::STATUS_FAILED,
        };

        DB::transaction(function () use ($transaction, $targetStatus) {
            PaymentNotification::query()->create([
                'transaction_id' => $transaction->id,
                'order_id' => $transaction->order_id,
                'transaction_status' => $targetStatus === Transaction::STATUS_PAID ? 'settlement' : $targetStatus,
                'fraud_status' => 'accept',
                'payment_type' => 'qris_simulation',
                'gross_amount' => number_format($transaction->amount, 2, '.', ''),
                'signature_key' => 'SIMULATION-VERIFIED',
                'is_signature_valid' => true,
                'is_processed' => true,
                'raw_payload' => [
                    'mode' => 'competition_simulation',
                    'order_id' => $transaction->order_id,
                    'outcome' => $targetStatus,
                    'timestamp' => now()->toIso8601String(),
                ],
                'processed_at' => now(),
            ]);

            $transaction->update([
                'status' => $targetStatus,
                'paid_at' => $targetStatus === Transaction::STATUS_PAID ? now() : null,
            ]);

            if ($targetStatus === Transaction::STATUS_PAID) {
                $this->activatePromotionFromTransaction($transaction);
            }
        });

        return $transaction->fresh(['promotion', 'package', 'business']);
    }

    public function activatePromotionFromTransaction(Transaction $transaction): Promotion
    {
        $existing = Promotion::query()->where('transaction_id', $transaction->id)->first();
        if ($existing) {
            return $existing;
        }

        $package = $transaction->package;
        $business = $transaction->business;
        $snapshot = $transaction->payload_snapshot ?? [];

        $startsAt = now();
        $endsAt = now()->addDays(max(1, (int) $package->duration_days));

        $promotion = Promotion::query()->create([
            'business_id' => $business->id,
            'user_id' => $transaction->user_id,
            'promotion_package_id' => $package->id,
            'transaction_id' => $transaction->id,
            'title' => $snapshot['promo_title'] ?? $package->name,
            'promo_badge' => 'Sponsored',
            'discount_text' => $snapshot['discount_text'] ?? null,
            'promo_description' => $snapshot['promo_description'] ?? null,
            'terms_conditions' => $snapshot['terms_conditions'] ?? null,
            'is_featured' => (bool) $package->includes_featured,
            'is_spotlight' => (bool) $package->includes_spotlight,
            'status' => Promotion::STATUS_ACTIVE,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
        ]);

        if ($package->includes_featured) {
            $business->update(['is_featured' => true]);
        }

        return $promotion;
    }

    public function expireStalePromotions(): int
    {
        return Promotion::query()
            ->where('status', Promotion::STATUS_ACTIVE)
            ->where('ends_at', '<=', now())
            ->update(['status' => Promotion::STATUS_EXPIRED]);
    }

    private function configureMidtrans(): void
    {
        $serverKey = trim((string) config('midtrans.server_key'));
        $clientKey = trim((string) config('midtrans.client_key'));
        $isProduction = (bool) config('midtrans.is_production', false);

        if ($serverKey === '' || $clientKey === '') {
            throw new RuntimeException('Kunci Midtrans (MIDTRANS_SERVER_KEY / MIDTRANS_CLIENT_KEY) belum dikonfigurasi di file .env.');
        }

        if (! $isProduction && str_starts_with($serverKey, 'Mid-server-')) {
            throw new RuntimeException('MIDTRANS_SERVER_KEY Anda adalah kunci Production (Mid-server-...), sedangkan MIDTRANS_IS_PRODUCTION bernilai false.');
        }

        if ($isProduction && str_starts_with($serverKey, 'SB-Mid-server-')) {
            throw new RuntimeException('MIDTRANS_SERVER_KEY Anda adalah kunci Sandbox (SB-Mid-server-...), sedangkan MIDTRANS_IS_PRODUCTION bernilai true.');
        }

        MidtransConfig::$serverKey = $serverKey;
        MidtransConfig::$isProduction = $isProduction;
        MidtransConfig::$isSanitized = (bool) config('midtrans.is_sanitized', true);
        MidtransConfig::$is3ds = (bool) config('midtrans.is_3ds', true);

        // Ensure Windows / Laragon PHP cURL finds a valid CA certificate bundle
        $configuredCa = ini_get('curl.cainfo') ?: ini_get('openssl.cafile');
        if (! $configuredCa || ! file_exists($configuredCa)) {
            foreach (['D:\\laragon\\etc\\ssl\\cacert.pem', 'C:\\laragon\\etc\\ssl\\cacert.pem'] as $candidate) {
                if (file_exists($candidate)) {
                    MidtransConfig::$curlOptions = [
                        CURLOPT_HTTPHEADER => [],
                        CURLOPT_CAINFO => $candidate,
                    ];
                    break;
                }
            }
        }
    }

    /**
     * Provision direct Midtrans Core API QRIS first so the QR image renders directly on RANUSA,
     * falling back to Snap only if Core API QRIS is not enabled on the merchant account yet.
     *
     * @return array{qris_url: string|null, snap_token: string|null, snap_redirect_url: string|null, expired_at: Carbon, snapshot_extra: array}
     */
    private function provisionMidtransPayment(
        Transaction $transaction,
        User $user,
        Business $business,
        PromotionPackage $package
    ): array {
        $isProduction = (bool) config('midtrans.is_production', false);
        $baseParams = $this->buildSnapParams($transaction, $user, $business, $package);

        $directQris = $this->requestDirectQrisSession($baseParams);
        if ($directQris !== null) {
            $expiredAt = now()->addMinutes(15);
            if (! empty($directQris['expiry_time'])) {
                try {
                    $expiredAt = Carbon::parse($directQris['expiry_time']);
                } catch (\Throwable) {
                    $expiredAt = now()->addMinutes(15);
                }
            }

            return [
                'qris_url' => $directQris['qris_url'],
                'snap_token' => null,
                'snap_redirect_url' => null,
                'expired_at' => $expiredAt,
                'snapshot_extra' => [
                    'midtrans_is_production' => $isProduction,
                    'midtrans_mode' => 'core_qris',
                    'midtrans_transaction_id' => $directQris['transaction_id'],
                    'qris_raw_url' => $directQris['qris_raw_url'],
                    'qr_string' => $directQris['qr_string'],
                ],
            ];
        }

        $snapSession = $this->requestSnapSession($baseParams, 'Gagal menghubungi Midtrans Snap API');

        return [
            'qris_url' => null,
            'snap_token' => $snapSession['token'],
            'snap_redirect_url' => $snapSession['redirect_url'],
            'expired_at' => now()->addHours(24),
            'snapshot_extra' => [
                'midtrans_is_production' => $isProduction,
                'midtrans_mode' => 'snap',
            ],
        ];
    }

    /**
     * Call Midtrans Core API (/v2/charge) for direct QRIS generation.
     * Returns null when the merchant account has not activated Core API QRIS so Snap can be tried.
     *
     * @return array{qris_url: string, qris_raw_url: string|null, qr_string: string|null, transaction_id: string|null, expiry_time: string|null}|null
     */
    private function requestDirectQrisSession(array $baseParams): ?array
    {
        $chargeParams = [
            'payment_type' => 'qris',
            'transaction_details' => $baseParams['transaction_details'],
            'item_details' => $baseParams['item_details'],
            'customer_details' => $baseParams['customer_details'],
            'qris' => [
                'acquirer' => 'gopay',
            ],
        ];

        try {
            $response = CoreApi::charge($chargeParams);
        } catch (\Throwable $e) {
            $msg = $e->getMessage();
            if (str_contains($msg, '401') || str_contains($msg, 'Unauthorized')) {
                throw new RuntimeException('Autentikasi Midtrans ditolak (401 Unauthorized). Periksa kembali MIDTRANS_SERVER_KEY, MIDTRANS_CLIENT_KEY, dan MIDTRANS_IS_PRODUCTION di .env.', 0, $e);
            }

            if (str_contains($msg, '402') || str_contains($msg, 'not activated') || str_contains($msg, 'not allowed') || str_contains($msg, 'Payment channel')) {
                return null;
            }

            throw new RuntimeException('Gagal membuat QRIS Midtrans: ' . $msg, 0, $e);
        }

        $actions = collect($response->actions ?? []);
        $qrV2 = $actions->firstWhere('name', 'generate-qr-code-v2')?->url;
        $qrV1 = $actions->firstWhere('name', 'generate-qr-code')?->url;
        $qrisUrl = $qrV2 ?: $qrV1;

        if (empty($qrisUrl)) {
            return null;
        }

        return [
            'qris_url' => (string) $qrisUrl,
            'qris_raw_url' => $qrV1 ? (string) $qrV1 : null,
            'qr_string' => isset($response->qr_string) ? (string) $response->qr_string : null,
            'transaction_id' => isset($response->transaction_id) ? (string) $response->transaction_id : null,
            'expiry_time' => isset($response->expiry_time) ? (string) $response->expiry_time : null,
        ];
    }

    /**
     * Request Snap token and redirect URL from Midtrans, translating auth/API errors cleanly.
     *
     * @return array{token: string, redirect_url: string|null}
     */
    private function requestSnapSession(array $params, string $errorPrefix): array
    {
        try {
            $response = Snap::createTransaction($params);
        } catch (\Throwable $e) {
            $msg = str_contains($e->getMessage(), '401') || str_contains($e->getMessage(), 'Unauthorized')
                ? 'Autentikasi Midtrans ditolak (401 Unauthorized). Periksa kembali MIDTRANS_SERVER_KEY, MIDTRANS_CLIENT_KEY, dan MIDTRANS_IS_PRODUCTION di .env.'
                : $errorPrefix . ': ' . $e->getMessage();

            throw new RuntimeException($msg, 0, $e);
        }

        return [
            'token' => (string) $response->token,
            'redirect_url' => isset($response->redirect_url) ? (string) $response->redirect_url : null,
        ];
    }

    private function buildSnapParams(
        Transaction $transaction,
        User $user,
        Business $business,
        PromotionPackage $package
    ): array {
        $params = [
            'transaction_details' => [
                'order_id' => $transaction->order_id,
                'gross_amount' => (int) $transaction->amount,
            ],
            'item_details' => [
                [
                    'id' => 'PKG-' . $package->id,
                    'price' => (int) $package->price,
                    'quantity' => 1,
                    'name' => Str::limit($package->name . ' - ' . $business->name, 50, ''),
                ],
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
            ],
            'callbacks' => [
                'finish' => route('owner.transactions.show', $transaction),
            ],
        ];

        $enabledPayments = config('midtrans.enabled_payments', []);
        if (! empty($enabledPayments)) {
            $params['enabled_payments'] = $enabledPayments;
        }

        return $params;
    }

    private function resolveManualQrisPath(int $amount): string
    {
        return match ($amount) {
            12000 => 'images/qris-dbi-12000.jpg',
            30000 => 'images/qris-dbi-30000.jpg',
            35000 => 'images/qris-dbi-35000.jpg',
            default => 'images/qris-dbi-tech.jpg',
        };
    }

    private function mapMidtransStatus(string $transactionStatus, string $fraudStatus): string
    {
        if ($transactionStatus === 'settlement') {
            return Transaction::STATUS_PAID;
        }

        if ($transactionStatus === 'capture') {
            return $fraudStatus === 'challenge' ? Transaction::STATUS_PENDING : Transaction::STATUS_PAID;
        }

        return match ($transactionStatus) {
            'expire' => Transaction::STATUS_EXPIRED,
            'cancel' => Transaction::STATUS_CANCELLED,
            'deny', 'failure' => Transaction::STATUS_FAILED,
            default => Transaction::STATUS_PENDING,
        };
    }
}
