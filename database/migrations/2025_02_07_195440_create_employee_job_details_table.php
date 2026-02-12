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
        Schema::create('tbl_employee_job_details', function (Blueprint $table) {
            $table->integer('userID')->primary()->nullable(false);
            $table->string('employeePosition', 50)->nullable(false);
            $table->date('hiredDate')->nullable(false);
            $table->float('monthlySickLeave')->nullable(false);
            $table->float('monthlyVacationLeave')->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_employee_job_details');
    }
};
