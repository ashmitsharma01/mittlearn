<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourseChapter extends Model
{
    use HasFactory;

    protected $table = 'course_chapters';

    protected $fillable = [
        'course_id',
        'chapter_name',
        'chapter_description',
        'sort_order',
        'supporting_folder_id',
        'created_by',
        'created_date',
        'is_approved'
    ];

}
