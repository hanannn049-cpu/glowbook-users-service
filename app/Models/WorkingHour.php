<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkingHour extends Model
{
    protected $fillable = [
        'beautician_id',
        'day',
        'start_time',
        'end_time'
    ];

    public function beautician()
    {
        return $this->belongsTo(
            BeauticianProfile::class,
            'beautician_id'
        );
    }
}