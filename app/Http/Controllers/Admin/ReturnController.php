<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\{LanguagesService,ReturnService};

use Validator;
use Auth;
use DB;
use Log;
use Storage;

class ReturnController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public LanguagesService $languagesService,
        public ReturnService $returnService
    )
    {
        parent::__construct();
        $this->base_url = url('/');
        $this->AuthData = Auth::guard('admin')->user();
        
       
    }
    
    public function getData(Request $request){
        
        $input = $request->all();
        
        $search = $input['search'];
        
        $msg = [];
        $check_val = Validator::make( $search , [
            'date_start'    => 'nullable|date',
            'date_end'      => 'nullable|date',
            'status'        => 'numeric',
            'return_type'   => 'numeric',
            'no'            => 'nullable|regex:/^[\p{L}0-9\s]+$/u',
            'order_no'      => 'nullable|regex:/^[\p{L}0-9\s]+$/u',
            'shipping_no'   => 'nullable|regex:/^[\p{L}0-9\s]+$/u',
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
        
        $ary_lang = $this->languagesService->getDataByMain();
        
        if(!$ary_lang['status']){
            return response()->json($ary_lang);
        }
        
        $search['lang_id'] = $ary_lang['data']['id'];
        
        $result = $this->returnService->getDataByPaginate($search);
        
        return response()->json($result);
    }
    
    public function _getData(Request $request){
        
        $input = $request->all();
        
        $result = $this->returnService->_getData();
        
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
        
        $ary_lang = $this->languagesService->getDataByMain();
        
        if(!$ary_lang['status']){
            return response()->json($ary_lang);
        }
        
        $lang_id = $ary_lang['data']['id'];
        
        $result = $this->returnService->getInfo($input['id'],$lang_id);
        
        return response()->json($result);
    }
    
    public function updateData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input['info'] , [
            'id'                =>'required|numeric|min:1',
            'reply'             =>'nullable|regex:/^[\p{L}0-9\s]+$/u|max:50',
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
        
        $this->AuthData = Auth::guard('admin')->user();
        
        $input['info']['reply_user'] = $this->AuthData['id'];
        $input['info']['status'] = $input['status'];
        
        $result = $this->returnService->updateReturnData($input['info']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'updateData', 'data' => $input['info'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Return/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
}