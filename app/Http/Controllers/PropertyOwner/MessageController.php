<?php

namespace App\Http\Controllers\PropertyOwner;

use App\Http\Controllers\Controller;

class MessageController extends Controller
{
    /**
     * Route: GET /property_owner/messages  (name: property_owner.message.index)
     */
    public function index()
    {
        // TODO: Fetch conversation threads/messages scoped to owner
        // $threads = MessageThread::forOwner(Auth::id())->latest()->paginate(20);

        return view('property_owner.message.index', [
            // 'threads' => $threads,
        ]);
    }
}