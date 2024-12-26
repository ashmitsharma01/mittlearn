<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'sub_category_id',
        'course_name',
        'price',
        'slug',
        'discount_type',
        'discount_value',
        'discount_value',
        'is_required',
        'is_active',
    ];

    public function metadata()
    {
        return $this->hasMany(CourseMetadataValue::class, 'course_id', 'id');
    }
    public function getCategoryCourse()
    {
        return $this->hasOne(Category::class, 'id', 'sub_category_id');
    }

    public function metadataValues()
    {
        return $this->hasMany(CourseMetadataValue::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function subCategory()
    {
        return $this->belongsTo(Category::class, 'sub_category_id', 'id');
    }

    public function getSlugAttribute()
    {
        return strtolower(str_replace(' ', '-', $this->course_name));
    }
    public function cartItems()
    {
        return $this->hasMany(Cart::class, 'course_id');
    }
}
