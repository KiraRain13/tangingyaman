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
        Schema::create('tbl_post_attachments', function (Blueprint $table) {
            $table->increments('postAttachmentID')->primary();
            $table->integer('postID')->nullable(false);
            $table->string('attachmentLink', 255)->nullable(false);
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_post_attachments');
    }
};
