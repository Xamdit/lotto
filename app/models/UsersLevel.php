<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;
class UsersLevel extends Eloquent{
    protected $table = 'tb_users_level';
    protected $guarded = [];

    public function UserId()
    {
        return $this->belongsTo(new Users(),'user_id');
    }

    public function UserIdParent()
    {
        return $this->belongsTo(new Users(),'user_id_parent');
    }

    public function userIdMaster()
    {
        return $this->belongsTo(new Users(),'user_id_master');
    }
}