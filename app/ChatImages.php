<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ChatImages extends Model
{
  protected $table = "chat_images";

  protected $fillable = [
    'user_id', 'img_path', 'live_video_id'
  ];
}
