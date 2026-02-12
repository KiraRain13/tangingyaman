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
        Schema::create('tbl_employee_contacts', function (Blueprint $table) {
            $table->integer('userID')->primary()->nullable(false);
            $table->string('contactPerson1', 100)->nullable(false);
            $table->string('contactNumber1', 12)->nullable(false);
            $table->string('contactPerson2', 100)->nullable();
            $table->string('contactNumber2', 12)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_employee_contacts');
    }
};
