<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class UserAdditionalDetail extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = ['image', 'user_id', 'assign_to', 'lead', 'parent_school_name', 'decision_maker', 'website', 'decision_maker_mobile_no', 'decision_maker_role', 'school_board', 'school_medium', 'strength', 'grade', 'school_affiliation_no', 'school_registration_no', 'incorporation_date', 'assign_distributor', 'gst_no', 'board_erp', 'address', 'landmark', 'bank_name', 'acc_holder_name', 'branch_name', 'acc_no', 'ifsc_code', 'last_name', 'gender', 'age', 'state', 'city', 'country', 'qualification', 'class_assigned', 'dob', 'experience', 'admission_no', 'role', 'assigned_classes', 'assigned_subjects', 'designation', 'about', 'facebook', 'instagram', 'linkedin', 'twitter'];


    public function userAdditionalDetail()
    {
        return $this->hasOne(UserAdditionalDetail::class);
    }
    public function classes()
    {
        return $this->hasOne(Classes::class,  'id', 'class_assigned');
    }
    public function assignedClasses()
    {
        return $this->hasMany(Classes::class,  'id', 'assigned_classes');
    }
    public function assignedSubjects()
    {
        return $this->hasMany(Subject::class,  'id', 'assigned_subjects');
    }
}
