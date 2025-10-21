<?php

namespace App\Services;

use App\Repositories\{AttributeRepository,CategoryRepository,CouponRepository,DeliveryRepository,DiscountRepository,FeaturedRepository,ProductRepository,ReviewRepository,LanguagesRepository};
use DB,Log;
use Storage;
use Session;

final class ProductService
{
    /**
     * 建構
     */
    public function __construct(
        public AttributeRepository $attributeRepository,
        public CategoryRepository $categoryRepository,
        public CouponRepository $couponRepository,
        public DeliveryRepository $deliveryRepository,
        public DiscountRepository $discountRepository,
        public FeaturedRepository $featuredRepository,
        public ProductRepository $productRepository,
        public ReviewRepository $reviewRepository,
        public LanguagesRepository $languagesRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getDataByPaginate(array $array)
    {
        $result = $this->productRepository->getDataByPaginate($array);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $ary_category = $this->categoryRepository->_getData($array);
        
        if(!$ary_category){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'list' => $result,
            'ary_category' => $ary_category
        ];
    }
    
    public function _getData()
    {
        $ary_lang = $this->languagesRepository->getDataByMain();
        
        if(!$ary_lang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $search['lang_id'] = $ary_lang['id'];
        $search['identity'] = 'admin';
        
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
        
        $ary_categorydetail = $this->categoryRepository->_getDetailData($search);
        
        if(!$ary_categorydetail){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        foreach ($ary_categorydetail as $k => $value) {
            
            $ary_name = $this->categoryRepository->_getDetailNameByLangId($search['lang_id'],$value['id']);
            
            $ary_categorydetail[$k]['name'] = $ary_name['name']; 
        }
        
        $ary_categorydetailinfo = $this->categoryRepository->_getDetailInfoData($search);
        
        if(!$ary_categorydetailinfo){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        foreach ($ary_categorydetailinfo as $k => $value) {
            
            $ary_name = $this->categoryRepository->_getDetailInfoNameByLangId($search['lang_id'],$value['id']);
            
            $ary_categorydetailinfo[$k]['name'] = $ary_name['name']; 
        }
        
        $ary_attr = $this->attributeRepository->_getData();
        
        if(!$ary_attr){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $ary_langs = $this->languagesRepository->_getData();
        
        if(!$ary_langs){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $Info = [];
        $Info['category_id'] = -99;
        $Info['category_detail_id'] = -99;
        $Info['category_detail_info_id'] = -99;
        $Info['product_no'] = '';
        $Info['price'] = 0;
        $Info['discounted_price'] = 0;
        $Info['fee'] = 0;
        $Info['has_attr'] = -99;
        $Info['attr_id'] = -99;
        $Info['shipping_fee'] = 0;
        $Info['insurance'] = 0;
        $Info['fee_type'] = 1;
        $Info['stock'] = 0;
        $Info['is_life'] = 1;
        $Info['has_discount'] = 0;
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $Info,
            'ary_lang' => $ary_langs,
            'ary_category'=> $ary_category ,
            'ary_categorydetail' => $ary_categorydetail,
            'ary_categorydetailinfo' => $ary_categorydetailinfo,
            'ary_attr' => $ary_attr 
        ];
    }
    
    // 後端Info
    public function getInfo(string $product)
    {
        $Info = $this->productRepository->getDataByProductNo($product);
        
        if(!$Info){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        if($Info['is_delete'] == 1)
        {
            return [
                'status' => false,
                'message' => '已刪除'
            ];
        }
        
        $payment_type = json_decode($Info['payment_type']);
        
        $MainLang = $this->languagesRepository->getDataByMain();
        
        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $Info['has_discount'] = 0;
        
        if($Info['price'] != $Info['discounted_price']){
            $Info['has_discount'] = 1;
        }
        
        $search['lang_id'] = $MainLang['id'];
        $search['identity'] = 'admin';
        
        if(in_array(1,$payment_type)){
            $Info['has_period'] = 1;
        }else{
            $Info['has_period'] = 0;
        }
        
        
        $ary_image = json_decode($Info['image']);
        
        foreach ($ary_image as $k => $val) { 
            $val->image = $this->base_url.'/show?product='.$Info['product_no'].'&key='.$k;
        }
        
        $combination = $this->productRepository->getCombinationDataByPID($Info['id'],'admin');
        
        if(!$combination){
            $combination = [];
        }
        
        //確認是否為單一規格
        if(count($combination) == 0){
            $combination = $this->productRepository->_getCombinationDataByPID($Info['id'],'admin');
        }
        
        if(count($combination) > 0){
            $Info['has_attr'] = 1;
            $Info['attr_id'] = -99;
            
            foreach ($combination as $k => $value) {
                
                $ary_name1 = $this->attributeRepository->getDetailDataByAttrdID($value['attrd_min'],$search['lang_id'] );
                
                if(!$ary_name1){
                    $ary_name1 = $this->attributeRepository->getDetailDataByAttrdID($value['attrd_min'],$MainLang['id'] );
                }
                
                $combination[$k]['name1'] = $ary_name1['name'];
                
                if($value['pa_id2'] != -99){
                    $ary_name2 = $this->attributeRepository->getDetailDataByAttrdID($value['attrd_max'],$search['lang_id'] );
                    
                    if(!$ary_name2){
                        $ary_name2 = $this->attributeRepository->getDetailDataByAttrdID($value['attrd_min'],$MainLang['id'] );
                    }
                    
                    $combination[$k]['name2'] = $ary_name2['name'];
                }
            }
                            
        }else{
            $Info['has_attr'] = 0;
            $Info['attr_id'] = -99;
        }
        
        $search['identity'] = 'admin';
        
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
        
        $ary_categorydetail = $this->categoryRepository->_getDetailData($search);
        
        if(!$ary_categorydetail){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        foreach ($ary_categorydetail as $k => $value) {
            
            $ary_name = $this->categoryRepository->_getDetailNameByLangId($search['lang_id'],$value['id']);
            
            $ary_categorydetail[$k]['name'] = $ary_name['name']; 
        }
        
        $ary_categorydetailinfo = $this->categoryRepository->_getDetailInfoData($search);
        
        if(!$ary_categorydetailinfo){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        foreach ($ary_categorydetailinfo as $k => $value) {
            
            $ary_name = $this->categoryRepository->_getDetailInfoNameByLangId($search['lang_id'],$value['id']);
            
            $ary_categorydetailinfo[$k]['name'] = $ary_name['name']; 
        }
        
        $ary_attr = $this->attributeRepository->_getData();
        
        if(!$ary_attr){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $ary_langs = $this->languagesRepository->_getData();
        
        if(!$ary_langs){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $ary_product_name = $this->productRepository->getNameByPID($Info['id']);
        
        if(!$ary_product_name){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $ary_product_attr = $this->productRepository->_getAttrDataByPID($Info['id'],$search['lang_id']);
        
        if(!$ary_product_attr){
            $ary_product_attr = [];
        }
        
        $ary_period = $this->productRepository->getPeriodDataByPID($Info['id']);
        
        if(!$ary_period){
            $ary_period = [];
        }
        
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info'=> $Info , 
            'combination' => $combination,
            'ary_category'=> $ary_category ,
            'ary_categorydetail' => $ary_categorydetail,
            'ary_categorydetailinfo' => $ary_categorydetailinfo,
            'ary_attr' => $ary_attr ,
            'ary_lang' => $ary_langs, 
            'product_name' => $ary_product_name,
            'product_attr' => $ary_product_attr, 
            'ary_period' => $ary_period, 
            'ary_image' => $ary_image
        ];
        
    }
    
    // 前端Info
    public function getFrontInfo(string $product)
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
        
        $Info = $this->productRepository->getDataByProductNo($product);
        
        if(!$Info){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        if($Info['status'] == 1 || $Info['is_life'] == 0 || $Info['is_delete'] == 1){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $payment_type = json_decode($Info['payment_type']);
        
        if(in_array(1,$payment_type)){
            $Info['has_period'] = 1;
        }else{
            $Info['has_period'] = 0;
        }
        
        $ary_image = json_decode($Info['image']);
        
        foreach ($ary_image as $k => $val) { 
            $val->image = $this->base_url.'/show?product='.$Info['product_no'].'&key='.$k;
            
            if($val->main == 1){
                $Info['image'] = $this->base_url.'/show?product='.$Info['product_no'].'&key='.$k;
            }
        }
        
        usort($ary_image, function($a, $b) {
            return $b->main - $a->main;
        });
        
        $combination = $this->productRepository->getCombinationDataByPID($Info['id'],'user');
        
        //確認是否為單一規格
        if(!$combination){
            $combination = $this->productRepository->_getCombinationDataByPID($Info['id'],'user');
        }
        
        if(count($combination) >0){
            $Info['has_attr'] = 1;
            $Info['attr_id'] = -99;
            
            foreach ($combination as $k => $value) { 
            
                $ary_name1 = $this->attributeRepository->getDetailDataByAttrdID($value['attrd_min'],$search['lang_id'] );
                
                if(!$ary_name1){
                    $ary_name1 = $this->attributeRepository->getDetailDataByAttrdID($value['attrd_min'],$MainLang['id'] );
                }
                
                $combination[$k]['name1'] = $ary_name1['name'];
                
                if($value['pa_id2'] != -99){
                    $ary_name2 = $this->attributeRepository->getDetailDataByAttrdID($value['attrd_max'],$search['lang_id'] );
                    
                    if(!$ary_name2){
                        $ary_name2 = $this->attributeRepository->getDetailDataByAttrdID($value['attrd_max'],$MainLang['id'] );
                    }
                    
                    $combination[$k]['name2'] = $ary_name2['name'];
                }
            }
                            
        }else{
            $Info['has_attr'] = 0;
            $Info['attr_id'] = -99;
        }
        
        //價格（預設為直購價）
        $Info['_price'] = $Info['price'];
        
        $ary_category = $this->categoryRepository->_getData($search);
        $ary_attr = $this->attributeRepository->getData();
        
        $ary_product_name = $this->productRepository->_getNameByPID($Info['id'],$search['lang_id']);
        
        if(!$ary_product_name){
            
            $ary_product_name = $this->productRepository->_getNameByPID($Info['id'],$MainLang['id']);
            
            if(!$ary_product_name){
                
                return [
                    'status' => false,
                    'message' => '請求失敗'
                ];
            }
        }
        
        $Info['product_name'] = $ary_product_name['name'];
        
        $ary_product_attr = $this->productRepository->getAttrDataByPID($Info['id'],'user');
        
        foreach ($ary_product_attr as $k => $value) {
            
            $ary_attrName = $this->attributeRepository->_getNameByAttrID($value['attr_id'],$search['lang_id']);
            
            if(!$ary_attrName){
            
                $ary_attrName = $this->attributeRepository->_getNameByAttrID($value['attr_id'],$MainLang['id']);
                
                if(!$ary_attrName){
                    
                    return [
                        'status' => false,
                        'message' => '請求失敗'
                    ];
                }
            }
            
            $ary_attrdName = $this->attributeRepository->getDetailDataByAttrdID($value['attrd_id'],$search['lang_id']);
            
            if(!$ary_attrdName){
            
                $ary_attrdName = $this->attributeRepository->getDetailDataByAttrdID($value['attrd_id'],$MainLang['id']);
                
                if(!$ary_attrdName){
                    
                    return [
                        'status' => false,
                        'message' => '請求失敗'
                    ];
                }
            }
            
            $ary_product_attr[$k]['attr_name'] = $ary_attrName['name'];
            $ary_product_attr[$k]['attrd_name'] = $ary_attrdName['name'];
            
            $checkCombination = $this->productRepository->getCombinationDataByAttrID($value['id']);
            
            if(count($checkCombination) == 0){
                unset($ary_product_attr[$k]);
            }
            
        }
        
        $ary_product_attr = array_values($ary_product_attr);
        
        $ary_period = $this->productRepository->getPeriodDataByPID($Info['id']);
        
        $CategoryName = $this->categoryRepository->_getNameByLangId($search['lang_id'],$Info['category_id']);
        
        if(!$CategoryName){
            
            $CategoryName = $this->categoryRepository->_getNameByLangId($MainLang['id'],$Info['category_id']);
                
            if(!$CategoryName){
                    
                return [
                    'status' => false,
                    'message' => '請求失敗'
                ];
            }
        }
        
        $Info['category_name'] = $CategoryName['name'];
        
        $Info['category_Detailname'] = '';
        
        if($Info['category_detail_id'] != -99)
        {
            
            $CategoryDetailName = $this->categoryRepository->_getDetailNameByLangId($search['lang_id'],$Info['category_detail_id']);
            
            if(!$CategoryDetailName){
                
                $CategoryDetailName = $this->categoryRepository->_getDetailNameByLangId($MainLang['id'],$Info['category_detail_id']);
                    
                if(!$CategoryDetailName){
                        
                    return [
                        'status' => false,
                        'message' => '請求失敗'
                    ];
                }
            }
            
            $Info['category_Detailname'] = $CategoryDetailName['name'];
        }
        
        $ary_discount = [];
        $ary_coupon = [];
        
        // 優惠折扣
        $DiscountData = $this->discountRepository->getDataByCategoryID($Info['category_id']);
        
        if($DiscountData)
        {
            foreach ($DiscountData as $value) 
            {
                // 若有全站優惠則帶入，不帶入分類優惠
                if($value['type'] == 1)
                {
                    $ary_discount = $value;
                    break;
                }
                
                $ary_discount = $value;
            }
        }
        
        // 折扣券
        $CouponData = $this->couponRepository->getDataByProduct($Info['category_id'],$Info['id']);
        
        $exception = false;
        
        if(count($CouponData) > 0)
        {
            foreach ($CouponData as $value) 
            {
                $ary_exception = json_decode($value['exception'],1);
                
                // 若有商品折扣券則帶入，不帶入分類折扣券
                if($value['type'] == 3)
                {
                    $ary_coupon = $value;
                    break;
                }
                
                // 若有分類折扣券則帶入，不帶入折扣券
                if($value['type'] == 2)
                {
                    // 如果有例外商品則排除
                    if(count($ary_exception) > 0){
                        
                        foreach($ary_exception as $item)
                        {
                            if($item['id'] == $Info['id'])
                            {
                                $exception = true;
                                break;
                            }
                        }
                    }
                    
                    if(!$exception){
                        $ary_coupon = $value;
                    }
                    
                    break;
                }
                    
                $ary_coupon = $value;
            }
        }
        
        // 免運標準
        $ary_delivery = $this->deliveryRepository->getDataByFirst();
        
        if(!$ary_delivery)
        {
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $review_search = [];
        $review_search['p_id'] = $Info['id'];
        $review_search['lang_id'] = $search['lang_id'];
        
        // 評價系統
        $ary_product_review = $this->reviewRepository->getDataByPaginate($review_search,5);
        $all_product_review = $this->reviewRepository->getDataByPID($review_search['p_id'],$review_search['lang_id']);
        
        $totalItems = $ary_product_review->total(); // 總資料數量
        
        $ratings = array_map(function ($review) {
            return $review['star_rating']; // 或者根據你的資料結構，使用適當的欄位名稱
        }, $all_product_review);
        
        // 計算平均值
        $average_rating = count($ratings) > 0 ? array_sum($ratings) / count($ratings) : 0;
        
        $categoryData = $this->productRepository->getDataByCategoryID($Info['category_id']);
        $_key = 0;
        $relatedProducts = [];
        
        if($categoryData){
                
            foreach ($categoryData as $key => $item) {
                
                // 相關商品去除本商品
                if($item['id'] == $Info['id']){
                    continue;
                }
                
                $relatedProducts[$_key] = $item;
                    
                $ary_Productname = $this->productRepository->_getNameByPID($item['id'],$search['lang_id']);
            
                if(!$ary_Productname){
                        
                    $ary_Productname = $this->productRepository->_getNameByPID($item['id'],$MainLang['id']);
                }
                
                $relatedProducts[$_key]['products_name'] = $ary_Productname['name'];
                
                $ary_period = $this->productRepository->getPeriodLastDataByPID($item['id']);
                    
                if($ary_period){
                        
                    $jsonData = json_decode($ary_period['jsonData']);
                    $periodData = json_decode($jsonData[0]);//抓第一個組合的金額
                        
                    $relatedProducts[$_key]['period'] = $ary_period['period'];
                    $relatedProducts[$_key]['period_price'] = $periodData->monthly_pay;
                
                }else{
                    //僅直購
                    $relatedProducts[$_key]['period'] = -99;
                    $relatedProducts[$_key]['period_price'] = 0;
                }
                    
                $_ary_image = json_decode($item['image']);
                    
                foreach($_ary_image as $keys => $val){
                        
                    if($val->main == 1){
                        $relatedProducts[$_key]['src'] = $this->base_url.'/show?product='.$item['product_no'].'&key='.$keys;
                    }
                }
                
                $_key ++ ;
            }
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info'=> $Info , 
            'combination' => $combination,
            'ary_category'=> $ary_category ,
            'ary_delivery' => $ary_delivery,
            'ary_discount' => $ary_discount,
            'ary_coupon' => $ary_coupon,
            'ary_attr' => $ary_attr ,
            'product_name' => $ary_product_name,
            'product_attr' => $ary_product_attr, 
            'product_review' => $ary_product_review,
            'relatedProducts' => $relatedProducts,
            'ary_period' => $ary_period, 
            'ary_image' => $ary_image,
            'evaluate_count' => $totalItems,
            'average_rating' => $average_rating
        ];
        
    }
    
    public function getDataByProductNo(string $product_no)
    {
        $result = $this->productRepository->getDataByProductNo($product_no); 
        
        if(!$result){
            
            return [
                'status' => false,
                'message' => '請求失敗',
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'data' => $result
        ];
    }
    
    public function getDataByName(string $name,int $lang_id,int $id=0)
    {
        $result = $this->productRepository->getDataByName($name,$lang_id,$id); 
        
        if(!$result){
            
            return [
                'status' => false,
                'message' => '查無資料',
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'data' => $result
        ];
    }
    
    public function getPeriodDataByPID(int $PID)
    {
        $result = $this->productRepository->getPeriodDataByPID($PID); 
        
        if(!$result){
            
            return [
                'status' => false,
                'message' => '查無資料',
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'data' => $result
        ];
    }
    
    public function getCombinationDataByPID(int $id,string $identity)
    {
        $result = $this->productRepository->getCombinationDataByPID($id,$identity); 
        
        if(!$result){
            
            $combination = $this->productRepository->_getCombinationDataByPID($id,$identity); 
            
            if(!$combination){
            
                return [
                    'status' => false,
                    'message' => '查無資料',
                ];
            }
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'data' => $result
        ];
    }
    
    public function getDataByAttrId(int $arrt_id)
    {
        $ary_attrDetail = $this->attributeRepository->getDetailByAttrID_isLife($arrt_id);
        
        if(!$ary_attrDetail){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'ary_attrDetail' => $ary_attrDetail
        ];
    }
    
    public function getProductCombinationDataByPCID(int $pc_id)
    {
        $Data = $this->productRepository->getCombinationDataByID($pc_id);
        
        if(!$Data){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'data' => $Data
        ];
    }
    
    public function saveData(array $array)
    {
        $Info = [];
        
        $IDImageArray = array();
        if($array['product_img'] != ""){
            
            foreach($array['product_img'] as $k => $val){
                
                $origin_image = base64ToImage2($val['image']);
                
                $directory = "products/".$array['product_no']."/";
                $filename = $array['product_no']."_".time()."_".$k.".png";
                        
                $status = Storage::disk('public')->put('products/'.$array['product_no'].'/'.$filename, $origin_image);
                        
                if(!$status){
                    return 'fail';
                }
                
                $IDImageArray[$k] = array();
                $IDImageArray[$k]['image'] = $directory.$filename;
                $IDImageArray[$k]['main'] = $val['main'];
            }
            
        }
        
        //有屬性則無屬性庫存值設為-99
        if($array['has_attr'] == 1){
            $array['stock'] = -99;
        }
                
        //若無勾選是否有折扣則設定折扣額=定價
        if($array['has_discount'] == 0){
            $array['discounted_price'] = $array['price'];
        }
        
        //若勾選是否有折扣但設定折扣額=定價，則取消勾選是否由折扣
        if($array['discounted_price'] == $array['price']){
            $array['has_discount'] = 0;
        }
        
        $Info['category_id']                = $array['category_id'];
        $Info['category_detail_id']         = $array['category_detail_id'];
        $Info['category_detail_info_id']    = $array['category_detail_info_id'];
        $Info['product_no']                 = $array['product_no'];
        $Info['price']                      = $array['price'];
        $Info['discounted_price']           = $array['discounted_price'];
        $Info['fee']                        = $array['fee'];
        $Info['fee_type']                   = $array['fee_type'];
        $Info['insurance']                  = $array['insurance'];
        $Info['shipping_fee']               = $array['shipping_fee'];
        $Info['stock']                      = $array['stock'];
        $Info['payment_type']               = json_encode($array['payment_type'],JSON_UNESCAPED_UNICODE);
        $Info['shipping']                   = json_encode($array['shipping'],JSON_UNESCAPED_UNICODE);
        $Info['is_life']                    = $array['is_life'];
        $Info['is_delete']                  = 0;
        $Info['image']                      = json_encode($IDImageArray,JSON_UNESCAPED_UNICODE);
        $Info['contents']                   = $array['contents'];
        $Info['shoppingGuidelines']         = $array['shoppingGuidelines'];
        
        $payment_type = $array['payment_type'];
        
        if(!in_array(1,$payment_type) && $array['has_attr'] == 0){
            $Info['is_life']         = 1;
            $Info['status']          = 2;
            $status = 'ready';
        }else {
            $Info['status']          = 1;
            $status = 'not';
        }
        
        //241007 symbol 先預設為USDT
        $Info['symbol']         = 'USDT';
        
        //241203 新增tag
        $Info['tag']            = json_encode($array['tag'],JSON_UNESCAPED_UNICODE);
        
        $result = $this->productRepository->saveData($Info);
        
        if($result == 'bad'){
            
            return [
                'status' => false,
                'message' => '新增失敗',
            ];
        }
        
        $attr = [];
        $ary_attr = [];
        $array1 = [];
        $array2 = [];
        $combination = [];
        $name = [];
            
        if($array['has_attr'] == 1){
            //設定商品規格
            foreach($array['ary_Detail'] as $k => $val){
                    
                foreach ($val as $item) {
                        
                    $attr = [
                        'p_id'          => $result,
                        'attr_id'       => $item['attr_id'],
                        'attrd_id'      => $item['attrd_id'],
                        'is_life'       => 1,
                        'created_at'    => date('Y-m-d H:i'),
                        'updated_at'    => date('Y-m-d H:i'),
                ];
                    
                $ary_attr[] = $attr;
                        
                    DB::beginTransaction();
                    try {
                        $newId = DB::table('products_attribute')->insertGetId($attr);
                            
                        if($k == 0){
                            array_push($array1,$newId);
                        }
                        if($k == 1){
                            array_push($array2,$newId);
                        }
                            
                        // $db_attr = $this->modProductsAttribute->getDataBy
                                
                        DB::commit();
                    } catch(\Illuminate\Database\QueryException $ex) {
                        DB::rollback();
                                            
                        $message =  $ex->getMessage();
                        cxcore_logs(public_path("Logs/Active/Store"), $message);
                                        
                        return [
                            'status' => false,
                            'message' => '新增失敗',
                        ];
                                            
                    }
                } 
            }  
                
            //設置2個類別
            if(count($array2) > 0){
                foreach ($array1 as $id1) {
                    foreach ($array2 as $id2) {
                            
                        $combination[] = [
                            'pa_id1'        => $id1,
                            'pa_id2'        => $id2,
                            'difference'    => 0,
                            'stock'         => 0,
                            'created_at'    => date('Y-m-d H:i'),
                            'updated_at'    => date('Y-m-d H:i'),
                        ];
                    }
                }
            }else{
                    
                foreach ($array1 as $id1) {
                            
                    $combination[] = [
                        'pa_id1'        => $id1,
                        'pa_id2'        => -99,
                        'difference'    => 0,
                        'stock'         => 0,
                        'created_at'    => date('Y-m-d H:i'),
                        'updated_at'    => date('Y-m-d H:i'),
                    ];
                }
            }
                
            DB::beginTransaction();
            try {
                DB::table('products_combination')->insert($combination);
                            
                DB::commit();
            } catch(\Illuminate\Database\QueryException $ex) {
                DB::rollback();
                                            
                $message =  $ex->getMessage();
                cxcore_logs(public_path("Logs/Active/Store"), $message);
                                        
                return [
                    'status' => false,
                    'message' => '新增失敗',
                ];
                                            
            }
        }
            
        foreach($array['product_name'] as $k => $val){
                
            if(!empty($val['name'])){
                $name[] = [
                        'p_id'          => $result,
                        'name'          => $val['name'],
                        'lang_id'       => $val['lang'],
                        'created_at'    => date('Y-m-d H:i'),
                        'updated_at'    => date('Y-m-d H:i'),
                ];
            }
        }
            
        DB::beginTransaction();
        try {
            DB::table('products_name')->insert($name);
                            
            DB::commit();
        } catch(\Illuminate\Database\QueryException $ex) {
            DB::rollback();
                                            
            $message =  $ex->getMessage();
            cxcore_logs(public_path("Logs/Active/Store"), $message);
                                        
            return [
                'status' => false,
                'message' => '新增失敗',
            ];
        }
        
        return [
            'status' => true,
            'message' => '新增成功',
            'data' => $Info, 
            'attr' => $ary_attr, 
            'combination' => $combination, 
            'product_name' => $name,
            'page_status' => $status
        ];
    }
    
    public function updateData(array $array)
    {
        $ary_lang = $this->languagesRepository->getDataByMain();
        
        if(!$ary_lang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
                
        $lang['id'] = $ary_lang['id'];
        
        $Info = $this->productRepository->getDataByID($array['id']);
        
        if(!$Info){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $ary_image = json_decode($Info['image']);
        
        $key = count($ary_image);
        
        $IDImageArray = array();
        
        foreach ($ary_image as $k => $val) {
            $IDImageArray[$k] = array();
            $IDImageArray[$k]['image'] = $val->image;
            $IDImageArray[$k]['main'] = $val->main;
        }
        
        if($array['product_oldimg'] != ""){
            
            foreach ($ary_image as $k => $val) {
                
                foreach($array['product_oldimg'] as $keys => $item){
                    
                    if($k == $keys){
                        
                        $IDImageArray[$k] = array();
                        $IDImageArray[$k]['image'] = $val->image;
                        $IDImageArray[$k]['main'] = $item['main'];
                    }
                }
            }
        }
        
        if($array['product_img'] != "" && $array['has_upload'] == 1){
            
            foreach($array['product_img'] as $k => $val){
                
                $new_key = $k + $key;
                
                $origin_image = base64ToImage2($val['image']);
                
                $directory = "products/".$array['product_no']."/";
                $filename = $array['product_no']."_".time()."_".$new_key.".png";
                        
                $status = Storage::disk('public')->put('products/'.$array['product_no'].'/'.$filename, $origin_image);
                        
                if(!$status){
                    return 'fail';
                }
                
                $IDImageArray[$new_key] = array();
                $IDImageArray[$new_key]['image'] = $directory.$filename;
                $IDImageArray[$new_key]['main'] = $val['main'];
            }
        }
        
        //有屬性則無屬性庫存值設為-99
        if($array['has_attr'] == 1){
            $array['stock'] = -99;
        }
        
        //若無勾選是否有折扣則設定折扣額=定價
        if($array['has_discount'] == 0){
            $array['discounted_price'] = $array['price'];
        }
        
        //若勾選是否有折扣但設定折扣額=定價，則取消勾選是否由折扣
        if($array['discounted_price'] == $array['price']){
            $array['has_discount'] = 0;
        }
        
        $_Data = [];
        $_Data['id']                        = $array['id'];
        $_Data['category_id']               = $array['category_id'];
        $_Data['category_detail_id']        = $array['category_detail_id'];
        $_Data['category_detail_info_id']   = $array['category_detail_info_id'];
        $_Data['product_no']                = $array['product_no'];
        $_Data['price']                     = $array['price'];
        $_Data['discounted_price']          = $array['discounted_price'];
        $_Data['fee']                       = $array['fee'];
        $_Data['fee_type']                  = $array['fee_type'];
        $_Data['insurance']                 = $array['insurance'];
        $_Data['shipping_fee']              = $array['shipping_fee'];
        $_Data['stock']                     = $array['stock'];
        $_Data['payment_type']              = json_encode($array['payment_type'],JSON_UNESCAPED_UNICODE);
        $_Data['shipping']                  = json_encode($array['shipping'],JSON_UNESCAPED_UNICODE);
        $_Data['is_life']                   = $array['is_life'];
        $_Data['is_delete']                 = 0;
        $_Data['contents']                  = $array['contents'];
        $_Data['shoppingGuidelines']        = $array['shoppingGuidelines'];
        $_Data['image']                     = json_encode($IDImageArray,JSON_UNESCAPED_UNICODE);
        $_Data['tag']                       = json_encode($array['tag'],JSON_UNESCAPED_UNICODE);
        
        $payment_type = $array['payment_type'];
        
        if(!in_array(1,$payment_type) && $array['has_attr'] == 0){
            $_Data['is_life']   = 1;
            $_Data['status']    = 2;
            $status = 'ready';
        }else {
            $_Data['status']    = 1;
            $status = 'not';
        }
        
        $result = $this->productRepository->updateData($_Data);
        
        if($result == 'bad'){
            
            return [
                'status' => false,
                'message' => '更新失敗',
            ];
        }
        
        $attr = [];
        $ary_attr = [];
        $array1 = [];
        $array2 = [];
        $combination = [];
        $name = [];
            
        //原有規格新增屬性
        if($array['has_attr'] == 1 && count($array['Detail']) > 0){
                
            $ary_product_attr = $this->productRepository->getAttrDataByPID($array['id'],$lang['id']); 
            
            if(!$ary_product_attr){
                return [
                    'status' => false,
                    'message' => '請求失敗'
                ];
            }
                
            foreach ($array['Detail'] as $k => $val) {
                    
                foreach ($val as $item) {
                    
                    if(!array_key_exists('id',$item)){
                            
                        $attr = [
                            'p_id'          => $array['id'],
                            'attr_id'       => $item['attr_id'],
                            'attrd_id'      => $item['attrd_id'],
                            'is_life'       => 1,
                            'created_at'    => date('Y-m-d H:i'),
                            'updated_at'    => date('Y-m-d H:i'),
                        ];
                            
                        $ary_attr[] = $attr;
                            
                        DB::beginTransaction();
                        try {
                            $newId = DB::table('products_attribute')->insertGetId($attr);
                                
                            if($k == 0){
                                array_push($array1,$newId);
                            }
                            if($k == 1){
                                array_push($array2,$newId);
                            }
                                
                            // $db_attr = $this->modProductsAttribute->getDataBy
                                    
                            DB::commit();
                        } catch(\Illuminate\Database\QueryException $ex) {
                            DB::rollback();
                                                
                            $message =  $ex->getMessage();
                            cxcore_logs(public_path("Logs/Active/Store"), $message);
                                            
                            return [
                                'status' => false,
                                'message' => '更新失敗',
                            ];
                                                
                        }
                    }
                }
            }
                
            //設置2個類別
            if(count($array2) > 0){
                    
                //第二規格新增類別
                if(count($array1) == 0){
                        
                    if($ary_product_attr){
                        
                        foreach ($array2 as $id2) {
                            foreach ($ary_product_attr as $value) {
                                    
                                $NewAttrdData = $this->productRepository->getAttrDataByID($id2); 
                                
                                if(!$NewAttrdData){
                                    return [
                                        'status' => false,
                                        'message' => '請求失敗'
                                    ];
                                }
                                
                                if($value['attr_id'] != $NewAttrdData['attr_id']){
                                        
                                    //組合排序
                                    if($value['attr_id'] < $NewAttrdData['attr_id']){
                                            
                                        $combination[] = [
                                            'pa_id1'        => $value['id'],
                                            'pa_id2'        => $id2,
                                            'difference'    => 0,
                                            'stock'         => 0,
                                            'created_at'    => date('Y-m-d H:i'),
                                            'updated_at'    => date('Y-m-d H:i'),
                                        ];
                                        
                                    }else{
                                            
                                        $combination[] = [
                                            'pa_id1'        => $id2,
                                            'pa_id2'        => $value['id'],
                                            'difference'    => 0,
                                            'stock'         => 0,
                                            'created_at'    => date('Y-m-d H:i'),
                                            'updated_at'    => date('Y-m-d H:i'),
                                        ];
                                    }
                                        
                                }
                                    
                                // $AttrDetailData = $this->modProductConbination->getDataByPIDs($value['id']);
                                    
                                // foreach ($AttrDetailData as $item) {
                                //     $_Combination = [];
                                //     $_Combination['id']            = $item['id'];
                                //     $_Combination['is_life']       = 0;
                                    
                                //     $Combination = $this->modProductConbination->updateData($_Combination);
                                // }
                            }
                        }
                    }
                }else{
                        
                    foreach ($array1 as $id1) {
                        foreach ($array2 as $id2) {
                                
                            $NewAttrdData1 = $this->productRepository->getAttrDataByID($id1); 
                            $NewAttrdData2 = $this->productRepository->getAttrDataByID($id2); 
                            
                            if(!$NewAttrdData1 || !$NewAttrdData2){
                                return [
                                    'status' => false,
                                    'message' => '請求失敗'
                                ];
                            }
                                
                            //組合排序
                            if($NewAttrdData1['attr_id'] < $NewAttrdData2['attr_id']){
                                    
                                $combination[] = [
                                    'pa_id1'        => $id1,
                                    'pa_id2'        => $id2,
                                    'difference'    => 0,
                                    'stock'         => 0,
                                    'created_at'    => date('Y-m-d H:i'),
                                    'updated_at'    => date('Y-m-d H:i'),
                                ];
                            }else{
                                    
                                $combination[] = [
                                    'pa_id1'        => $id2,
                                    'pa_id2'        => $id1,
                                    'difference'    => 0,
                                    'stock'         => 0,
                                    'created_at'    => date('Y-m-d H:i'),
                                    'updated_at'    => date('Y-m-d H:i'),
                                ];
                            }
                        }
                    }
                        
                    foreach ($ary_product_attr as $value) {
                        
                        foreach ($array1 as $id1) {
                                    
                            $NewAttrdData = $this->productRepository->getAttrDataByID($id1); 
                            
                            if(!$NewAttrdData){
                                return [
                                    'status' => false,
                                    'message' => '請求失敗'
                                ];
                            }
                                    
                            if($value['attr_id'] != $NewAttrdData['attr_id']){
                                
                                $NewAttrdData = $this->productRepository->getAttrDataByID($id1); 
                                    
                                //組合排序
                                if($value['attr_id'] < $NewAttrdData['attr_id']){
                                    
                                    $combination[] = [
                                        'pa_id1'        => $value['id'],
                                        'pa_id2'        => $id1,
                                        'difference'    => 0,
                                        'stock'         => 0,
                                        'created_at'    => date('Y-m-d H:i'),
                                        'updated_at'    => date('Y-m-d H:i'),
                                    ];
                                        
                                }else{
                                        
                                    $combination[] = [
                                        'pa_id1'        => $id1,
                                        'pa_id2'        => $value['id'],
                                        'difference'    => 0,
                                        'stock'         => 0,
                                        'created_at'    => date('Y-m-d H:i'),
                                        'updated_at'    => date('Y-m-d H:i'),
                                    ];
                                }
                            }
                        }
                    }
                        
                    foreach ($ary_product_attr as $value) {
                            
                        foreach ($array2 as $id2) {
                                    
                            $NewAttrdData = $this->productRepository->getAttrDataByID($id2); 
                            
                            if(!$NewAttrdData){
                                return [
                                    'status' => false,
                                    'message' => '請求失敗'
                                ];
                            }
                                    
                            if($value['attr_id'] != $NewAttrdData['attr_id']){
                                    
                                //組合排序
                                if($value['attr_id'] < $NewAttrdData['attr_id']){
                                        
                                    $combination[] = [
                                        'pa_id1'        => $value['id'],
                                        'pa_id2'        => $id2,
                                        'difference'    => 0,
                                        'stock'         => 0,
                                        'created_at'    => date('Y-m-d H:i'),
                                        'updated_at'    => date('Y-m-d H:i'),
                                    ];
                                        
                                }else{
                                        
                                    $combination[] = [
                                        'pa_id1'        => $id2,
                                        'pa_id2'        => $value['id'],
                                        'difference'    => 0,
                                        'stock'         => 0,
                                        'created_at'    => date('Y-m-d H:i'),
                                        'updated_at'    => date('Y-m-d H:i'),
                                    ];
                                }
                            }
                        }
                    }
                }
                    
            }else{
                
                if($ary_product_attr){
                        
                    //如果有舊組合則先設定停用 再與新設定的規格合成新組合
                    if(count($array1) > 0){
                        
                        $getOldCombination = $this->productRepository->_getCombinationDataByPID($array['id'],'');
                        
                        if(!$getOldCombination){
                            return [
                                'status' => false,
                                'message' => '請求失敗'
                            ];
                        }
                            
                        foreach ($getOldCombination as $value) {
                                
                            if($value['pa_id2'] == -99){
                                    
                                $change = [];
                                $change['id'] = $value['id'];
                                $change['is_life'] = 0;
                                    
                                $updateData = $this->productRepository->updateCombinationData($change);
                                
                                if($updateData == 'bad'){
                                    return [
                                        'status' => false,
                                        'message' => '更新失敗'
                                    ];
                                }
                            }
                                
                        }
                    }
                        
                    foreach ($array1 as $id1) {
                        
                        foreach ($ary_product_attr as $value) {
                                
                            $NewAttrdData = $this->productRepository->getAttrDataByID($id1); 
                            
                            if(!$NewAttrdData){
                                return [
                                    'status' => false,
                                    'message' => '請求失敗'
                                ];
                            }
                                    
                            if($value['attr_id'] != $NewAttrdData['attr_id']){
                                    
                                //組合排序
                                if($value['attr_id'] < $NewAttrdData['attr_id']){
                                
                                    $combination[] = [
                                        'pa_id1'        => $value['id'],
                                        'pa_id2'        => $id1,
                                        'difference'    => 0,
                                        'stock'         => 0,
                                        'created_at'    => date('Y-m-d H:i'),
                                        'updated_at'    => date('Y-m-d H:i'),
                                    ];
                                }else{
                                    $combination[] = [
                                        'pa_id1'        => $id1,
                                        'pa_id2'        => $value['id'],
                                        'difference'    => 0,
                                        'stock'         => 0,
                                        'created_at'    => date('Y-m-d H:i'),
                                        'updated_at'    => date('Y-m-d H:i'),
                                    ];
                                }
                            } 
                        }
                    }
                        
                }else{
                    foreach ($array1 as $id1) {
                                
                        $combination[] = [
                            'pa_id1'        => $id1,
                            'pa_id2'        => -99,
                            'difference'    => 0,
                            'stock'         => 0,
                            'created_at'    => date('Y-m-d H:i'),
                            'updated_at'    => date('Y-m-d H:i'),
                        ];
                    }
                }
            }
                
            DB::beginTransaction();
            try {
                DB::table('products_combination')->insert($combination);
                            
                DB::commit();
            } catch(\Illuminate\Database\QueryException $ex) {
                DB::rollback();
                                            
                $message =  $ex->getMessage();
                cxcore_logs(public_path("Logs/Active/Store"), $message);
                                    
                return [
                    'status' => false,
                    'message' => '更新失敗',
                ];
                                            
            }
        }
        
        //有新規格則進入此做設定
        if($array['has_attr'] == 1 && count($array['ary_Detail']) > 0){
                
            $ary_product_attr = $this->productRepository->getAttrDataByPID($array['id'],$lang['id']);
                
            foreach($array['ary_Detail'] as $k => $val){
                    
                foreach ($val as $item) {
                        
                    $attr = [
                            'p_id'          => $array['id'],
                            'attr_id'       => $item['attr_id'],
                            'attrd_id'      => $item['attrd_id'],
                            'is_life'       => 1,
                            'created_at'    => date('Y-m-d H:i'),
                            'updated_at'    => date('Y-m-d H:i'),
                    ];
                        
                    $ary_attr[] = $attr;
                        
                    DB::beginTransaction();
                    try {
                        $newId = DB::table('products_attribute')->insertGetId($attr);
                            
                        if($k == 0){
                            array_push($array1,$newId);
                        }
                        if($k == 1){
                            array_push($array2,$newId);
                        }
                            
                        // $db_attr = $this->modProductsAttribute->getDataBy
                                
                        DB::commit();
                    } catch(\Illuminate\Database\QueryException $ex) {
                        DB::rollback();
                                            
                        $message =  $ex->getMessage();
                        cxcore_logs(public_path("Logs/Active/Store"), $message);
                                        
                        return [
                            'status' => false,
                            'message' => '更新失敗',
                        ];
                                            
                    }
                        
                }
                
            }
                
            //設置2個類別
            if(count($array2) > 0){
                foreach ($array1 as $id1) {
                    foreach ($array2 as $id2) {
                            
                        $combination[] = [
                            'pa_id1'        => $id1,
                            'pa_id2'        => $id2,
                            'difference'    => 0,
                            'stock'         => 0,
                            'created_at'    => date('Y-m-d H:i'),
                            'updated_at'    => date('Y-m-d H:i'),
                        ];
                    }
                }
            }else{
                    
                //如果有舊組合則先設定停用 再與新設定的規格合成新組合
                if($ary_product_attr){
                        
                    foreach ($array1 as $id1) {
                            
                        foreach ($ary_product_attr as $value) {
                                
                            $NewAttrdData = $this->productRepository->getAttrDataByID($id1); 
                            
                            if(!$NewAttrdData){
                                return [
                                    'status' => false,
                                    'message' => '請求失敗'
                                ];
                            }
                                    
                            if($value['attr_id'] != $NewAttrdData['attr_id']){
                                
                                $combination[] = [
                                    'pa_id1'        => $value['id'],
                                    'pa_id2'        => $id1,
                                    'difference'    => 0,
                                    'stock'         => 0,
                                    'created_at'    => date('Y-m-d H:i'),
                                    'updated_at'    => date('Y-m-d H:i'),
                                ];
                            }
                                
                            // $AttrDetailData = $this->modProductCombination->getDataByPIDs($value['id']);
                                
                            // foreach ($AttrDetailData as $item) {
                            //     $_Combination = [];
                            //     $_Combination['id']            = $item['id'];
                            //     $_Combination['is_life']       = 0;
                                    
                            //     $Combination = $this->modProductCombination->updateData($_Combination);
                            // }
                        }
                    }
                        
                }else{
                    foreach ($array1 as $id1) {
                                
                        $combination[] = [
                            'pa_id1'        => $id1,
                            'pa_id2'        => -99,
                            'difference'    => 0,
                            'stock'         => 0,
                            'created_at'    => date('Y-m-d H:i'),
                            'updated_at'    => date('Y-m-d H:i'),
                        ];
                            
                    }
                }
            }
                
            DB::beginTransaction();
            try {
                DB::table('products_combination')->insert($combination);
                            
                DB::commit();
            } catch(\Illuminate\Database\QueryException $ex) {
                DB::rollback();
                                            
                $message =  $ex->getMessage();
                cxcore_logs(public_path("Logs/Active/Store"), $message);
                                        
                return [
                    'status' => false,
                    'message' => '更新失敗',
                ];
                                            
            }
                
        }
            
        //若關閉屬性則進入此設定
        if($array['has_attr'] == 0){
                
            $getOldCombination = $this->productRepository->_getCombinationDataByPID($array['id'],'');
                        
            foreach ($getOldCombination as $value) {
                    
                $change = [];
                $change['id'] = $value['id'];
                $change['is_life'] = 0;
                                
                $updateData = $this->productRepository->updateCombinationData($change);
                
                if($updateData == 'bad'){
                    return [
                        'status' => false,
                        'message' => '更新失敗'
                    ];
                }
            }
            
            $ary_product_attr = $this->productRepository->getAttrDataByPID($array['id'],$lang['id']);
            
            if(!$ary_product_attr){
                $ary_product_attr = [];
            }
                
            foreach ($ary_product_attr as $value) {
                    
                $change = [];
                $change['id'] = $value['id'];
                $change['info']['is_life'] = 0;
                                
                $updateData = $this->productRepository->updateAttrData($change);
                
                if($updateData == 'bad'){
                    return [
                        'status' => false,
                        'message' => '更新失敗'
                    ];
                }
            }
        }
            
        foreach($array['product_name'] as $k => $val){
                
            $ary_name = $this->productRepository->_getNameByPID($array['id'],$val['lang']);
                
            if($ary_name){
                    
                $_Data = [];
                $_Data['id']        = $ary_name['id'];
                $_Data['name']      = $val['name'];
                $_Data['lang_id']   = $val['lang'];
                    
                $Data_name = $this->productRepository->updateNameData($_Data);
                
                if($Data_name == 'bad'){
                    return [
                        'status' => false,
                        'message' => '更新失敗'
                    ];
                }
                    
                $name[] = $_Data;
                    
            }else{
                    
                if(!empty($val['name'])){
                    $ary_data = [
                            'p_id'          => $array['id'],
                            'name'          => $val['name'],
                            'lang_id'       => $val['lang'],
                            'created_at'    => date('Y-m-d H:i'),
                            'updated_at'    => date('Y-m-d H:i'),
                    ];
                        
                    DB::beginTransaction();
                    try {
                        DB::table('products_name')->insert($ary_data);
                        $name[] = $ary_data;
                        DB::commit();
                    } catch(\Illuminate\Database\QueryException $ex) {
                        DB::rollback();
                                                        
                        $message =  $ex->getMessage();
                        cxcore_logs(public_path("Logs/Active/Store"), $message);
                                                    
                        return [
                            'status' => false,
                            'message' => '更新失敗',
                        ];
                                                        
                    }
                }
            }
        }
        
        $ary_Featured = [];
        
        if($status == 'not'){
                    
            $Featured = $this->featuredRepository->getFeaturedDetailByPId($array['id'],0);
                    
            if(!$Featured){
                $ary_Featured = [];
            }
                    
            foreach ($Featured as $_item) {
                        
                $ary_Featured = [];
                $ary_Featured['id']         = $_item['id'];
                $ary_Featured['is_life']    = 0;
                        
                $FeaturedData = $this->featuredRepository->updateFeaturedDetailData($ary_Featured);
                
                if($FeaturedData == 'bad'){
                    return [
                        'status' => false,
                        'message' => '更新失敗'
                    ];
                }
            }
        }
        
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $array, 
            'attr' => $ary_attr, 
            'combination' => $combination, 
            'product_name' => $name ,
            'FeaturedData' => $ary_Featured,
            'page_status'  => $status
        ];
    }
    
    public function updateCalculation(array $Info, array $periodData, array $combinationData)
    {
        $life = 0;
        
        if(count($combinationData) > 0){
            
            foreach ($combinationData as $val) {
                if($val['is_life'] == 1){
                    $life = 1;
                }
            }
        }
        
        if(count($periodData) > 0){
            $life = 1;
        }
        
        $ary_combination = [];
        $ary_period = [];
        
        $_Data = [];
        $_Data['id']            = $Info['id'];
        $_Data['is_life']       = $life;
        $_Data['status']        = 2;
                
        $result = $this->productRepository->updateData($_Data);
        
        if($result == 'bad'){
            return [
                'status' => false,
                'message' => '更新失敗'
            ];
        }
        
        foreach ($combinationData as $value) {
            
            $_Data = [];
            $_Data['id']            = $value['id'];
            $_Data['difference']    = $value['difference'];
            $_Data['type']          = $value['type'];
            $_Data['is_life']       = $value['is_life'];
            $_Data['stock']         = $value['stock'];
                
            $Data = $this->productRepository->updateCombinationData($_Data); 
            
            if($Data == 'bad'){
                return [
                    'status' => false,
                    'message' => '更新失敗'
                ];
            }
                
            $ary_combination[] = $_Data;
        }
        
        if($periodData){
                
            foreach ($periodData as $val) {
                
                if(array_key_exists('id',$val)){
                    $_Data = [];
                    $_Data['id']                = $val['id'];
                    $_Data['is_life']           = 0;
                            
                    $Data = $this->productRepository->updatePeriodData($_Data); 
                    
                    if($Data == 'bad'){
                        return [
                            'status' => false,
                            'message' => '更新失敗'
                        ];
                    }
                }
            }
                
            $ary_paymentType = json_decode($Info['payment_type']);
                
            if(in_array("1", $ary_paymentType)){
            
                foreach ($periodData as $value) { 
                        
                    $getData = $this->productRepository->getPeriodDataByPeriod($Info['id'],$value['period']);
                        
                    if($getData){
                            
                        $_Data = [];
                        $_Data['id']                = $getData['id'];
                        $_Data['p_id']              = $Info['id'];
                        $_Data['period']            = $value['period'];
                        $_Data['interest']          = $value['interest'];
                        $_Data['interest_type']     = $value['interest_type'];
                        $_Data['is_life']           = 1;
                        $_Data['jsonData']          = json_encode($value['jsonData'],JSON_UNESCAPED_UNICODE);
                            
                        $Data = $this->productRepository->updatePeriodData($_Data); 
                        
                        if($Data == 'bad'){
                            return [
                                'status' => false,
                                'message' => '更新失敗'
                            ];
                        }
                            
                        $ary_period[] = $_Data;
                            
                    }else{
                            
                        $_Data = [
                            'p_id'              => $Info['id'],
                            'period'            => $value['period'],
                            'interest'          => $value['interest'],
                            'interest_type'     => $value['interest_type'],
                            'jsonData'          => json_encode($value['jsonData'],JSON_UNESCAPED_UNICODE),
                            'is_life'           => 1,
                            'created_at'        => date('Y-m-d H:i'),
                            'updated_at'        => date('Y-m-d H:i'),
                        ];
                            
                        DB::beginTransaction();
                        try {
                            DB::table('products_periods')->insert($_Data);
                            $ary_period[] = $_Data;
                            DB::commit();
                        } catch(\Illuminate\Database\QueryException $ex) {
                            DB::rollback();
                                                            
                            $message =  $ex->getMessage();
                            cxcore_logs(public_path("Logs/Active/Store"), $message);
                                                        
                            return [
                                'status' => false,
                                'message' => '更新失敗'
                            ];                            
                        }
                    }
                }
            }
                
        }else{
                
            foreach ($periodData as $value) {
                $ary_period[] = [
                        'p_id'              => $Info['id'],
                        'period'            => $value['period'],
                        'interest'          => $value['interest'],
                        'interest_type'     => $value['interest_type'],
                        'jsonData'          => json_encode($value['jsonData'],JSON_UNESCAPED_UNICODE),
                        'is_life'           => 1,
                        'created_at'        => date('Y-m-d H:i'),
                        'updated_at'        => date('Y-m-d H:i'),
                ];
            }
                
            DB::beginTransaction();
            try {
                DB::table('products_periods')->insert($ary_period);
                                
                DB::commit();
            } catch(\Illuminate\Database\QueryException $ex) {
                DB::rollback();
                                                
                $message =  $ex->getMessage();
                cxcore_logs(public_path("Logs/Active/Store"), $message);
                                            
                return [
                    'status' => false,
                    'message' => '更新失敗'
                ];
                                                
            }
        }
        
        $Featured = $this->featuredRepository->getFeaturedDetailByPId($Info['id'],0);
                    
        if(!$Featured){
            $ary_Featured = [];
        }
                    
        foreach ($Featured as $_item) {
                        
            $ary_Featured = [];
            $ary_Featured['id']         = $_item['id'];
            $ary_Featured['is_life']    = 0;
                        
            $FeaturedData = $this->featuredRepository->updateFeaturedDetailData($ary_Featured);
                
            if($FeaturedData == 'bad'){
                return [
                    'status' => false,
                    'message' => '更新失敗'
                ];
            }
        }
    
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $Info, 
            'ary_combination' => $ary_combination, 
            'ary_period' => $ary_period, 
            'FeaturedData' => $ary_Featured
        ];
    }
    
    public function changeLife($id,$is_life)
    {
        $combination = $this->productRepository->getCombinationDataByPID($id,'');
        
        //確認是否為單一規格
        if(count($combination) == 0){
            $combination = $this->productRepository->_getCombinationDataByPID($id,'');
        }
        
        $count_life = 0;
        
        if(count($combination) > 0 && $is_life == 1){
            
            foreach ($combination as $val) {
                if($val['is_life'] == 1){
                    $count_life ++ ;
                }
            }
            
            if($count_life == 0 ){
                return response()->json(['status' => false, 'type'=> 'combination_close']);
            }
        }
        
        $_Data = [];
        $_Data['id']            = $id;
        $_Data['is_life']       = $is_life;
        
        $Data = $this->productRepository->updateData($_Data); 
        
        if($Data == 'bad'){
            return [
                'status' => false,
                'message' => '更新失敗'
            ];
        }
        
        $Featured = $this->featuredRepository->getFeaturedDetailByPId($id,0);
                    
        if(!$Featured){
            $ary_Featured = [];
        }
                    
        foreach ($Featured as $_item) {
                        
            $ary_Featured = [];
            $ary_Featured['id']         = $_item['id'];
            $ary_Featured['is_life']    = $is_life;
                        
            $FeaturedData = $this->featuredRepository->updateFeaturedDetailData($ary_Featured);
                
            if($FeaturedData == 'bad'){
                return [
                    'status' => false,
                    'message' => '更新失敗'
                ];
            }
        }
        
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $_Data,
            'FeaturedData' => $ary_Featured
        ];
    }
    
    public function deleteData($id)
    {
        $_Data = [];
        $_Data['id']            = $id;
        $_Data['is_delete']     = 1;
        
        $Data = $this->productRepository->updateData($_Data); 
        
        if($Data == 'bad'){
            return [
                'status' => false,
                'message' => '更新失敗'
            ];
        }
        
        $Featured = $this->featuredRepository->getFeaturedDetailByPId($id,0);
                    
        if(!$Featured){
            $ary_Featured = [];
        }
                    
        foreach ($Featured as $_item) {
                        
            $ary_Featured = [];
            $ary_Featured['id']         = $_item['id'];
            $ary_Featured['is_delete']  = 1;
                        
            $FeaturedData = $this->featuredRepository->updateFeaturedDetailData($ary_Featured);
                
            if($FeaturedData == 'bad'){
                return [
                    'status' => false,
                    'message' => '更新失敗'
                ];
            }
        }
        
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $_Data,
            'FeaturedData' => $ary_Featured
        ];
        
    }
    
    public function removeAttr($id,$attr_id,$type)
    {
        $ary_lang = $this->languagesRepository->getDataByMain();
        
        if(!$ary_lang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
                
        $lang['id'] = $ary_lang['id'];
        
        //刪除 1:規格 2:屬性
        if($type == 1){ 
            
            $AttrData = $this->productRepository->getAttrDataByAttrId($id,$attr_id);
            // <!--Log::info(print_r($AttrData,1));-->
            if($AttrData){
                
                $_Combination = [];
                
                foreach ($AttrData as $value) {
                    
                    $CombinationlData = $this->productRepository->getCombinationDataByPID($value['p_id'],'');
                    
                    $_Data = [];
                    $_Data['id']                    = $value['id'];
                    $_Data['info']['is_life']       = 0;
                            
                    $Data = $this->productRepository->updateAttrData($_Data);
                    
                    if($Data == 'bad'){
                        return [
                            'status' => false,
                            'message' => '更新失敗'
                        ];
                    }
                    
                    
                    // Log::info(print_r($CombinationlData,1));
                    if($CombinationlData){
                        
                        foreach ($CombinationlData as $item) {
                            $_Combination = [];
                            $_Combination['id']            = $item['id'];
                            $_Combination['is_life']       = 0;
                            
                            $Combination = $this->productRepository->updateCombinationData($_Combination);
                                
                            if($Combination == 'bad'){
                                return [
                                    'status' => false,
                                    'message' => '更新失敗'
                                ];
                            }
                        }
                    }
                }
                //   return;          
                $ary_product_attr = $this->productRepository->getAttrDataByPID($id,$lang['id']);
                            
                $combination = [];
                //若尚有規格則新增單一屬性組合
                if($ary_product_attr){
                                
                    foreach ($ary_product_attr as $item) {
                            
                        $combination[] = [
                            'pa_id1'        => $item['id'],
                            'pa_id2'        => -99,
                            'difference'    => 0,
                            'stock'         => 0,
                            'created_at'    => date('Y-m-d H:i'),
                            'updated_at'    => date('Y-m-d H:i'),
                        ];
                                
                    }
                                
                    DB::beginTransaction();
                    try {
                        DB::table('products_combination')->insert($combination);
                                            
                        DB::commit();
                                    
                    } catch(\Illuminate\Database\QueryException $ex) {
                        DB::rollback();
                                                            
                        $message =  $ex->getMessage();
                        cxcore_logs(public_path("Logs/Active/Store"), $message);
                                                        
                        return [
                            'status' => false,
                            'message' => '更新失敗'
                        ];
                                                            
                    }
                                
                }
                    
            }else{
                return [
                    'status' => false,
                    'message' => '更新失敗'
                ];
            }
        
        }elseif($type == 2){
            
            $_Data = [];
            $_Data['id']                    = $attr_id;
            $_Data['info']['is_life']       = 0;
                    
            $Data = $this->productRepository->updateAttrData($_Data);
            
            if($Data == 'bad'){
                return [
                    'status' => false,
                    'message' => '更新失敗'
                ];
            }
                
            $CombinationlData = $this->productRepository->getCombinationDataByAttrID($attr_id);
            
            $_Combination = [];
            
            if($CombinationlData){
                foreach ($CombinationlData as $item) {
                    $_Combination = [];
                    $_Combination['id']            = $item['id'];
                    $_Combination['is_life']       = 0;
                                
                    $Combination = $this->productRepository->updateData($_Combination);
                    
                    if($Combination == 'bad'){
                        return [
                            'status' => false,
                            'message' => '更新失敗'
                        ];
                    }
                }
            }
                
            $AttrData = $this->productRepository->getAttrDataByAttrId($id,$attr_id);
            
            if(!$AttrData){
                    
                $ary_product_attr = $this->productRepository->getAttrDataByPID($id,$lang['id']);
                            
                $combination = [];
                //若尚有規格則新增單一屬性組合
                if($ary_product_attr){
                                
                    foreach ($ary_product_attr as $item) {
                            
                        $combination[] = [
                            'pa_id1'        => $item['id'],
                            'pa_id2'        => -99,
                            'difference'    => 0,
                            'stock'         => 0,
                            'created_at'    => date('Y-m-d H:i'),
                            'updated_at'    => date('Y-m-d H:i'),
                        ];
                                    
                    }
                                
                    DB::beginTransaction();
                    try {
                        DB::table('products_combination')->insert($combination);
                                            
                        DB::commit();
                                    
                    } catch(\Illuminate\Database\QueryException $ex) {
                        DB::rollback();
                                                            
                        $message =  $ex->getMessage();
                        cxcore_logs(public_path("Logs/Active/Store"), $message);
                                                        
                        return [
                            'status' => false,
                            'message' => '更新失敗'
                        ];
                                                            
                    }         
                }
            }
        }
        
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $_Data, 
            'Combination' => $_Combination, 
            'NewCombination' => $combination
        ];
    
    }
    
    public function deleteImage($product_no,$key)
    {
        $Info = $this->productRepository->getDataByProductNo($product_no);
        
        if(!$Info){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $ary_image = json_decode($Info['image']);
        
        if(count($ary_image) > 0){
            
            foreach ($ary_image as $k => $val) { 
            
                if($k == $key){
                    unset($ary_image[$k]);
                }
            }
            
            $_ary_image = array_values($ary_image);
            
            $main = 0;
            foreach ($_ary_image as $k => $val) {
                
                if($val->main == 1){
                    $main = 1;
                }
            }
            
            if($main == 0){
                $_ary_image[0]->main = 1;
            }
            
            $_Data = [];
            $_Data['id']        = $Info['id'];
            $_Data['image']     = json_encode($_ary_image,JSON_UNESCAPED_UNICODE);
            
            $Data = $this->productRepository->updateData($_Data); 
            
            if($Data == 'bad'){
                return [
                    'status' => false,
                    'message' => '更新失敗'
                ];
            }
            
        }else{
            return [
                'status' => false,
                'message' => '更新失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $_Data
        ];
    }
}