<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Diet extends Model
{
    protected $table = "diet";

    protected $fillable = [
        'diet_name'
    ];

    public function recipes()
    {
        return $this->belongsToMany(Recipe::class, 'recipe_by_diet', 'diet_id', 'user_recipe_id');
    }
}
