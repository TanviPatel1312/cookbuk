<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Dish extends Model
{
    protected $table = "dish";

    protected $fillable = [
        'dish_name'
    ];
}
