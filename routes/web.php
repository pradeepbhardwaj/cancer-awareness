<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FAQsController;
use App\Http\Controllers\GuidelinesController;
use App\Http\Controllers\BreastCancerController;
use App\Http\Controllers\LungCancerController;
use App\Http\Controllers\ContactusController;

Route::get('/', HomeController::class);
Route::get('home', HomeController::class)->name('home');

Route::get('faqs', FAQsController::class)->name('faqs');

Route::controller(BreastCancerController::class)->group( function() {
    Route::get('cancer/breast/overview', 'overview')->name('cancer.breast.overview');
    Route::get('cancer/breast/prevention', 'prevention')->name('cancer.breast.prevention');
});

Route::controller(LungCancerController::class)->group( function() {
    Route::get('cancer/lung/overview', 'overview')->name('cancer.lung.overview');
    Route::get('cancer/lung/screening', 'screening')->name('cancer.lung.screening');
    Route::get('cancer/lung/prevention', 'prevention')->name('cancer.lung.prevention');
    Route::get('cancer/lung/treatment', 'treatment')->name('cancer.lung.treatment');
    Route::get('cancer/lung/guidelines', 'treatment')->name('cancer.lung.treatment');
    Route::get('cancer/lung/treatment', 'treatment')->name('cancer.lung.treatment');
});

Route::controller(ContactusController::class)->group(function() {
    Route::get('contact-us', 'index')->name('contactus');
});

Route::get('prevention-guidelines', [GuidelinesController::class, 'preventionGuidelines'])->name('prevention.guidelines');

Route::get('treatment-guidelines', [GuidelinesController::class, 'treatmentGuidelines'])->name('treatment.guidelines');
