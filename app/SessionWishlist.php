<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SessionWishlist extends Model
{
  protected $table = "session_wishlist";

  protected $fillable = [
    'session_id', 'user_id'
  ];
}
