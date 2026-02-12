<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $primaryKey = 'userID';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'email',
        'password',
        'role',
        'status',
        'privacyPolicyStatus'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function userInfo()
    {
        return $this->hasOne(Employee::class, 'userID', 'userID');
    }
    public function Partner()
    {
        return $this->hasOne(Partner::class, 'userID', 'userID');
    }
    public function Posts()
    {
        return $this->hasMany(Post::class, 'createdBy', 'userID');
    }
    public function getFullNameAttribute()
    {
        return "{$this->userInfo->firstName} {$this->userInfo->middleName} {$this->userInfo->lastName}";
    }
}
