<?php

use \Illuminate\Database\Eloquent\Model as Eloquent;

class Role extends Eloquent{
    protected $table = 'tb_role';
    protected $guarded = [];

    public function menuPermission()
    {
        return $this->hasMany(new MenuPermission(),'role_id');
    }
}