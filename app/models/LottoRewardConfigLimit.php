<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;
class LottoRewardConfigLimit extends Eloquent{
    protected $table = 'tb_lotto_reward_config_limit';
    protected $guarded = [];
    public $timestamps = false;

    function lottoType(){
        return $this->belongsTo(new LottoType(), 'lotto_type');
    }

    function lottoRewardType(){
        return $this->belongsTo(new LottoRewardType(), 'lotto_reward_type');
    }

    

}