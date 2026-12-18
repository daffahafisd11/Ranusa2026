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
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $promotions = Promotion::query()
            ->with(['business' => fn ($q) => $q->withTrashed(), 'user', 'package'])
            ->latest()
            ->take(20)
            ->get();

        $txQuery = Transaction::query()
            ->with(['user', 'business' => fn ($q) => $q->withTrashed(), 'package'])
            ->latest();

        if ($dateFrom) {
            $txQuery->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $txQuery->whereDate('created_at', '<=', $dateTo);
        }

        $transactions = $txQuery->paginate(12)->withQueryString();
        $notifications = PaymentNotification::query()->latest()->take(10)->get();
        $waitingVerificationCount = Transaction::query()
            ->where('payment_gateway', Transaction::GATEWAY_QRIS_MANUAL)
            ->where('status', Transaction::STATUS_WAITING_VERIFICATION)
            ->count();

        return view('admin.promotions.index', compact(
            'promotions',
            'transactions',
            'notifications',
            'dateFrom',
            'dateTo',
            'waitingVerificationCount'
        ));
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
