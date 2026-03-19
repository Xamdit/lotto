<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;
class LottoType extends Eloquent{
    protected $table = 'tb_lotto_type';
    protected $guarded = [];
    public $timestamps = false;
    
    public function type()
    {
        return $this->belongsTo(new LottoType(),'id');
    }

    public function scopeActive($query){
        return $query->where('sts', '=', 1);
    }

    public function lottoGroup()
    {
        return $this->belongsTo(new LottoGroup(),'lotto_group_id');
    }

}