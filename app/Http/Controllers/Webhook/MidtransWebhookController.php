<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Services\PromotionPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function __construct(private PromotionPaymentService $paymentService)
    {
    }

    public function handle(Request $request): JsonResponse
    {
        $payload = $request->all();

        if (empty($payload['order_id'])) {
            return response()->json(['message' => 'Missing order_id'], 400);
        }

        $result = $this->paymentService->handleMidtransWebhook($payload);

        return response()->json(['message' => $result['message']], $result['code']);
    }
}
