<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserPortfolio extends Model
{
  protected $table = "user_portfolio";

  protected $fillable = [
    'user_id', 'portfolio_path'
  ];
}
