<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;
class LottoGroup extends Eloquent{
    protected $table = 'tb_lotto_group';
    protected $guarded = [];
    protected $primaryKey = 'lotto_group_id';
    public $timestamps = false;

}