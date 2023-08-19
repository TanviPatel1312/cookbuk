<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class IngredientCategories extends Model
{
  protected $table = "ingredient_categories";

  protected $fillable = [
    'title', 'img_path'
  ];

  public function ingredients() {
    return $this->hasMany('App\IngredientSubCategories');
  }
}
