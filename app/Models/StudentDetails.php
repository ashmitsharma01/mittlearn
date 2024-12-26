<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentDetails extends Model
{
    protected $fillable = ['user_id', 'school_id', 'parent_id', 'school_id', 'dob', 'doj', 'admission_no', 'name', 'class', 'section'];

    protected $table = "student_details";
}
