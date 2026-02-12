<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

    class UserExperienceReport extends Model
    {
        use HasFactory;
        public $timestamps = false;
        protected $table = 'tbl_user_experience_feedbacks';
        protected $primaryKey = 'feedbackID'; 
        protected $fillable =
        [
            'feedbackID',
            'created_at',
            'feedbackEmail',
            'feedbackMessage',
            'feedbackSubject',
        ];
    }
