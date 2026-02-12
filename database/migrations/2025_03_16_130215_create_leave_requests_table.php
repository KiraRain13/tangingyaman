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
        Schema::create('tbl_leave_requests', function (Blueprint $table) {
            $table->id('requestID');
            $table->integer('userID')->nullable(false);
            $table->enum('requestType', ['Sick Leave', 'Vacation Leave', 'Leave Without Pay', 'Maternity Leave', 'Paternity Leave'])->nullable(false);
            $table->date('dateRangeStart')->nullable(false);
            $table->date('dateRangeEnd')->nullable(false);
            $table->boolean('start_isHalf')->default(false);
            $table->boolean('end_isHalf')->default(false);
            $table->text('requestorMessage')->nullable(false);
            $table->enum('status', ['Pending', 'Approved', 'Denied'])->default('Pending');
            $table->text('adminMessage')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_leave_requests');
    }
};
