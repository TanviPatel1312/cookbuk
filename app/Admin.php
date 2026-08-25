<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;
use File;

class Admin extends Authenticatable
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password', 'timezone'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];


    public function getAdminImageAttribute()
    {
        $imageExist=File::exists('uploads/admin' . $this->picture);

        if ($imageExist && $this->picture != NULL && $this->picture != "") {
            return asset('uploads/admin/' . $this->image);
        }

        return asset('placeholder.png');

    }



}
