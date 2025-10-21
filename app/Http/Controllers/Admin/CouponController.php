<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\{CouponService,LanguagesService};

use Validator;
use Auth;
use DB;
use Log;
use Storage;

class CouponController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public CouponService $couponService,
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
        
        $result = $this->couponService->getDataByPaginate($search);
        
        return response()->json($result);
    }
    
    public function _getData(Request $request){
        
        $input = $request->all();
        
        $result = $this->couponService->_getData();
        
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
        
        $result = $this->couponService->getInfo($input['id']);
        
        return response()->json($result);
    }
    
    public function saveData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input['info'] , [
            'code'              =>'required|regex:/^[\p{L}0-9\s]+$/u|max:20',
            'type'              =>'required|numeric|min:0',
            'category_id'       =>'required|numeric|min:0',
            'product_id'        =>'required|numeric|min:0',
            'redeemable_times'  =>'required|numeric|min:0|not_in:0',
            'redeemed_times'    =>'required|numeric|min:0',
            'amount'            => 'required|numeric|min:0|not_in:0',
            'symbol'            => 'required|regex:/^[\p{L}0-9\s]+$/u|alpha_num|max:20',
            'date_start'        =>'required|date',
            'date_end'          =>'required|date'
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                //全站＆商城不需設定商品
                if($k == 'product_id' && $input['info']['type'] > 0 && $input['info']['type'] < 3)
                {
                    continue;
                }
                $error_pramas[] = $k;
            }
            
        }
        
        // if(!in_array('date_start',$error_pramas) && !in_array('date_end',$error_pramas))
        // {
        //     $DiscountData = $this->couponService->getInfoByType($input['info']['type'],$input['info']['date_start'],$input['info']['date_end']);
            
        //     if($DiscountData['status'] && $input['info']['type'] == 1){
        //         $error_pramas[] = 'type_repeat';
        //     }
        // }
        
        if(($input['info']['redeemable_times'] < $input['info']['redeemed_times']) && $input['info']['redeemable_times'] > 0  && $input['info']['redeemed_times'] > 0){
            $error_pramas[] = 'redeemable_times_format';
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $input['info']['exception'] = json_encode($input['info']['ary_exception'],JSON_UNESCAPED_UNICODE);
        $result = $this->couponService->saveData($input['info']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'saveData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Coupon/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
        
    }
    
    public function updateData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $error_pramas = [];
        
        $check_val = Validator::make( $input['info'] , [
            'id'                =>'required|numeric',
            'code'              =>'required|regex:/^[\p{L}0-9\s]+$/u|max:20',
            'type'              =>'required|numeric|min:0',
            'category_id'       =>'required|numeric|min:0',
            'product_id'        =>'required|numeric|min:0',
            'redeemable_times'  =>'required|numeric|min:0|not_in:0',
            'redeemed_times'    =>'required|numeric|min:0',
            'amount'            => 'required|numeric|min:0|not_in:0',
            'symbol'            => 'required|regex:/^[\p{L}0-9\s]+$/u|alpha_num|max:20',
            'date_start'        =>'required|date',
            'date_end'          =>'required|date'
        ]);
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                //全站＆商城不需設定商品
                if($k == 'product_id' && $input['info']['type'] > 0 && $input['info']['type'] < 3)
                {
                    continue;
                }
                $error_pramas[] = $k;
            }
        }
        
        // if(!in_array('date_start',$error_pramas) && !in_array('date_end',$error_pramas))
        // {
        //     $DiscountData = $this->couponService->getInfoByType($input['info']['type'],$input['info']['date_start'],$input['info']['date_end']);
            
        //     if($DiscountData['status'] && $input['info']['type'] == 1){
                
        //         foreach ($DiscountData['Info'] as $value) 
        //         {
        //             if($value['id'] != $input['info']['id'])
        //             {
        //                 $error_pramas[] = 'type_repeat';
        //                 break;
        //             }
        //         }
                
        //     }
        // }
        
        if(($input['info']['redeemable_times'] < $input['info']['redeemed_times']) && $input['info']['redeemable_times'] > 0  && $input['info']['redeemed_times'] > 0){
            $error_pramas[] = 'redeemable_times_format';
        }
        
        if($input['info']['type'] == 2){
            
            $check_exception = Validator::make( $input['info']['ary_exception'] , [
                'id'                =>'nullable|numeric',
            ]);
            
            if ( $check_exception->fails() )
            {
                $errors = $check_exception->errors()->toArray();
                foreach($errors as $k => $error){
                    $error_pramas[] = $k;
                }
            }
            
            $check_exception_info = Validator::make( $input['info']['ary_exception_info'] , [
                'id'                =>'nullable|numeric',
            ]);
            
            if ( $check_exception_info->fails() )
            {
                $errors = $check_exception_info->errors()->toArray();
                foreach($errors as $k => $error){
                    $error_pramas[] = $k;
                }
            }
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $exception = array_merge($input['info']['ary_exception'], $input['info']['ary_exception_info']);
        $input['info']['exception'] = json_encode($exception,JSON_UNESCAPED_UNICODE);
        
        $result = $this->couponService->updateData($input['info']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'updateData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Coupon/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function removeData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $error_pramas = [];
        
        if($input['info']['type'] == 2){
            
            $check_exception = Validator::make( $input['info']['ary_exception'] , [
                'id'                =>'nullable|numeric',
            ]);
            
            if ( $check_exception->fails() )
            {
                $errors = $check_exception->errors()->toArray();
                foreach($errors as $k => $error){
                    $error_pramas[] = $k;
                }
            }
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $exception = array_merge($input['info']['ary_exception']);
        $input['info']['exception'] = json_encode($exception,JSON_UNESCAPED_UNICODE);
        
        $result = $this->couponService->updateData($input['info']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'removeData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Coupon/Log_".date("Y-m-d");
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
        
        $result = $this->couponService->changeLife($input['id'],$input['type']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'changeLife', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Coupon/Log_".date("Y-m-d");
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
        
        $result = $this->couponService->deleteData($input['id']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'deleteData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Coupon/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
        
    }
    
}