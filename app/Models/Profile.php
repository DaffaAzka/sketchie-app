<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{

    protected $fillable = ['user_id', 'username', 'bio', 'image_url'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
