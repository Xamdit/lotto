<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;
class LottoDeprive extends Eloquent{
    protected $table = 'tb_lotto_deprive';
    protected $guarded = [];
    public $timestamps = false;

    function lottoDate(){
        return $this->belongsTo(new LottoDate(), 'lotto_date');
    }
}