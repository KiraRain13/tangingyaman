<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestAttachments extends Model
{
    protected $table = 'tbl_request_attachments';

    protected $primaryKey = 'attachmentID';

    protected $fillable =
    [
        'requestID',
        'attachmentLink'
    ];

    public function leaveRequest()
    {
        return $this->belongsTo(LeaveRequest::class, 'requestID', 'requestID');
    }
}
