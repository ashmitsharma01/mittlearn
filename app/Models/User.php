<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'mobile_no',
        'access_code',
        'password',
        'image',
        'status',
        'created_by',
        'is_email_verified',
        'is_mobile_verified',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'user_permissions');
    }

    public function userRole()
    {
        return $this->hasOne(UserRole::class, 'user_id')->with('role');
    }

    public function userAdditionalDetail()
    {
        return $this->hasOne(UserAdditionalDetail::class, 'user_id')->with('classes');
    }
    public function userRoles()
    {
        return $this->hasMany(UserRole::class);
    }
    public function studentDetails()
    {
        return $this->hasOne(StudentDetails::class, 'user_id');
    }

    public function schoolDetails()
    {
        return $this->hasOne(Schools::class, 'user_id');
    }
    public function accessCodes()
    {
        return $this->hasMany(AccessCode::class, 'user_id');
    }
}
