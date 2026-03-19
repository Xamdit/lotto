<?php

use \Illuminate\Database\Eloquent\Model as Eloquent;

class RoleUser extends Eloquent{
    protected $table = 'tb_role_user';
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(new Users(),'user_id');
    }

    public function role()
    {
        return $this->belongsTo(new Role(),'role_id');
    }

    public function menuPermission()
    {
        return $this->hasMany(new MenuPermission(),'role_id','role_id');
    }

    public function scopeActive($query){
        return $query->where('sts', '=', 1);
    }

 
}