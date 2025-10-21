<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\{InstallmentService,LanguagesService};

use Validator;
use Auth;
use DB;
use Log;
use Storage;

class InstallmentController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public InstallmentService $installmentService,
        public LanguagesService $languagesService
    )
    {
        parent::__construct();
        $this->base_url = url('/');
        
        if (!empty($_SERVER["HTTP_CLIENT_IP"])){
            $this->ip = $_SERVER["HTTP_CLIENT_IP"];
        }elseif(!empty($_SERVER["HTTP_X_FORWARDED_FOR"])){
            $this->ip = $_SERVER["HTTP_X_FORWARDED_FOR"];
        }else{
            // $this->ip = $_SERVER["REMOTE_ADDR"];
            $this->ip = 'http://127.0.0.1';
        }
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
            'order_status'          => 'numeric',
            'name'                  => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:100',
            'TWID'                  => 'nullable|regex:/^[A-Z][0-9]+$/u|max:10',
            'phone'                 => 'nullable|regex:/^[0-9]+$/|max:10',
            'email'                 => 'nullable|email',
            'status'                => 'numeric',
            'sort'                  => 'nullable|max:3',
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
        
        $result = $this->installmentService->getDataByPaginate($search);
        
        return response()->json($result);
        
    }
    
    public function getInfo(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input , [
            'id'            => 'required|numeric',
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
        
        $result = $this->installmentService->getInfo($input['id'],$lang_id);
        
        return response()->json($result);
    }
    
    public function getOverdue(Request $request){
        
        $input = $request->all();
        
        $search = $input['search'];
        
        $msg = [];
        $check_val = Validator::make( $search , [
            'order_no'              => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:100',
            'payment_status'        => 'numeric',
            'name'                  => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:100',
            'date_start'            => 'nullable|date',
            'date_end'              => 'nullable|date',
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
        
        $result = $this->installmentService->getOverdueByPaginate($search,$lang_id);
        
        return response()->json($result);
        
    }
    
    //202501 分期規則不知，暫停調整
    public function updateData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input['info'] , [
            'period'    => 'required',
            'date'      => 'required',
            'payment'   => 'required|numeric|min:0|not_in:0',
            'image'     => 'required',
        ]);
        
        $error_pramas = [];
        
        if($input['info']['period'] == -99){
            if(array_key_exists('period', $error_pramas)){
                $error_pramas[] = "period";
            }
        }
        
        if($input['info']['payment'] == 0){
            if(array_key_exists('payment', $error_pramas)){
                $error_pramas[] = "payment";
            }
        }
        
        if(!is_numeric($input['info']['payment'])||strpos($input['info']['payment'],".")!==false){
            if(array_key_exists('payment', $error_pramas)){
                $error_pramas[] = "payment";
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
        
        $IDImageArray = [];
        
        $InsInfo = $this->modInstallment->getDataByID($input['id']);
        
        $OrderInfo = $this->modOrder->getDataByID($InsInfo['o_id']);
        
        $Info = $this->modInstallmentDetail->getDataByOID($InsInfo['o_id'],$input['info']['period']); 
        
        $payment = $input['info']['payment'] - $Info['late_fee'];
        $input['info']['payment'] = $payment;
        
        if(isset($input['info']['image'])){
            $origin_ = base64ToImage2($input['info']['image']);
                
            $directory = "Installment/".$OrderInfo['order_no']."/";
                    
            $filename = 'Installment_'.time().".png";
                    
            $status = Storage::disk('public')->put('Installment/'.$OrderInfo['order_no'].'/'.$filename, $origin_);
            
            if(!$status){
                return response()->json(['type'=> 'fail']);
            }
            
            $fileroute = $directory.$filename;
            
            $IDImageArray = $fileroute;
            
            $input['info']['image'] = $IDImageArray;
        }
        
        $_Data = [];
        $_Data['id']                  = $Info['id'];
        $_Data['payment_date']        = $input['info']['date'];
        $_Data['payment']             = $payment;
        $_Data['write_off_type']      = 2;
        $_Data['write_off_Info']      = json_encode($input['info'],JSON_UNESCAPED_UNICODE);
        
        $Data = $this->modInstallmentDetail->updateData($_Data);
        
        $_Info = $this->modInstallment->getDataByOrderNo($OrderInfo['order_no']);
                
        $paid = 0;
        $unpaid = 0;
        $period = 0;
        $remain = 0;
                
        $InstallmentData = $this->modInstallment->getDataByOID($InsInfo['o_id']);
                    
        $unpaid = $_Info['price_total'];
        $remain = $_Info['period'];
                
        foreach ($InstallmentData as $_val) {
                
            $paid = $paid + $_val['payment'];
            
            if($_val['monthly_pay'] == $_val['payment'] && $_val['payment'] != NULL){
                $period = $period + 1;
                $remain = $remain - 1;
            }
        }
                
        $unpaid = $unpaid - $paid;
        $_Datas = [];
                
        if($unpaid == 0 && $remain == 0){
            
            
            $_Datas['id']               = $_Info['id'];
            $_Datas['info']['status']   = 1;
                    
            $this->modInstallment->updateData($_Datas);
        }
        
        
        if($Data == 'ok'){
            
            
            $secret = array( 'function' => 'updateData', 'data' => $_Data, 'datas' => $_Datas, 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Installment/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
                
            return response()->json(['type'=> 'success']);
        }else{
            return response()->json(['type'=> 'fail']);
        }
        
    }
    
    //202501 分期規則不知，暫停調整_審核
    public function reviewData(Request $request){
        
        $input = $request->all();
        
        $Info = $this->modInstallmentDetail->getDataByOID($input['order_no'],$input['info']['period']);
        
        if($input['type'] == 1){
            
            $_Data = [];
            $_Data['id']                  = $Info['id'];
            $_Data['payment_date']        = $input['info']['date'];
            $_Data['payment']             = $input['info']['payment'];
            
            $Data = $this->modInstallmentDetail->updateData($_Data);
            
            $_Info = $this->modInstallment->getDataByOrderNO($input['order_no']);
            
            
            $OrderUpdate = [];
            $OrderUpdate['id']  = $_Info['case_id'];
            
            $this->modOrder->updateData($OrderUpdate);
                
            $paid = 0;
            $unpaid = 0;
            $period = 0;
            $remain = 0;
                    
            $InstallmentData = $this->modInstallment->getDataByOID($_Info['o_id']);
                        
            $unpaid = $_Info['total'];
            $remain = $_Info['period'];
                    
            foreach ($InstallmentData as $_val) {
                    
                $paid = $paid + $_val['payment'];
                
                if($_val['monthly_pay'] == $_val['payment'] && $_val['payment'] != NULL){
                    $period = $period + 1;
                    $remain = $remain - 1;
                }
            }
                    
            $unpaid = $unpaid - $paid;
                    
            $_Datas = [];
            if($unpaid == 0 && $remain == 0){
                
                $_Datas['id']               = $_Info['id'];
                $_Datas['info']['status']   = 1;
                    
                        
                $this->modInstallment->updateData($_Datas);
            }
            
            if($Data == 'ok'){
                
            
                $secret = array( 'function' => 'reviewData', 'data' => $_Data, 'datas' => $_Datas, 'datetime' => date("Y-m-d H:i:s"));
            
                $filename = "Logs/Admin/Installment/Log_".date("Y-m-d");
                cxcore_logs(public_path($filename), print_r( $secret, 1 ));
                    
                return response()->json(['type'=> 'success']);
            }else{
                return response()->json(['type'=> 'fail']);
            }
            
        }else{
            
            $_Data = [];
            $_Data['id']                  = $Info['id'];
            $_Data['write_off_type']      = 0;
            $_Data['payment_date']        = NULL;
            $_Data['write_off_Info']      = NULL;
            
            $Data = $this->modInstallmentDetail->updateData($_Data);
            
            $_Info = $this->modInstallment->getDataByOrderNO($input['order_no']);
            
            
            if($Data == 'ok'){
            
                $secret = array( 'function' => 'reviewData', 'data' => $_Data, 'datetime' => date("Y-m-d H:i:s"));
            
                $filename = "Logs/Admin/Installment/Log_".date("Y-m-d");
                cxcore_logs(public_path($filename), print_r( $secret, 1 ));
                    
                return response()->json(['type'=> 'success']);
            }else{
                return response()->json(['type'=> 'fail']);
            }
            
        }
        
    }
    
    //202501 分期規則不知，暫停調整_滯納金
    public function lateFeeData(Request $request){
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input , [
            'order_no'      => 'required',
            'period'        => 'required',
            'late_fee'      => 'required|numeric|min:0',
        ]);
        
        $error_pramas = [];
        
        if($input['period'] <= 0){
            return response()->json(['type'=> 'fail']);
        }
        
        if($input['late_fee'] < 0){
            if(array_key_exists('late_fee', $error_pramas)){
                $error_pramas[] = "late_fee";
            }
        }
        
        if($input['late_fee'] > 0 && (!is_numeric($input['late_fee'])||strpos($input['late_fee'],".")!==false)){
            if(array_key_exists('late_fee', $error_pramas)){
                $error_pramas[] = "late_fee";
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
        
        // $AuthData = Auth::guard('admin')->user();
        $AuthData['name'] = 'test';
        
        $OrderInfo = $this->modOrder->getDataByOrderNO($input['order_no']);
        
        $Info = $this->modInstallmentDetail->getDataByOID($OrderInfo['id'],$input['period']);
        
        $action = json_decode($Info['lateFeeLogs']);
        
        $action[] = array("late_fee" => $input['late_fee'], 'time' => date('Y-m-d H:i:s'), 'user' => $AuthData['name'], 'ip' => $this->ip);
        
        $_Data = [];
        $_Data['id']                  = $Info['id'];
        $_Data['late_fee']            = $input['late_fee'];
        $_Data['lateFeeLogs']         = json_encode($action,JSON_UNESCAPED_UNICODE);
        
        $Data = $this->modInstallmentDetail->updateData($_Data);
        
        $_Info = $this->modInstallment->getDataByOrderNO($input['order_no']);
        
        if($Data == 'ok'){
            
            $secret = array( 'function' => 'lateFeeData', 'data' => $_Data, 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Installment/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
                    
            return response()->json(['type'=> 'success']);
        }else{
            return response()->json(['type'=> 'fail']);
        }
    }
    
    //202501 分期規則不知，暫停調整_提前結案
    public function closeOut(Request $request){
        
        $input = $request->all();
        
        $_Info = $this->modInstallment->getDataByOrderNO($input['order_no']);
        
        $_Datas = [];
        
        $_Datas['id']               = $_Info['id'];
        $_Datas['info']['status']   = 2;
                    
        $Data = $this->modInstallment->updateData($_Datas);
        
        if($Data == 'ok'){
            
            $secret = array( 'function' => 'closeOut', 'data' => $_Datas, 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Installment/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
                
            return response()->json(['type'=> 'success']);
        }else{
            return response()->json(['type'=> 'fail']);
        }
    }
    
}