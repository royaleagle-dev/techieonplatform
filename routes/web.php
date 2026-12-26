<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\Api\ApplicantController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::view('/', 'index')->name('index');
Route::get('/courses', function () {
    $coursePrices = Schema::hasTable('course_prices')
        ? \App\Models\CoursePrice::query()->get()->keyBy('course_name')
        : collect();

    return view('courses', ['coursePrices' => $coursePrices]);
})->name('courses');

Route::get('/courses/register', function (Illuminate\Http\Request $request) {
    $courseName = (string) $request->query('course', '');
    $mode = $request->query('mode') === 'physical' ? 'physical' : 'online';

    $coursePrice = ($courseName !== '' && Schema::hasTable('course_prices'))
        ? \App\Models\CoursePrice::where('course_name', $courseName)->first()
        : null;

    $price = null;
    if ($coursePrice) {
        $price = $mode === 'physical' ? $coursePrice->physical_price : $coursePrice->online_price;
    }

    return view('course-register', [
        'courseName' => $courseName,
        'mode' => $mode,
        'price' => $price !== null ? (float) $price : null,
    ]);
})->name('courses.register');
Route::view('/about', 'about')->name('about');
Route::view('/scholarship', 'application')->name('apply');
Route::view('/solutions', 'solutions')->name('solutions');
Route::view('/create-password', 'create-password')->name('create-password');
Route::view('/user-login', 'user-login')->name('user-login');
Route::view('/course-detail', 'course-detail')->name('course-detail');
Route::view('/sponsor', 'sponsor')->name('sponsor');

// Route::get('/create-password', function () {
//     return view('create-password');
// });
