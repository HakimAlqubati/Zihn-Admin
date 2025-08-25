<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteApiController;

Route::middleware('api')->group(function () {
    // Hero (السلايدر)
    Route::get('/hero-slides', [SiteApiController::class, 'heroSlides']);

    // المدونة
    Route::get('/posts', [SiteApiController::class, 'postsIndex']);                 // ?q=search&category=slug&page=1
    Route::get('/posts/{post:slug}', [SiteApiController::class, 'postsShow']);

    // التصنيفات
    Route::get('/categories', [SiteApiController::class, 'categoriesIndex']);
    Route::get('/categories/{category}/posts', [SiteApiController::class, 'postsByCategory']);

    // آراء العملاء
    Route::get('/testimonials', [SiteApiController::class, 'testimonials']);

    // المختصّون + الجداول
    Route::get('/specialists', [SiteApiController::class, 'specialists']);
    Route::get('/specialists/{specialist}/schedules', [SiteApiController::class, 'specialistSchedules']);

    // المواعيد (إنشاء موعد)
    Route::post('/appointments', [SiteApiController::class, 'createAppointment']);

    // الإعدادات
    Route::get('/settings', [SiteApiController::class, 'settings']);               // ?keys=site.title,site.subtitle
    Route::get('/settings/{key}', [SiteApiController::class, 'setting']);          // مفتاح واحد
});
