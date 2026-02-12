<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OvertimeRequest extends Model
{
    protected $table = 'tbl_overtime_requests';

    protected $fillable = [
        'userID',
        'overtimeDate',
        'overtimeRangeStart',
        'overtimeRangeEnd',
        'requestorMessage',
        'status',
        'adminMessage'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'userID', 'userID');
    }
}
