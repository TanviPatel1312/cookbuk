<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FAQ extends Model
{
  protected $table = "faq";

  protected $fillable = [
    'title', 'content', 'created_at', 'updated_at'
  ];
}
