<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Route;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Validator;
use DB;

use Auth;

use App\Services\{MemberService};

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
   