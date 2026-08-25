<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cuisine extends Model
{
    protected $table = "cuisine";

    protected $fillable = [
        'cuisine_name'
    ];

    public function recipes()
    {
        return $this->belongsToMany(Recipe::class, 'recipe_by_meal', 'cuisine_id', 'user_recipe_id');
    }
}
