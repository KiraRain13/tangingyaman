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
        Schema::create('tbl_beneficiaries_reports', function (Blueprint $table) {
            $table->increments('beneficiariesReportID');
            $table->string('disasterCategory', 50)->nullable();
            $table->string('disasterName', 128)->nullable(false);
            $table->text('reportContent', 4000)->nullable(false);
            $table->dateTime('reportCreatedAt')->nullable(false);
            $table->integer('reporterID');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_beneficiaries_reports');
    }
};
