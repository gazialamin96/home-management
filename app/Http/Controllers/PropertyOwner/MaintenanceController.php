<?php

namespace App\Http\Controllers\PropertyOwner;

use App\Http\Controllers\Controller;

class MaintenanceController extends Controller
{
    /**
     * Route: GET /property_owner/maintenance-requests  (name: property_owner.maintenance.index)
     */
    public function index()
    {
        // TODO: Fetch maintenance requests for owner's properties
        // $requests = MaintenanceRequest::forOwner(Auth::id())->latest()->paginate(20);

        return view('property_owner.maintenance.index', [
            // 'requests' => $requests,
        ]);
    }
}
