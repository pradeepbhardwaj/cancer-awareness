<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FAQsController;
use App\Http\Controllers\GuidelinesController;
use App\Http\Controllers\BreastCancerController;
use App\Http\Controllers\LungCancerController;
use App\Http\Controllers\CervicalCancerController;
use App\Http\Controllers\OralCancerController;
use App\Http\Controllers\ContactusController;
use App\Http\Controllers\LanguageController;

Route::middleware(['locale'])->group(function() {

    //Home Page Routes
    Route::get('/', HomeController::class);
    Route::get('home', HomeController::class)->name('home');

    //FAQ Route
    Route::get('faqs', FAQsController::class)->name('faqs');
    
    //Breast Cancer Pages Routes
    Route::controller(BreastCancerController::class)->group( function() {
        Route::get('cancer/breast/overview', 'overview')->name('cancer.breast.overview');
        Route::get('cancer/breast/screening', 'screening')->name('cancer.breast.screening');
        Route::get('cancer/breast/prevention', 'prevention')->name('cancer.breast.prevention');
        Route::get('cancer/breast/treatment', 'treatment')->name('cancer.breast.treatment');
        Route::get('cancer/breast/guidelines', 'guidelines')->name('cancer.breast.guidelines');
        Route::get('cancer/breast/centers', 'centers')->name('cancer.breast.centers');
    });

    //Lung Cancer Pages Routes
    Route::controller(LungCancerController::class)->group( function() {
        Route::get('cancer/lung/overview', 'overview')->name('cancer.lung.overview');
        Route::get('cancer/lung/screening', 'screening')->name('cancer.lung.screening');
        Route::get('cancer/lung/prevention', 'prevention')->name('cancer.lung.prevention');
        Route::get('cancer/lung/treatment', 'treatment')->name('cancer.lung.treatment');
        Route::get('cancer/lung/guidelines', 'guidelines')->name('cancer.lung.guidelines');
        Route::get('cancer/lung/centers', 'centers')->name('cancer.lung.centers');
    });

    //Cervical Cancer Pages Routes
    Route::controller(CervicalCancerController::class)->group( function() {
        Route::get('cancer/cervical/overview', 'overview')->name('cancer.cervical.overview');
        Route::get('cancer/cervical/screening', 'screening')->name('cancer.cervical.screening');
        Route::get('cancer/cervical/prevention', 'prevention')->name('cancer.cervical.prevention');
        Route::get('cancer/cervical/treatment', 'treatment')->name('cancer.cervical.treatment');
        Route::get('cancer/cervical/guidelines', 'guidelines')->name('cancer.cervical.guidelines');
        Route::get('cancer/cervical/centers', 'centers')->name('cancer.cervical.centers');
    });

    //Oral Cancer Pages Routes
    Route::controller(OralCancerController::class)->group( function() {
        Route::get('cancer/oral/overview', 'overview')->name('cancer.oral.overview');
        Route::get('cancer/oral/screening', 'screening')->name('cancer.oral.screening');
        Route::get('cancer/oral/prevention', 'prevention')->name('cancer.oral.prevention');
        Route::get('cancer/oral/treatment', 'treatment')->name('cancer.oral.treatment');
        Route::get('cancer/oral/guidelines', 'guidelines')->name('cancer.oral.guidelines');
        Route::get('cancer/oral/centers', 'centers')->name('cancer.oral.centers');
    });
});

//Contact Us Page Routes
Route::controller(ContactusController::class)->group(function() {
    Route::get('contact-us', 'index')->name('contactus');
});

//Language Switcher
Route::post('language-switch', LanguageController::class)->name('language.switch');

Route::get('prevention-guidelines', [GuidelinesController::class, 'preventionGuidelines'])->name('prevention.guidelines');

Route::get('treatment-guidelines', [GuidelinesController::class, 'treatmentGuidelines'])->name('treatment.guidelines');
