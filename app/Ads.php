<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Ads extends Model
{
  protected $table = 'ads';
  protected $fillable = [
    'ad_path', 'duration', 'categories', 'created_at', 'updated_at'
  ];
}
