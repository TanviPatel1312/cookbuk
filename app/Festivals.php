<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Festivals extends Model
{
  protected $table = "festivals";

  protected $fillable = [
    'unique_id', 'title', 'description', 'cover_picture', 'trailor_video', 'start_date', 'end_date', 'created_at', 'updated_at'
  ];
}
