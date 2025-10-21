<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CheckUserLevel
{
    
    function __construct(){

    }
    
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next,$role = "-1")
    {
        // dd($role);
        if( $role == "userAdmin" ){
            return $this->checkUserAdmin($request , $next , $role );
        }
        
        if( $role == "user" ){
            return $this->checkUser($request , $next , $role );
        }
        
        
        return $next($request);
    }
    
    
    private function checkUserAdmin($request, Closure $next ,$role = "-1"){
        
        
        // 1. 檢查用戶資訊 原本 為 admin -> AdminShop
        if (!(Auth::guard('admin')->check())  ) { 
            // echo "check bad (h)";exit();
          return redirect()->route("Admin.auth.logout");
        }
        
        $AuthData = Auth::guard('admin')->user() ;
        // print_cx( $AuthData );exit();
        
        //是否啟用 檢查
        if( $AuthData->is_life == '0' ){
          return redirect()->route("Admin.auth.logout");
        }

        // 2. 檢查用戶等級
        //檢查等級   1 一般用戶(user) , 1 : xxx , 99: root
        if( !is_numeric( $AuthData->lv_id ) ){
            // echo "num bad";exit();
            return redirect()->route("Admin.auth.logout");
        }
        
        
        // if( (int)$AuthData->lv_id != 1  ){
        //     return redirect()->route("Admin.auth.logout");
        // }
        
        return $next($request);
    }
    
    
    private function checkUser($request, Closure $next ,$role = "-1"){
        
        
        // 1. 檢查用戶資訊 原本 為 admin -> AdminShop
        if (!(Auth::guard('user')->check())  ) { 
            // echo "check bad (h)";exit();
          return redirect()->route("User.auth.logout");
        }
        
        $AuthData = Auth::guard('user')->user() ;
        
        // print_cx( $AuthData );exit();
        
        //是否啟用 檢查
        // if( $AuthData->phone_verified == '0' ){
        //   return redirect()->route("User.auth.logout");
        // }

        // 2. 檢查用戶等級
        //檢查等級   1 一般用戶(user) , 1 : xxx , 99: root
        // if( !is_numeric( $AuthData->lv_id ) ){
        //     // echo "num bad";exit();
        //     return redirect()->route("User.auth.logout");
        // }
        
        
        // if( (int)$AuthData->lv_id != 99  ){
        //     return redirect()->route("User.auth.logout");
        // }
        
        return $next($request);
    }
    
}
