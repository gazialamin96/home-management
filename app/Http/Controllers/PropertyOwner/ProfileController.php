<?php

namespace App\Http\Controllers\PropertyOwner;

use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    /**
     * Route: GET /property_owner/profile  (name: property_owner.profile.index)
     */
    public function index()
    {
        // TODO: Inject current owner's profile details/settings
        // $user = Auth::user();

        return view('property_owner.profile.index', [
            // 'user' => $user,
        ]);
    }
}