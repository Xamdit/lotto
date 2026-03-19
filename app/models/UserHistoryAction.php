<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;

class UserHistoryAction extends Eloquent{
    protected $table = 'tb_users_history_actions';
    protected $guarded = [];

    public function scopeActive($query){
        return $query->where('sts', '=', 1);
    }

}