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
        Schema::create('tbl_user_experience_feedbacks', function (Blueprint $table) {
            $table->increments('feedbackID')->primary();
            $table->dateTime('created_at')->nullable(false);
            $table->string('feedbackEmail', 128)->nullable(false);
            $table->text('feedbackMessage')->nullable(false);
            $table->string('feedbackSubject', 255)->nullable(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_user_experience_feedbacks');
    }
};
