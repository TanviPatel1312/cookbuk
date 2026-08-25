<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserRecipe extends Model
{
  protected $table = "user_recipes";

  protected $fillable = [
    'user_id','category_id','title','created_at','updated_at'
  ];

  public function diets()
    {
        return $this->belongsToMany(Diet::class, 'recipe_by_diet', 'user_recipe_id', 'diet_id');
    }
    public function meals()
    {
        return $this->belongsToMany(Meal::class, 'recipe_by_meal', 'user_recipe_id', 'meal_id');
    }

    public function recipeMeals()
    {
        return $this->hasMany(RecipeByMeal::class, 'user_recipe_id', 'meal_id');
    }

    public function cuisines()
    {
        return $this->belongsToMany(Cuisine::class, 'recipe_by_cuisine', 'user_recipe_id', 'cuisine_id');
    }
    public function users()
    {
        return $this->hasOne(User::class,'id','user_id');
    }
}
