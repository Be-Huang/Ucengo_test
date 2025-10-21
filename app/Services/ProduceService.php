<?php

namespace App\Services;

use App\Repositories\{AttributeRepository,CartRepository,CategoryRepository,ContractRepository,CouponRepository,DeliveryRepository,OrderRepository,MemberRepository,ProductRepository,LanguagesRepository,SystemRepository};
use Log;
use Storage;
use Session;
use DB;

final class ProduceService
{
    /**
     * 建構
     */
    public function __construct(
        public AttributeRepository $attributeRepository,
        public CartRepository $cartRepository,
        public CategoryRepository $categoryRepository,
        public ContractRepository $contractRepository,
        public CouponRepository $couponRepository,
        public DeliveryRepository $deliveryRepository,
        public OrderRepository $orderRepository,
        public MemberRepository $memberRepository,
        public ProductRepository $productRepository,
        public LanguagesRepository $languagesRepository,
        public SystemRepository $systemRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getDataByPaginate(array $array)
    {
        $result = $this->couponRepository->getDataByPaginate($array);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }

        $search = [];
        $search['lang_id'] = $array['lang_id'];
        
        $ary_category = $this->categoryRepository->_getData($search);
        
        if(!$ary_category){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        foreach ($ary_category as $k => $value) {
            
            $ary_name = $this->categoryRepository->_getNameByLangId($search['lang_id'],$value['id']);
            
            $ary_category[$k]['name'] = $ary_name['name']; 
        }
        
        $ary_product = $this->productRepository->getData($search);
        
        if(!$ary_product){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'list' => $result,
            'ary_category' => $ary_category,
            'ary_product' => $ary_product
        ];
    }
    
    public function getData(array $array)
    {
        $MainLang = $this->languagesRepository->getDataByMain();

        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $array['search']['lang_id'] = $MainLang['id'];
        
        $list = $this->productRepository->getDataByPaginate($array['search']);
        
        foreach ($list as $val) {
            $ary_img = json_decode($val->image);
            
            foreach ($ary_img as $k => $item) {
                
                if($item->main == 1){
                    $val->img = $this->base_url.'/show?product='.$val->product_no.'&key='.$k;
                }
            }
        }
        
        $ary_category = $this->categoryRepository->_getData($array['search']);
        
        return [
            'status' => true,
            'message' => '請求成功',
            'list'=> $list ,
            'ary_category'=> $ary_category
        ];
    }
    
    public function getInfo(array $array)
    {
        $MainLang = $this->languagesRepository->getDataByMain();

        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        if(Session::has('user_lang')){
            $search['lang_id'] = Session::get('user_lang');
        }else{
            $search['lang_id'] = $MainLang['id'];
        }
        
        $Info = $this->orderRepository->getDataByOrderNO($array['order_no']);
        $Detail = $this->orderRepository->getDetailDataByOID($Info['id']);
        $purchaser = $this->orderRepository->getPurchaseDataByOID($Info['id']);
        
        foreach ($Detail as $k => $val) {
            
            $ProductData = $this->productRepository->getDataByID($val['p_id']);
        
            $ary_image = json_decode($ProductData['image']);
            
            foreach ($ary_image as $_k => $_val) { 
                
                if($_val->main == 1){
                    $Detail[$k]['image'] = $this->base_url.'/show?product='.$ProductData['product_no'].'&key='.$_k;
                }
            }
            
            $ary_pname = $this->productRepository->getNameByPID($val['p_id']);
            
            foreach ($ary_pname as $item) {
                
                if($item['lang_id'] == $MainLang['id']){
                    $Detail[$k]['p_name'] = $item['name'];
                }
                
                if($item['lang_id'] == $search['lang_id']){
                    $Detail[$k]['p_name'] = $item['name'];
                }
            }
            
            $ary_attr = json_decode($val['attributeData']);
            
            foreach ($ary_attr as $item) {
                
                if($item->lang_id == $MainLang['id']){
                    $Detail[$k]['attr_name'] = $item->name;
                }
                
                if($item->lang_id == $search['lang_id']){
                    $Detail[$k]['attr_name'] = $item->name;
                }
            }
            
            // 分期
            if($Info['price_type'] == 1){
                $Detail[$k]['period_type'] = 1;
            }else{
                $Detail[$k]['period_type'] = 0;
            }
            
            //原始售價
            $Detail[$k]['original_price'] = $ProductData['price'];
            $Detail[$k]['discounted_price'] = $ProductData['discounted_price'];
            
            if($Detail[$k]['pc_id'] != 0){
                
                $CombinationData = $this->productRepository->getCombinationDataByID($Detail[$k]['pc_id']);
                
                if(!$CombinationData){
                    return [
                        'status' => false,
                        'message' => '請求失敗'
                    ];
                }
                
                $Detail[$k]['original_price'] = $ProductData['price'] + $CombinationData['difference'];
                $Detail[$k]['discounted_price'] = $ProductData['discounted_price'] + $CombinationData['difference'];
                
                $CombinationData = $this->productRepository->getCombinationNameByID($Detail[$k]['pc_id'],$search['lang_id']);
                
                if(!$CombinationData){
                    
                    $CombinationData = $this->productRepository->getCombinationNameByID($Detail[$k]['pc_id'],$MainLang['id']);
                    
                    if(!$CombinationData){
                        return [
                            'status' => false,
                            'message' => '請求失敗'
                        ];
                    }
                }
                
                $Detail[$k]['Combination'] = $CombinationData;
            }
        }
        
        $Contract = $this->contractRepository->getData();
        $SystemWallet = $this->systemRepository->getDataByChain($array['chain']);
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $Info, 
            'Detail' => $Detail, 
            'purchaser' => $purchaser, 
            'ProductData' => $ProductData, 
            'contract' => $Contract, 
            'systemWallet' => $SystemWallet
        ];
    }
    
