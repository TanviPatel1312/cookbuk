<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AudioRec extends Model
{
  protected $table = "audio_rec";

  protected $fillable = [
    'user_id', 'audio_path', 'live_video_id'
  ];
}
