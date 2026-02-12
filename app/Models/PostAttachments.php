<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostAttachments extends Model
{
    protected $primaryKey = 'postAttachmentID';
    public $timestamps = false;
    protected $table = 'tbl_post_attachments';
    protected $fillable =
    [
        'postID',
        'attachmentLink'
    ];
    public function post()
    {
        return $this->belongsTo(Post::class, 'postID', 'postID');
    }
}
