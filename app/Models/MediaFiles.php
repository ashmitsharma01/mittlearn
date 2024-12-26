<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaFiles extends Model
{
    protected $fillable = [ 'tbl_id','type','attachment_file','original_name', 'file_extension','file_size','uploaded_by','mime_type'];

    protected $table = "media_files";
}
