<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\OrderService;

use Validator;
use Auth;
use DB;
use Log;
use Session;
use Storage;

use ECPay_AllInOne;
use ECPay_PaymentMethod;

class OrderController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public OrderService $orderService
    )
    {
        parent::__construct();
        $this->base_url = url('/');
        
    }
    
    public function getData(Request $request){
        
        $input = $request->all();
        
        $AuthData = Auth::guard('user')->user();
        
        // <!--$AuthData['id'] = 1;-->
        $input['m_id'] = $AuthData['id'];
        
        $result = $this->orderService->getFrontData($input);
        
        return response()->json($result);
    }
    
    public function getInfo(Request $request){
        
        $input = $request->all();
        
        $AuthData = Auth::guard('user')->user();
        
        // $AuthData['id'] = 1;
        $input['m_id'] = $AuthData['id'];
        
        $result = $this->orderService->getFrontInfo($input);
        
        return response()->json($result);
    }
    
    // 停用
    public function getDirectCode(Request $request){
        
        $input = $request->all(); Log::info(print_r($input,1));
        
        $orderData = $this->modOrder->getDataByID($input['id']);
        
        $Data = $this->modDirect->getDataByOrderNo($orderData['order_no']); 
        
        $direct_pay = (int)$Data['direct_pay'];
        
        $dateDiff = date('Y-m-d').' 00:00:00';
        
        $Data['datediff'] = round((strtotime($Data['deadline'])-strtotime($dateDiff))/3600/24); 
        
        $deadlineDiff = 3;
        
        $Strings='0123456789abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ';
        
        $obj = new ECPay_AllInOne();
        
        //服務參數
        $obj->ServiceURL = "https://payment-stage.ecpay.com.tw/Cashier/AioCheckOut/V5";     //服務位置
        $obj->HashKey = "5294y06JbISpM5x9";                                                 //測試用Hashkey，請自行帶入ECPay提供的HashKey
        $obj->HashIV = "v77hoKGq4kWxNNIS";                                                  //測試用HashIV，請自行帶入ECPay提供的HashIV
        $obj->MerchantID = "2000132";                                                       //測試用MerchantID，請自行帶入ECPay提供的MerchantID
        $obj->EncryptType = '1';                                                            //CheckMacValue加密類型，請固定填入1，使用SHA256加密
    
        $MerchantTrade = $Data['order_no'].'-直購帳單';
        $tradeTime = date('Y/m/d H:i:s');
                
        //基本參數(請依系統規劃自行調整)
        // Log::info("['payReturn Url'] => " . route('api.payReturn.payReturn'));
        $obj->Send['ReturnURL'] = route('API.pay.payReturn');                                                       //付款完成通知回傳的網址
        $obj->Send['MerchantTradeNo'] = $Data['order_no'].substr(str_shuffle($Strings), 0, 8);                      //訂單編號
        $obj->Send['MerchantTradeDate'] = $tradeTime;                                                               //交易時間
        $obj->Send['TotalAmount'] = $direct_pay;                                                                     //交易金額
        $obj->Send['TradeDesc'] = '(訂單編號:'.$Data['order_no'].')';                                               //交易描述
                
        switch ($orderData['payment_status']) {
            case '1':
                $obj->Send['ChoosePayment'] = "BARCODE";                                                            //付款方式:Barcode
                $obj->SendExtend['StoreExpireDate'] = $deadlineDiff;                                                //繳費期限 (預設3天，最長60天，最短1天)
                
                $obj->Send['Desc_1'] = "TEST";
                $obj->Send['Desc_2'] = "TEST";
                $obj->Send['Desc_3'] = "TEST";
                $obj->Send['Desc_4'] = "TEST";
                break;
            case '2':
                $obj->Send['ChoosePayment'] = "ATM";                                                                //付款方式:ATM
                $obj->SendExtend['ExpireDate'] = $deadlineDiff;  
                break;
        }
                
        $obj->SendExtend['PaymentInfoURL'] = route('API.pay.record');                                               //伺服器端回傳付款相關資訊。
        $obj->SendExtend['ClientRedirectURL'] = route('API.pay.record');                                            //綠界跳回導向
                
        // 訂單的商品資料
        array_push($obj->Send['Items'], array('Name' => $MerchantTrade, 'Price' => (int)$direct_pay,
        'Currency' => "元", 'Quantity' => (int)"1", 'URL' => "www"));
                
        // Log::info(print_r($obj,1));
        //產生訂單(auto submit至ECPay)
        $html = $obj->CheckOut();
                
        echo $html;
    }
    
    // 停用
    public function getPayInfo(Request $request){
        
        $input = $request->all();
        
        $order_no = substr($input['period'], 0, 12);
        
        $orderData = $this->modOrder->getDataByOrderNO($order_no);
        
        if($orderData['payment_type'] == 1){
            
            $detail_id = substr($input['period'], -3);
        
            $Info = $this->modInstallmentDetail->getDataByOrderNo($order_no,$detail_id,-1);
            
        }else{
            $Info = $this->modDirect->getDataByOrderNo($order_no);
            $Info['payment_status'] = $orderData['payment_status'];
        }
        
        $EcpayInfo = json_decode($Info['ecpay_info']);
            
        //1:超商條碼 2:ATM
        if($Info['payment_status'] == 1){
            $Info['barcode1'] = $EcpayInfo->Barcode1;
            $Info['barcode2'] = $EcpayInfo->Barcode2;
            $Info['barcode3'] = $EcpayInfo->Barcode3;
        }elseif($Info['payment_status'] == 2){
            $Info['BankCode'] = $EcpayInfo->BankCode;
            $Info['vAccount'] = $EcpayInfo->vAccount;
        }
        
        
        return response()->json(['type'=> 'success' ,'Info'=> $Info]);
    }
}