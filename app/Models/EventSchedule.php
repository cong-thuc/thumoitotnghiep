<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventSchedule extends Model
{
    protected $fillable = ['title', 'description', 'venue', 'starts_at', 'sort_order'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime'];
    }
}
