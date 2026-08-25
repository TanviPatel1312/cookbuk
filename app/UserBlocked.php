<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserBlocked extends Model
{
  protected $table = "user_blocked";

  protected $fillable = [
    'user_id', 'blocked_user_id', 'blocked_at', 'blocking_reason', 'created_at', 'updated_at'
  ];
}
