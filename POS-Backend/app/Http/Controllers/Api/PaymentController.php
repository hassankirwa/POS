<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Get available payment methods.
     */
    public function getPaymentMethods(): JsonResponse
    {
        $methods = [
            [
                'id' => 'cash',
                'name' => 'Cash',
                'type' => 'cash',
                'is_active' => true
            ],
            [
                'id' => 'card',
                'name' => 'Credit/Debit Card',
                'type' => 'card',
                'is_active' => true
            ],
            [
                'id' => 'mpesa',
                'name' => 'M-Pesa',
                'type' => 'mpesa',
                'is_active' => true
            ]
        ];

        return response()->json([
            'success' => true,
            'data' => $methods
        ]);
    }

    /**
     * Process cash payment.
     */
    public function processCashPayment(Request $request): JsonResponse
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount_received' => 'required|numeric|min:0',
            'change_given' => 'nullable|numeric|min:0'
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $order = Order::findOrFail($request->order_id);
                
                // Validate payment amount
                if ($request->amount_received < $order->total_amount) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Insufficient payment amount'
                    ], 400);
                }

                $changeGiven = $request->change_given ?? ($request->amount_received - $order->total_amount);

                // Create payment transaction
                $transaction = PaymentTransaction::create([
                    'order_id' => $order->id,
                    'payment_method' => 'cash',
                    'amount' => $order->total_amount,
                    'amount_received' => $request->amount_received,
                    'change_given' => $changeGiven,
                    'status' => 'completed',
                    'transaction_id' => 'CASH-' . time() . '-' . rand(1000, 9999),
                    'processed_at' => now()
                ]);

                // Update order status
                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'completed'
                ]);

                return response()->json([
                    'success' => true,
                    'data' => [
                        'transaction' => $transaction,
                        'order' => $order->fresh(),
                        'change_given' => $changeGiven
                    ],
                    'message' => 'Cash payment processed successfully'
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process cash payment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Process card payment.
     */
    public function processCardPayment(Request $request): JsonResponse
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:0',
            'card_type' => 'nullable|string',
            'last_four_digits' => 'nullable|string|size:4'
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $order = Order::findOrFail($request->order_id);
                
                // Validate payment amount
                if ($request->amount != $order->total_amount) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Payment amount must match order total'
                    ], 400);
                }

                // Simulate card processing (in real implementation, integrate with payment gateway)
                $isSuccess = rand(1, 10) > 1; // 90% success rate for simulation

                if (!$isSuccess) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Card payment was declined'
                    ], 400);
                }

                // Create payment transaction
                $transaction = PaymentTransaction::create([
                    'order_id' => $order->id,
                    'payment_method' => 'card',
                    'amount' => $request->amount,
                    'status' => 'completed',
                    'transaction_id' => 'CARD-' . time() . '-' . rand(1000, 9999),
                    'metadata' => json_encode([
                        'card_type' => $request->card_type,
                        'last_four_digits' => $request->last_four_digits
                    ]),
                    'processed_at' => now()
                ]);

                // Update order status
                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'completed'
                ]);

                return response()->json([
                    'success' => true,
                    'data' => [
                        'transaction' => $transaction,
                        'order' => $order->fresh()
                    ],
                    'message' => 'Card payment processed successfully'
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process card payment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Initiate M-Pesa payment.
     */
    public function initiateMpesaPayment(Request $request): JsonResponse
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'phone_number' => 'required|string',
            'amount' => 'required|numeric|min:0'
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $order = Order::findOrFail($request->order_id);
                
                // Validate payment amount
                if ($request->amount != $order->total_amount) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Payment amount must match order total'
                    ], 400);
                }

                // Create pending payment transaction
                $transaction = PaymentTransaction::create([
                    'order_id' => $order->id,
                    'payment_method' => 'mpesa',
                    'amount' => $request->amount,
                    'status' => 'pending',
                    'transaction_id' => 'MPESA-' . time() . '-' . rand(1000, 9999),
                    'metadata' => json_encode([
                        'phone_number' => $request->phone_number
                    ]),
                    'initiated_at' => now()
                ]);

                // Simulate M-Pesa STK push (in real implementation, integrate with Safaricom API)
                
                return response()->json([
                    'success' => true,
                    'data' => [
                        'transaction_id' => $transaction->transaction_id,
                        'checkout_request_id' => 'sim_' . $transaction->id,
                        'merchant_request_id' => 'req_' . $transaction->id,
                        'status' => 'pending'
                    ],
                    'message' => 'M-Pesa payment initiated. Please complete on your phone.'
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to initiate M-Pesa payment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check M-Pesa payment status.
     */
    public function checkMpesaStatus(string $transactionId): JsonResponse
    {
        try {
            $transaction = PaymentTransaction::where('transaction_id', $transactionId)->first();
            
            if (!$transaction) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaction not found'
                ], 404);
            }

            // Simulate status check (in real implementation, query Safaricom API)
            if ($transaction->status === 'pending') {
                // Simulate random completion for demo (70% success rate)
                $isCompleted = rand(1, 10) > 3;
                
                if ($isCompleted) {
                    $transaction->update([
                        'status' => 'completed',
                        'processed_at' => now()
                    ]);

                    // Update order status
                    $transaction->order->update([
                        'payment_status' => 'paid',
                        'status' => 'completed'
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'transaction_id' => $transaction->transaction_id,
                    'status' => $transaction->status,
                    'amount' => $transaction->amount,
                    'order_id' => $transaction->order_id
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to check payment status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * M-Pesa callback (for webhook)
     */
    public function mpesaCallback(Request $request): JsonResponse
    {
        // This would handle the actual M-Pesa callback
        // For now, just return success
        return response()->json([
            'success' => true,
            'message' => 'Callback received'
        ]);
    }
}
