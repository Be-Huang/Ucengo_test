<?php

namespace App\Services;

use App\Repositories\{CategoryRepository,CouponRepository,ProductRepository,LanguagesRepository};
use Log;
use Storage;

final class CouponService
{
    /**
     * 建構
     */
    public function __construct(
        public CategoryRepository $categoryRepository,
        public CouponRepository $couponRepository,
        public ProductRepository $productRepository,
        public LanguagesRepository $languagesRepository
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
        
        $Info = [];
        $Info['code'] = '';
        $Info['type'] = -99;
        $Info['category_id'] = -99;
        $Info['product_id'] = -99;
        $Info['redeemable_times'] = 0;
        $Info['redeemed_times'] = 0;
        $Info['amount'] = 0;
        $Info['symbol'] = 'USDT';
        $Info['date_start'] = '';
        $Info['date_end'] = '';
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $Info,
            'ary_category' => $ary_category,
            'ary_product' => $ary_product
        ];
    }
    
    public function getInfo(int $id)
    {
        $result = $this->couponRepository->getDataByID($id);
        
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
        
        $MainLang = $this->languagesRepository->getDataByMain();

        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $search = [];
        $search['lang_id'] = $MainLang['id'];
        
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
        
        $result['date_start'] = date('Y-m-d',strtotime($result['date_start']));
        $result['date_end'] = date('Y-m-d',strtotime($result['date_end']));
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $result,
            'ary_category' => $ary_category,
            'ary_product' => $ary_product
        ];
    }
    
    public function getInfoByType(int $type, string $date_start, string $date_end)
    {
        $result = $this->couponRepository->getDataByType($type,$date_start,$date_end);
        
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
        // 到期日為當日最後一分鐘
        $array['date_end'] = date_format(date_create($array['date_end']),"Y-m-d 23:59:59");
        
        $result = $this->couponRepository->saveData($array);
        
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
        // 到期日為當日最後一分鐘
        $array['date_end'] = date_format(date_create($array['date_end']),"Y-m-d 23:59:59");
        
        $result = $this->couponRepository->updateData($array); 
        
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
        
        $result = $this->couponRepository->updateData($array); 
        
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
        
        $result = $this->couponRepository->updateData($array); 
        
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