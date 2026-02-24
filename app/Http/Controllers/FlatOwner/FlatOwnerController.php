<?php

namespace App\Http\Controllers\FlatOwner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FlatOwnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('flat_owner.dashboard');
    }
}
