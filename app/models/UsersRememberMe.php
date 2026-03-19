<?php


if (!defined('BASEPATH')) exit('No direct script access allowed');

use \Illuminate\Database\Eloquent\Model as Eloquent;

class UsersRememberMe extends Eloquent{
    protected $table = 'tb_users_remember_me';
    protected $guarded = [];
    public function user()
    {
        return $this->belongsTo(new Users(),'user_id');
    }
}