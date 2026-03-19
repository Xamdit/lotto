<?php
use \Illuminate\Database\Eloquent\Model as Eloquent;

class Users extends Eloquent{
    protected $table = 'tb_users';
    protected $guarded = [];
    protected $dates = [
        'created_at',
        'updated_at',
        'refer_fried_date'
    ];
    protected $hidden = ['password_digest','salt'];

    public function roleUser()
    {
        return $this->hasone(new RoleUser(),'user_id');
    }

    public function userRemember()
    {
        return $this->hasone(new UsersRememberMe(),'user_id');
    }

    public function typeUser()
    {
        return $this->belongsTo(new UsersType(),'type_user');
    }

    public function scopeActive($query){
        return $query->where('sts', '=', 1);
    }
}