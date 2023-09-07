<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    protected $table = "meal";

    protected $fillable = [
        'meal_name'
    ];
}
