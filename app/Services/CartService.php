<?php

namespace App\Services;

use App\Repositories\{AttributeRepository,CartRepository,CarouselRepository,CategoryRepository,CouponRepository,DiscountRepository,DeliveryRepository,ProductRepository,LanguagesRepository};
use Log;
use Storage;
use Session;

final class CartService
{
    /**
     * 建構
     */
    public function __construct(
        public AttributeRepository $attributeRepository,
        public CartRepository $cartRepository,
        public CarouselRepository $carouselRepository,
        public CouponRepository $couponRepository,
        public CategoryRepository $categoryRepository,
        public DiscountRepository $discountRepository,
        public DeliveryRepository $deliveryRepository,
        public ProductRepository $productRepository,
        public LanguagesRepository $languagesRepository
    ) {
        $this->base_url = url('/');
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
            $array['lang_id'] = Session::get('user_lang');
        }else{
            $array['lang_id'] = $MainLang['id'];
        }
        
        $ProductData = [];
        
        $DeliveryData = $this->deliveryRepository->getDataByFirst();
        
        if(!$DeliveryData){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $Delivery = [];
        $Delivery['shipping_fee'] = $DeliveryData['shipping_fee'];
        $Delivery['free_shipping'] = $DeliveryData['free_shipping'];
        $Delivery['symbol'] = $DeliveryData['symbol'];
        
        $ary_discount = [];
        $ary_coupon = [];
        
        $Info = $this->cartRepository->getDataByMember($array['m_id']);
        
        if(!$Info){
            return [
                'status' => true,
                'message' => '請求成功',
                'Info' => [],
                'Delivery' => $Delivery,
                'ary_coupon' => $ary_coupon,
                'ary_discount' => $ary_discount
            ];
        }
        
        foreach ($Info as $k => $item) {
            
            $Info[$k]['productData'] = $this->productRepository->getDataByID($item['p_id']);
            
            if(!$Info[$k]['productData']){
                return [
                    'status' => false,
                    'message' => '請求失敗'
                ];
            }
        
            $ary_image = json_decode($Info[$k]['productData']['image']);
            
            foreach ($ary_image as $key => $val) { 
                
                if($val->main == 1){
                    $Info[$k]['image'] = $this->base_url.'/show?product='.$Info[$k]['productData']['product_no'].'&key='.$key;
                }
            }
            
            $ary_pname = $this->productRepository->_getNameByPID($item['p_id'],$array['lang_id']);
            
            if(!$ary_pname){
                $ary_pname = $this->productRepository->_getNameByPID($item['p_id'],$MainLang['id']);
            }
            
            $Info[$k]['p_name'] = $ary_pname['name'];
            
            $ary_cname = $this->categoryRepository->_getNameByLangId($array['lang_id'],$Info[$k]['productData']['category_id']);
            
            if(!$ary_cname){
                $ary_cname = $this->categoryRepository->_getNameByLangId($MainLang['id'],$Info[$k]['productData']['category_id']);
            }
            
            $Info[$k]['c_name'] = $ary_cname['name'];

            $ary_attr = json_decode($item['attributeData']);
            
            foreach ($ary_attr as $val) {
                
                if($val->lang_id == $MainLang['id']){
                    $Info[$k]['attr_name'] = $val->name;
                }
                
                if($val->lang_id == $array['lang_id']){
                    $Info[$k]['attr_name'] = $val->name;
                }
            }
            
            $Info[$k]['ary_period'] = json_decode($item['periodData'],1);
            
            if($Info[$k]['ary_period']['period'] == 0){
                $Info[$k]['period_type'] = 0;
            }else{
                $Info[$k]['period_type'] = 1;
            }
            
            //原始售價
            $Info[$k]['original_price'] = $Info[$k]['productData']['price'];
            $Info[$k]['discounted_price'] = $Info[$k]['productData']['discounted_price'];
            
            if($Info[$k]['pc_id'] != 0){
                
                $CombinationData = $this->productRepository->getCombinationDataByID($Info[$k]['pc_id']);
                
                if(!$CombinationData){
                    return [
                        'status' => false,
                        'message' => '請求失敗'
                    ];
                }
                
                $Info[$k]['original_price'] = $Info[$k]['productData']['price'] + $CombinationData['difference'];
                $Info[$k]['discounted_price'] = $Info[$k]['productData']['discounted_price'] + $CombinationData['difference'];
                
                $CombinationData = $this->productRepository->getCombinationNameByID($Info[$k]['pc_id'],$array['lang_id']);
                
                if(!$CombinationData){
                    
                    $CombinationData = $this->productRepository->getCombinationNameByID($Info[$k]['pc_id'],$MainLang['id']);
                    
                    if(!$CombinationData){
                        return [
                            'status' => false,
                            'message' => '請求失敗'
                        ];
                    }
                }
                
                $Info[$k]['Combination'] = $CombinationData;
                $Info[$k]['isUpdating'] = false; // 數量是否更新中
            }
        }
        
        foreach($Info as $val){
            
            // 折扣券
            $CouponData = $this->couponRepository->getDataByProduct($val['productData']['category_id'],$val['productData']['id']);
            
            if(is_array($CouponData)){
                
                foreach ($CouponData as $item) 
                {
                    $ids = array_column($ary_coupon, 'id'); // 提取 $ary_coupon 中所有 'id' 的值

                    if (!in_array($item['id'], $ids)) {
                        
                        $item['category_name'] = $val['c_name'];
                        $item['product_name'] = $val['p_name'];
                        
                        // 若有商品優惠券則帶入，不帶入分類優惠券
                        if($item['type'] == 3)
                        {
                            $ary_coupon[] = $item;
                            break;
                        }
                        
                        // 若有分類優惠券則帶入，不帶入商品優惠券
                        if($item['type'] == 2)
                        {
                            if(count($ary_coupon) > 0){
                                break;
                            }
                            
                            $ary_coupon[] = $item;
                            break;
                        }
                        
                        $ary_coupon[] = $item;
                    }
                }
            }
        }
        
        foreach($Info as $val){    
            // 優惠折扣
            $DiscountData = $this->discountRepository->getDataByCategoryID($val['productData']['category_id']);
            
            if(is_array($DiscountData)){
                
                $shouldBreak = false; // 標記是否需要退出外層循環
                
                foreach ($DiscountData as $item) {
                    
                    $ids = array_column($ary_discount, 'id'); // 提取 $ary_discount 中所有 'id' 的值

                    if (!in_array($item['id'], $ids)) {
                        
                        $item['category_name'] = $val['c_name'];
                        $item['used'] = 0;
                        
                        // 若有全站優惠則帶入，不帶入分類優惠
                        if($item['type'] == 1)
                        {
                            $ary_discount[] = $item;
                            $shouldBreak = true; // 設置標記，準備退出外層循環
                            break;
                        }
                        
                        $ary_discount[] = $item;
                    }
                }
                
                // 如果標記為 true，則退出外層的 foreach 迴圈
                if ($shouldBreak) {
                    break;
                }
            }
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $Info,
            'Delivery' => $Delivery,
            'ary_coupon' => $ary_coupon,
            'ary_discount' => $ary_discount
        ];
    }
    
