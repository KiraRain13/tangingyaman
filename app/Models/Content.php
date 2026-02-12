<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    protected $table = 'tbl_contents';
    public $timestamps = false;

    protected $primaryKey = 'contentID';

    protected $fillable = [
        'contentBody',
        'category',
        'subcategory',
        'createdAt',
        'editedAt'
    ];
    public function attachment()
    {
        return $this->hasMany(ContentAttachment::class, 'contentID', 'contentID');
    }
}

class ContentAttachment extends Model
{
    protected $table = 'tbl_content_attachment';
    public $timestamps = false;

    protected $primaryKey = 'contentAttachmentID';
    protected $fillable = [
        'attachmentLink',
        'contentID'
    ];
    public function origin()
    {
        return $this->belongsTo(Content::class, 'contentID', 'contentID');
    }
}
