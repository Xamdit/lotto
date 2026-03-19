<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;
class LottoRewardConfig extends Eloquent{
    protected $table = 'tb_lotto_reward_config';
    protected $guarded = [];
    public $timestamps = false;

    function lottoType(){
        return $this->belongsTo(new LottoType(), 'lotto_type');
    }

    function user(){
        return $this->belongsTo(new Users(), 'user_id');
    }

    function lottoRewardType(){
        return $this->belongsTo(new LottoRewardType(), 'lotto_reward_type');
    }

    

}