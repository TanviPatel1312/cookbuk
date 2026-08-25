<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RecipeByDiet extends Model
{
    protected $table = "recipe_by_diet";
    public $timestamps = false;

    protected $fillable = [
        'user_recipe_id','diet_id'
    ];
}
