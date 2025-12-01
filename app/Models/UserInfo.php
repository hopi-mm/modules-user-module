<?php

namespace Modules\UserModule\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\UserModule\Database\Factories\UserInfoFactory;

class UserInfo extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    // protected static function newFactory(): UserInfoFactory
    // {
    //     // return UserInfoFactory::new();
    // }
}
