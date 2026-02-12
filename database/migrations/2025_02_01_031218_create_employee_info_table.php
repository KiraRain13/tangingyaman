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
        Schema::create('tbl_employee_info', function (Blueprint $table) {
            $table->integer('userID')->nullable(false);
            $table->date('dateOfBirth')->nullable(false);
            $table->string('employeeID', 32)->nullable(false)->unique();
            $table->string('firstName', 50)->nullable(false);
            $table->string('middleName', 50)->nullable();
            $table->string('lastName', 50)->nullable(false);
            $table->string('phoneNumber', 12)->nullable(false);
            $table->string('homeAddress', 255)->nullable(false);
            $table->enum('maritalStatus', ['Single', 'Married', 'Divorced', 'Separated', 'Widowed'])->nullable(false);
            $table->char('sex', 1)->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_employee_info');
    }
};
