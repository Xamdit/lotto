<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;
class LottoGainLoseTemp extends Eloquent{
    protected $table = 'tb_lotto_gain_lose_temp';
    protected $guarded = [];
   
    public function Users()
    {
        return $this->belongsTo(new Users(),'user_id');
    }

    public function LottoType()
    {
        return $this->belongsTo(new LottoType(),'lotto_type');
    }
}