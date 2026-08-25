<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RecipeByCuisine extends Model
{
    protected $table = "recipe_by_cuisine";
    public $timestamps = false;

    protected $fillable = [
        'user_recipe_id','cuisine_id'
    ];
}
