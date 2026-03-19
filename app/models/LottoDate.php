<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;
class LottoDate extends Eloquent{
    protected $table = 'tb_lotto_date';
    protected $guarded = [];
    public $timestamps = false;

    public function scopeActive($query){
        return $query->where('status', '=', 1);
    }

    function lottoType(){
        return $this->belongsTo(new LottoType(), 'lotto_type');
    }

    

}