<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Validator;
use Auth;
use DB;
use Log;
use Storage;

use ECPay_AllInOne;
use ECPay_PaymentMethod;

class InstallmentController extends Controller
{
    use HasFactory;
    
    public function __construct()
    {
        parent::__construct();
        // $this->AuthData = Auth::guard('user')->user();
        
    }
    
    public function getPayCode(Request $request){
        
        $input = $request->all();
        exit();
        
        $Data = $this->modInstallmentDetail->getDataByID($input['id']);
        
        $month_pay = (int)$Data['monthly_pay'] + (int)$Data['late_fee'];
        
        $dateDiff = date('Y-m-d').' 00:00:00';
        
        $Data['datediff'] = round((strtotime($Data['deadline'])-strtotime($dateDiff))/3600/24); 
        
        // Log::info(print_r($Data,1));
        
        // 到期日大於3天並小於等於10天 則按到期天數計算條碼到期日，反之則固定為3日（若過期則直接產生10天效期的條碼）
        // if($Data['datediff'] > 3 && $Data['datediff'] <= 10){
        //     $deadlineDiff = $Data['datediff'];
            
        // }elseif($Data['datediff'] >= 0 && $Data['datediff'] <= 3){
        //     $deadlineDiff = 3;
            
        // }elseif($Data['datediff'] < 0){
        //     $deadlineDiff = 10;
            
        // }else{
        //     return 'fail';
        // }
        
        $deadlineDiff = 3;
        
        $Strings='0123456789abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ';
        
        $obj = new ECPay_AllInOne();
        
        //服務參數
        $obj->ServiceURL = "https://payment-stage.ecpay.com.tw/Cashier/AioCheckOut/V5";     //服務位置
        $obj->HashKey = "5294y06JbISpM5x9";                                                 //測試用Hashkey，請自行帶入ECPay提供的HashKey
        $obj->HashIV = "v77hoKGq4kWxNNIS";                                                  //測試用HashIV，請自行帶入ECPay提供的HashIV
        $obj->MerchantID = "2000132";                                                       //測試用MerchantID，請自行帶入ECPay提供的MerchantID
        $obj->EncryptType = '1';                                                            //CheckMacValue加密類型，請固定填入1，使用SHA256加密
    
        $MerchantTrade = '第'.$Data['period'].'期分期帳單';
        $tradeTime = date('Y/m/d H:i:s');
                
        //基本參數(請依系統規劃自行調整)
        // Log::info("['payReturn Url'] => " . route('api.payReturn.payReturn'));
        $obj->Send['ReturnURL'] = route('API.pay.payReturn');                                                       //付款完成通知回傳的網址
        $obj->Send['MerchantTradeNo'] = $Data['order_no'].substr(str_shuffle($Strings), 0, 5).str_pad($Data['period'],3,'0',STR_PAD_LEFT); //訂單編號
        $obj->Send['MerchantTradeDate'] = $tradeTime;                                                               //交易時間
        $obj->Send['TotalAmount'] = $month_pay;                                                                     //交易金額
        $obj->Send['TradeDesc'] = '(訂單編號:'.$Data['order_no'].')';                                               //交易描述
                
        switch ($Data['payment_status']) {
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
        array_push($obj->Send['Items'], array('Name' => $MerchantTrade, 'Price' => (int)$Data['monthly_pay'],
        'Currency' => "元", 'Quantity' => (int)"1", 'URL' => "www"));
                
        // Log::info(print_r($obj,1));
        //產生訂單(auto submit至ECPay)
        $html = $obj->CheckOut();
                
        echo $html;
    }
    
}