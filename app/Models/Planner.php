<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Planner extends Model
{
    use HasFactory;
    protected $fillable = [
        'board_id',
        'medium_id',
        'series_id',
        'class_id',
        'subject_id',
        'chapter_id',
        'allotted_days',
        'start_date',
        'completion_date',
        'total_periods',
    ];
    public function board()
    {
        return $this->belongsTo(Board::class, 'board_id');
    }
    public function medium()
    {
        return $this->belongsTo(Medium::class, 'medium_id');
    }
    public function series()
    {
        return $this->belongsTo(BookSeries::class, 'series_id');
    }
    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }
}
