<?php

use \Illuminate\Database\Eloquent\Model as Eloquent;

class MenuPermission extends Eloquent{
    protected $table = 'tb_menu_permission';
    protected $guarded = [];

    public function role()
    {
        return $this->belongsTo(new Role(),'role_id');
    }

    public function menu()
    {
        return $this->belongsTo(new Menus(),'menu_id');
    }
}