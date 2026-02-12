<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    public $timestamps = false;
    protected $table = 'tbl_posts';
    protected $primaryKey = 'postID';
    protected $fillable =
    [
        'postBody',
        'postTitle',
        'category',
        'createdBy',
        'createdAt',
        'editedAt',
        'postStatus'
    ];
    protected $casts = [
        'postBody' => 'string',
    ];

    public function attachmentPosts()
    {
        return $this->hasMany(PostAttachments::class, 'postID', 'postID');
    }
    public function userCreator()
    {
        return $this->belongsTo(Employee::class, 'createdBy', 'userID');
    }
}
