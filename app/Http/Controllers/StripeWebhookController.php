<?php

namespace App\Http\Controllers;

use App\Enum\OrderStatus;
use App\Mail\EnrollmentSuccessMail;
use App\Models\Enrollment;
use App\Models\Order;
use App\Services\EnrollmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Stripe\Checkout\Session;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        try {
            $event = Webhook::constructEvent(
                $request->getContent(),
                $request->header('Stripe-Signature'),
                config('services.stripe.webhook_secret')
            );
        } catch (\UnexpectedValueException | SignatureVerificationException $e) {
            Log::warning('Stripe webhook rejected: ' . $e->getMessage());
            return response('Invalid webhook', 400);
        }

        Log::info('Stripe webhook received', ['type' => $event->type]);

        match ($event->type) {
            'checkout.session.completed',
            'checkout.session.async_payment_succeeded' => EnrollmentService::enroll($event->data->object),
            'checkout.session.expired'                 => $this->handleExpired($event->data->object),
            default => null,
        };

        return response()->json(['received' => true]);
    }

   
    private function handleExpired(Session $session): void
    {
        Order::where('stripe_session_id', $session->id)
            ->where('status', OrderStatus::Pending)
            ->update(['status' => OrderStatus::Expired]);
    }
}
