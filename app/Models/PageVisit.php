<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageVisit extends Model
{
    protected $fillable = [
        'visit_date',
        'path',
        'route_name',
        'visitor_id',
        'user_email',
        'visits',
        'first_visited_at',
        'last_visited_at',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'visits' => 'integer',
        'first_visited_at' => 'datetime',
        'last_visited_at' => 'datetime',
    ];

    /** Friendly names for the admin panel. */
    public const PAGE_LABELS = [
        'index' => 'Home',
        'courses' => 'Courses',
        'about' => 'About',
        'apply' => 'Scholarship Application',
        'solutions' => 'Solutions',
        'create-password' => 'Create Password',
        'user-login' => 'Sign In',
        'course-detail' => 'Course Detail',
        'sponsor' => 'Sponsor',
    ];

    public function getPageLabelAttribute(): string
    {
        return self::PAGE_LABELS[$this->route_name] ?? $this->path;
    }
}
