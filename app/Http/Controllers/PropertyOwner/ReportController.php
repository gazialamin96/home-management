<?php

namespace App\Http\Controllers\PropertyOwner;

use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    /**
     * Route: GET /property_owner/reports  (name: property_owner.report.index)
     */
    public function index()
    {
        // TODO: Build aggregates: occupancy, revenue, arrears, issues, etc.
        // $metrics = app(ReportService::class)->forOwner(Auth::id());

        return view('property_owner.report.index', [
            // 'metrics' => $metrics,
        ]);
    }
}