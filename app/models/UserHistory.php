<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;
class UserHistory extends Eloquent{
    protected $table = 'tb_users_history';
    protected $guarded = [];

    public function scopeActive($query){
        return $query->where('sts', '=', 1);
    }

    public function historyAction()
    {
        return $this->belongsTo(new UserHistoryAction(),'action_id');
    }

}