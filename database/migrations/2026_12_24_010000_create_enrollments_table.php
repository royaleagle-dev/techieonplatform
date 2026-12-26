<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // Student details (same fields as the scholarship application)
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');
            $table->string('gender')->nullable();
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->date('preferred_start_date')->nullable();
            $table->string('educational_level')->nullable();
            $table->string('current_status')->nullable();

            // What they registered for
            $table->string('course_name');
            $table->string('mode');                      // physical | online

            // Money + payment state
            $table->string('currency')->default('NGN');
            $table->decimal('amount', 14, 2);
            $table->string('payment_status')->default('pending'); // pending | paid | failed
            $table->string('paystack_reference')->nullable();
            $table->json('paystack_data')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
