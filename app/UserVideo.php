<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserVideo extends Model
{
  protected $table = "user_videos";

  protected $fillable = [
    'user_id', 'video_path','created_at','updated_at'
  ];
}
