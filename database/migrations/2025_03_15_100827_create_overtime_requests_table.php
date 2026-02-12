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
        Schema::create('tbl_overtime_requests', function (Blueprint $table) {
            $table->id();
            $table->integer('userID')->nullable(false);
            $table->date('overtimeDate')->nullable(false);
            $table->time('overtimeRangeStart')->nullable(false);
            $table->time('overtimeRangeEnd')->nullable(false);
            $table->text('requestorMessage')->nullable();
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
        Schema::dropIfExists('tbl_overtime_requests');
    }
};
