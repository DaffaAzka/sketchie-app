<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    //
    protected $fillable = [
        'user_id','content', 'drawing_path', 'ip_address', 'image_url', 'image_mime', 'drawing_data', 'kind', 'is_published', 'is_pinned'
    ];
}
