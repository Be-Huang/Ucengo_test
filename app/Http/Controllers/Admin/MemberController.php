<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\{MemberService,LanguagesService};

use Validator;
use Auth;
use DB;
use Log;
use Storage;

class MemberController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public MemberService $memberService,
        public LanguagesService $languagesService
    )
    {
        parent::__construct();
        $this->AuthData = Auth::guard('admin')->user();
        
    }
    
    public function getData(Request $request){
        
        $input = $request->all();
        
        $search = $input['search'];
        
        $msg = [];
        $check_val = Validator::make( $search , [
            'name'          => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:20',
            'phone'         => 'nullable|digits:10',
            'email'         => 'nullable|numeric|email'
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
        if(substr($search['phone'],0,2) != '09'){
            if(array_key_exists('phone', $error_pramas)){
                $error_pramas[] = "phone_format";
            }
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $ary_lang = $this->languagesService->getDataByMain();
        
        if(!$ary_lang['status']){
            return response()->json($ary_lang);
        }
        
        $search['lang_id'] = $ary_lang['data']['id'];
        
        $result = $this->memberService->getDataByPaginate($search);
        
        return response()->json($result);
    }
    
    public function getInfo(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input , [
            'id'            => 'required|numeric|min:0|not_in:0',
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
        
        $result = $this->memberService->getInfo($input['id']);
        
        return response()->json($result);
    }
    
    public function updateData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input['info'] , [
            'id'                =>'required|numeric|min:1',
            'remark'            =>'nullable|regex:/^[\p{L}0-9\s]+$/u|max:50',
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
        
        if($result['status']){
            
            $secret = array( 'function' => 'updateData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Member/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
}