<?php

namespace App\Http\Controllers\PropertyOwner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Property;

class PropertyOwnerController extends Controller
{
    /**
     * Dashboard page (simple)
     * Route: GET /property_owner/dashboard  (name: property_owner.dashboard)
     */
    public function dashboard()
    {
        // Minimal dashboard view
        return view('property_owner.dashboard');
    }

    /**
     * Display a listing of the owner's properties.
     * Route: GET /property_owner/properties  (name: property_owner.property.index)
     */
    public function index(Request $request)
    {
        $ownerId = Auth::id();

        $search = (string) $request->string('q');
        $status = (string) $request->string('status');

        $query = Property::query()->where('user_id', $ownerId);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $properties = $query
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('property_owner.properties.index', [
            'properties' => $properties,
            'filters'    => [
                'q'      => $search,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Show the create property form.
     * Route: GET /property_owner/properties/create  (name: property_owner.property.create)
     */
    public function create()
    {
        $propertyTypes = ['Apartment', 'House', 'Condo', 'Studio', 'Office']; // example
        $statuses      = ['available', 'occupied', 'maintenance'];

        return view('property_owner.properties.create', compact('propertyTypes', 'statuses'));
    }

    /**
     * Store a newly created property.
     * Route: POST /property_owner/properties  (name: property_owner.property.store)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'type'        => ['required', 'string', 'max:100'],
            'address'     => ['required', 'string', 'max:255'],
            'city'        => ['required', 'string', 'max:100'],
            'rent_amount' => ['required', 'numeric', 'min:0'],
            'status'      => ['required', 'in:available,occupied,maintenance'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        $validated['user_id'] = Auth::id();

        Property::create($validated);

        return redirect()
            ->route('property_owner.property.index')
            ->with('success', 'Property created successfully.');
    }
}