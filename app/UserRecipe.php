<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserRecipe extends Model
{
  protected $table = "user_recipes";

  protected $fillable = [
    'user_id','category_id','title','created_at','updated_at'
  ];
}
