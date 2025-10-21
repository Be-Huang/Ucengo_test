<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\MemberService;

use Validator;
use Auth;
use DB;
use Log;
use Storage;

use App\Jobs\SendSms;
use App\Jobs\SendForgetPw;

class MemberController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public MemberService $memberService
    )
    {
        parent::__construct();
        $this->base_url = url('/');
        // $this->AuthData = Auth::guard('admin')->user();
        
    }
    
    public function getData(Request $request){
        
        $input = $request->all();
        
        $AuthData = Auth::guard('user')->user();
        
        // $AuthData['id'] = 1;
        
        $result = $this->memberService->getData($AuthData['id']);
        
        return response()->json($result);
    }
    
    // 停用
    public function getPhoneVerified(Request $request){
         
        $input = $request->all();
        
        $msg = [];
        
        $check_val = Validator::make( $input , [
            'phone'           => 'required|digits:10'
        ]);
        
        $error_pramas = [];
        
        //檢查手機是否為09開頭
        if(substr($input['phone'],0,2) != '09'){
            if(array_key_exists('phone', $error_pramas)){
                $error_pramas[] = "phone";
            }
        }
        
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
            return response()->json([ 'type' => "Vali-bad", 'core_msg' => $msg]);
        }
        
        $CheckData = $this->modPhoneCode->getDataByNow($input['phone']); 
        
        if($CheckData){
            return response()->json(['type'=> 'alive']);
        }
        
        $InfoData = $this->modMember->getDataByPhone($input['phone']);
        
        //已註冊電話號碼
        if($InfoData){
            return response()->json(['type'=> 'false']);
        }
        
        $_code_token = rand(100000,999999); 
        
        $Data = [];
        $Data['phone'] = $input['phone'];
        $Data['code'] = openssl_encrypt($_code_token, 'AES-128-ECB', 'flypay2023', 0);
        $Data['start_time'] = date('Y-m-d H:i:s');
        $Data['end_time'] = date('Y-m-d H:i:s',strtotime('+ 5 mins'));
            
        $_Data = $this->modPhoneCode->saveData($Data);
            
        if($_Data == 'ok'){
                
            $Info = [
                'phone' => $input['phone'],
                'code'  => $_code_token,
                'start_time' => $Data['start_time'],
                'end_time' => $Data['end_time'],
            ];
                
            // dispatch( (new SendPasswd($Info))->onQueue('SendPasswd') );
                
            dispatch( (new SendSms( $Info ))->onQueue('SendSms') )->delay(now()->addSeconds(2));
                    
            $secret = array( 'function' => 'getPhoneVerified', 'data' => $Data, 'code' => $_code_token, 'datetime' => date("Y-m-d H:i:s"));
            
            $filename = "Logs/User/PhoneCode/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
                
            return response()->json(['type'=> 'success', 'member_id'=> $Data]);
            
        }else{
            return response()->json(['type'=> 'fail']);
        }
        
    }
    
    // 停用
    public function checkPhoneVerified(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        
        $check_val = Validator::make( $input , [
            'phone'             => 'required|digits:10',
            'code'              => 'required|digits:6'
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        //檢查手機是否為09開頭
        if(substr($input['phone'],0,2) != '09'){
            $error_pramas[] = "phone";
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json([ 'type' => "Vali-bad", 'core_msg' => $msg]);
        }
        
        $CheckData = $this->modPhoneCode->getDataByNow($input['phone']); 
        
        if($CheckData){
            
            if($input['code'] == openssl_decrypt($CheckData['code'], 'AES-128-ECB', 'flypay2023', 0)){
                    
                $secret = array( 'function' => 'checkPhoneVerified', 'data' => $input, 'datetime' => date("Y-m-d H:i:s"));
        
                $filename = "Logs/User/Member/Log_".date("Y-m-d");
                cxcore_logs(public_path($filename), print_r( $secret, 1 ));
                
                return response()->json(['type'=> 'success']);
                
            }else{
                return response()->json(['type'=> 'fail']);
            }
            
        }else{
            return response()->json(['type'=> 'fail']);
        }
    }
    
    // 停用
    public function saveData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        
        $check_val = Validator::make( $input['info'] , [
            'phone'             => 'required|digits:10',
            'name'              => 'required|max:20',
            'TWID'              => 'required|min:6|max:12|alpha_num',
            'birth'             => 'required|date',
            'account'           => 'required|min:6|max:20|alpha_num',
            'password'          => 'required|min:8|max:16|alpha_num',
            'password_again'    => 'required|min:8|max:16|alpha_num',
            'type'              => 'required|min:1',
            'phone_verified'    => 'required|min:1'
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        //檢查身分證開頭是否為英文
        if (!ctype_alpha(substr($input['info']['TWID'],0,1)) && $input['info']['TWID'] != '') { 
            if (!in_array("TWID", $error_pramas)) {
                $error_pramas[] = "TWID";
            }
        }
        
        //檢查身分證第二碼是否有誤
        if ((substr($input['info']['TWID'],1,1) < 1 || substr($input['info']['TWID'],1,1) > 2) && $input['info']['TWID'] != '') { 
            if (!in_array("TWID", $error_pramas)) {
                $error_pramas[] = "TWID";
            }
        }
        
        //檢查手機是否為09開頭
        if(substr($input['info']['phone'],0,2) != '09' && $input['info']['phone'] != ''){
            if (!in_array("phone", $error_pramas)) {
                $error_pramas[] = "phone";
            }
        }
        
        if($input['info']['type'] < 0){
            if (!in_array("type", $error_pramas)) {
                $error_pramas[] = "type";
            }
        }
        
        //檢查密碼是否輸入一致
        if($input['info']['password'] != $input['info']['password_again'] && $input['info']['password_again'] != ''){
            if (!in_array("password_again", $error_pramas)) {
                $error_pramas[] = "password_again";
            }
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json([ 'type' => "Vali-bad", 'core_msg' => $msg]);
        }
        
        //檢查是否已經有註冊
        $InfoData = $this->modMember->checkDataByRegister($input['info']);
        
        if($InfoData){
            return response()->json(['type'=> 'false']);
        }
        
        $Strings='0123456789ABCDEFGHJKMNPQRSTUVWXYZ';
        $alphabet = 'ABCDEFGHJKMNPQRSTUVWXYZ';
        
        $member_no =  substr(str_shuffle($alphabet), 0, 3).date('ymd').substr(str_shuffle($Strings), 0, 3);
        
        $Data = [];
        $Data['member_no'] = $member_no;
        $Data['name'] = $input['info']['name'];
        $Data['birth'] = $input['info']['birth'];
        $Data['TWID'] = $input['info']['TWID'];
        $Data['phone'] = $input['info']['phone'];
        $Data['phone_verified'] = $input['info']['phone_verified'];
        $Data['type'] = $input['info']['type'];
        $Data['account'] = $input['info']['account'];
        $Data['password'] = $input['info']['password'];
        $Data['passwd_hash'] = password_hash($input['info']['password'], PASSWORD_DEFAULT);
        
        $_Data = $this->modMember->saveData($Data);
        
        if($_Data == 'ok'){
            
            $secret = array( 'function' => 'saveData', 'data' => $Data, 'datetime' => date("Y-m-d H:i:s"));
            
            $filename = "Logs/User/Member/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
                
            return response()->json(['type'=> 'success', 'member_id'=> $Data]);
            
        }else{
            return response()->json(['type'=> 'fail']);
        }
    }
    
    public function updateData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        
        $check_val = Validator::make( $input['info'] , [
            'birth'                     => 'required|date',
            'addr'                      => 'required|regex:/^[\p{L}0-9\s.]+$/u',
            'current_county'            => 'required|regex:/^[\p{L}0-9\s.]+$/u',
            'current_district'          => 'required|regex:/^[\p{L}0-9\s.]+$/u',
            'current_addr'              => 'required|regex:/^[\p{L}0-9\s.]+$/u'
        ]);
        
        $error_pramas = [];
        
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
        
        $result = $this->memberService->updateData($input['info']);
        
        return response()->json($result);
    }
    
    // 停用
    public function changePw(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        
        $check_val = Validator::make( $input , [
            'password_old'      => 'required|min:8|max:16|alpha_num',
            'password'          => 'required|min:8|max:16|alpha_num',
            'password_again'    => 'required|min:8|max:16|alpha_num',
        ]);
        
        $error_pramas = [];
        
        $Info = $this->modMember->getDataByID($input['id']);
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        if($Info['password'] != $input['password_old']){
            if (!in_array("password_old", $error_pramas)) {
                $error_pramas[] = "password_old";
            }
        }
        
        //檢查密碼是否輸入一致
        if($input['password'] != $input['password_again'] && $input['password_again'] != ''){
            if (!in_array("password_again", $error_pramas)) {
                $error_pramas[] = "password_again";
            }
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json([ 'type' => "Vali-bad", 'core_msg' => $msg]);
        }
        
        $_Data = [];
        $_Data['id'] = $input['id'];
        $_Data['info']['password'] = $input['password'];
        $_Data['info']['passwd_hash'] = password_hash($input['password'], PASSWORD_DEFAULT);
        
        $Data = $this->modMember->updateData($_Data); 
        
        if($Data == 'ok'){
            
            $secret = array( 'function' => 'changePw', 'data' => $_Data, 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/User/Member/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
            
            return response()->json(['type'=> 'success']);
        }else{
            return response()->json(['type'=> 'fail']);
        }
    }
    
    // 停用
    public function setForget(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        
        $check_val = Validator::make( $input['info'] , [
            'phone'             => 'required|digits:10',
            'TWID'              => 'required|min:6|max:12|alpha_num',
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        //檢查身分證開頭是否為英文
        if (!ctype_alpha(substr($input['info']['TWID'],0,1)) && $input['info']['TWID'] != '') { 
            if (!in_array("TWID", $error_pramas)) {
                $error_pramas[] = "TWID";
            }
        }
        
        //檢查身分證第二碼是否有誤
        if ((substr($input['info']['TWID'],1,1) < 1 || substr($input['info']['TWID'],1,1) > 2) && $input['info']['TWID'] != '') { 
            if (!in_array("TWID", $error_pramas)) {
                $error_pramas[] = "TWID";
            }
        }
        
        //檢查手機是否為09開頭
        if(substr($input['info']['phone'],0,2) != '09' && $input['info']['phone'] != ''){
            if (!in_array("phone", $error_pramas)) {
                $error_pramas[] = "phone";
            }
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json([ 'type' => "Vali-bad", 'core_msg' => $msg]);
        }
        
        $Info = $this->modMember->getDataByAccountForget($input['info']['phone'],$input['info']['TWID']);
        
        if(!$Info){
            return response()->json([ 'type' => "false"]);
        }
        
        $Strings ='0123456789ABCDEFGHJKMNPQRSTUVWXYZ';
        $alphabet = 'ABCDEFGHJKMNPQRSTUVWXYZ';
        
        $new_pw =  substr(str_shuffle($alphabet), 0, 3).substr(str_shuffle($Strings), 0, 5);
        
        $_Data = [];
        $_Data['id'] = $Info['id'];
        $_Data['info']['password'] = $new_pw;
        $_Data['info']['passwd_hash'] = password_hash($new_pw, PASSWORD_DEFAULT);
        
        $Data = $this->modMember->updateData($_Data); 
        
        if($Data == 'ok'){
            
            $Info = [
                'phone'         => $input['info']['phone'],
                'passwd'        => $new_pw,
            ];
                
            dispatch( (new SendForgetPw( $Info ))->onQueue('SendForgetPw') )->delay(now()->addSeconds(2));
            
            $secret = array( 'function' => 'setForget', 'data' => $_Data, 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/User/Member/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
            
            return response()->json(['type'=> 'success']);
        }else{
            return response()->json(['type'=> 'fail']);
        }
    }
}