    public function checkCoupon(array $array)
    {
        $Data = $this->couponRepository->getDataByCoupon($array['coupon']);
        $coupon = false;
        
        if($Data){
            
            $exception = json_decode($Data['exception'],1);
            
            foreach ($array['info'] as $value) {
                
                switch($Data['type']){
                    
                    case 1:
                        $coupon = true;
                        break;
                    case 2:
                        
                        $coupon = true;
                        
                        foreach ($exception as $item) 
                        {
                            if($item['id'] == $value['p_id'])
                            {
                                $coupon = false;
                            }
                        }
                        
                        break;
                    case 3:
                    
                        if($value['id'] == $Data['product_id'])
                        {
                            $coupon = true;
                        }
                        
                        break;
                }
                    
                if($coupon){
                    return [
                        'status' => true,
                        'message' => '請求成功',
                        'discount' => $Data['amount'],
                        'coupon_id' => $Data['id'],
                    ];
                }else{
                    
                    return [
                        'status' => false,
                        'message' => '請求失敗，無法使用',
                    ];
                }
            }
        }
        
        return [
            'status' => false,
            'message' => '請求失敗，無法使用',
        ];
    }
    
    public function checkProductStock(array $array)
    {
        $ary_product = $this->productRepository->getDataByID($array['p_id']);
        
        if(!$ary_product){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        if($ary_product['is_life'] == 0 && $ary_product['is_delete'] == 1){
            return [
                'status' => false,
                'message' => '已下架'
            ];
        }
        
        // 無組合判斷庫存
        if($ary_product['stock'] != -99){
            
            if($ary_product['stock'] == 0){
                return [
                    'status' => false,
                    'message' => '無庫存'
                ];
            }
        }else{
            
            $ary_productCombination = $this->productRepository->getCombinationDataByID($array['pc_id']);
            
            if(!$ary_productCombination){
                return [
                    'status' => false,
                    'message' => '請求失敗'
                ];
            }
            
            if($ary_productCombination['is_life'] == 0){
                return [
                    'status' => false,
                    'message' => '已下架'
                ];
            }
            
            if($ary_productCombination['stock'] == 0){
                return [
                    'status' => false,
                    'message' => '無庫存'
                ];
            }
        }
        
        return [
            'status' => true,
            'message' => '請求成功'
        ];
    }
    
    public function checkProduceOrderStock(array $detail)
    {
        foreach($detail as $item)
        {
            // 查詢庫存是否足夠
            $ProductStock = $this->productRepository->getCombinationDataByID($item['pc_id']);
            
            if(!$ProductStock){
                return [
                    'status' => false,
                    'message' => '請求失敗'
                ];
            }
                
            if($ProductStock['stock'] < $item['num'])
            {
                return [
                    'status' => false,
                    'message' => '庫存不足'
                ];
            }
        }
        
        return [
            'status' => true,
            'message' => '庫存足夠'
        ];
        
    }
    
    // 直接下單 停用
    public function produceOrder(int $m_id, array $array)
    {
        $Info = [];
        
        $discounted_price = 0;  //價格
        $fee = 0;               //服務費
        $interest = 0;          //利息
        $insurance = 0;         //對保費
        $shipping_fee = 0;      //運費
        
        $discounted_price = $array['info']['discounted_price'] * $array['info']['quantity'];
        $fee = $array['info']['fee'];
        $insurance = $array['info']['insurance'];
        // $shipping_fee = $array['info']['shipping_fee'];
        
        $DeliveryData = $this->deliveryRepository->getDataByFirst();
        
        if(!$DeliveryData){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
            
        if($discounted_price >= $DeliveryData['free_shipping'])
        {
            $shipping_fee = 0;
        }else{
            $shipping_fee = $DeliveryData['shipping_fee'];
        }
            
        
        if($array['periodData']['period'] != 0){
            $price_type = 1; //分期
        }else{
            $price_type = 2; //直購
        }
        
        $Strings='0123456789ABCDEFGHJKMNPQRSTUVWXYZ';
        $alphabet = 'ABCDEFGHJKMNPQRSTUVWXYZ';
        
        $order_no =  substr(str_shuffle($alphabet), 0, 3).date('ymd').substr(str_shuffle($Strings), 0, 3);
        
        //預設：區塊鏈交易繳費
        $payment_status = 0;
        
        $Info['order_no']                   = $order_no;
        $Info['chain']                      = ucwords(strtolower($array['info']['chain']));
        $Info['symbol']                     = $array['info']['symbol'];
        $Info['m_id']                       = $m_id;
        $Info['payment_status']             = $payment_status;
        $Info['payment_type']               = $price_type;
        $Info['delivery']                   = -99;
        $Info['type']                       = 1;
        $Info['status']                     = 0;
        $Info['price']                      = $discounted_price;
        $Info['price_review']               = $discounted_price;
        $Info['price_type']                 = $price_type;
        $Info['fee']                        = $array['info']['fee'];
        $Info['fee_type']                   = $array['info']['fee_type'];
        $Info['interest']                   = $array['periodData']['interest'];
        $Info['interest_type']              = $array['periodData']['interest_type'];
        $Info['interest_review']            = $array['periodData']['interest'];
        $Info['interest_type_review']       = $array['periodData']['interest_type'];
        $Info['insurance']                  = $array['info']['insurance'];
        $Info['shipping_fee']               = $array['info']['shipping_fee'];
        $Info['delivery_freight']           = -99;
        $Info['freight_no']                 = '';
        $Info['reply']                      = NULL;
        
        $Data = $this->orderRepository->saveData($Info);
        
        if($Data == 'bad'){
            
            return [
                'status' => false,
                'message' => '新增失敗'
            ];
        }
            
        $ary_lang = $this->languagesRepository->getData();
            
        if(!$ary_lang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $ary_name = [];
        $ary_attr = [];
            
        $MainLang = $this->languagesRepository->getDataByMain();

        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
            
        foreach($ary_lang as $key => $item){
                
            $productName = $this->productRepository->_getNameByPID($array['info']['id'],$item['id']);
                
            if($productName){
                $ary_name[$key]['name'] = $productName['name'];
                $ary_name[$key]['lang_id'] = $productName['lang_id'];
            }else{
                    
                $productName = $this->productRepository->_getNameByPID($array['info']['id'],$MainLang['id']);
                    
                $ary_name[$key]['name'] = $productName['name'];
                $ary_name[$key]['lang_id'] = $productName['lang_id'];
            }
            
            $name = '';
                
            $ary_attr[$key] = [];
            $ary_attr[$key]['lang_id'] = $item['id'];
                
            foreach ($array['ary_attribute'] as $k => $value) {
                    
                $attrData = $this->productRepository->getAttrDataByID($value['attrd_id']); 
                    
                if(!$attrData){
                    return [
                        'status' => false,
                        'message' => '請求失敗'
                    ];
                }
                    
                $nameData = $this->attributeRepository->getDetailDataByAttrdID($attrData['attrd_id'],$item['id']);
                    
                if($nameData){
                        
                    if($name == ''){
                        $name = $nameData['name'];
                    }else{
                        $name = $name . ' + '. $nameData['name'];
                    }
                }else{
                        
                        
                    $nameData = $this->attributeRepository->getDetailDataByAttrdID($attrData['attrd_id'],$MainLang['id']);
                        
                    if($name == ''){
                        $name = $nameData['name'];
                    }else{
                        $name = $name . ' + '. $nameData['name'];
                    }
                        
                }
                    
            }
                
            $ary_attr[$key]['name'] = $name;
        }
            
        $Detail = [];
        $Detail['o_id']             = $Data;
        $Detail['p_id']             = $array['info']['id'];
        $Detail['pc_id']            = $array['info']['pc_id'];
        $Detail['product_no']       = $array['info']['product_no'];
        $Detail['name']             = json_encode($ary_name,JSON_UNESCAPED_UNICODE);
        $Detail['attributeData']    = json_encode($ary_attr,JSON_UNESCAPED_UNICODE);
        $Detail['price']            = $array['info']['_price'];
        $Detail['price_review']     = $array['info']['_price'];
        $Detail['symbol']           = $array['info']['symbol'];
        $Detail['num']              = $array['info']['quantity'];
            
        $_Detail = $this->orderRepository->saveDetailData($Detail);
            
        if($_Detail != 'ok'){
            
            return [
                'status' => false,
                'message' => '新增失敗'
            ];
        }
                
        $MemberData = $this->memberRepository->getDataByID($m_id);
                
        if(!$MemberData){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
                    
        $PurchaseData = [];
        $PurchaseData['o_id']               = $Data;
        $PurchaseData['m_id']               = $m_id;
        $PurchaseData['name']               = $MemberData['name'];
        $PurchaseData['birth']              = $MemberData['birth'];
        $PurchaseData['phone']              = $MemberData['phone'];
                    
        $_PurchaseData = $this->orderRepository->savePurchaseData($PurchaseData);
                    
        if($_PurchaseData != 'ok'){
            return [
                'status' => false,
                'message' => '新增失敗'
            ];
        }
        
        $InsData = [];
        
        if($price_type == 1){  
            
            $InsData['o_id']                = $Data;
            $InsData['period']              = $array['periodData']['period'];
            $InsData['period_review']       = $array['periodData']['period'];
            $InsData['monthly_payment']     = $array['periodData']['monthly_pay'];
            $InsData['down_payment']        = $array['periodData']['down_payment'];
            $InsData['symbol']              = $array['info']['symbol'];
                                
            $_InsData = $this->orderRepository->saveInstallmentData($InsData);
                                
            if($_InsData != 'ok'){
                return [
                    'status' => false,
                    'message' => '新增失敗'
                ];
            }
        }
        
        Session::put('order', $order_no);
        
        return [
            'status' => true,
            'message' => '請求成功',
            'data' => $Info, 
            'InsData' => $InsData, 
            'Detail' => $Detail, 
            'PurchaseData' => $PurchaseData
        ];    
                                   
    }
    
    public function produceCartOrder(int $m_id, array $array)
    {
        $Info = [];
        
        $discounted_price = 0;                      //價格
        $fee = 0;                                   //服務費
        $interest = 0;                              //利息
        $insurance = 0;                             //對保費
        $shipping_fee = $array['shipping_fee'];     //運費
        $products_total = $array['products_total']; //商品總額
        $discount_total = $array['discount_total']; //折扣總額(折扣金額+優惠碼總額)
        
        foreach($array['info'] as $val)
        {
            $discounted_price = $discounted_price + ($val['discounted_price'] * $val['quantity']);
            $fee = $fee + $val['fee'];
            $insurance = $insurance + $val['insurance'];
            // $shipping_fee = $shipping_fee + $val['shipping_fee'];
        }
        
        foreach($array['periodData'] as $key => $val){
            
            if($val['period'] != 0){
                $price_type = 1; //分期
            }else{
                $price_type = 2; //直購
            }
            
            $interest = $interest + $val['interest'];
        }
        
        $Strings = '0123456789ABCDEFGHJKMNPQRSTUVWXYZ';
        $alphabet = 'ABCDEFGHJKMNPQRSTUVWXYZ';
        
        $order_no =  substr(str_shuffle($alphabet), 0, 3).date('ymd').substr(str_shuffle($Strings), 0, 3);
        
        //預設：配送方式預設宅配到府
        $delivery = 1;
        
        $Info['order_no']                   = $order_no;
        $Info['chain']                      = ucwords(strtolower($array['chain']));
        $Info['symbol']                     = $array['symbol'];
        $Info['m_id']                       = $m_id;
        $Info['payment_status']             = 0; // 0: 錢包付款
        $Info['payment_type']               = $price_type;
        $Info['delivery']                   = $delivery;
        $Info['type']                       = 0;
        $Info['status']                     = 0;
        $Info['products_total']             = $products_total;
        $Info['discount_total']             = $discount_total;
        $Info['coupon_id']                  = $array['coupon_id'];
        $Info['price']                      = $discounted_price-$discount_total;
        $Info['price_review']               = $discounted_price-$discount_total;
        $Info['price_type']                 = $price_type;
        $Info['fee']                        = $fee;
        $Info['fee_type']                   = $array['info'][0]['fee_type'];
        $Info['interest']                   = $interest;
        $Info['interest_type']              = $array['periodData'][0]['interest_type'];
        $Info['interest_review']            = $interest;
        $Info['interest_type_review']       = $array['periodData'][0]['interest_type'];
        $Info['insurance']                  = $insurance;
        $Info['shipping_fee']               = $shipping_fee;
        $Info['delivery_freight']           = -99;
        $Info['freight_no']                 = '';
        $Info['reply']                      = NULL;
        
        $Data = $this->orderRepository->saveData($Info);
        
        if($Data == 'bad'){
            return [
                'status' => false,
                'message' => '新增失敗'
            ];
        }
            
        $ary_lang = $this->languagesRepository->getData();
            
        if(!$ary_lang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
                
        $MainLang = $this->languagesRepository->getDataByMain();
    
        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
            
        foreach($array['info'] as $k =>  $val){
                    
            $name = '';
            $ary_name = [];
            $ary_attr = [];
            
            foreach($ary_lang as $key => $item){
                    
                $productName = $this->productRepository->_getNameByPID($val['p_id'],$item['id']);
                    
                if($productName){
                    $ary_name[$key]['name'] = $productName['name'];
                    $ary_name[$key]['lang_id'] = $item['id'];
                }else{
                        
                    $productName = $this->productRepository->_getNameByPID($val['p_id'],$MainLang['id']);
                        
                    $ary_name[$key]['name'] = $productName['name'];
                    $ary_name[$key]['lang_id'] = $item['id'];
                }
            }
                
            $_Detail[] = [
                'o_id'              => $Data,
                'p_id'              => $val['p_id'],
                'pc_id'             => $val['pc_id'],
                'product_no'        => $val['productData']['product_no'],
                'name'              => json_encode($ary_name,JSON_UNESCAPED_UNICODE),
                'attributeData'     => json_encode($array['ary_attribute'][$k],JSON_UNESCAPED_UNICODE),
                'price'             => $val['discounted_price'],
                'price_review'      => $val['discounted_price'],
                'symbol'            => $array['symbol'],
                'num'               => $val['quantity'],
                'created_at'        => date('Y-m-d H:i'),
                'updated_at'        => date('Y-m-d H:i'),
            ];
                
            $updateCart = [];
            $updateCart['id'] = $val['id'];
            $updateCart['o_id'] = $Data;
            $updateCart['updated_at'] = date('Y-m-d H:i:s');
                
            $Update = $this->cartRepository->updateData($updateCart);
                
            if($Update == 'bad'){
                return [
                    'status' => false,
                    'message' => '新增失敗'
                ];
            }
        }
            
        DB::beginTransaction();
        try {
            DB::table('order_detail')->insert($_Detail);
                            
            DB::commit();
        } catch(\Illuminate\Database\QueryException $ex) {
            DB::rollback();
                                
            $message =  $ex->getMessage();
            cxcore_logs(public_path("Logs/Active/Store"), $message);
                        
            return [
                'status' => false,
                'message' => '新增失敗'
            ];
                            
        }
                
        $MemberData = $this->memberRepository->getDataByID($m_id);
                
        if(!$MemberData){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
                    
        $PurchaseData = [];
        $PurchaseData['o_id']               = $Data;
        $PurchaseData['m_id']               = $m_id;
        $PurchaseData['name']               = $MemberData['name'];
        $PurchaseData['birth']              = $MemberData['birth'];
        $PurchaseData['email']              = $MemberData['email'];
        $PurchaseData['phone']              = $MemberData['phone'];
        $PurchaseData['current_addr']       = $MemberData['addr'];
                    
        $_PurchaseData = $this->orderRepository->savePurchaseData($PurchaseData);
            
        if($_PurchaseData != 'ok'){
            return [
                'status' => false,
                'message' => '新增失敗'
            ];
        }
                    
        $InsData = [];
        
        if($price_type == 1){    
            
            $InsData['o_id']                = $Data;
            $InsData['period']              = $array['periodData']['period'];
            $InsData['period_review']       = $array['periodData']['period'];
            $InsData['monthly_payment']     = $array['periodData']['monthly_pay'];
            $InsData['down_payment']        = $array['periodData']['down_payment'];
            $InsData['symbol']              = $array['info']['symbol'];
                        
            $_InsData = $this->orderRepository->saveInstallmentData($InsData);
                        
            if($_InsData != 'ok'){
                return [
                    'status' => false,
                    'message' => '新增失敗'
                ];
            }
        }
        
        Session::put('order', $order_no);
        
        return [
            'status' => true,
            'message' => '請求成功',
            'data' => $Info, 
            'InsData' => $InsData, 
            'Detail' => $_Detail, 
            'PurchaseData' => $PurchaseData
        ];    

    }
    
    public function updateData(array $array)
    {
        $Info = $this->orderRepository->getDataByOrderNO($array['order']);
        
        if($Info['type'] == 1){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $_Data = [];
        $_Data['id']                = $array['purchaser']['id'];
        
        $current_addr = $array['purchaser']['current_county'] . $array['purchaser']['current_district'] . $array['purchaser']['current_addr'];
            
        $_Data['birth']             = $array['purchaser']['birth'];
        $_Data['phone']             = $array['purchaser']['phone'];
        $_Data['email']             = $array['purchaser']['email'];
        $_Data['current_addr']      = $current_addr;
        $_Data['current_tel']       = $array['purchaser']['current_tel'];
            
        $_Data['receiverData']      = json_encode($array['receiverData'],JSON_UNESCAPED_UNICODE);
            
        $image_path = '';
            
        // 分期才需簽名
        if($array['info']['price_type'] == 1)
        {
            if($array['sign_image'] != ""){
                $origin_image = base64ToImage2($array['sign_image']);
                        
                $directory = "Order/".$array['info']['order_no']."/";
                $filename = "sign_".time().".png";
                            
                $status = Storage::disk('public')->put('Order/'.$array['info']['order_no'].'/'.$filename, $origin_image);
                            
                if(!$status){
                    return response()->json(['status' => false, 'type' => 'uploadfail']);
                }
                            
                $image_path = $directory.$filename;
                    
            }
        }
            
        // $appendix = json_decode($array['purchaser']['image']);
            
        $appendix = array();
        
        $appendix['signature'] = $image_path;
            
        $_Data['image']             = json_encode($appendix, JSON_UNESCAPED_UNICODE);
        
        $Data = $this->orderRepository->updatePurchaseData($_Data);
        
        if($Data != 'ok'){
            return [
                'status' => false,
                'message' => '更新失敗'
            ];
        }
            
        $_Info = [];
        $_Info['id']            = $array['info']['id'];
        $_Info['type']          = $array['type'];
            
        //配送方式選擇直接取貨則不用運費
        if($array['info']['delivery'] == 2){
            $_Info['shipping_fee']      = 0;
        }
                
        //預設：區塊鏈交易繳費
        $array['info']['payment_status'] = 0;
                
        $_Info['payment_status']    = $array['info']['payment_status'];
        $_Info['delivery']          = $array['info']['delivery'];
            
        $Update = $this->orderRepository->updateData($_Info);
            
        // 直購直接通過審查
        if($array['info']['price_type'] == 2 && $array['type'] == 1){
                
            $ary_payment = [];
            $ary_payment['chain'] = $Info['chain'];
            $ary_payment['o_id'] = $Info['id'];
            $ary_payment['txID'] = $array['info']['txID'];
            $ary_payment['status'] = 'Pending';
            $ary_payment['amount'] = $Info['price_review'];
            $ary_payment['symbol'] = $Info['symbol'];
            $ary_payment['timestamp'] = date('Y-m-d H:i:s');
            $ary_payment['created_at'] = date('Y-m-d H:i:s');
                
            $Payment = $this->orderRepository->saveDirectData($ary_payment);
                
            if($Payment != 'ok'){
                return [
                    'status' => false,
                    'message' => '更新失敗'
                ];
            }
                
            $cartData = $this->cartRepository->getDataByOID($Info['id']);
                
            if($cartData){
                    
                foreach ($cartData as $val) {
                        
                    $ary_cart = [];
                    $ary_cart['id'] = $val['id'];
                    $ary_cart['is_order'] = 1;
                    $ary_cart['updated_at'] = date('Y-m-d H:i:s');
                        
                    $UpdateCart = $this->cartRepository->updateData($ary_cart);
                        
                    if($UpdateCart != 'ok'){
                        return [
                            'status' => false,
                            'message' => '更新失敗'
                        ];
                    }
                }
            }
        }
        
        if($array['type'] == 1){
            
            // 更新庫存 START
            $orderDetail = $this->orderRepository->getDetailDataByOID($_Info['id']);
            
            if($orderDetail)
            {
                foreach ($orderDetail as $value) {
                    
                    $productData = $this->productRepository->getDataByID($value['p_id']);
                    
                    if(!$productData)
                    {
                        return [
                            'status' => false,
                            'message' => '請求失敗'
                        ];
                    }
                    
                    if($productData['stock'] == -99)
                    {
                        $combination = $this->productRepository->getCombinationDataByID($value['pc_id']);
                        
                        // Log::info(print_r($combination,1));
                        $stock = (int)$combination['stock'] - (int)$value['num'];
                        
                        $ary_product = [];
                        $ary_product['id'] = $combination['id'];
                        $ary_product['stock'] = $stock;
                        
                        $updateProduct = $this->productRepository->updateCombinationData($ary_product);
                        
                        if(!$updateProduct)
                        {
                            return [
                                'status' => false,
                                'message' => '更新庫存失敗',
                            ];
                        }
                        
                    }else{
                        
                        $stock = (int)$productData['stock'] - (int)$value['num'];
                        
                        if($stock < 0)
                        {
                            $stock = 0;
                        }
                        
                        $ary_product = [];
                        $ary_product['id'] = $productData['id'];
                        $ary_product['stock'] = $stock;
                        
                        $updateProduct = $this->productRepository->updateData($ary_product);
                        
                        if(!$updateProduct)
                        {
                            return [
                                'status' => false,
                                'message' => '更新庫存失敗',
                            ];
                        }
                    }
                }
            }
            
            // 更新庫存 END
            
            Session::forget('order');
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'status' => $array['type'], 
            'data' => $_Data,
        ];    
    }
}