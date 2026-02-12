<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeRequestController;
use App\Http\Controllers\PDFController;

// Bayanihan Portal

Route::controller(HomeController::class)
    ->group(function () {
        Route::get('/post/{postID}', [HomeController::class, 'showCurrentPost'])->name('post');

        Route::get('/', [HomeController::class, 'showLatestPosts'])->name('home');

        Route::get('/home', [HomeController::class, 'showLatestPosts']);

        Route::get('/show-all-posts', [HomeController::class, 'showAllPosts'])->name('show-all-posts');

        Route::get('/how-you-can-help', [HomeController::class, 'showHowYouCanHelp'])->name('how-you-can-help');

        Route::get('/who-we-are', 'showWhoWeAre')->name('who-we-are');

        Route::get('/whom-we-help', 'whom_we_help')->name('whom-we-help');

        Route::get('/contact-us', 'contact_us')->name('contact-us');

        Route::post('/feedback', 'feedback_submit')->name('feedback.submit');
    });

Route::get('/profile', function () {
    return redirect('partner/profile');
})->name('profile');

// Partner

Route::controller(PartnerController::class)
    ->prefix('partner')
    ->name('partner-')
    ->middleware(['auth', 'partner'])
    ->group(function () {

        Route::post('/create-beneficiary-report', 'partnerUpdatePrivacyStatus')->name('update-privacy-status');

        Route::get('/create-beneficiary-report', 'create')->name('create');

        Route::get('/privacy-policy', 'privacy_policy')->name('privacy_policy');

        Route::get('/profile', 'profile')->name('profile');

        Route::post('/store-beneficiary-report', 'storeBeneficiaryReports')->name('store-beneficiary-reports');

        Route::post('/change-password', 'change_password')->name('change-password');

        Route::get('/view-submissions', 'showBeneficiaryReports')->name('view-submissions');
    });


// Admin

Route::controller(AdminController::class)
    ->prefix('admin')
    ->name('admin-')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::post('/update-privacy-status', [AdminController::class, 'updatePrivacyStatus'])->name('update-privacy-status');

        Route::get('/privacy-policy', 'privacy_policy')->name('privacy_policy');

        Route::get('/dashboard', 'showLogs')->name('dashboard');

        Route::get('/published-post/edit/{postID}', 'edit_published_post')->name('edit-published-post')->whereNumber('userID');

        Route::put('/published-post/edit/{postId}/delete', [AdminController::class, 'deletePost']);

        Route::post('/published-post/edit/{postID}', 'updatePostContent')->name('update-post');

        Route::get('/website-content', 'showWebsiteContent')->name('website-content');

        Route::get('edit-website-content/{contentID}', 'showForEditing')->name('edit-website-content');

        Route::put('update-website-content/{contentID}', 'updateWebsiteContent')->name('update-website-content');

        Route::post('/approve-post', 'approvePost')->name('approve-post');

        Route::post('/delete-post/{id}', 'deletePost')->name('delete-post');

        Route::post('/deny-post', 'denyPost')->name('deny-post');

        Route::post('/published-post', 'create_post')->name('post-create');

        Route::get('/beneficiaries-report', 'display_beneficiary_reports')->name('display-beneficiary-reports');

        Route::post('/beneficiaries-report', [PDFController::class, 'generate_pdf'])->name('generate-pdf');

        Route::get('/profile', 'profile')->name('profile');

        Route::post('/change-password', 'change_password')->name('change-password');

        Route::get('/profile/edit', 'edit_profile')->name('edit-profile');

        Route::patch('/profile/update', 'update_employee_acc')->name('update-profile');

        Route::get('/employees-profile', 'employees_profile')->name('employees-profile');

        Route::post('/employees-profile/store', 'store_employee')->name('store-employee');

        Route::get('/employees-profile/edit/{userID}', 'edit_employee_acc')->name('edit-employee-acc')->whereNumber('userID');

        Route::patch('/employees-profile/update', 'update_employee_acc')->name('update-employee-acc');

        Route::post('/admin/check-unique-info', 'check_unique_info')->name('check-unique-info');

        Route::post('/partners-profile/store', 'store_partner')->name('store-partner');

        Route::get('/partners-profile', 'partners_profile')->name('partners-profile');

        Route::post('/check-email', 'check_email')->name('check-email');

        Route::get('/partners-profile/edit/{userID}', 'edit_partner_acc')->name('edit-partner-acc')->whereNumber('userID');

        Route::patch('/partners-profile/update', 'update_partner_acc')->name('update-partner-acc');

        Route::get('/requests-logs', 'requests_logs')->name('requests-logs');

        Route::get('/leave-requests', 'leave_requests')->name('leave-requests');

        Route::post('/leave-requests/calendar', [EmployeeRequestController::class, 'display_calendar_events'])->name('display-calendar-events');

        Route::post('/leave-requests/check', [EmployeeRequestController::class, 'check_leave_credits'])->name('check-leave-credits');

        Route::post('/leave-requests/create', [EmployeeRequestController::class, 'store_leave_request'])->name('store-leave-request');

        Route::patch('/approve-leave-request', [EmployeeRequestController::class, 'approve_leave_request'])->name('approve-leave-request');

        Route::patch('/deny-leave-request', [EmployeeRequestController::class, 'deny_leave_request'])->name('deny-leave-request');

        Route::get('/overtime-requests', 'overtime_requests')->name('overtime-requests');

        Route::post('/overtime-requests/create', [EmployeeRequestController::class, 'store_overtime_request'])->name('store-overtime-request');

        Route::patch('/approve-overtime-request', [EmployeeRequestController::class, 'approve_overtime_request'])->name('approve-overtime-request');

        Route::patch('/deny-overtime-request', [EmployeeRequestController::class, 'deny_overtime_request'])->name('deny-overtime-request');

        Route::get('/published-post', 'display_published_post')->name('published-post');

        Route::get('/pending-post', 'view_pending_post')->name('pending-post');

        Route::get('/user-experience-feedback', 'user_experience_feedback')->name('user-experience-feedback');
    });


