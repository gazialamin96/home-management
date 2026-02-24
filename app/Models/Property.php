<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
//  use HasFactory;
    // Allow mass assignment for these fields
    protected $fillable = [
        'user_id',
        'title',
        'type',
        'address',
        'city',
        'rent_amount',
        'status',
        'description',
    ];
}
