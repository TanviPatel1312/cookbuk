<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    protected $table = "meal";

    protected $fillable = [
        'meal_name'
    ];

    public function recipes()
    {
        return $this->belongsToMany(Recipe::class, 'recipe_by_meal', 'meal_id', 'user_recipe_id');
    }
}
