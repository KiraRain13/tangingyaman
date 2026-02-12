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
        Schema::create('tbl_employee_leave_credits', function (Blueprint $table) {
            $table->integer('userID')->primary()->nullable(false);
            $table->float('sickLeaveCredit')->default(0);
            $table->float('sickLeaveAvailed')->default(0);
            $table->float('vacationLeaveCredit')->default(0);
            $table->float('vacationLeaveAvailed')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_employee_leave_credits');
    }
};
