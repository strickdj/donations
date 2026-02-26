<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'name',
        'goal_amount',
        'starts_at',
        'ends_at',
    ];
}
