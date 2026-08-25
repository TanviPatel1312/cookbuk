<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RecipeByMeal extends Model
{
    protected $table = "recipe_by_meal";
    public $timestamps = false;

    protected $fillable = [
        'user_recipe_id','meal_id'
    ];
}
