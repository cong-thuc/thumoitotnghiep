<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rsvp extends Model
{
    protected $fillable = ['guest_name', 'phone', 'attendance', 'party_size', 'message'];
}
