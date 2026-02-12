<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class reportImages extends Model
{
    public $timestamps = false;
    protected $table = 'tbl_report_attachments';
    protected $primaryKey = 'reportAttachmentID';
    protected $fillable =
    [
        'beneficiariesReportID',
        'reportAttachmentLink'
    ];
    public function imageOwner()
    {
        return $this->belongsTo(beneficiariesReport::class, 'beneficiariesReportID', 'beneficiariesReportID');
    }
}
