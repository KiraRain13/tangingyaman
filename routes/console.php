<?php

use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

// Delete 3 month old reports + images
Schedule::call(function () {
    $threeMonthsAgo = \Carbon\Carbon::now()->subMonths(3);
    $oneMonthAgo = \Carbon\Carbon::now()->subMonths(1);
    $oldReports = DB::table('tbl_beneficiaries_reports')
        ->where('reportCreatedAt', '<', $threeMonthsAgo)
        ->get();

    $deletedReportsCount = 0;
    $deletedImagesCount = 0;

    foreach ($oldReports as $report) {
        $imagesDeleted = DB::table('tbl_report_attachments')
            ->where('beneficiariesReportID', $report->beneficiariesReportID)
            ->delete();
        $deletedImagesCount += $imagesDeleted;
        DB::table('tbl_beneficiaries_reports')
            ->where('beneficiariesReportID', $report->beneficiariesReportID)
            ->delete();
        $deletedReportsCount++;
    }

    $deletedUXP = 0;
    $oldUXP = DB::table('tbl_user_experience_feedbacks')
        ->where('created_at', '<', $oneMonthAgo)
        ->get();
    foreach ($oldUXP as $feedback) {
        $deletedUXP += DB::table('tbl_user_experience_feedbacks')
            ->where('feedbackID', $feedback->feedbackID)
            ->delete();
    }
    Log::info("Deleted {$deletedUXP} User Experience Report older than 1 month.");
    Log::info("Deleted {$deletedReportsCount} old reports and {$deletedImagesCount} related images older than 3 months.");
})->daily();

// Increment employees' sick leave credits and vacation leave credits at the end of each month
Schedule::call(function () {

    // Filter out newly hired employees from the employee list
    $employees = DB::table('tbl_employee_job_details')
        ->whereMonth('hiredDate', '<>', now()->month)
        ->WhereYear('hiredDate', '<>', now()->year)
        ->get();

    foreach ($employees as $employee) {
        $incrementSL = $employee->monthlySickLeave;
        $incrementVL = $employee->monthlyVacationLeave;

        $table = DB::table('tbl_employee_leave_credits')->where('userID', $employee->userID);

        $table->update(['updated_at' => now()]);

        $table->incrementEach([
            'sickLeaveCredit' => $incrementSL,
            'vacationLeaveCredit' => $incrementVL,
        ]);

        Log::info("Incremented leave credits for user {$employee->userID}");
    }
})->lastDayOfMonth('23:59');

// Reset tbl_employee_leave_credits table at the start of each year
Schedule::call(function () {

    DB::table('tbl_employee_leave_credits')->update([
        'sickLeaveCredit' => 0,
        'sickLeaveAvailed' => 0,
        'vacationLeaveCredit' => 0,
        'vacationLeaveAvailed' => 0,
        'updated_at' => now()
    ]);

    Log::info("Leave credits reset to 0");
})->yearly();

// Clear password_reset_tokens table records every week
Schedule::call(function () {

    DB::table('password_reset_tokens')->truncate();

    Log::info("All password reset tokens deleted.");
})->weekly();
