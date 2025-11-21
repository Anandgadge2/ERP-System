<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Sales\Sale;

class PaymentController extends Controller
{
    public function pay($id)
    {
        $sale = Sale::findOrFail($id);

        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'inr',
                    'product_data' => [
                        'name' => 'Invoice #' . $sale->id,
                    ],
                    'unit_amount' => $sale->total * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',

            'success_url' => route('payment.success', $sale->id),
            'cancel_url'  => url('/sales'),
        ]);

        return redirect($session->url);
    }

    public function success($id)
    {
        $sale = Sale::findOrFail($id);

        // Mark as paid in future (optional for now)

        return view('sales.success', compact('sale'));
    }
}
