<?php

namespace App\Http\Controllers\PropertyOwner;

use App\Http\Controllers\Controller;

class TenantController extends Controller
{
    /**
     * Route: GET /property_owner/tenants  (name: property_owner.tenant.index)
     */
    public function index()
    {
        // TODO: Fetch tenants related to owner's properties
        // $tenants = Tenant::whereOwner(Auth::id())->paginate(20);

        return view('property_owner.tenant.index', [
            // 'tenants' => $tenants,
        ]);
    }
}
