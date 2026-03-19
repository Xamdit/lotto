<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;
class LottoListSet extends Eloquent{
    protected $table = 'tb_lotto_rate_set';
    protected $guarded = [];
    public $timestamps = false;

    public function scopeActive($query){
        return $query->where('sts', '=', 1);
    }

}