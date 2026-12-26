<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApplicantController;
use App\Http\Controllers\Api\SolutionRequestController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserPasswordController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\SponsorshipController;
use App\Http\Controllers\Api\EnrollmentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Routes in this file are automatically loaded by your application and
| assigned the "api" middleware group. These routes are stateless and
| do NOT require CSRF token validation.
|
*/

// POST endpoint to handle the applicant registration form submission
Route::post('/applicants', [ApplicantController::class, 'store']);
Route::post('/solution-requests', [SolutionRequestController::class, 'store']);
Route::post('/login', [AuthController::class, 'login']);

// Sponsorship payments (Paystack)
Route::get('/sponsorships/rate', [SponsorshipController::class, 'rate']);
Route::post('/sponsorships/initialize', [SponsorshipController::class, 'initialize']);
Route::post('/sponsorships/verify', [SponsorshipController::class, 'verify']);

// Course enrollment payments (Paystack)
Route::post('/enrollments/initialize', [EnrollmentController::class, 'initialize']);
Route::post('/enrollments/verify', [EnrollmentController::class, 'verify']);


// Protected routes (Requires Bearer token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/user/create-password', [UserPasswordController::class, 'store']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/user/get', [UserController::class, 'fetchUser']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/applicants/getByEmail', [ApplicantController::class, 'getByEmail']);
});