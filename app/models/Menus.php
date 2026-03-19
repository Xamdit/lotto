<?php

use \Illuminate\Database\Eloquent\Model as Eloquent;

class Menus extends Eloquent{
    protected $table = 'tb_menu';
    protected $guarded = [];

    public function scopeOrderMenu($query){
        return $query->orderBy('order');
    }

    public function menuPermission()
    {
        return $this->hasOne(new MenuPermission(),'menu_id');
    }
}