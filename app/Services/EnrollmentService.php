<?php

namespace App\Services;

use App\Enum\OrderStatus;
use App\Mail\EnrollmentSuccessMail;
use App\Models\Enrollment;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Stripe\Checkout\Session;

class EnrollmentService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
     public static function enroll(Session $session): void
    {
        if ($session->payment_status !== 'paid') {
            return;
        }

        try {
            DB::transaction(function () use ($session) {
                $order = Order::where('id', $session->metadata->order_id ?? null)
                    ->lockForUpdate()
                    ->first();

                if (! $order || $order->status === OrderStatus::Paid) {
                    return;
                }

                $order->update([
                    'status'                   => OrderStatus::Paid,
                    'stripe_payment_intent_id' => $session->payment_intent,
                    'invoice_id'               => $session->invoice, // must be nullable
                ]);

                Enrollment::firstOrCreate([
                    'user_id'   => $order->user_id,
                    'course_id' => $order->course_id,
                    'order_id'  => $order->id,
                ]);
            });
        } catch (\Throwable $e) {
            Log::error('handlePaid failed: ' . $e->getMessage(), [
                'file' => $e->getFile() . ':' . $e->getLine(),
            ]);
            throw $e; // keep the 500 so Stripe retries
        }

        // Send mail AFTER the transaction commits
        $order = Order::with(['user', 'course'])->find($session->metadata->order_id);
        Mail::to($order->user->email)->queue(new EnrollmentSuccessMail($order->user, $order->course));
    }
}
