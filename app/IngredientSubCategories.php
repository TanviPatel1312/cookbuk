<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class IngredientSubCategories extends Model
{
  protected $table = "ingredients_subcategories";

  protected $fillable = [
    'title', 'category_id'
  ];

  public function categories()
  {
    return $this->belongsTo('App\IngredientCategories');
  }
}
