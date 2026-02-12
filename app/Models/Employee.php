<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model //AKA Employee Info
{
    protected $table = 'tbl_employee_info';

    protected $primaryKey = 'userID';

    protected $casts = [
        'employeeID' => 'string',
    ];

    protected $fillable = [
        'userID',
        'employeeID',
        'firstName',
        'middleName',
        'lastName',
        'dateOfBirth',
        'sex',
        'phoneNumber',
        'homeAddress',
        'maritalStatus'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    public function jobDetail()
    {
        return $this->hasOne(EmployeeJobDetail::class, 'userID', 'userID');
    }

    public function contacts()
    {
        return $this->hasOne(EmployeeContact::class, 'userID', 'userID');
    }

    public function leaveCredits()
    {
        return $this->hasOne(EmployeeLeaveCredits::class, 'userID', 'userID');
    }
}

class EmployeeJobDetail extends Model
{
    protected $table = 'tbl_employee_job_details';

    protected $primaryKey = 'userID';

    protected $fillable = [
        'userID',
        'employeePosition',
        'hiredDate',
        'monthlySickLeave',
        'monthlyVacationLeave',
    ];
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'userID', 'userID');
    }
}

class EmployeeContact extends Model
{
    protected $table = 'tbl_employee_contacts';

    protected $primaryKey = 'userID';

    protected $fillable = [
        'userID',
        'contactPerson1',
        'contactNumber1',
        'contactPerson2',
        'contactNumber2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'userID', 'userID');
    }
}

class EmployeeLeaveCredits extends Model
{
    protected $table = 'tbl_employee_leave_credits';

    protected $primaryKey = 'userID';

    protected $fillable = [
        'userID'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'userID', 'userID');
    }
}
