<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;
class LottoNumber extends Eloquent{
    protected $table = 'tb_lotto_number_data';
    protected $guarded = [];
    public $timestamps = false;

    function lottoType(){
        return $this->belongsTo(new LottoType(), 'lotto_type');
    }

    function userLevel(){
        return $this->belongsTo(new UsersLevel, 'user_id');
    }

    function user(){
        return $this->belongsTo(new Users(), 'user_id');
    }

    

}