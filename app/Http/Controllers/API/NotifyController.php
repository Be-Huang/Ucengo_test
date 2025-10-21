<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

use App\Http\Controllers\User\View\CommonController;

use DB;
use Log;
use ECPay_AllInOne;
use ECPay_PaymentMethod;

use app;

class NotifyController extends Controller
{
    function __construct(){
        parent::__construct();
    }
    
    // function notify(){
        
    //     $obj = new ECPay_AllInOne();
        
    //     //服務參數
    //     $obj->ServiceURL = "https://payment-stage.ecpay.com.tw/Cashier/QueryTradeInfo/V5";   //服務位置
    //     $obj->HashKey = "5294y06JbISpM5x9";                                           //測試用Hashkey，請自行帶入ECPay提供的HashKey
    //     $obj->HashIV = "v77hoKGq4kWxNNIS";                                           //測試用HashIV，請自行帶入ECPay提供的HashIV
    //     $obj->MerchantID = "2000132";                                                     //測試用MerchantID，請自行帶入ECPay提供的MerchantID
    //     $obj->EncryptType = '1';                                                           //CheckMacValue加密類型，請固定填入1，使用SHA256加密
    //     $obj->TimeStamp = time();
        
    //     $obj->Query['MerchantTradeNo'] = '2301051672897366001';          //訂單編號
        
    //     $html = $obj->QueryTradeInfo();
        
    //     print_r($html);
                
    //     // echo $html;
    // }
    
    //綠界產生訂單回傳
    function payRecord(Request $request){
        
        $input = $request->all();
        
        $order_no = substr($input['MerchantTradeNo'], 0, -8); 
        
        $orderData = $this->modOrder->getDataByOrderNO($order_no);
        
        if($orderData['payment_type'] == 1){//分期付款
            
            $Data['period'] = (Int)substr($input['MerchantTradeNo'], -3); 
        
            $InsData = $this->modInstallmentDetail->getDataByOrderNo($order_no,$Data['period']);  
            
            $Data['id'] = $InsData['id'];
            
            $Data['ecpay_info'] = json_encode($input,JSON_UNESCAPED_UNICODE);
            
            $Save = $this->modInstallmentDetail->updateData($Data);
            
            if($Save == 'ok'){
                
                $secret = array( 'function' => 'payRecord', 'data' => $Data, 'datetime' => date("Y-m-d H:i:s"));
            
                $filename = "Logs/API/Notify/Log_".date("Y-m-d");
                cxcore_logs(public_path($filename), print_r( $secret, 1 ));
                
                $_Data['order_id'] = $order_no.substr($input['MerchantTradeNo'], -3);
                $_Data['o_id'] = $InsData['id'];
                
                return view('user.returnToBill', compact('_Data'));
            }else{
                abort(403);
            }
        }else{//直購
            
            $directData = $this->modDirect->getDataByOrderNo($order_no);
            
            $Data['id'] = $directData['id'];
            
            $Data['ecpay_info'] = json_encode($input,JSON_UNESCAPED_UNICODE);
            
            $Save = $this->modDirect->updateData($Data);
            
            if($Save == 'ok'){
                
                $secret = array( 'function' => 'payRecord', 'data' => $Data, 'datetime' => date("Y-m-d H:i:s"));
            
                $filename = "Logs/API/Notify/Log_".date("Y-m-d");
                cxcore_logs(public_path($filename), print_r( $secret, 1 ));
                
                $_Data['order_id'] = $order_no.substr($input['MerchantTradeNo'], -3);
                $_Data['o_id'] = $orderData['id'];
                
                return view('user.returnToBill', compact('_Data'));
            }else{
                abort(403);
            }
        }
        
        
    }
    
    //綠界繳費回傳
    function payReturn(Request $request){
        
        $input = $request->all();
        
        $Data = [];
        
        if($input){
            
            $order_no = substr($input['MerchantTradeNo'], 0, -8); 
            
            $orderData = $this->modOrder->getDataByOrderNO($order_no);
            
            
            
            if($orderData['payment_type'] == 1){
                
                $Data['period'] = (Int)substr($input['MerchantTradeNo'], -3); 
            
                $InsData = $this->modInstallmentDetail->getDataByOrderNo($order_no,$Data['period']);    
                
                $Data['id'] = $InsData['id'];
                
                if($input['RtnCode'] == 1){
                    
                    $Data['payment_date']   = date('Y-m-d',strtotime($input['PaymentDate']));
                    $Data['payment']        = $input['TradeAmt'];
                    $Data['ecpay_return']   = json_encode($input,JSON_UNESCAPED_UNICODE);
                    
                    $Save = $this->modInstallmentDetail->updateData($Data);
                    
                    $Info = $this->modInstallment->getDataByOrderNO($order_no);
                    
                    $paid = 0;
                    $unpaid = 0;
                    $period = 0;
                    $remain = 0;
                    
                    $InstallmentData = $this->modInstallment->getDataByOID($Info['o_id']);
                        
                    $unpaid = $Info['price_total'];
                    $remain = $Info['period'];
                    
                    foreach ($InstallmentData as $_val) {
                    
                        $paid = $paid + $_val['payment'];
                        
                        if($_val['monthly_pay'] == $_val['payment'] && $_val['payment'] != NULL){
                            $period = $period + 1;
                            $remain = $remain - 1;
                        }
                    }
                    
                    $unpaid = $unpaid - $paid;
                    
                    if($unpaid == 0 && $remain == 0){
                        
                        $_Data = [];
                        $_Data['id'] = $Info['id'];
                        $_Data['info']['status'] = 1;
                        
                        $this->modInstallment->updateData($_Data);
                        
                        $secret = array( 'function' => 'payReturn', 'InstallmentData' => $_Data, 'datetime' => date("Y-m-d H:i:s"));
            
                        $filename = "Logs/API/Notify/Log_".date("Y-m-d");
                        cxcore_logs(public_path($filename), print_r( $secret, 1 ));
                    }
                    
                    if($Save == 'ok'){
                        
                        $secret = array( 'function' => 'payReturn', 'data' => $Data, 'datetime' => date("Y-m-d H:i:s"));
            
                        $filename = "Logs/API/Notify/Log_".date("Y-m-d");
                        cxcore_logs(public_path($filename), print_r( $secret, 1 ));
                    }
                    
                    echo '1|OK';
                }
                
            }else{
                
                if($input['RtnCode'] == 1){
                    
                    $DirectData = $this->modDirect->getDataByOrderNo($order_no);
                    
                    $Data['id']             = $DirectData['id'];
                    $Data['payment_date']   = date('Y-m-d',strtotime($input['PaymentDate']));
                    $Data['payment']        = $input['TradeAmt'];
                    $Data['ecpay_return']   = json_encode($input,JSON_UNESCAPED_UNICODE);
                    
                    
                    $Save = $this->modDirect->updateData($Data);
                    
                    if($Save == 'ok'){
                        
                        $secret = array( 'function' => 'payReturn', 'data' => $Data, 'datetime' => date("Y-m-d H:i:s"));
            
                        $filename = "Logs/API/Notify/Log_".date("Y-m-d");
                        cxcore_logs(public_path($filename), print_r( $secret, 1 ));
                    }
                    
                    echo '1|OK';
                }
            }
            
        }
        
    }
}