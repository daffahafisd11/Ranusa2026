<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\PromotionPackage;
use App\Models\SiteSetting;
use App\Models\Transaction;
use App\Services\PromotionPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class PromotionController extends Controller
{
    public function __construct(private PromotionPaymentService $paymentService)
    {
    }

    public function index(Request $request): View
    {
        $this->paymentService->expireStalePromotions();

        $owner = $request->user();
        $packages = PromotionPackage::query()->active()->get();
        $approvedBusinesses = $owner->businesses()
            ->where('status', Business::STATUS_APPROVED)
            ->with('activePromotion')
            ->get();

        $promotions = $owner->promotions()
            ->with(['business' => fn ($q) => $q->withTrashed(), 'package', 'transaction'])
            ->latest()
            ->get();

        $transactions = $owner->transactions()
            ->with(['business' => fn ($q) => $q->withTrashed(), 'package'])
            ->latest()
            ->paginate(10);

        $midtransConfigured = ! empty(config('midtrans.server_key')) && ! empty(config('midtrans.client_key'));
        $midtransIsProduction = (bool) config('midtrans.is_production', false);

        return view('owner.promotions.index', compact(
            'packages',
            'approvedBusinesses',
            'promotions',
            'transactions',
            'midtransConfigured',
            'midtransIsProduction'
        ));
    }

    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'business_id' => ['required', 'exists:businesses,id'],
            'promotion_package_id' => ['required', 'exists:promotion_packages,id'],
            'gateway' => ['required', Rule::in([
                Transaction::GATEWAY_MIDTRANS_QRIS,
                Transaction::GATEWAY_QRIS_MANUAL,
                Transaction::GATEWAY_SIMULATION,
            ])],
            'title' => ['nullable', 'string', 'max:140'],
            'discount_text' => ['nullable', 'string', 'max:120'],
            'promo_description' => ['nullable', 'string', 'max:600'],
            'terms_conditions' => ['nullable', 'string', 'max:600'],
        ]);

        $business = Business::query()->findOrFail($validated['business_id']);
        $this->authorize('promote', $business);

        $package = PromotionPackage::query()->where('is_active', true)->findOrFail($validated['promotion_package_id']);

        try {
            $transaction = $this->paymentService->createTransaction(
                $request->user(),
                $business,
                $package,
                $validated['gateway'],
                $validated
            );
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('owner.transactions.show', $transaction)
            ->with('success', 'Transaksi promosi berhasil dibuat. Silakan selesaikan pembayaran.');
    }

    public function showTransaction(Transaction $transaction): View
    {
        $this->authorize('view', $transaction);

        $transaction->load(['business' => fn ($q) => $q->withTrashed(), 'package', 'promotion', 'paymentNotifications']);

        $businessName = $transaction->business?->name ?? 'Usaha dihapus';
        $packageName = $transaction->package?->name ?? 'Paket Promosi';

        $rawWa = preg_replace('/\D+/', '', (string) SiteSetting::getValue('contact_whatsapp', '6289504005464'));
        if ($rawWa !== '' && str_starts_with($rawWa, '0')) {
            $rawWa = '62' . substr($rawWa, 1);
        }
        $waText = "Halo Admin RANUSA, saya ingin mengonfirmasi pembayaran QRIS:\n"
            . "- Order ID: {$transaction->order_id}\n"
            . "- Usaha: {$businessName}\n"
            . "- Paket: {$packageName}\n"
            . "- Nominal Exact: {$transaction->formattedAmount()}\n"
            . 'Mohon dibantu verifikasi aktivasi promosi. Terima kasih.';
        $adminWhatsappUrl = $rawWa !== '' ? 'https://wa.me/' . $rawWa . '?text=' . rawurlencode($waText) : null;

        return view('owner.promotions.transaction', compact('transaction', 'adminWhatsappUrl'));
    }

    public function simulate(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorize('simulate', $transaction);

        $validated = $request->validate([
            'outcome' => ['required', Rule::in(['paid', 'failed', 'expired', 'cancelled'])],
        ]);

        try {
            $updated = $this->paymentService->processSimulationPayment($transaction, $validated['outcome']);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $message = $updated->isPaid()
            ? 'Simulasi pembayaran QRIS berhasil! Promosi usaha Anda kini aktif.'
            : "Simulasi selesai dengan status transaksi: {$updated->statusLabel()}.";

        return redirect()->route('owner.transactions.show', $updated)->with('success', $message);
    }

    public function syncMidtransStatus(Transaction $transaction): RedirectResponse
    {
        $this->authorize('view', $transaction);

        try {
            $updated = $this->paymentService->syncMidtransTransactionStatus($transaction);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        $msg = $updated->isPaid()
            ? 'Pembayaran Midtrans terkonfirmasi Lunas! Promosi usaha Anda kini aktif.'
            : "Status transaksi dari Midtrans saat ini: {$updated->statusLabel()}.";

        return redirect()->route('owner.transactions.show', $updated)->with('success', $msg);
    }

    public function refreshMidtransToken(Transaction $transaction): RedirectResponse
    {
        $this->authorize('view', $transaction);

        try {
            $updated = $this->paymentService->refreshMidtransSnapToken($transaction);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('owner.transactions.show', $updated)
            ->with('success', 'Sesi pembayaran Midtrans berhasil dibuat ulang dengan Order ID baru. Silakan lanjutkan pembayaran.');
    }

    public function uploadProof(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorize('view', $transaction);

        if ($transaction->payment_gateway !== Transaction::GATEWAY_QRIS_MANUAL) {
            return back()->with('error', 'Unggah bukti hanya berlaku untuk pembayaran QRIS DBI TECH.');
        }

        if ($transaction->isPaid()) {
            return back()->with('error', 'Transaksi ini sudah lunas.');
        }

        $validated = $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'sender_name' => ['nullable', 'string', 'max:120'],
        ]);

        if ($transaction->payment_proof && Storage::disk('public')->exists($transaction->payment_proof)) {
            Storage::disk('public')->delete($transaction->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');

        $snapshot = $transaction->payload_snapshot ?? [];
        $snapshot['sender_name'] = $validated['sender_name'] ?? $request->user()->name;

        $transaction->update([
            'payment_proof' => $path,
            'status' => Transaction::STATUS_WAITING_VERIFICATION,
            'payload_snapshot' => $snapshot,
        ]);

        return redirect()->route('owner.transactions.show', $transaction)
            ->with('success', 'Bukti pembayaran QRIS DBI TECH berhasil diunggah dan menunggu konfirmasi Admin.');
    }

    public function status(Transaction $transaction): JsonResponse
    {
        $this->authorize('view', $transaction);

        if ($transaction->payment_gateway === Transaction::GATEWAY_MIDTRANS_QRIS && $transaction->isPending()) {
            try {
                $transaction = $this->paymentService->syncMidtransTransactionStatus($transaction);
            } catch (\Throwable) {
                // Keep current pending state if Midtrans transaction has not been paid/created in Snap yet
            }
        } else {
            $transaction->refresh();
        }

        $transaction->loadMissing('promotion');

        return response()->json([
            'status' => $transaction->status,
            'status_label' => $transaction->statusLabel(),
            'is_paid' => $transaction->isPaid(),
            'promotion_active' => $transaction->promotion?->isCurrentlyActive() ?? false,
        ]);
    }
}
