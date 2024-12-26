<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaFolder extends Model
{
    use HasFactory;

    public function fileCount()
    {
        return $this->hasMany(MediaFiles::class, 'tbl_id', 'id')->where('type', 'content_upload');
    }
}
