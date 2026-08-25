<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LiveVideosIngredients extends Model
{
  protected $table = "live_videos_ingredients";

  protected $fillable = [
    'live_video_id', 'ingredient_id'
  ];
}
