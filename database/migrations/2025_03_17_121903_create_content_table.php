<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('tbl_contents', function (Blueprint $table) {
            $table->increments('contentID'); 
            // $table->string('title', 128); 
            $table->text('contentBody'); 
            $table->string('category'); 
            $table->string('subcategory'); 
            $table->dateTime('createdAt')->useCurrent();
            $table->dateTime('editedAt')->nullable()->useCurrentOnUpdate();
        });
        Schema::create('tbl_content_attachment', function(Blueprint $table){
            $table->integer('contentID'); 
            $table->increments('contentAttachmentID'); 
            $table->string('attachmentLink');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('tbl_contents');
        Schema::dropIfExists('tbl_content_attachment');
    }
};
