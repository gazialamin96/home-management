<?php

namespace App\Http\Controllers\PropertyOwner;

use App\Http\Controllers\Controller;

class BookingController extends Controller
{
    /**
     * Route: GET /property_owner/bookings  (name: property_owner.booking.index)
     */
    public function index()
    {
        // TODO: Fetch owner-specific bookings
        // $bookings = Booking::whereOwner(Auth::id())->latest()->paginate(15);

        return view('property_owner.booking.index', [
            // 'bookings' => $bookings,
        ]);
    }
}