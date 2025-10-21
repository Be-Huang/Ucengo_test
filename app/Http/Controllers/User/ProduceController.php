<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Redirect;

use App\Services\{ProduceService,ProductService};

use Validator;
use Auth;
use DB;
use Log;
use Storage;
use Session;

class ProduceController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public ProduceService $produceService,
        public ProductService $productService
    )
    {
        parent::__construct();
        $this->base_url = url('/');
        // $this->AuthData = Auth::guard('admin')->user();
        
    }
    
    public function getData(Request $request){
        
        $input = $request->all();
        
        $result = $this->produceService->getData($input);
        
        return response()->json($result);
    }
    
    public function getInfo(Request $request){
        
        $input = $request->all();
        
        $result = $this->produceService->getInfo($input);
        
        return response()->json($result);
    }
    
    public function checkCoupon(Request $request){
        
        $input = $request->all(); 
        
        $msg = [];
        
        $error_pramas = [];
        
        foreach ($input['info'] as $value) {
        
            $check_val = Validator::make( $value , [
                'p_id'            => 'required|numeric',
            ]);
            
            if ( $check_val->fails() )
            {
                $errors = $check_val->errors()->toArray();
                foreach($errors as $k => $error){
                    $error_pramas[] = $k;
                }
                
            }
        }
        
        $_check_val = Validator::make( $input , [
            'coupon'            => 'required|regex:/^[\p{L}0-9\s]+$/u|max:20',
        ]);
        
        if ( $_check_val->fails() )
        {
            $errors = $_check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        if($error_pramas){
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $result = $this->produceService->checkCoupon($input);
        
        if($result['status'])
        {
            $secret = array( 'function' => 'checkCoupon', 'data' => $input['info'], 'datetime' => date("Y-m-d H:i:s"));
                    
            $filename = "Logs/User/Order/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function checkProductStock(Request $request){
        
        $input = $request->all(); 
        
        $msg = [];
        
        $error_pramas = [];
        
        $check_val = Validator::make( $input['ary_product'] , [
            'p_id'              => 'required|numeric',
            'pc_id'             => 'required|numeric',
        ]);
            
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
        }
        
        if($error_pramas){
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $result = $this->produceService->checkProductStock($input['ary_product']);
        
        return response()->json($result);
    }
    
    public function checkProduce(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        
        $error_pramas = [];
        
        $check_val = Validator::make( $input['purchaser'] , [
            'name'              => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
            'birth'             => 'nullable|date',
            'phone'             => 'required|digits:10',
            'current_county'    => 'required|regex:/^[\p{L}0-9\s]+$/u|max:3',
            'current_district'  => 'required|regex:/^[\p{L}0-9\s]+$/u|max:4',
            'current_addr'      => 'required|regex:/^[\p{L}0-9\s]+$/u|max:50',
            'resident_tel'      => 'digits_between:0,20',
            'current_tel'       => 'digits_between:0,20',
        ]);
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
        }
            
        if($input['info']['delivery'] == 2){
            
            if($input['receiverData']['has_taxID'] == 1){
                
                if($input['receiverData']['need_carrier'] == 1){
                        
                    $_check_val = Validator::make( $input['receiverData'] , [
                        'receiver_name'         => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'receiver_phone'        => 'required|digits:10',
                        'receiver_tel'          => 'digits_between:0,20',
                        'need_carrier'          => 'required|max:2',
                        'carrier'               => 'required|string|size:8',
                        'has_taxID'             => 'required|max:2',
                        'taxID'                 => 'digits:8',
                        'company'               => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'remark'                => 'nullable|max:50',
                    ]);
                        
                }else{
                        
                    $_check_val = Validator::make( $input['receiverData'] , [
                        'receiver_name'         => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'receiver_phone'        => 'required|digits:10',
                        'receiver_tel'          => 'digits_between:0,20',
                        'need_carrier'          => 'required|max:2',
                        'has_taxID'             => 'required|max:2',
                        'taxID'                 => 'digits:8',
                        'company'               => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'remark'                => 'nullable|max:50',
                    ]);
                }
                    
            }else{
                    
                if($input['receiverData']['need_carrier'] == 1){
                        
                    $_check_val = Validator::make( $input['receiverData'] , [
                        'receiver_name'         => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'receiver_phone'        => 'required|digits:10',
                        'receiver_tel'          => 'digits_between:0,20',
                        'need_carrier'          => 'required|max:2',
                        'carrier'               => 'required|string|size:8',
                        'has_taxID'             => 'required|max:2',
                        'company'               => 'nullable|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'remark'                => 'nullable|max:50',
                    ]);
                        
                }else{
                        
                    $_check_val = Validator::make( $input['receiverData'] , [
                        'receiver_name'         => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'receiver_phone'        => 'required|digits:10',
                        'receiver_tel'          => 'digits_between:0,20',
                        'need_carrier'          => 'required|max:2',
                        'has_taxID'             => 'required|max:2',
                        'company'               => 'nullable|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'remark'                => 'nullable|max:50',
                    ]);
                }

            }
                
        }else{
                
            if($input['receiverData']['has_taxID'] == 1){
                     
                if($input['receiverData']['need_carrier'] == 1){
                        
                    $_check_val = Validator::make( $input['receiverData'] , [
                        'receiver_name'         => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'receiver_county'       => 'required|regex:/^[\p{L}0-9\s]+$/u|max:3',
                        'receiver_district'     => 'required|regex:/^[\p{L}0-9\s]+$/u|max:4',
                        'receiver_addr'         => 'required|regex:/^[\p{L}0-9\s]+$/u|max:50',
                        'receiver_phone'        => 'required|digits:10',
                        'receiver_tel'          => 'digits_between:0,20',
                        'need_carrier'          => 'required|max:2',
                        'carrier'               => 'required|string|size:8',
                        'has_taxID'             => 'required|max:2',
                        'taxID'                 => 'digits:8',
                        'company'               => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'remark'                => 'nullable|max:50',
                    ]);
                        
                }else{
                        
                    $_check_val = Validator::make( $input['receiverData'] , [
                        'receiver_name'         => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'receiver_county'       => 'required|regex:/^[\p{L}0-9\s]+$/u|max:3',
                        'receiver_district'     => 'required|regex:/^[\p{L}0-9\s]+$/u|max:4',
                        'receiver_addr'         => 'required|regex:/^[\p{L}0-9\s]+$/u|max:50',
                        'receiver_phone'        => 'required|digits:10',
                        'receiver_tel'          => 'digits_between:0,20',
                        'need_carrier'          => 'required|max:2',
                        'has_taxID'             => 'required|max:2',
                        'taxID'                 => 'digits:8',
                        'company'               => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'remark'                => 'nullable|max:50',
                    ]);
                }
                    
            }else{
                    
                if($input['receiverData']['need_carrier'] == 1){
                        
                    $_check_val = Validator::make( $input['receiverData'] , [
                        'receiver_name'         => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'receiver_county'       => 'required|regex:/^[\p{L}0-9\s]+$/u|max:3',
                        'receiver_district'     => 'required|regex:/^[\p{L}0-9\s]+$/u|max:4',
                        'receiver_addr'         => 'required|regex:/^[\p{L}0-9\s]+$/u|max:50',
                        'receiver_phone'        => 'required|digits:10',
                        'receiver_tel'          => 'digits_between:0,20',
                        'need_carrier'          => 'required|max:2',
                        'carrier'               => 'required|string|size:8',
                        'has_taxID'             => 'required|max:2',
                        'company'               => 'nullable|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'remark'                => 'nullable|max:50',
                    ]);
                    
                }else{
                    Log::info(print_r($input['receiverData'],1));
                    $_check_val = Validator::make( $input['receiverData'] , [
                        'receiver_name'         => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'receiver_county'       => 'required|regex:/^[\p{L}0-9\s]+$/u|max:10',
                        'receiver_district'     => 'required|regex:/^[\p{L}0-9\s]+$/u|max:10',
                        'receiver_addr'         => 'required|regex:/^[\p{L}0-9\s]+$/u|max:50',
                        'receiver_phone'        => 'required|digits:10',
                        'receiver_tel'          => 'digits_between:0,20',
                        'has_taxID'             => 'required|max:2',
                        'company'               => 'nullable|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'remark'                => 'nullable|max:50',
                    ]);
                }
            }
        }
                
        if ( $_check_val->fails() )
        {
            $errors = $_check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
        }
            
        if($input['receiverData']['need_carrier'] == 1 && substr($input['receiverData']['carrier'], 0, 1) != '/' && !in_array('carrier', $error_pramas)){
            $error_pramas[] = 'carrier';
        }
            
        if($error_pramas){
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
            
        return response()->json(['status' => true ]);
    }
    
    public function checkProduceOrderStock(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        
        $error_pramas = [];
        
        foreach ($input['detail'] as $value) {
        
            $check_val = Validator::make( $value , [
                'pc_id'            => 'required|numeric',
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
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $result = $this->produceService->checkProduceOrderStock($input['detail']);
        
        return response()->json($result);
    }
    
    // 直接下單 停用
    public function produceOrder(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input['info'] , [
            '_price'            => 'required|numeric',
            'fee'               => 'required|numeric|min:0|between:0,9999999',
            'fee_type'          => 'required|max:2',
            'insurance'         => 'required|numeric|min:0',
            'shipping_fee'      => 'required|numeric|min:0',
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        $_check_val = Validator::make( $input['periodData'] , [
            'period'            => 'required|numeric|min:0',
            'interest'          => 'required|numeric|min:0',
            'interest_type'     => 'required|max:2',
            'monthly_pay'       => 'required|numeric|min:0',
            'down_payment'      => 'required|numeric|min:0',
            'total'             => 'required|numeric|min:0',
        ]);
        
        if ( $_check_val->fails() )
        {
            $errors = $_check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        // 庫存不足
        if($input['info']['stock'] < $input['info']['quantity'])
        {
            $error_pramas[] = 'insufficient_stock';
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $AuthData = Auth::guard('user')->user();
        
        // $AuthData['id'] = 1;
        $m_id = $AuthData['id'];
        
        $result = $this->produceService->produceOrder($m_id,$input);
        
        if($result['status'])
        {
            $secret = array( 'function' => 'produceCartOrder', 'data' => $result['data'], 'InsData' => $result['InsData'], 'Detail' => $result['Detail'], 'PurchaseData' => $result['PurchaseData'], 'datetime' => date("Y-m-d H:i:s"));
                    
            $filename = "Logs/User/Order/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function updateData(Request $request){
        
        $input = $request->all(); 
        
        if(Session::has('order')){
            $input['order'] = Session::get('order');
        }else{
            return response()->json(['status' => false, 'type' => "error", 'message' => '訂單逾期']);
        }
        
        if(!array_key_exists('type',$input))
        {
            $msg = '缺少參數type';
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $msg = [];
        
        $error_pramas = [];
        
        $check_val = Validator::make( $input['purchaser'] , [
            'name'              => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
            'birth'             => 'nullable|date',
            'phone'             => 'required|digits:10',
            'current_county'    => 'required|regex:/^[\p{L}0-9\s]+$/u|max:3',
            'current_district'  => 'required|regex:/^[\p{L}0-9\s]+$/u|max:4',
            'current_addr'      => 'required|regex:/^[\p{L}0-9\s]+$/u|max:50',
            'resident_tel'      => 'digits_between:0,20',
            'current_tel'       => 'digits_between:0,20',
        ]);
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
        }
            
        $check_infoval = Validator::make( $input['info'] , [
            'delivery'              => 'required|max:2',
        ]);
            
        if ( $check_infoval->fails() )
        {
            $errors = $check_infoval->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }   
        }
            
        if($input['info']['delivery'] == 2){
                
            if($input['receiverData']['has_taxID'] == 1){
                    
                if($input['receiverData']['need_carrier'] == 1){
                        
                    $_check_val = Validator::make( $input['receiverData'] , [
                        'receiver_name'         => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'receiver_phone'        => 'required|digits:10',
                        'receiver_tel'          => 'digits_between:0,20',
                        'need_carrier'          => 'required|max:2',
                        'carrier'               => 'required|string|size:8',
                        'has_taxID'             => 'required|max:2',
                        'taxID'                 => 'digits:8',
                        'company'               => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'remark'                => 'nullable|max:50',
                    ]);
                        
                }else{
                        
                    $_check_val = Validator::make( $input['receiverData'] , [
                        'receiver_name'         => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'receiver_phone'        => 'required|digits:10',
                        'receiver_tel'          => 'digits_between:0,20',
                        'need_carrier'          => 'required|max:2',
                        'has_taxID'             => 'required|max:2',
                        'taxID'                 => 'digits:8',
                        'company'               => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'remark'                => 'nullable|max:50',
                    ]);
                }
            }else{
                    
                if($input['receiverData']['need_carrier'] == 1){
                        
                    $_check_val = Validator::make( $input['receiverData'] , [
                        'receiver_name'         => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'receiver_phone'        => 'required|digits:10',
                        'receiver_tel'          => 'digits_between:0,20',
                        'need_carrier'          => 'required|max:2',
                        'carrier'               => 'required|string|size:8',
                        'has_taxID'             => 'required|max:2',
                        'company'               => 'nullable|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'remark'                => 'nullable|max:50',
                    ]);
                        
                }else{
                        
                    $_check_val = Validator::make( $input['receiverData'] , [
                        'receiver_name'         => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'receiver_phone'        => 'required|digits:10',
                        'receiver_tel'          => 'digits_between:0,20',
                        'need_carrier'          => 'required|max:2',
                        'has_taxID'             => 'required|max:2',
                        'company'               => 'nullable|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'remark'                => 'nullable|max:50',
                    ]);
                }
            }
                
        }else{
                
            if($input['receiverData']['has_taxID'] == 1){
                    
                if($input['receiverData']['need_carrier'] == 1){
                        
                    $_check_val = Validator::make( $input['receiverData'] , [
                        'receiver_name'         => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'receiver_county'       => 'required|regex:/^[\p{L}0-9\s]+$/u|max:3',
                        'receiver_district'     => 'required|regex:/^[\p{L}0-9\s]+$/u|max:4',
                        'receiver_addr'         => 'required|regex:/^[\p{L}0-9\s]+$/u|max:50',
                        'receiver_phone'        => 'required|digits:10',
                        'receiver_tel'          => 'digits_between:0,20',
                        'need_carrier'          => 'required|max:2',
                        'carrier'               => 'required|regex:/^\/[0-9A-Z.\-\+]{7}$/|size:8',
                        'has_taxID'             => 'required|max:2',
                        'taxID'                 => 'digits:8',
                        'company'               => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'remark'                => 'nullable|max:50',
                    ]);
                        
                }else{
                        
                    $_check_val = Validator::make( $input['receiverData'] , [
                        'receiver_name'         => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'receiver_county'       => 'required|regex:/^[\p{L}0-9\s]+$/u|max:3',
                        'receiver_district'     => 'required|regex:/^[\p{L}0-9\s]+$/u|max:4',
                        'receiver_addr'         => 'required|regex:/^[\p{L}0-9\s]+$/u|max:50',
                        'receiver_phone'        => 'required|digits:10',
                        'receiver_tel'          => 'digits_between:0,20',
                        'need_carrier'          => 'required|max:2',
                        'has_taxID'             => 'required|max:2',
                        'taxID'                 => 'digits:8',
                        'company'               => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'remark'                => 'nullable|max:50',
                    ]);
                }
                    
            }else{
                    
                if($input['receiverData']['need_carrier'] == 1){
                        
                    $_check_val = Validator::make( $input['receiverData'] , [
                        'receiver_name'         => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'receiver_county'       => 'required|regex:/^[\p{L}0-9\s]+$/u|max:3',
                        'receiver_district'     => 'required|regex:/^[\p{L}0-9\s]+$/u|max:4',
                        'receiver_addr'         => 'required|regex:/^[\p{L}0-9\s]+$/u|max:50',
                        'receiver_phone'        => 'required|digits:10',
                        'receiver_tel'          => 'digits_between:0,20',
                        'need_carrier'          => 'required|max:2',
                        'carrier'               => 'required|regex:/^\/[0-9A-Z.\-\+]{7}$/|size:8',
                        'has_taxID'             => 'required|max:2',
                        'company'               => 'nullable|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'remark'                => 'nullable|max:50',
                    ]);
                        
                }else{
                        
                    $_check_val = Validator::make( $input['receiverData'] , [
                        'receiver_name'         => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'receiver_county'       => 'required|regex:/^[\p{L}0-9\s]+$/u|max:3',
                        'receiver_district'     => 'required|regex:/^[\p{L}0-9\s]+$/u|max:4',
                        'receiver_addr'         => 'required|regex:/^[\p{L}0-9\s]+$/u|max:50',
                        'receiver_phone'        => 'required|digits:10',
                        'receiver_tel'          => 'digits_between:0,20',
                        'has_taxID'             => 'required|max:2',
                        'company'               => 'nullable|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                        'remark'                => 'nullable|max:50',
                    ]);
                }
            }
        }
                
        if ( $_check_val->fails() )
        {
            $errors = $_check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
        }
            
        if($input['receiverData']['need_carrier'] == 1 && substr($input['receiverData']['carrier'], 0, 1) != '/' && !in_array('carrier', $error_pramas)){
            $error_pramas[] = 'carrier';
        }
            
        $check_value = Validator::make( $input , [
            'sign_image'        => 'required',
        ]);
    
        if ( $check_value->fails() )
        {
            $errors = $check_value->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
        }
        
        // 直購不需簽名
        if($input['info']['price_type'] == 2)
        {
            // 找到並刪除 "sign_image"
            $key = array_search("sign_image", $error_pramas); // 查找 "sign_image" 在陣列中的索引
                
            if ($key !== false) {
                unset($error_pramas[$key]); // 刪除該索引的元素
            }
                
            // 重建索引（讓索引保持連續）
            $error_pramas = array_values($error_pramas);
        }
        
        if (!Auth::guard('user')->check()) 
        {
            $error_pramas[] = 'not_logged_in';
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $result = $this->produceService->updateData($input);
        
        if($result['status'])
        {
            $secret = array( 'function' => 'updateData', 'status' => $result['status'], 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/User/Order/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
        
    }
    
    public function produceCartOrder(Request $request){
        
        $input = $request->all(); 
        
        $msg = [];
        
        $check_value = Validator::make( $input , [
                'chain'                 => 'required',
                'symbol'                => 'required',
                'info'                  => 'required',
                'periodData'            => 'required',
                'shipping_fee'          => 'required|numeric|min:0',
                'products_total'        => 'required|numeric|min:0',
                'discount_total'        => 'required|numeric|min:0'
        ]);
            
        $error_pramas = [];
            
        if ( $check_value->fails() )
        {
            $errors = $check_value->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
        }
        
        foreach($input['info'] as $key => $val){
            
            $check_val = Validator::make( $val , [
                'original_price'    => 'required|numeric',
                'fee'               => 'required|numeric|min:0|between:0,9999999',
                'fee_type'          => 'required|max:2',
                'insurance'         => 'required|numeric|min:0',
                'shipping_fee'      => 'required|numeric|min:0',
                
            ]);
            
            $error_pramas = [];
            
            if ( $check_val->fails() )
            {
                $errors = $check_val->errors()->toArray();
                foreach($errors as $k => $error){
                    $error_pramas[] = $k.'_'.$key;
                }
                
            }
        }
        
        foreach($input['periodData'] as $key => $val){
        
            $_check_val = Validator::make( $val , [
                'period'            => 'required|numeric|min:0',
                'interest'          => 'required|numeric|min:0',
                'interest_type'     => 'required|max:2',
                'monthly_pay'       => 'required|numeric|min:0',
                'down_payment'      => 'required|numeric|min:0',
                'total'             => 'required|numeric|min:0',
            ]);
            
            if ( $_check_val->fails() )
            {
                $errors = $_check_val->errors()->toArray();
                foreach($errors as $k => $error){
                    $error_pramas[] = $k.'_'.$key;
                }
                
            }
        }
        
        foreach($input['info'] as $k =>  $val){
            $productData = $this->productService->getProductCombinationDataByPCID($val['pc_id']);
            
            if(!$productData['status'])
            {
                return response()->json($productData);
            }
            
            // 庫存不足
            if($val['quantity'] > $productData['data']['stock'])
            {
                if(!array_key_exists('insufficient_stock',$error_pramas))
                {
                    $error_pramas[] = 'insufficient_stock';
                }
                
            }
        }
        
        if (!Auth::guard('user')->check()) 
        {
            $error_pramas[] = 'not_logged_in';
        }
        
        $AuthData = Auth::guard('user')->user();
        
        if($AuthData['is_black'])
        {
            $error_pramas[] = 'is_black';
        }
        
        if($error_pramas){
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        // $AuthData['id'] = 1;
        $m_id = $AuthData['id'];
        
        $result = $this->produceService->produceCartOrder($m_id,$input);
        
        if($result['status'])
        {
            $secret = array( 'function' => 'produceCartOrder', 'data' => $result['data'], 'InsData' => $result['InsData'], 'Detail' => $result['Detail'], 'PurchaseData' => $result['PurchaseData'], 'datetime' => date("Y-m-d H:i:s"));
            
            $filename = "Logs/User/Order/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
        
    }
}