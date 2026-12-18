<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GraduationEvent extends Model
{
    protected $fillable = ['graduate_name', 'degree_title', 'major', 'school_name', 'event_date', 'event_time', 'venue', 'address', 'greeting', 'cover_image', 'campus_image', 'admin_login_image'];

    protected function casts(): array
    {
        return ['event_date' => 'date'];
    }
}
