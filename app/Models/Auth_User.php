<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

use Illuminate\Database\Eloquent\Builder;

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

class Auth_User extends Authenticatable
{
    protected $table='member';
    // 默認id Join
    // protected $primaryKey = 'userBase.id';
    
    use Notifiable;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'account', 'passwd_hash', 'phone_verified'
    ];
        
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'passwd_hash', 'remember_token',
    ];
    
    public function getAuthPassword()
    {
        return $this->passwd_hash;
    }
    
    public function getAuthLevelId()
    {
        return $this->lv_id;
    }

    public function getRememberTokenName()
    {
        return 'userBase.remember_token';
    }
}
