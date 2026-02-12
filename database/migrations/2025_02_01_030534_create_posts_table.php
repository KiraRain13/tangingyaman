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
        Schema::create('tbl_posts', function (Blueprint $table) {
            $table->increments('postID')->primary();
            $table->enum('category', [
                'Home',
                'How You Can Help',
                'Basic Needs',
                'Education and Formation',
                'Environment and Livelihood',
                'Relief and Rehabilitation',
                'Care for the Elderly'
            ]);
            $table->string('postTitle', 255);
            $table->text('postBody');
            $table->dateTime('createdAt')->nullable();
            $table->integer('createdBy');
            $table->dateTime('editedAt')->nullable();
            $table->enum('postStatus', ['Posted', 'Pending', 'Declined', 'Removed'])->default('Pending');
            $table->text('adminReply')->nullable();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_posts');
    }
};
