<?php

namespace App\Providers;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Hashing\Hasher;
use Illuminate\Support\Str;

use Log;

class FCoreEloquentUserProvider extends EloquentUserProvider
{
    
    public function __construct(Hasher $hasher, $model)
    {
        // 调用父类构造函数
        parent::__construct($hasher, $model);
    }
    
    public function retrieveByCredentials(array $credentials)
    {
        // dd( $this->model );
        if (empty($credentials)) {
            return;
        }
        // First we will add each credential element to the query as a where clause.
        // Then we can execute the query and, if we found a user, return it in a
        // Eloquent User "model" that will be utilized by the Guard instances.
        $query = $this->createModel()->newQuery();
        
        
        // foreach ($credentials as $key => $value) {
        //     if (! Str::contains($key, 'passwd_hash')) {
        //         $query->where($key, $value);
        //     }
        // }
        // Log::info(print_r( $query->first(),1));
        // print_cx( $query->first() );exit();
        
        
        foreach ($credentials as $key => $value) {
            if (! Str::contains($key, 'password')) {
                $query->where($key, $value);
            }
        }
        
        return $query->first();
    }
    

    /**
     * Validate a user against the given credentials.
     *
     * @param  \Illuminate\Contracts\Auth\Authenticatable $user
     * @param  array $credentials
     * @return bool
     */
    public function validateCredentials(Authenticatable $user, array $credentials)
    {
        
        $plain = $credentials['password'];
        
        $authPassword = $user->getAuthPassword();
        
        return $this->hasher->check($plain, $user->getAuthPassword() );
        
    }
}
