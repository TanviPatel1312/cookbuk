<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserFollowing extends Model
{
  protected $table = "user_following";

  protected $fillable = [
    'user_id', 'following_user_id', 'created_at', 'updated_at'
  ];
}
