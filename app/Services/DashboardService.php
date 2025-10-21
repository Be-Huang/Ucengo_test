<?php

namespace App\Services;

use App\Repositories\{AttributeRepository,LanguagesRepository,MemberRepository,OrderRepository,ProductRepository,ReviewRepository};
use Log;
use Storage;

final class DashboardService
{
    /**
     * 建構
     */
    public function __construct(
        public AttributeRepository $attributeRepository,
        public LanguagesRepository $languagesRepository,
        public MemberRepository $memberRepository,
        public OrderRepository $orderRepository,
        public ProductRepository $productRepository,
        public ReviewRepository $reviewRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getData()
    {
        $MainLang = $this->languagesRepository->getDataByMain();

        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $memberData = $this->memberRepository->getData();
        
        if(!$memberData){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $productData = $this->productRepository->getData(array());
        
        if(!$productData){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $Date_start = date('Y-m-d').' 00:00:00';
        $Date_end = date('Y-m-d').' 23:59:59';
        $Month_start = date('Y-m-01').' 00:00:00';
        $Month_end = date('Y-m-d',strtotime(date('Y-m-01').'+1 month -1 day')).' 23:59:59';
        
        $ary_search = [];
        $ary_search['date_start'] = $Date_start;
        $ary_search['date_end'] = $Date_end;
        
        // 當日訂單
        $Date_Order = $this->orderRepository->getData($ary_search);
        
        $ary_search = [];
        $ary_search['date_start'] = $Month_start;
        $ary_search['date_end'] = $Month_end;
        
        // 當月訂單
        $Month_Order = $this->orderRepository->getData($ary_search);
        $Month_DetailTop3 = $this->orderRepository->getDetailDataBySum($ary_search);
        
        $Total_DetailTop3 = $this->orderRepository->getDetailDataBySum(array());
        
        $dateData = [];
        $monthData = [];
        
        $dateData['orders'] = count($Date_Order);
        $monthData['orders'] = count($Month_Order);
        
        $dateData['revenue'] = 0;
        $monthData['revenue'] = 0;
        
        foreach($Date_Order as $val){
            $dateData['revenue'] = $dateData['revenue'] + (Float)$val['price_review'];
        }
        
        foreach($Month_Order as $val){
            $monthData['revenue'] = $monthData['revenue'] + (Float)$val['price_review'];
        }
        
        foreach ($Month_DetailTop3 as $k => $val) {
            
            $ProductData = $this->productRepository->getDataByID($val['p_id']);
        
            $ary_image = json_decode($ProductData['image']);
            
            foreach ($ary_image as $_k => $_val) { 
                
                if($_val->main == 1){
                    $Month_DetailTop3[$k]['image'] = $this->base_url.'/show?product='.$ProductData['product_no'].'&key='.$_k;
                }
            }
            
            $ary_pname = $this->productRepository->getNameByPID($val['p_id']);
            
            foreach ($ary_pname as $item) {
                
                if($item['lang_id'] == $MainLang['id']){
                    $Month_DetailTop3[$k]['p_name'] = $item['name'];
                }
            }
            
            $combination = $this->productRepository->getCombinationDataByPID($val['p_id'],'user');
        
            //確認是否為單一規格
            if(count($combination) == 0){
                $combination = $this->productRepository->_getCombinationDataByPID($val['p_id'],'user');
            }
            
            if(count($combination) >0){
                $Month_DetailTop3[$k]['has_attr'] = 1;
                $Month_DetailTop3[$k]['attr_id'] = -99;
                
                foreach ($combination as $value) { 
                    
                    if($value['id'] == $val['pc_id']){
                            
                        $ary_name1 = $this->attributeRepository->getDetailDataByAttrdID($value['attrd_min'],$MainLang['id'] );
                        
                        $Month_DetailTop3[$k]['name1'] = $ary_name1['name'];
                        
                        if($value['pa_id2'] != -99){
                            $ary_name2 = $this->attributeRepository->getDetailDataByAttrdID($value['attrd_max'],$MainLang['id'] );
                            
                            $Month_DetailTop3[$k]['name2'] = $ary_name2['name'];
                        }
                    }
                }
                                
            }else{
                $Month_DetailTop3[$k]['has_attr'] = 0;
                $Month_DetailTop3[$k]['attr_id'] = -99;
            }
            
            $review_search = [];
            $review_search['p_id'] = $val['p_id'];
            $review_search['lang_id'] = $MainLang['id'];
            
            // 評價系統
            $ary_product_review = $this->reviewRepository->getDataByPaginate($review_search,5);
            $all_product_review = $this->reviewRepository->getDataByPID($review_search['p_id'],$review_search['lang_id']);
            
            $Month_DetailTop3[$k]['total_rating'] = $ary_product_review->total(); // 總資料數量
            
            $ratings = array_map(function ($review) {
                return $review['star_rating']; // 或者根據你的資料結構，使用適當的欄位名稱
            }, $all_product_review);
            
            // 計算平均值
            $Month_DetailTop3[$k]['rating'] = count($ratings) > 0 ? array_sum($ratings) / count($ratings) : 0;
        }
        
        foreach ($Total_DetailTop3 as $k => $val) {
            
            $ProductData = $this->productRepository->getDataByID($val['p_id']);
        
            $ary_image = json_decode($ProductData['image']);
            
            foreach ($ary_image as $_k => $_val) { 
                
                if($_val->main == 1){
                    $Total_DetailTop3[$k]['image'] = $this->base_url.'/show?product='.$ProductData['product_no'].'&key='.$_k;
                }
            }
            
            $ary_pname = $this->productRepository->getNameByPID($val['p_id']);
            
            foreach ($ary_pname as $item) {
                
                if($item['lang_id'] == $MainLang['id']){
                    $Total_DetailTop3[$k]['p_name'] = $item['name'];
                }
            }
            
            $combination = $this->productRepository->getCombinationDataByPID($val['p_id'],'user');
        
            //確認是否為單一規格
            if(count($combination) == 0){
                $combination = $this->productRepository->_getCombinationDataByPID($val['p_id'],'user');
            }
            
            if(count($combination) >0){
                $Total_DetailTop3[$k]['has_attr'] = 1;
                $Total_DetailTop3[$k]['attr_id'] = -99;
                
                foreach ($combination as $value) { 
                    
                    if($value['id'] == $val['pc_id']){
                        $ary_name1 = $this->attributeRepository->getDetailDataByAttrdID($value['attrd_min'],$MainLang['id'] );
                        
                        $Total_DetailTop3[$k]['name1'] = $ary_name1['name'];
                        
                        if($value['pa_id2'] != -99){
                            $ary_name2 = $this->attributeRepository->getDetailDataByAttrdID($value['attrd_max'],$MainLang['id'] );
                            
                            $Total_DetailTop3[$k]['name2'] = $ary_name2['name'];
                        }
                    }
                }
                                
            }else{
                $Total_DetailTop3[$k]['has_attr'] = 0;
                $Total_DetailTop3[$k]['attr_id'] = -99;
            }
            
            $review_search = [];
            $review_search['p_id'] = $val['p_id'];
            $review_search['lang_id'] = $MainLang['id'];
            
            // 評價系統
            $ary_product_review = $this->reviewRepository->getDataByPaginate($review_search,5);
            $all_product_review = $this->reviewRepository->getDataByPID($review_search['p_id'],$review_search['lang_id']);
            
            $Total_DetailTop3[$k]['total_rating'] = $ary_product_review->total(); // 總資料數量
            
            $ratings = array_map(function ($review) {
                return $review['star_rating']; // 或者根據你的資料結構，使用適當的欄位名稱
            }, $all_product_review);
            
            // 計算平均值
            $Total_DetailTop3[$k]['rating'] = count($ratings) > 0 ? array_sum($ratings) / count($ratings) : 0;
        }
        
        // 最近31天的營業額
        $revenue_last31days = $this->orderRepository->getRevenueByLast31Days();
        // 最近12月的營業額
        $revenue_last12months = $this->orderRepository->getRevenueByLast12Months();
        
        return [
            'status' => true,
            'message' => '請求成功',
            'memberData' => $memberData,
            'productData' => $productData,
            'dateData' => $dateData,
            'monthData' => $monthData,
            'month_DetailTop3' => $Month_DetailTop3,
            'total_DetailTop3' => $Total_DetailTop3,
            'revenue_last31days' => $revenue_last31days,
            'revenue_last12months' => $revenue_last12months
        ];
    }
}