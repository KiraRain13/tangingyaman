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
        Schema::create('tbl_partner_info', function (Blueprint $table) {
            $table->integer('userID')->primary();
            $table->string('partnerName', 100);
            $table->string('userArea', 100);
            $table->string('handlerName', 100);
            $table->string('partnerCategory', 128);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_partner_info');
    }
};
