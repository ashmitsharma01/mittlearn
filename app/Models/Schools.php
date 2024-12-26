<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schools extends Model
{
    protected $fillable = ['name', 'user_id', 'address', 'city', 'state', 'postal_code', 'contact_number', 'email','is_verified_by_admin','is_varified_by'];

    protected $table = "schools";

    public function userSchool()
    {
        return $this->hasOne(User::class, 'id', 'is_varified_by');
    }
    public function accessCodeGet()
    {
        return $this->hasMany(AccessCode::class, 'school_id', 'id')->where('is_active', 1)->with(['class', 'board', 'medium']);
    }
}
