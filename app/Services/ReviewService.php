<?php

namespace App\Services;

use App\Repositories\{ProductRepository,LanguagesRepository,ReviewRepository};
use Log;
use Storage,Session;

final class ReviewService
{
    /**
     * 建構
     */
    public function __construct(
        public ReviewRepository $reviewRepository,
        public ProductRepository $productRepository,
        public LanguagesRepository $languagesRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getDataByPaginate(array $array)
    {
        $result = $this->reviewRepository->getDataByPaginate($array);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }

        $search = [];
        $search['lang_id'] = $array['lang_id'];
        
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
            'ary_product' => $ary_product
        ];
    }
    
    public function showEvaluate(array $search)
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
        Log::info(print_r($search,1));
        
        $result = $this->reviewRepository->getDataByPaginate($search);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }

        // 評價系統
        $all_product_review = $this->reviewRepository->getDataByPID($search['p_id'],$search['lang_id']);
        
        $totalItems = count($all_product_review); // 總資料數量
        
        $ratings = array_map(function ($review) {
            return $review['star_rating']; // 或者根據你的資料結構，使用適當的欄位名稱
        }, $all_product_review);
        
        // 計算平均值
        $average_rating = count($ratings) > 0 ? array_sum($ratings) / count($ratings) : 0;
        
        return [
            'status' => true,
            'message' => '請求成功',
            'list' => $result,
            'evaluate_count' => $totalItems,
            'average_rating' => $average_rating
        ];
    }
    
    public function _getData()
    {
        $MainLang = $this->languagesRepository->getDataByMain();

        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $search = [];
        $search['lang_id'] = $MainLang['id'];
        
        $ary_product = $this->productRepository->getData($search);
        
        if(!$ary_product){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $Info = [];
        $Info['code'] = '';
        $Info['type'] = -99;
        $Info['category_id'] = -99;
        $Info['product_id'] = -99;
        $Info['redeemable_times'] = 0;
        $Info['redeemed_times'] = 0;
        $Info['date_start'] = '';
        $Info['date_end'] = '';
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $Info,
            'ary_product' => $ary_product
        ];
    }
    
    public function getInfo(int $id)
    {
        $MainLang = $this->languagesRepository->getDataByMain();

        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $result = $this->reviewRepository->getDataByID($id,$MainLang['id']);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        if($result['is_delete'] == 1)
        {
            return [
                'status' => false,
                'message' => '已刪除'
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $result
        ];
    }
    
    public function getInfoByPID(int $Pid)
    {
        $MainLang = $this->languagesRepository->getDataByMain();

        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $result = $this->reviewRepository->getDataByPID($Pid,$MainLang['id']);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $result
        ];
    }
    
    public function saveData(array $array)
    {
        $result = $this->reviewRepository->saveData($array);
        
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
        $MainLang = $this->languagesRepository->getDataByMain();

        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $reviewData = $this->reviewRepository->getDataByID($array['id'],$MainLang['id']);
        
        if(!$reviewData)
        {
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $array['reply_time'] = date('Y-m-d H:i:s');
        
        $result = $this->reviewRepository->updateData($array); 
        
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
    
    public function changeLife($id,$is_life)
    {
        $array = [];
        $array['id']            = $id;
        $array['is_life']       = $is_life;
        
        $result = $this->reviewRepository->updateData($array); 
        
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
        
        $result = $this->reviewRepository->updateData($array); 
        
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
}