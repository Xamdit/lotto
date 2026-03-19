<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;
class LottoWinner extends Eloquent{
    protected $table = 'tb_lotto_winner';
    protected $guarded = [];
    public $timestamps = false;
}