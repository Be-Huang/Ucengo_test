<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\{LanguagesService,OrderService};

use Validator;
use Auth;
use DB;
use Log;
use Storage;

class OrderController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public OrderService $orderService,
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
            'order_no'              => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:100',
            'payment_status'        => 'numeric',
            'payment_type'          => 'numeric',
            'delivery'              => 'numeric',
            'status'                => 'numeric',
            'name'                  => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:100',
            'TWID'                  => 'nullable|regex:/^[A-Z][0-9]+$/u|max:10',
            'phone'                 => 'nullable|regex:/^[0-9]+$/|max:10',
            'email'                 => 'nullable|email',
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
        
        $result = $this->orderService->getDataByPaginate($search);
        
        return response()->json($result);
    }
    
    public function getInfo(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input , [
            'id'            => 'required|regex:/^[\p{L}0-9\s]+$/u|max:100',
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
        
        $result = $this->orderService->getInfo($input['id'],$lang_id);
        
        return response()->json($result);
    }
    
    public function updateData(Request $request){
        
        $input = $request->all(); 
        
        $msg = [];
        
        // 1:分期 2:直購
        if($input['info']['payment_type'] == 1){
            
            $check_val = Validator::make( $input['info'] , [
                'id'                    => 'required|numeric',
                'reply'                 => 'nullable|max:50',
                'status'                => 'required',
                'price_review'          => 'required|numeric',
                'period_review'         => 'required|numeric|min:0|between:0,9999999',
                'interest_review'       => 'required|numeric|min:0|between:0,9999999',
                'interest_type_review'  => 'required',
            ]);
        }else{
            
            $check_val = Validator::make( $input['info'] , [
                'id'                    => 'required|numeric',
                'reply'                 => 'nullable|max:50',
                'status'                => 'required',
                'price_review'          => 'required|numeric'
            ]);
        }
        
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                if($k == 'image' && $input['info']['image_change'] == 0){
                    continue;
                }
                $error_pramas[] = $k;
            }
            
        }
        
        //備貨中轉出貨中，檢查有無填寫貨運商跟出貨單號
        if($input['info']['status'] == 3)
        {
            $check_val = Validator::make( $input['info'] , [
                'delivery_freight'      => 'required|numeric|min:0',
                'freight_no'            => 'required|max:50',
            ]);
            
            if ( $check_val->fails() )
            {
                $errors = $check_val->errors()->toArray();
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
        
        $result = $this->orderService->updateData($input['info']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'updateData', 'data' => $result['data'], 'Detaildata' => $result['Detaildata'], 'OrderInsdata' => $result['OrderInsdata'],'installment' => $result['installment'], 'installment_detail' => $result['installment_detail'],'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Order/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
}