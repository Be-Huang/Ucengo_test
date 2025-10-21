<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\{DiscountService,LanguagesService};

use Validator;
use Auth;
use DB;
use Log;
use Storage;

class DiscountController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public DiscountService $discountService,
        public LanguagesService $languagesService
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
            'type'          => 'numeric',
            'category_id'   => 'numeric',
            'is_life'       => 'numeric',
            'expired'       => 'numeric',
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
        
        $result = $this->discountService->getDataByPaginate($search);
        
        return response()->json($result);
    }
    
    public function _getData(Request $request){
        
        $input = $request->all();
        
        $result = $this->discountService->_getData();
        
        return response()->json($result);
    }
    
    public function getInfo(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input , [
            'id'            => 'required|regex:/^[\p{L}0-9\s]+$/u|max:20',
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
        
        $result = $this->discountService->getInfo($input['id']);
        
        return response()->json($result);
    }
    
    public function saveData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input['info'] , [
            'type'              =>'required|numeric|min:0',
            'category_id'       =>'required|numeric|min:0',
            'minimum_purchase'  =>'required|numeric|min:0|not_in:0',
            'discount'          =>'required|numeric|min:0|not_in:0',
            'symbol'            =>'required|regex:/^[\p{L}0-9\s]+$/u|max:20',
            'date_start'        =>'required|date',
            'date_end'          =>'required|date'
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        if(!in_array('date_start',$error_pramas) && !in_array('date_end',$error_pramas))
        {
            $DiscountData = $this->discountService->getInfoByType($input['info']['type'],$input['info']['date_start'],$input['info']['date_end']);
            
            if($DiscountData['status'] && $input['info']['type'] == 1){
                $error_pramas[] = 'type_repeat';
            }
        }
        
        if(($input['info']['minimum_purchase'] <= $input['info']['discount']) && $input['info']['minimum_purchase'] > 0){
            $error_pramas[] = 'minimum_purchase_format';
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $result = $this->discountService->saveData($input['info']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'saveData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Discount/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
        
    }
    
    public function updateData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input['info'] , [
            'id'                =>'required|numeric|min:1',
            'type'              =>'required|numeric|min:0',
            'category_id'       =>'required|numeric|min:0',
            'minimum_purchase'  =>'required|numeric|min:0|not_in:0',
            'discount'          =>'required|numeric|min:0|not_in:0',
            'symbol'            =>'required|regex:/^[\p{L}0-9\s]+$/u|max:20',
            'date_start'        =>'required|date',
            'date_end'          =>'required|date'
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        if(!in_array('date_start',$error_pramas) && !in_array('date_end',$error_pramas))
        {
            $DiscountData = $this->discountService->getInfoByType($input['info']['type'],$input['info']['date_start'],$input['info']['date_end']);
            
            if($DiscountData['status'] && $input['info']['type'] == 1){
                // <!--Log::info(print_r($DiscountData['Info'],1));-->
                
                foreach ($DiscountData['Info'] as $value) 
                {
                    if($value['id'] != $input['info']['id'])
                    {
                        $error_pramas[] = 'type_repeat';
                        break;
                    }
                }
                
            }
        }
        
        if(($input['info']['minimum_purchase'] <= $input['info']['discount']) && $input['info']['minimum_purchase'] > 0){
            $error_pramas[] = 'minimum_purchase_format';
        }
        
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $result = $this->discountService->updateData($input['info']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'updateData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Discount/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function changeLife(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input , [
            'id'            => 'required',
            'type'          => 'required|numeric',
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
        
        $result = $this->discountService->changeLife($input['id'],$input['type']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'changeLife', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Discount/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function deleteData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input , [
            'id'            => 'required',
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
        
        $result = $this->discountService->deleteData($input['id']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'deleteData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Discount/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
        
    }
    
}