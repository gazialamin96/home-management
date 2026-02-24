<?php

namespace App\Http\Controllers\PropertyOwner;

use App\Http\Controllers\Controller;

class PaymentController extends Controller
{
    /**
     * Route: GET /property_owner/payments  (name: property_owner.payment.index)
     */
    public function index()
    {
        // TODO: Pull payments/rent receipts scoped to owner
        // $payments = Payment::forOwner(Auth::id())->latest()->paginate(20);

        return view('property_owner.payment.index', [
            // 'payments' => $payments,
        ]);
    }
}