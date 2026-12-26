<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoursePrice extends Model
{
    protected $fillable = [
        'course_name',
        'physical_price',
        'online_price',
    ];

    protected $casts = [
        'physical_price' => 'decimal:2',
        'online_price' => 'decimal:2',
    ];
}
