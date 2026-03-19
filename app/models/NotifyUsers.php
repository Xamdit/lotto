<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;
class NotifyUsers extends Eloquent{
    protected $table = 'tb_notify_users';
    protected $guarded = [];

    public function scopeActive($query){
        return $query->where('sts', '=', 1);
    }

    public function user()
    {
        return $this->belongsTo(new Users(),'user_id');
    }

    public function historyAction()
    {
        return $this->belongsTo(new UserHistoryAction(),'action_id');
    }

}