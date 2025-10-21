<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\View;

use Validator;
use DB;

use Auth;
use Illuminate\Support\Facades\Cookie;

use Log;
use Session;

class AuthController extends Controller
{
    public function index(Request $request){
        $TPL = array();
        
        $AuthData = Auth::guard('admin')->user();
        
        // if($AuthData){
        //     $remember_cookie_key = Auth::guard('admin')->getRecallerName();
        //     $remember_cookie = Cookie::get($remember_cookie_key);
        //     $remember_cookie_array =  explode("|",$remember_cookie);
        //     $remember_token = $remember_cookie_array[1];
            
        //     if($AuthData['remember_token'] == $remember_token){
        //         return redirect()->route("admin.index");
        //     }
        // }
        
        return View::make('admin.login' , [ 'TPL' => $TPL] );
    }
    
    public function checkLogin(Request $request){
        $input = $request->all();
        
        // 資料檢查
        $check_val = Validator::make( $input , [
            'account'   => 'required|alpha_dash|max:64',
            'password'  => 'required|max:64'
        ]);
        
        
        if( $check_val->fails() ){
            // The given data did not pass validation
            $messages = $check_val->messages();
            
            return redirect()->back()->withErrors( $check_val->errors() );
        }
        
        
        $rememberme = false;
        if(array_key_exists('rememberme', $input)){
            $rememberme = true;
        }
        
        if (Auth::guard('admin')->attempt( [ 
                                'account' => $input['account'] , 
                                'password' => $input['password'],
                                'is_life' => 1,
                            ], $rememberme ) ) {
            // dd( $input );
            
            return redirect()->route("Admin.view.dashboard");
            Auth::guard('admin')->check();
            
        }else{
            // dd( $input );
            return redirect()->back()->withErrors( '帳號或密碼有誤!' );
        }
    }
    
    // public function checkLogin(Request $request)
    // {
    //     // 验证请求数据
    //     $request->validate([
    //         'account' => 'required|string',
    //         'password' => 'required|string',
    //     ]);

    //     $credentials = $request->only('account', 'password');
    //     $rememberme = $request->has('rememberme') ? true : false;

    //     // 添加额外的认证条件
    //     $credentials['is_life'] = 1;

    //     // 调试日志（可选）
    //     \Log::info('Admin Login Credentials:', $credentials);

    //     // 尝试认证
    //     if (Auth::guard('admin')->attempt($credentials, $rememberme)) {
    //         // 认证成功，检查是否需要重新哈希密码
    //         $this->rehashPasswordIfRequired(Auth::guard('admin')->user(), $credentials);

    //         // 重定向到管理员首页
    //         return redirect()->intended('admin/index');
    //     } else {
    //         // 认证失败
    //         return back()->withErrors([
    //             'account' => '提供的凭据与我们的记录不匹配。',
    //         ]);
    //     }
    // }
    
    public function logout(){
        
        if(Session::has('lang')){
            Session::forget('lang');
        }
        
        Auth::guard('admin')->logout();
        return redirect()->route("Admin.auth.index");
        
    }
    
    protected function rehashPasswordIfRequired(AdminUser $user, array $credentials, bool $force = false)
    {
        if (! $this->hasher->needsRehash($user->getAuthPassword()) && ! $force) {
            return;
        }

        $user->forceFill([
            'passwd_hash' => $this->hasher->make($credentials['password']),
        ])->save();
    }
}
   