<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookSet extends Model
{
    protected $fillable = ['name', 'subject_id', 'board_id', 'medium_id',  'class_id', 'is_active'];
    protected $table = "book_sets";
}
