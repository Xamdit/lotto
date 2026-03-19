<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;
class LottoFinanceHistory extends Eloquent{
    protected $table = 'tb_finance_history';
    protected $guarded = [];
    public $timestamps = false;

    function lottoType(){
        return $this->belongsTo(new LottoType(), 'lotto_type');
    }

    function user(){
        return $this->belongsTo(new Users(), 'user_id');
    }

}