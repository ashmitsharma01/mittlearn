<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['role_name', 'role_slug', 'description', 'is_active'];

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions');
    }

}
