<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One row per visitor, per page, per day. `visits` counts how many times
     * that visitor opened that page on that day.
     */
    public function up(): void
    {
        Schema::create('page_visits', function (Blueprint $table) {
            $table->id();
            $table->date('visit_date');
            $table->string('path');                         // e.g. /courses
            $table->string('route_name')->nullable();       // e.g. courses
            $table->string('visitor_id', 64);               // anonymous id from cookie
            $table->string('user_email')->nullable();       // known after login / application
            $table->unsignedInteger('visits')->default(1);
            $table->timestamp('first_visited_at')->nullable();
            $table->timestamp('last_visited_at')->nullable();
            $table->timestamps();

            $table->unique(['visit_date', 'path', 'visitor_id']);
            $table->index(['visit_date', 'route_name']);
            $table->index('user_email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_visits');
    }
};
