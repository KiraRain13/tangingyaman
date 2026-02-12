<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $table = 'tbl_partner_info';

    protected $primaryKey = 'userID';

    protected $fillable = [
        'userID',
        'userArea',
        'handlerName',
        'partnerCategory',
        'partnerName'
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'userID', 'userID');
    }
    public function beneficiaryReport(){
        return $this->hasMany(beneficiariesReport::class, 'reporterID', 'userID');
    }
}

    