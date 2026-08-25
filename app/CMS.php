<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CMS extends Model
{
  protected $table = "cms";

  protected $fillable = [
    'type', 'content', 'created_at', 'updated_at'
  ];
}
