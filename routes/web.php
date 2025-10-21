<?php

use Livewire\Volt\Volt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Route::view('/', 'welcome');
Route::view('/', 'index');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');
    
Volt::route('/register', 'pages.register')->name('register');
Volt::route('/login', 'pages.login')->name('login');

Route::middleware('auth', 'verified')->group(function() {
    Route::view('/applicant-dashboard', 'applicant-dashboard')->name('dashboard')->can('view-page-applicant');
    Volt::route('/applications', 'applicant.my-applications.submitted-application')->can('view-page-applicant');
    Volt::route('/review', 'applicant.my-applications.under-review')->can('view-page-applicant');
    Volt::route('/application-schedule', 'applicant.my-applications.schedule')->can('view-page-applicant');
    Volt::route('/results', 'applicant.my-applications.result')->can('view-page-applicant');
    Volt::route('/available-jobs', 'applicant.my-applications.available-jobs')->can('view-page-applicant');
    Volt::route('/tips', 'applicant.my-applications.interview-tips')->can('view-page-applicant');
    Volt::route('/resume-building', 'applicant.my-applications.resume-building')->can('view-page-applicant');
    Volt::route('/skill', 'applicant.my-applications.skill-development')->can('view-page-applicant');
    Volt::route('/faqs', 'applicant.my-applications.faqs')->can('view-page-applicant');
    Volt::route('/contact', 'applicant.my-applications.contact')->can('view-page-applicant');
    Volt::route('/job-details/{job}', 'job.view-job');
    Volt::route('/apply/{job}', 'job.apply')->can('view-page-applicant');

    // admin

    Route::view('/admin-dashboard', 'admin-dashboard')->name('dashboard')->can('view-page');
    Volt::route('/receive', 'admin.applicants.receives')->can('view-page');
    Volt::route('/screen', 'admin.applicants.screen')->can('view-page');
    Volt::route('/evaluate', 'admin.applicants.evaluate')->can('view-page');
    Volt::route('/post_vacancy', 'admin.recruitment.post-vacancy')->can('view-page');
    Volt::route('/schedule', 'admin.recruitment.schedule')->can('view-page');
    Volt::route('/rec_evaluate', 'admin.recruitment.evaluate')->can('view-page');
    Volt::route('/screening/{application}', 'admin.applicants.screening')->can('view-page');
    Volt::route('/job-offer', 'admin.applicants.offer')->can('view-page');
    Volt::route('/job-list', 'admin.recruitment.job-list')->can('view-page');
    Volt::route('/new-hire', 'admin.new-hire.newhire')->can('view-page');
    Volt::route('/new-hire/evaluation/{newhire}', 'admin.new-hire.newhire-evaluation')->can('view-page');
    Volt::route('/performance', 'admin.new-hire.performance')->can('view-page');
    Volt::route('/recognition', 'admin.new-hire.recognition')->can('view-page');
    Volt::route('/profile-setting', 'profile.profile-setting');
    Volt::route('/job-opening', 'admin.recruitment.available-jobs')->can('view-page');

});

if(Auth::user() && Auth::user()->hasRole('hr')){
    Route::redirect('/dashboard', '/admin-dashboard');
} elseif (Auth::user() && Auth::user()->hasRole('applicant')){
    Route::redirect('/dashboard', '/applicant-dashboard');
}


require __DIR__.'/auth.php';
