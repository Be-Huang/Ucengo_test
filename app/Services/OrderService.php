<?php

namespace App\Services;

use App\Repositories\{ContractRepository,InstallmentRepository,OrderRepository,DeliveryRepository,ProductRepository,LanguagesRepository,ReturnRepository,ReviewRepository};
use Log;
use Storage;
use Session;

final class OrderService
{
    /**
     * 建構
     */
    public function __construct(
        public ContractRepository $contractRepository,
        public InstallmentRepository $installmentRepository,
        public OrderRepository $orderRepository,
        public DeliveryRepository $deliveryRepository,
        public ProductRepository $productRepository,
        public LanguagesRepository $languagesRepository,
        public ReturnRepository $returnRepository,
        public ReviewRepository $reviewRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getDataByPaginate(array $array)
    {
        $result = $this->orderRepository->getDataByPaginate($array,30);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        foreach ($result as $val) {
            $val->create_at = date('Y-m-d H:i:s',strtotime($val->created_at));
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'list' => $result
        ];
    }
    
    public function getFrontData(array $array)
    {
        $search = array();
        
        $search['orderStatus'] = $array['orderStatus'];
        $search['m_id'] = $array['m_id'];
        $search['date_start'] = $array['date_start'];
        $search['date_end'] = $array['date_end'];
        
        $MainLang = $this->languagesRepository->getDataByMain();
        
        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $result = $this->orderRepository->getDataByPaginate($search,15);
        
        foreach ($result as $value) {
            
            $value->created = date('Y-m-d',strtotime($value->created_at));
            
            $value->reply = json_decode($value->reply);
        }
        
        $totalPages = $result->lastPage();
        $ary_page = [];
        
        for($i=0; $i < $totalPages; $i++){
            array_push($ary_page,$i+1);
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'list' => $result,
            'ary_page' => $ary_page
        ];
        
    }
    
    // 後台Info
    public function getInfo(string $id, int $lang_id)
    {
        $Info = $this->orderRepository->getDataByID($id);
        
        if(!$Info){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $detail = $this->orderRepository->getDetailDataByOID($Info['id']);
        
        if(!$detail){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
    
        $ary_receiver = json_decode($Info['receiverData'],1);
        
        foreach ($detail as $value) {
            $ary_name[] = json_decode($value['name'],1);
            $ary_attr[] = json_decode($value['attributeData'],1);
        }
        
        foreach($ary_name as $k => $item){
            foreach ($item as $val) {
                
                if($val['lang_id'] == $lang_id){
                    $detail[$k]['product_name'] = $val['name'];
                }
            }
        }
        
        foreach ($ary_attr as $k => $item) {
            foreach ($item as $val) {
                
                if($val['lang_id'] == $lang_id){
                    $detail[$k]['attribute'] = $val['name'];
                }
            }
        }
        
        if($Info['type'] >= 3 ){
            $Info['_reply'] = json_decode($Info['reply']);
            $Info['reply'] = '';
        }else{
            $Info['_reply'] = '';
            $Info['reply'] = '';
        }
        
        if($Info['price_type'] == 1){
            $Info['period'] = $Info['period_review'];
        }
        
        if($Info['email'] == null){
            $Info['email'] = '-';
        }
        
        if($Info['current_tel'] == null){
            $Info['current_tel'] = '-';
        }
        
        if($ary_receiver != null){
            $Info['receiver_name'] = $ary_receiver['receiver_name'];
            $Info['receiver_phone'] = $ary_receiver['receiver_phone'];
            $Info['receiver_tel'] = $ary_receiver['receiver_tel'];
            $Info['receiver_county'] = $ary_receiver['receiver_county'];
            $Info['receiver_district'] = $ary_receiver['receiver_district'];
            $Info['receiver_addr'] = $ary_receiver['addr'];
            $Info['receiver_has_taxID'] = $ary_receiver['has_taxID'];
            $Info['receiver_need_carrier'] = $ary_receiver['need_carrier'];
            
            if($ary_receiver['need_carrier'] == 1){
                $Info['receiver_carrier'] = $ary_receiver['carrier'];
            }else{
                $Info['receiver_carrier'] = '';
            }
            
            if($ary_receiver['has_taxID'] == 1){
                $Info['receiver_taxID'] = $ary_receiver['taxID'];
                $Info['receiver_company'] = $ary_receiver['company'];
            }else{
                $Info['receiver_taxID'] = '';
                $Info['receiver_company'] = '';
            }
            
            if(isset($ary_receiver['remark'])){
                $Info['receiver_remark'] = $ary_receiver['remark'];
            }else{
                $Info['receiver_remark'] = '-';
            }
            
            if($ary_receiver['receiver_tel'] == null){
                $Info['receiver_tel'] = '-';
            }
            
        }else{
            $Info['receiver_name'] = '-';
            $Info['receiver_phone'] = '-';
            $Info['receiver_tel'] = '-';
            $Info['receiver_county'] = '-';
            $Info['receiver_district'] = '';
            $Info['receiver_addr'] = '';
            $Info['receiver_has_taxID'] = '-';
            $Info['receiver_taxID'] = '-';
            $Info['receiver_company'] = '-';
            $Info['receiver_remark'] = '-';
        }
        
        $_appendix = json_decode($Info['image']);
        
        if(isset($_appendix->signature)){
            $Info['img_signature'] = $this->base_url.'/showOrder?order='.$Info['order_no'].'&key=signature';
        }else{
            $Info['img_signature'] = '';
        }
        
        $DirectData = array();
        
        if($Info['payment_type'] == 2){
            $DirectData = $this->orderRepository->getDirectDataByOrderNo($Info['order_no']); 
        }
        
        $DeliveryData = $this->deliveryRepository->getDetailService();
        
        if(!$DeliveryData)
        {
            $DeliveryData = [];
        }
        
        $ReturnData = $this->returnRepository->getDataByOID($Info['id']);
        
        if(!$ReturnData)
        {
            $ReturnData = [];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $Info,
            'Detail'=> $detail, 
            'DirectData' => $DirectData,
            'DeliveryData' => $DeliveryData,
            'ReturnData' => $ReturnData
        ];
    }
    
    // 前台Info
    public function getFrontInfo(array $array)
    {
        $Lang = Session::get('user_lang');
        
        $search = array();
        
        $search['m_id'] = $array['m_id'];
        
        $MainLang = $this->languagesRepository->getDataByMain();
        
        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $nowTime = strtotime(date('Y-m-d H:i:s'));
        
        $Info = $this->orderRepository->getDataByOrderNO($array['order_no'],$search); 
        
        $Info['created'] = date('Y-m-d',strtotime($Info['created_at']));
        $diff = $nowTime - strtotime($Info['freight_date']);
        // 退貨期限
        $Info['return_period'] = floor($diff / 86400);
        
        $Detail = $this->orderRepository->getDetailDataByOID($Info['id']);
        
        foreach ($Detail as $k => $val) {
            
            $ProductData = $this->productRepository->getDataByID($val['p_id']);
            
            $ary_name = json_decode($val['name']);
            $ary_attribute = json_decode($val['attributeData']);
                
            foreach ($ary_name as $item) {
                    
                if($item->lang_id == $MainLang['id']){
                        
                    $Detail[$k]['p_name'] = $item->name;
                }
                    
                if($item->lang_id == $Lang){
                        
                    $Detail[$k]['p_name'] = $item->name;
                }
            }
        
            foreach ($ary_attribute as $item) {
                    
                if($item->lang_id == $MainLang['id']){
                        
                    $Detail[$k]['attribute'] = $item->name;
                }
                //若商品有設置該語系則取代之，否則顯示預設語系
                if($item->lang_id == $Lang){
                        
                    $Detail[$k]['attribute'] = $item->name;
                }
            }
        
            $productInfo = $this->productRepository->getDataByID($val['p_id']);
            
            $ary_image = json_decode($productInfo['image']);
            
            foreach($ary_image as $_keys => $_val){
                            
                if($_val->main == 1){
                    $Detail[$k]['src'] = $this->base_url.'/show?product='.$productInfo['product_no'].'&key='.$_keys;
                }
            }
            
            if($val['pc_id'] != 0){
                
                $Combinations = $this->productRepository->getCombinationDataByID($val['pc_id']);
                    
                if(!$Combinations){
                    return [
                        'status' => false,
                        'message' => '請求失敗3'
                    ];
                }
                        
                $Detail[$k]['original_price'] = $ProductData['price'] + $Combinations['difference'];
                $Detail[$k]['discounted_price'] = $ProductData['discounted_price'] + $Combinations['difference'];
                        
                $CombinationData = $this->productRepository->getCombinationNameByID($val['pc_id'],$Lang);
                        
                if(!$CombinationData){
                            
                    $CombinationData = $this->productRepository->getCombinationNameByID($val['pc_id'],$MainLang['id']);
                            
                    if(!$CombinationData){
                        return [
                            'status' => false,
                            'message' => '請求失敗'
                        ];
                    }
                }
                    
                $Detail[$k]['Combination'] = $CombinationData;
                
            }else{
                
                $Detail[$k]['original_price'] = $ProductData['price'];
                $Detail[$k]['discounted_price'] = $ProductData['discounted_price'];
                $Detail[$k]['Combination'] = new \stdClass();
            }
            
            $reviewData = $this->reviewRepository->getDataByOID($Detail[$k]['o_id'],$Detail[$k]['p_id']);
            
            $Detail[$k]['reviewData'] = $reviewData;
            
            if(!$reviewData){
                $Detail[$k]['reviewData'] = new \stdClass();
            }
            
        }
        
        $paid = 0;
        $unpaid = 0;
        $period = 0;
        $remain = 0;
        $late_fee = 0;
        $installment_status = 0;
        $installment = array();
        
        $InstallmentData = $this->installmentRepository->getDataByOID($Info['id']); 
        $DirectData = array();
       
        if($InstallmentData){
            
            if($Info['interest_type_review'] == 2){
                $interest = ((int)$Info['price_review'] * (float)$Info['interest_review']) / 100;
            }else{
                $interest = $Info['interest_review'];
            }
            
            $unpaid = $Info['price_review'] + $interest + $Info['shipping_fee'];
            $remain = $InstallmentData[0]['period'];
                
            foreach ($InstallmentData as $_val) {
                    
                $paid = $paid + $_val['payment'];
                
                if($_val['monthly_pay'] == $_val['payment'] && $_val['payment'] != NULL){
                    $period = $period + 1;
                    $remain = $remain - 1;
                }
                
                $late_fee = $late_fee + $_val['late_fee'];
                
                $installment_status = $_val['status'];
            }
            
            $unpaid = $unpaid - $paid;
            
            $Info['paid'] = $paid;
            $Info['unpaid'] = $unpaid;
            $Info['_period'] = $period;
            $Info['remain'] = $remain;
            $Info['late_fee'] = $late_fee;
            $Info['installment_status'] = $installment_status;
            
            $i_id = $InstallmentData[0]['id'];
        
            $installment = $this->installmentRepository->_getDetailDataByPaginate($i_id);
            
            foreach($installment as $val){
                $val->customize_id = $Info['order_no'].str_pad($val->period ,3,'0',STR_PAD_LEFT);
                
                if($val->payment == NULL){
                    $val->payment = 0;
                }
                
                $val->write_off_image = NULL;
                
                if($val->write_off_type > 1){
                    
                    $WriteOff = json_decode($val->write_off_Info);  
                    
                    $val->write_off_image = $this->base_url.'/showIns?order='.$Info['order_no'].'&period='.$val->period.'&type=image';
                }
            }
        }else{
            
            $DirectData = $this->orderRepository->getDirectDataByOrderNo($Info['order_no']); 
        }
        
        $PurchaseData = $this->orderRepository->getPurchaseDataByOID($Info['id']);
        
        if(!$PurchaseData)
        {
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $returnData = $this->returnRepository->getDataByOID($Info['id']);
        
        if(!$returnData)
        {
            $returnData = [];
        }
        
        return [
            'status' => true,
            'message' => '更新成功',
            'Info'=> $Info ,
            'Detail'=> $Detail ,
            'installment' => $installment , 
            'DirectData' => $DirectData ,
            'PurchaseData' => $PurchaseData,
            'ReturnData' => $returnData
        ];
    }
    
    public function getReturnData(array $array)
    {
        $Lang = Session::get('user_lang');
        
        $search = array();
        
        $search['m_id'] = $array['m_id'];
        
        $MainLang = $this->languagesRepository->getDataByMain();
        
        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $ReturnData = $this->contractRepository->getData();
        
        $DeliveryData = $this->deliveryRepository->getDetailService();
        
        return [
            'status' => true,
            'message' => '更新成功',
            'ReturnData' => $ReturnData ,
            'DeliveryData' => $DeliveryData
        ];
    }
    
    public function saveData(array $array)
    {
        $Strings='0123456789ABCDEFGHJKMNPQRSTUVWXYZ';
        $alphabet = 'ABCDEFGHJKMNPQRSTUVWXYZ';
        
        $array['customize_id'] =  substr(str_shuffle($alphabet), 0, 3).date('ymd').substr(str_shuffle($Strings), 0, 3);
        
        $IDImageArray = '';
        if($array['image'] != ""){
            $origin_image = base64ToImage2($array['image']);
                
            $directory = "carousel/".$array['customize_id']."/";
            $filename = $array['customize_id']."_".time().".png";
                    
            $status = Storage::disk('public')->put('carousel/'.$array['customize_id'].'/'.$filename, $origin_image);
                    
            if(!$status){
                return response()->json(['status' => false, 'message' => '上傳失敗']);
            }
                    
            $IDImageArray = $directory.$filename;
            
        }
        
        $array['image'] = json_encode($IDImageArray,JSON_UNESCAPED_UNICODE);
        
        $result = $this->carouselRepository->saveData($array);
        
        if($result == 'bad'){
            
            return [
                'status' => false,
                'message' => '新增失敗',
            ];
        }
        
        return [
            'status' => true,
            'message' => '新增成功',
            'data' => $array
        ];
    }
    
    public function updateData(array $array)
    {
        $OrderInfo = $this->orderRepository->getDataByID($array['id']);
        
        if(!$OrderInfo){
            
            return [
                'status' => false,
                'message' => '請求失敗',
            ];
        }
        
        $reply = json_decode($OrderInfo['reply']);
        
        if($OrderInfo['reply'] != null){
            
            if($array['reply'] != ''){
                $reply = $reply.'<br/>';
            }
            
        }else{
            $reply = null;
        }
        
        if($array['reply'] != ''){
            $reply = $reply.date('Y-m-d H:i:s').'|'.$array['reply'];
        
            $reply = str_replace('\r\n','<br/>',$reply);
        }
        
        $array['reply'] = $reply;  
        
        $total = 0;
        
        $_Data = [];
        $_Data['id']                    = $array['id'];
        $_Data['payment_status']        = $array['payment_status'];
        $_Data['delivery']              = $array['delivery'];
        $_Data['status']                = $array['status'];
        
        if($reply != null){
            $_Data['reply']             = json_encode($reply,JSON_UNESCAPED_UNICODE);
        }
        
        $_Data['price_review']          = $array['price_review'];
        $_Data['interest_review']       = $array['interest_review'];
        $_Data['interest_type_review']  = $array['interest_type_review'];
        $_Data['delivery_freight']      = $array['delivery_freight'];
        $_Data['freight_no']            = $array['freight_no'];
        
        if($_Data['status'] == 3){
            $_Data['freight_date']      = date('Y-m-d H:i:s');
        }
        
        $result = $this->orderRepository->updateData($_Data); 
        
        if($result == 'bad'){
            
            return [
                'status' => false,
                'message' => '更新失敗',
            ];
        }
        
        // 202501 細項審核價格調整(分期用) 因規則不確定，暫停修正 START
        
        $_Detail = [];
        // $_Detail['id']                  = $array['detail']['id'];
        // $_Detail['price_review']        = $array['detail']['price_review'];
            
        // $DetailData = $this->orderRepository->updateOrderDetailData($_Detail);
        
        // if($DetailData == 'bad'){
            
        //     return [
        //         'status' => false,
        //         'message' => '更新失敗',
        //     ];
        // }
        
        // 202501 細項審核價格調整(分期用) 因規則不確定，暫停修正 END
        
        $_Ins = [];
        
        // 審核通過，分期資料更新
        if($_Data['status'] == 1 && $array['payment_type'] == 1){
        
            $InsInfo = $this->orderRepository->getInstallmentDataByOID($array['id']);
                    
            $_Ins['id']                  = $InsInfo['id'];
            $_Ins['period_review']       = $array['period_review'];
            $_Ins['monthly_payment']     = $array['monthly_payment'];
            $_Ins['down_payment']        = $array['down_payment'];
                    
            $InsData = $this->orderRepository->updateOrderInstallmentData($_Ins);
            
            if($InsData == 'bad'){
                
                return [
                    'status' => false,
                    'message' => '更新失敗',
                ];
            }
        }
        
        $_IData = [];
        $I_Detail = [];
        
        // 狀態轉備貨中，產生分期帳單
        if($_Data['status'] == 3){
            
            if($array['payment_type'] == 1){
                // $total = (int)$array['price_review'] + (int)$array['interest_review'];
                
                if($array['interest_type_review'] == 2){
                    $interest = ((int)$array['price_review'] * (float)$array['interest_review']) / 100;
                }else{
                    $interest = $array['interest_review'];
                }
                
                $total = (int)$array['price_review'] + (int)$interest + (int)$OrderInfo['shipping_fee'];
                            
                $_IData['o_id']               = $array['id'];
                $_IData['status']             = 0;
                $_IData['payment_type']       = $array['payment_type'];
                $_IData['payment_status']     = $array['payment_status'];
                $_IData['delivery']           = $array['delivery'];
                $_IData['insurance']          = $array['insurance'];
                $_IData['period']             = $array['period_review'];
                $_IData['price_total']        = $total;
                $_IData['is_delete']          = 0;
                
                $IData = $this->InstallmentRepository->createData($_IData);
                
                if($IData == 'bad'){
                
                    return [
                        'status' => false,
                        'message' => '更新失敗',
                    ];
                }
                        
                $date = date('Y-m-d');
                $y = date('Y',strtotime($date));
                $m = date('m',strtotime($date));
                $d = date('d',strtotime($date));
                        
                $ary_m = ['01','03','05','07','08','10','12'];
                                
                for($i=0; $i< $array['period_review']; $i++){
                            
                    if($i == 0){
                        //頭期款
                        $monthly_pay = (int)$OrderInfo['down_payment'] + (int)$OrderInfo['shipping_fee'];
                    }else{
                        $monthly_pay = $OrderInfo['monthly_payment'];
                    }
                                            
                    $_i = $i+1;
                    $_y = $y;
        	        $_m = str_pad($m+$_i, 2, "0", STR_PAD_LEFT); //第N期月份
        	                
        	        if($_m >24){ //超過24則減除
                        $_m = str_pad($_m-24, 2, "0", STR_PAD_LEFT);
                    	$_y = $y+2;
                	}elseif($_m > 12){ //超過12則減除
                    	$_m = str_pad($_m-12, 2, "0", STR_PAD_LEFT);
                    	$_y = $y+1;
                	}
                        	
                    if($_y%4 == 0){ //閏年
                        if(in_array($_m,$ary_m)){ //大月
                    		$_date = date('Y-m-d',strtotime($date.'+'.$_i.'months'));
                		}elseif($_m == 2){ //閏年二月
                    		if($d >= 29){
                    			$_d = $d-29;
                    			$_date = date('Y-m-d',strtotime($date.'+'.$_i.'months-'.$_d.'days')).'|';
                    		}else{
                    			$_date = date('Y-m-d',strtotime($date.'+'.$_i.'months')).'|';
                    		}
                		}else{ //小月
                			if($d >= 30){
                    			$_d = $d-30;
                    			$_date = date('Y-m-d',strtotime($date.'+'.$_i.'months-'.$_d.'days')).'|';
                        	}else{
                        		$_date = date('Y-m-d',strtotime($date.'+'.$_i.'months')).'|';
                    		}
                		}
                	}else{ //閏年以外
                		if(in_array($_m,$ary_m)){ //大月
                			$_date =  date('Y-m-d',strtotime($date.'+'.$_i.'months'));
                        }elseif($_m == 2){ //非閏年二月
                    	    if($d >= 28){
                				$_d = $d-28;
                				$_date = date('Y-m-d',strtotime($date.'+'.$_i.'months-'.$_d.'days')).'|';
                			}else{
                				$_date = date('Y-m-d',strtotime($date.'+'.$_i.'months')).'|';
                    		}
                        }else{ //小月
                    		if($d >= 30){
                				$_d = $d-30;
                				$_date = date('Y-m-d',strtotime($date.'+'.$_i.'months-'.$_d.'days')).'|';
                			}else{
                    			$_date = date('Y-m-d',strtotime($date.'+'.$_i.'months')).'|';
                    		}
                    	}
                    }
                                            
                    $I_Detail[] = [
                            'installment_id' => $IData,
                            'period' => $_i,
                            'monthly_pay' => $monthly_pay,
                            'deadline' => $_date,
                            'payment_date' => NULL,
                            'payment' => NULL,
                            'late_fee' => 0,
                            'write_off_type' => 0,
                            'is_delete' => 0,
                            'created_at' => date('Y-m-d H:i:s'),
                            'updated_at' => NULL,
                    ];
                }
                                
                DB::table('installment_detail')->insert($I_Detail);
                
            }
        }
        
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $_Data, 
            'Detaildata' => $_Detail, 
            'OrderInsdata' => $_Ins,
            'installment' => $_IData, 
            'installment_detail' => $I_Detail,
        ];
    }
    
    public function changeLife($id,$is_life)
    {
        $array = [];
        $array['id']            = $id;
        $array['is_life']       = $is_life;
        
        $result = $this->carouselRepository->updateData($array); 
        
        if($result == 'bad'){
            
            return [
                'status' => false,
                'message' => '更新失敗',
            ];
        }
        
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $array
        ];
    }
    
    public function deleteData($id)
    {
        $array = [];
        $array['id']                = $id;
        $array['is_delete']         = 1;
        
        $result = $this->carouselRepository->updateData($array); 
        
        if($result == 'bad'){
            
            return [
                'status' => false,
                'message' => '更新失敗',
            ];
        }
        
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $array
        ];
    }
    
    public function saveReturnData(array $array)
    {
        $Lang = Session::get('user_lang');
        
        $search = array();
        
        $search['m_id'] = $array['m_id'];
        
        $MainLang = $this->languagesRepository->getDataByMain();
        
        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $result = $this->returnRepository->saveReturnData($array);
        
        if($result == 'bad'){
            
            return [
                'status' => false,
                'message' => '新增失敗',
            ];
        }
        
        return [
            'status' => true,
            'message' => '新增成功',
            'data' => $array
        ];
    }
}