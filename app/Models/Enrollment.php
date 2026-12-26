<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = [
        'reference',
        'user_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'gender',
        'country',
        'city',
        'preferred_start_date',
        'educational_level',
        'current_status',
        'course_name',
        'mode',
        'currency',
        'amount',
        'payment_status',
        'paystack_reference',
        'paystack_data',
        'paid_at',
    ];

    protected $casts = [
        'preferred_start_date' => 'date',
        'amount' => 'decimal:2',
        'paystack_data' => 'array',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
