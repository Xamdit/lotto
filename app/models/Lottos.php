<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;

class Lottos extends Eloquent{
    protected $table = 'tb_lotto_type';
    protected $guarded = [];
    protected $dates = [
        'created_at',
        'updated_at',
        'refer_fried_date'
    ];
   

    // public function roleUser()
    // {
    //     return $this->hasone(new RoleUser(),'user_id');
    // }

    // public function userRemember()
    // {
    //     return $this->hasone(new UsersRememberMe(),'user_id');
    // }

    // public function scopeActive($query){
    //     return $query->where('sts', '=', 1);
    // }
}