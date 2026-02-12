<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class beneficiariesReport extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'tbl_beneficiaries_reports';
    protected $primaryKey = 'beneficiariesReportID';
    protected $fillable =
    [
        'beneficiariesReportID',
        'disasterCategory',
        'disasterName',
        'reportContent',
        'reportCreatedAt',
        'reporterID',
        'created_at'
    ];

    public function partner()
    {
        return $this->belongsTo(Partner::class, 'reporterID', 'userID');
    }
    public function images()
    {
        return $this->hasMany(reportImages::class, 'beneficiariesReportID', 'beneficiariesReportID');
    }
}