// Employee

Route::controller(EmployeeController::class)
    ->prefix('employee')
    ->name('employee-')
    ->middleware(['auth', 'employee'])
    ->group(function () {
        Route::post('/update-privacy-status', [EmployeeController::class, 'employeeUpdatePrivacyStatus'])->name('update-privacy-status');

        Route::get('/privacy-policy', 'privacy_policy')->name('privacy_policy');

        Route::get('/dashboard', 'showEmployeeLogs')->name('dashboard');

        Route::get('/profile', 'profile')->name('profile');

        Route::post('/change-password', 'change_password')->name('change-password');

        Route::post('/published-post', 'submitPost')->name('post-create');

        Route::get('/submitted-post', 'submittedPosts')->name('post-submit');

        Route::get('/leave-requests', 'leave_requests')->name('leave-requests');

        Route::post('/leave-requests/calendar', [EmployeeRequestController::class, 'display_calendar_events'])->name('display-calendar-events');

        Route::post('/leave-requests/check', [EmployeeRequestController::class, 'check_leave_credits'])->name('check-leave-credits');

        Route::post('/leave-requests/create', [EmployeeRequestController::class, 'store_leave_request'])->name('store-leave-request');

        Route::get('/overtime-requests', 'overtime_requests')->name('overtime-requests');

        Route::post('/overtime-requests/create', [EmployeeRequestController::class, 'store_overtime_request'])->name('store-overtime-request');

        Route::get('/published-post', 'displayPostedReports')->name('published-post');

        // Route::get('/submitted-post', 'submitted_post')->name('submitted-post');

        Route::get('/user-experience-feedback', 'user_experience_feedback')->name('user-experience-feedback');

        Route::get('/beneficiaries-report', 'display_beneficiary_reports')->name('display-beneficiary-reports');

        Route::post('/beneficiaries-report', [PDFController::class, 'generate_pdf'])->name('generate-pdf');
    });

require __DIR__ . '/auth.php';
