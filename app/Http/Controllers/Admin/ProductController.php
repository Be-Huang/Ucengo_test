<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\{ProductService,LanguagesService};

use Validator;
use Auth;
use DB;
use Log;
use Storage;
use Symfony\Component\Process\Process;

class ProductController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public ProductService $productService,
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
            'name'              => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:20',
            'category_id'       => 'numeric',
            'status'            => 'numeric',
            'is_life'           => 'numeric',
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
        $search['identity'] = 'admin';
        
        $result = $this->productService->getDataByPaginate($search);
        
        return response()->json($result);
    }
    
    public function _getData(Request $request){
        
        $input = $request->all();
        
        $result = $this->productService->_getData();
        
        return response()->json($result);
    }
    
    public function getInfo(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input , [
            'product'       => 'required|regex:/^[\p{L}0-9\s]+$/u|max:20',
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
        
        $result = $this->productService->getInfo($input['product']);
        
        return response()->json($result);
    }
    
    public function saveData(Request $request){
        
        $input = $request->all(); 
        
        $msg = [];
        
        $check_val = Validator::make( $input['info'] , [
            'category_id'               => 'required|min:0',
            'category_detail_id'        => 'required|min:0',
            'category_detail_info_id'   => 'required|min:0',
            'price'                     => 'required|numeric|min:0|not_in:0',
            'discounted_price'          => 'required|numeric|min:0|not_in:0',
            'fee'                       => 'required|numeric|min:0',
            'shipping_fee'              => 'required|numeric|min:0',
            'insurance'                 => 'required|numeric|min:0',
            'fee_type'                  => 'required|min:0',
            'stock'                     => 'required|numeric',
            'is_life'                   => 'required',
            'product_no'                => 'required|regex:/^[\p{L}0-9\s]+$/u|alpha_num|max:20',
            'product_img'               => 'required',
            'has_attr'                  => 'required'
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        if($input['info']['category_detail_id'] == -99){
            if(count($input['ary_category_detail']) == 0){
                $key = array_search('category_detail_id', $error_pramas);
                
                unset($error_pramas[$key]);
            }
        }
        
        if($input['info']['category_detail_info_id'] == -99){
            if(count($input['ary_category_detail_info']) == 0){
                $key = array_search('category_detail_info_id', $error_pramas);
                
                unset($error_pramas[$key]);
            }
        }
        
        if($input['info']['has_discount'] == 0){
            $key = array_search('discounted_price', $error_pramas);
                
            unset($error_pramas[$key]);
        }
        
        $ary_lang = $this->languagesService->getDataByMain();
        
        if(!$ary_lang['status']){
            return response()->json($ary_lang);
        }
            
        $lang['id'] = $ary_lang['data']['id'];
        
        if($input['info']['product_no']){
            
            $productNo_repeat = $this->productService->getDataByProductNo($input['info']['product_no']);
        
            if($productNo_repeat['status']){
                $error_pramas[] = 'product_no_repeat';
            }
        }
        
        if(isset($input['info']['product_name'])){
            
            if($input['info']['product_name'][0]['name'] == ''){ //未設置中文商品名稱
                $error_pramas[] = 'name';
            }
            
            foreach($input['info']['product_name'] as $key => $val){
                
                //預設語系
                if($val['lang'] == $lang['id']){
                        
                    $rules = [
                        'string' => 'required|regex:/^[\p{L}0-9\s]+$/u|max:20',
                    ];
                }else{
                    $rules = [
                        'string' => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:20',
                    ];
                }
                
                
                $validator = Validator::make(['string' => $val['name']], $rules);
                
                if ($validator->fails()) {
                    // 驗證失敗，執行相應的操作
                    $errors = $validator->errors();
                    
                    if($val['name']){
                        $error_pramas[] = 'name_'.$val['lang'].'_length';
                    }else{
                        $error_pramas[] = 'name_'.$val['lang'];
                    }
                    
                }
                
                if($val['lang'] == $lang['id']){
                    $AttrData = $this->productService->getDataByName($val['name'],$lang['id']); //檢查商品名稱有無重複(預設語系)
                
                    if($AttrData['status']){
                        $error_pramas[] = 'name_repeat';
                    }
                }
            }
            
        }
        
        // 折扣價大於定價，則顯示錯誤
        if($input['info']['has_discount'] == 1){
            if($input['info']['discounted_price'] > $input['info']['price']){
                $error_pramas[] = "discounted_price";
            }
        }
        
        if($input['info']['fee_type'] == 1){
            if((int)$input['info']['fee'] != (float)$input['info']['fee']){
                if(array_key_exists('fee', $error_pramas)){
                    $error_pramas[] = "fee";
                }
            }
        }
        
        if(isset($input['info']['payment_type'])){
            
            if(count($input['info']['payment_type']) == 0 ){ //未設置付款類型
                if(array_key_exists('payment_type', $error_pramas)){
                    $error_pramas[] = "payment_type";
                }
            }
            
        }
        
        if(isset($input['info']['shipping'])){
            
            if(count($input['info']['shipping']) == 0 ){ //未設置配送方式
                if(array_key_exists('shipping', $error_pramas)){
                    $error_pramas[] = "shipping";
                }
            }
            
        }
        
        if($input['info']['has_attr'] == -99){
            if(array_key_exists('has_attr', $error_pramas)){
                $error_pramas[] = "has_attr";
            }
        }
        
        if($input['info']['has_attr'] == 1){
            
            if(isset($input['info']['ary_attribute'])){
            
                if(count($input['info']['ary_attribute']) == 0 ){ //設置商品規格
                
                    if(array_key_exists('attribute', $error_pramas)){
                        $error_pramas[] = "attribute";
                    }
                }
                
            }
            
            if(isset($input['info']['ary_Detail'])){
            
                if(count($input['info']['ary_Detail']) == 0 ){ //設置商品規格
                
                    if(array_key_exists('ary_Detail', $error_pramas)){
                        $error_pramas[] = "ary_Detail";
                    }
                }
                
            }
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $result = $this->productService->saveData($input['info']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'saveData', 'data' => $result['data'], 'attr' => $result['attr'], 'combination' => $result['combination'], 'product_name' => $result['product_name'] , 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Products/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function updateData(Request $request){
        
        $input = $request->all(); 
        
        $msg = [];
        
        $check_val = Validator::make( $input['info'] , [
            'id'                        => 'required|numeric',
            'category_id'               => 'required|numeric|min:0',
            'category_detail_id'        => 'required|numeric|min:0',
            'category_detail_info_id'   => 'required|numeric|min:0',
            'price'                     => 'required|numeric|min:0|not_in:0',
            'discounted_price'          => 'required|numeric|min:0|not_in:0',
            'fee'                       => 'required|numeric|min:0',
            'shipping_fee'              => 'required|numeric|min:0',
            'insurance'                 => 'required|numeric|min:0',
            'fee_type'                  => 'required|min:0',
            'stock'                     => 'required|numeric',
            'is_life'                   => 'required',
            'product_no'                => 'required|regex:/^[\p{L}0-9\s]+$/u|alpha_num|max:20',
            'has_attr'                  => 'required',
            'has_upload'                => 'required'
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        if($input['info']['category_detail_id'] == -99){
            if(count($input['ary_category_detail']) == 0){
                $key = array_search('category_detail_id', $error_pramas);
                
                unset($error_pramas[$key]);
            }
        }
        
        if($input['info']['category_detail_info_id'] == -99){
            if(count($input['ary_category_detail_info']) == 0){
                $key = array_search('category_detail_info_id', $error_pramas);
                
                unset($error_pramas[$key]);
            }
        }
        
        if($input['info']['has_discount'] == 0){
            $key = array_search('discounted_price', $error_pramas);
                
            unset($error_pramas[$key]);
        }
        
        $ary_lang = $this->languagesService->getDataByMain();
        
        if(!$ary_lang['status']){
            return response()->json($ary_lang);
        }
            
        $lang['id'] = $ary_lang['data']['id'];
        
        if($input['info']['product_no']){
            
            $productNo_repeat = $this->productService->getDataByProductNo($input['info']['product_no'],$input['info']['id']);
        
            if($productNo_repeat['status']){
                if($input['info']['id'] != $productNo_repeat['data']['id']){
                    $error_pramas[] = 'product_no_repeat';
                }
            }
        }
        
        if(isset($input['info']['product_name'])){
            
            if($input['info']['product_name'][0]['name'] == ''){ //未設置中文商品名稱
                if(array_key_exists('name', $error_pramas)){
                    $error_pramas[] = "name";
                }
            }
            
            foreach($input['info']['product_name'] as $key => $val){
                
                //預設語系
                if($val['lang'] == $lang['id']){
                        
                    $rules = [
                        'string' => 'required|regex:/^[\p{L}0-9\s]+$/u|max:20',
                    ];
                }else{
                    $rules = [
                        'string' => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:20',
                    ];
                }
                
                
                $validator = Validator::make(['string' => $val['name']], $rules);
                
                if ($validator->fails()) {
                    // 驗證失敗，執行相應的操作
                    $errors = $validator->errors();
                    
                    if($val['name']){
                        $error_pramas[] = 'name_'.$val['lang'].'_length';
                    }else{
                        $error_pramas[] = 'name_'.$val['lang'];
                    }
                    
                }
                
                if($val['lang'] == $lang['id']){
                
                    $AttrData = $this->productService->getDataByName($val['name'],$lang['id'],$input['info']['id']); //檢查商品名稱有無重複(預設語系)
            
                    if($AttrData['status']){
                        if($input['info']['id'] != $AttrData['data']['id']){
                            $error_pramas[] = 'name_repeat';
                        }
                    }
                }
            }
            
        } 
        
        // 折扣價大於定價，則顯示錯誤
        if($input['info']['has_discount'] == 1){
            if($input['info']['discounted_price'] > $input['info']['price']){
                $error_pramas[] = "discounted_price";
            }
        }
        
        if($input['info']['fee_type'] == 1){
            if((int)$input['info']['fee'] != (float)$input['info']['fee']){
                if(array_key_exists('fee', $error_pramas)){
                    $error_pramas[] = "fee";
                }
            }
        }
        
        if(isset($input['info']['payment_type'])){
            
            if(count($input['info']['payment_type']) == 0 ){ //未設置付款類型
                if(array_key_exists('payment_type', $error_pramas)){
                    $error_pramas[] = "payment_type";
                }
            }
            
        }
        
        if(isset($input['info']['shipping'])){
            
            if(count($input['info']['shipping']) == 0 ){ //未設置配送方式
                if(array_key_exists('shipping', $error_pramas)){
                    $error_pramas[] = "shipping";
                }
            }
            
        }
        
        if($input['info']['has_attr'] == -99){
            if(array_key_exists('has_attr', $error_pramas)){
                $error_pramas[] = "has_attr";
            }
        }
        
        if($input['info']['has_attr'] == 1){
            
            if(count($input['info']['ary_Detail']) > 0){
                
                if(isset($input['info']['ary_attribute'])){
            
                    if(count($input['info']['ary_attribute']) == 0 ){ //設置商品規格
                    
                        if(array_key_exists('ary_attribute', $error_pramas)){
                            $error_pramas[] = "ary_attribute";
                        }
                    }
                    
                }
                
                if(isset($input['info']['ary_Detail'])){
                
                    if(count($input['info']['ary_Detail']) == 0 ){ //設置商品規格
                    
                        if(array_key_exists('ary_Detail', $error_pramas)){
                            $error_pramas[] = "ary_Detail";
                        }
                    }
                    
                }
            }
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $result = $this->productService->updateData($input['info']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'updateData', 'data' => $result['data'], 'attr' => $result['attr'], 'combination' => $result['combination'], 'product_name' => $result['product_name'] , 'FeaturedData' => $result['FeaturedData'] ,'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Products/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function updateCalculation(Request $request){
        
        $input = $request->all(); 
        
        $msg = [];
        
        $check_val = Validator::make( $input['info'] , [
            'id'                => 'required|numeric',
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        $ary_lang = $this->languagesService->getDataByMain();
        
        if(!$ary_lang['status']){
            return response()->json($ary_lang);
        }
            
        $lang['id'] = $ary_lang['data']['id'];
        
        $combinatioData = $this->productService->getCombinationDataByPID($input['info']['id'],'admin');
        
        if(!$combinatioData['status']){
            return response()->json($combinatioData);
        }
        
        $periodData = $this->productService->getPeriodDataByPID($input['info']['id']);
        
        if(!$periodData['status']){
            
            if($input['info']['has_period'] != 0){
                return response()->json($periodData);
            }
        }
        
        foreach ($input['ary_combination'] as $value) {
            
            if($value['is_life'] == true){
                $value['is_life'] = 1;
            }elseif($value['is_life'] == false){
                $value['is_life'] = 0;
            }
                
            $check_val = Validator::make( $value , [
                'difference'        => 'required|numeric',
                'type'              => 'required|numeric',
                'is_life'           => 'required|numeric',
                'stock'             => 'required|numeric|min:0|between:0,999',
            ]);
                
                
            if ( $check_val->fails() )
            {
                $errors = $check_val->errors()->toArray();
                foreach($errors as $k => $error){
                    $error_pramas[] = $k;
                }
                
            }
        }
        
        $payment_type = json_decode($input['info']['payment_type']);
        
        if(in_array(1,$payment_type)){
            
            if(count($input['ary_period']) == 0){
                if(array_key_exists('period', $error_pramas)){
                    $error_pramas[] = "period";
                }
            }else{
                
                foreach ($input['ary_period'] as $value) {
                    
                    $check_val = Validator::make( $value , [
                        'interest'          => 'required|numeric|min:0|between:0,9999999',
                        'interest_type'     => 'required|numeric',
                        'jsonData'          => 'required',
                    ]);
                    
                    
                    if ( $check_val->fails() )
                    {
                        $errors = $check_val->errors()->toArray();
                        foreach($errors as $k => $error){
                            $error_pramas[] = $k;
                        }
                        
                    }
                }
            }
        }
        
        if($error_pramas){
            // $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        // <!--Log::info(print_r($input,1));-->
        $result = $this->productService->updateCalculation($input['info'],$input['ary_period'],$input['ary_combination']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'updateCalculation', 'data' => $result['data'], 'ary_combination' => $result['ary_combination'], 'ary_period' => $result['ary_period'], 'FeaturedData' => $result['FeaturedData'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Products/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function changeLife(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input , [
            'id'            => 'required',
            'type'          => 'required',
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
        
        $result = $this->productService->changeLife($input['id'],$input['type']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'changeLife', 'data' => $result['data'], 'FeaturedData' => $result['FeaturedData'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Products/Log_".date("Y-m-d");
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
        
        $result = $this->productService->deleteData($input['id']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'deleteData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Products/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function removeAttr(Request $request){
        
        $input = $request->all(); 
        
        $msg = [];
        $error_pramas = [];
        
        $check_val = Validator::make( $input , [
            'attrid'            => 'required|numeric',
            'type'              => 'required|numeric',
        ]);
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        $check_val = Validator::make( $input['info'] , [
            'id'            => 'required',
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
        
        $result = $this->productService->removeAttr($input['info']['id'],$input['attrid'],$input['type']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'removeAttr', 'data' => $result['data'], 'Combination' => $result['Combination'], 'NewCombination' => $result['NewCombination'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Products/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function deleteImage(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input , [
            'product'           => 'required|regex:/^[\p{L}0-9\s]+$/u',
            'index'             => 'required'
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
        
        $result = $this->productService->deleteImage($input['product'],$input['index']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'deleteImage', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Products/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function tinymceImg(Request $request){
        
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            
            $file = $request->file('image');
            // 生成文件名
             $fileName = uniqid('img_', true) . '_' . $file->getClientOriginalName(); // 唯一 ID + 原始文件擴展名
            $filePath = 'public/tinymce'; // 儲存目錄
    
            // 將圖片從臨時目錄移動到指定的儲存路徑
            $path = $file->move(storage_path("app/{$filePath}"), $fileName);

            // 壓縮圖片
            $compressedPath = $this->compressImage($path);
            $filename = basename($compressedPath); // 提取文件名
            
            // $imagePath = str_replace(storage_path('app/public/'), 'storage/', $compressedPath);
            // $imageUrl = url($imagePath);
            
            $imageUrl = $this->base_url.'/showEditerImg?img='.$filename;
            
            // 返回壓縮後的圖片 URL
            return response()->json(['url' => $imageUrl]);
        }

        return response()->json(['error' => '圖片上傳失敗'], 400);
    }
    
    // 圖片壓縮方法
    private function compressImage($imagePath)
    {
        // 使用 Process 類執行 ImageMagick 命令
        $process = new Process(["convert", $imagePath, "-resize", "70%", $imagePath]);
        $process->run();

        if (!$process->isSuccessful()) {
            // 處理失敗時的錯誤處理
            throw new \Exception($process->getErrorOutput());
        }

        return $imagePath;
    }
}