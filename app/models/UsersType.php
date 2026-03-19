<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;
class UsersType extends Eloquent{
    protected $table = 'tb_users_type';
    protected $guarded = [];

    public function scopeActive($query){
        return $query->where('sts', '=', 1);
    }

    public function users()
    {
        return $this->hasone(new Users(),'type_user');
    }

   

}