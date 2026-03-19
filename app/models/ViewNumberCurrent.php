<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;
class ViewNumberCurrent extends Eloquent{
    protected $table = 'waview_namber_data_current';
    protected $guarded = [];
    public $timestamps = false;

    function lottoType(){
        return $this->belongsTo(new LottoType(), 'lotto_type');
    }

    function user(){
        return $this->belongsTo(new Users(), 'user_key');
    }

   
}