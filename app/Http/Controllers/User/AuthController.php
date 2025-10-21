<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Route;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Validator;
use DB;

use App\Services\{MemberService};

use Auth;
use Illuminate\Support\Facades\Cookie;

use Log;
use Session;

class AuthController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public MemberService $memberService
    )
    {
        parent::__construct();
        $this->base_url = url('/');
    }
    
    public function index(Request $request){
        $TPL = array();
        
        $AuthData = Auth::guard('user')->user();
        
        return View::make('user.index' , [ 'TPL' => $TPL] );
    }
    
    public function checkLogin(Request $request){
        $input = $request->all(); 
        
        // 資料檢查
        $check_val = Validator::make( $input , [
            'account'           => 'required|alpha_num|min:6|max:20',
            'password'          => 'required|alpha_num|min:8|max:16',
        ]);
        
        if( $check_val->fails() ){
            // The given data did not pass validation
            $messages = $check_val->messages();
            return response()->json([ 'core_type' => 'fail']);
            // return redirect()->back()->withErrors( $check_val->errors() );
        }
        // return $input;
        // Log::info(print_r($input,1));
        $rememberme = false;
        if(array_key_exists('rememberme', $input)){
            $rememberme = true;
        }
        
        if (Auth::guard('user')->attempt( [ 
                                'account' => $input['account'] , 
                                'passwd_hash' => $input['password'],
                                'phone_verified' => 1,
                            ], $rememberme ) ) {
            // dd( $input );
            // Log::info(print_r('OK',1));
            // Log::info(print_r(Auth::guard('user')->user(),1));
            // return redirect()->route("User.view.index");
            
            Auth::guard('user')->check();
            
            return response()->json([ 'core_type' => 'success']);
            
        }else{
            // dd( $input );
            Log::info(print_r('Error',1));
            return response()->json([ 'core_type' => 'error']);
        }
    }
    
    public function logout(){
        
        if(Session::has('lang')){
            Session::forget('lang');
        }
        
        Auth::guard('user')->logout();
        // return redirect()->route(Route::currentRouteName());
        // return 'success';
        
        $TPL = array();
        
        return redirect()->route("User.view.index");
    }
    
    public function kycLogin(Request $request){
        $input = $request->all(); 
        
        $msg = [];
        
        $error_pramas = [];
        // 資料檢查
        $check_val = Validator::make( $input , [
            'data'           => 'required',
            'chain'          => 'required',
            'addr'           => 'required',
        ]);
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
    
        $encryptedData = $input['data'];
        
        $file_path = storage_path('app/rsa4096/public.pem');  // 獲取完整路徑
        
        // 讀取公鑰
        $publicKey = file_get_contents($file_path);
        if (!$publicKey) {
            die("Failed to load public key.");
        }
        
        $publicKeyResource = openssl_pkey_get_public($publicKey);
        if (!$publicKeyResource) {
            die("Invalid public key.");
        }
        
        // Base64 解碼
        $encryptedData = base64_decode($encryptedData);
        
        // 解密
        $decrypted = '';
        if (!openssl_public_decrypt($encryptedData, $decrypted, $publicKeyResource)) {
            die("Decryption failed: " . openssl_error_string());
        }
        
        // 轉回 JSON
        $decryptedData = json_decode($decrypted, true);
        
        $msg = [];
        
        $error_pramas = [];
        
        // 資料檢查
        $check_val = Validator::make( $decryptedData , [
            'email'         => 'required|email',
            'name'          => 'required|regex:/^[\p{L}0-9\s]+$/u', 
            'mobile'        => 'required|regex:/^09\d{8}$/',
            'address'       => 'regex:/^[\p{L}0-9\s]+$/u',
            'birthday'      => 'date'
        ]);
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $decryptedData['chain'] = $input['chain'];
        $decryptedData['addr'] = $input['addr'];
        
        // 進入登入環節
        $result = $this->memberService->login($decryptedData);
        
        return response()->json($result);
    }
}