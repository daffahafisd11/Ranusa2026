<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentNotification;
use App\Models\Promotion;
use App\Models\Transaction;
use App\Services\PromotionPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function __construct(private PromotionPaymentService $paymentService)
    {
    }

    public function index(Request $request): View
    {
        $gatewayFilter = $request->query('gateway');

        $promotions = Promotion::query()
            ->with(['business', 'user', 'package'])
            ->latest()
            ->take(20)
            ->get();

        $txQuery = Transaction::query()
            ->with(['user', 'business', 'package'])
            ->latest();

        if ($gatewayFilter === 'midtrans') {
            $txQuery->where('payment_gateway', Transaction::GATEWAY_MIDTRANS_QRIS);
        } elseif ($gatewayFilter === 'qris_manual') {
            $txQuery->where('payment_gateway', Transaction::GATEWAY_QRIS_MANUAL);
        } elseif ($gatewayFilter === 'simulation') {
            $txQuery->where('is_simulation', true);
        }

        $transactions = $txQuery->paginate(12)->withQueryString();
        $notifications = PaymentNotification::query()->latest()->take(10)->get();
        $waitingVerificationCount = Transaction::query()
            ->where('payment_gateway', Transaction::GATEWAY_QRIS_MANUAL)
            ->where('status', Transaction::STATUS_WAITING_VERIFICATION)
            ->count();

        return view('admin.promotions.index', compact('promotions', 'transactions', 'notifications', 'gatewayFilter', 'waitingVerificationCount'));
    }

    public function verifyTransaction(Request $request, Transaction $transaction): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $approve = $validated['decision'] === 'approve';
        $this->paymentService->verifyManualQrisTransaction(
            $transaction,
            $request->user(),
            $approve,
            $validated['note'] ?? null
        );

        $msg = $approve
            ? "Pembayaran QRIS {$transaction->order_id} dikonfirmasi Lunas dan promosi diaktifkan."
            : "Pembayaran {$transaction->order_id} ditandai Gagal.";

        return back()->with('success', $msg);
    }

    public function expireCheck(): RedirectResponse
    {
        $count = $this->paymentService->expireStalePromotions();

        return back()->with('success', "{$count} promosi yang telah melewati masa aktif diperbarui menjadi Kedaluwarsa.");
    }
}
