<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $table = 'tbl_user_experience_feedbacks';
    protected $primaryKey = 'feedbackID';

    public $timestamps = true;
    const UPDATED_AT = null;

    protected $fillable = [
        'feedbackEmail',
        'feedbackMessage',
        'feedbackSubject',
    ];
}