    public function updateData(array $array)
    {
        $updateData = [];
        
        if($array['quantity'] == 0){
            $updateData['is_delete'] = 1;
        }
        
        $updateData['id'] = $array['id'];
        $updateData['quantity'] = $array['quantity'];
        $updateData['is_delete'] = $array['is_delete'];
        $updateData['updated_at'] = date('Y-m-d H:i:s');
        
        $result = $this->cartRepository->updateData($updateData); 
        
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
    
    public function addCart(array $array)
    {
        $ary_name = [];
        $ary_attr = [];
        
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
            
        foreach($ary_lang as $key => $item){
            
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
        
        $cartData = $this->cartRepository->getDataByProduct($array['m_id'],$array['info']['id'],$array['info']['pc_id']);
        
        if($cartData){
            
            $updateData = [];
            $updateData['id']               = $cartData['id'];
            $updateData['quantity']         = (int)$cartData['quantity'] + (int)$array['info']['quantity'];
            $updateData['updated_at']       = date('Y-m-d H:i:s');
            
            $Data = $this->cartRepository->updateData($updateData);
            
        }else{
            
            $Info = [];
            
            // $Info['chain']                      = $array['info']['chain'];
            // $Info['symbol']                     = $array['info']['symbol'];
            
            $Info['m_id']           = $array['m_id'];
            $Info['p_id']           = $array['info']['id'];
            $Info['pc_id']          = $array['info']['pc_id'];
            $Info['quantity']       = $array['info']['quantity'];
            $Info['is_order']       = 0;
            $Info['is_delete']      = 0;
            $Info['attributeData']  = json_encode($ary_attr,JSON_UNESCAPED_UNICODE);
            $Info['periodData']     = json_encode($array['periodData'],JSON_UNESCAPED_UNICODE);
            $Info['created_at']     = date('Y-m-d H:i:s');
            
            $Data = $this->cartRepository->saveData($Info);
        }
        
        if($Data == 'bad'){
            
            return [
                'status' => false,
                'message' => '新增失敗',
            ];
        }
        
        $badge = 0;
        
        $ary_cart = $this->cartRepository->getDataByMember($array['m_id']);
            
        if(is_array($ary_cart)){
            $badge = count($ary_cart);
        }
        
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $array,
            'badge' => $badge
        ];
    }
    
    public function deleteData(array $array)
    {
        $ary_cart = $this->cartRepository->getDataByMember($array['m_id']);
        
        if(!$ary_cart){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        foreach($ary_cart as $value){
            
            $updateData = [];
            $updateData['id'] = $value['id'];
            $updateData['is_delete'] = 1;
            $updateData['updated_at'] = date('Y-m-d H:i:s');
            
            $Update = $this->cartRepository->updateData($updateData);
            
            if($Update == 'bad'){
                return [
                    'status' => false,
                    'message' => '更新失敗',
                ];
            }
        }
        
        return [
            'status' => true,
            'message' => '更新成功',
            'badge' => 0
        ];
    }
}