<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

use Illuminate\Database\Eloquent\Builder;

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

class Auth_userBase extends Authenticatable
{
    protected $table='userBase';
    // 默認id Join
    // protected $primaryKey = 'userBase.id';
    
    use Notifiable;
    
    // public function userData()
    // {
    //     return $this->hasOne('App\Models\Mod_UserData', 'u_id', 'id');
    // }
    
    // protected static function boot()
    // {
    //     parent::boot();
        
    //     static::addGlobalScope('userBaseData', function(Builder $builder) {
    //         $builder->select( ['*'] );
            
    //     });
    // }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'account', 'password','passwd_hash','lv_id','is_life','enable_time','disable_time'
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
