<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;
class LottoResult extends Eloquent{
    protected $table = 'tb_lotto_result';
    protected $guarded = [];
    public $timestamps = false;

    function lottoType(){
        return $this->belongsTo(new LottoType(), 'lotto_type');
    }
}