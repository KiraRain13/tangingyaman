<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    protected $table = 'tbl_leave_requests';

    protected $primaryKey = 'requestID';

    protected $casts = [
        'start_isHalf' => 'boolean',
        'end_isHalf' => 'boolean'
    ];

    protected $fillable = [
        'userID',
        'requestType',
        'dateRangeStart',
        'dateRangeEnd',
        'start_isHalf',
        'end_isHalf',
        'requestorMessage',
        'status',
        'adminMessage'
    ];

    public function requestAttachments()
    {
        return $this->hasMany(RequestAttachments::class, 'requestID', 'requestID');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'userID', 'userID');
    }

    public function leaveCredits()
    {
        return $this->belongsTo(EmployeeLeaveCredits::class, 'userID', 'userID');
    }
}
