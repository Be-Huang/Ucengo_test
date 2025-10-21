<?php

namespace App\Services;

use App\Repositories\{CategoryRepository,CarouselRepository,ProductRepository,LanguagesRepository};
use DB,Log;
use Storage;
use Session;

final class CategoryService
{
    /**
     * 建構
     */
    public function __construct(
        public CategoryRepository $categoryRepository,
        public CarouselRepository $carouselRepository,
        public ProductRepository $productRepository,
        public LanguagesRepository $languagesRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getDataByPaginate(array $array)
    {
        $result = $this->categoryRepository->getDataByPaginate($array);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'list' => $result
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
        
        if(Session::has('user_lang')){
            $search['lang_id'] = Session::get('user_lang');
        }else{
            $search['lang_id'] = $MainLang['id'];
        }
        
        $CategoryList = $this->categoryRepository->_getData($search);
        
        if(!$CategoryList){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $CarouselList = $this->carouselRepository->_getData($search);
        
        if(!$CarouselList){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $cate_key = 0;
        $ary_category = [];
        $CategoryInfo = [];
        
        foreach ($CarouselList as $k => $value) {
            $CarouselList[$k]['src'] = $this->base_url.'/showCarousel?carousel='.$value['customize_id'];
        }
        
        // foreach ($CategoryList as $k => $value) {
            
        //     $ary_name = $this->categoryRepository->_getNameByLangId($search['lang_id'],$value['id']);
            
        //     if(!$ary_name){
                
        //         $ary_name = $this->categoryRepository->_getNameByLangId($MainLang['id'],$value['id']);
        //     }
            
        //     $CategoryList[$k]['name'] = $ary_name['name']; 
            
        //     $search['c_id'] = $value['id'];
        //     $search['identity'] = 'admin';
        //     $CategoryDetail = $this->categoryRepository->_getDetailData($search);
            
        //     if(!$CategoryDetail){
        //         $CategoryList[$k]['detail'] = new \stdClass();
        //     }
            
        //     foreach($CategoryDetail as $key => $item) { 
                
        //         $CategoryList[$k]['detail'][$key] = $item;
        //     }
        // }
        
        $ary_categoryDetailName = [];
        
        // 長度=12 第一層選單 長度!=12 第二層選單
        if(mb_strlen($array['pageId']) != 12){
            
            $search['category_detail_id'] = (int)substr($array['pageId'],12);
            $array['pageId'] = substr($array['pageId'],0,12); 
            
            $ary_categoryDetailName = $this->categoryRepository->_getDetailNameByLangId($search['lang_id'],$search['category_detail_id']);
            
            if(!$ary_categoryDetailName){
                
                $ary_categoryDetailName = $this->categoryRepository->_getDetailNameByLangId($MainLang['id'],$search['category_detail_id']);
            }
        }
        
        $CategoryData = $this->categoryRepository->getDataByCustomizeID($array['pageId']);
        
        if(!$CategoryData){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $ary_categoryName = $this->categoryRepository->_getNameByLangId($search['lang_id'],$CategoryData['id']);
        
        if(!$ary_categoryName){
                
            $ary_categoryName = $this->categoryRepository->_getNameByLangId($MainLang['id'],$CategoryData['id']);
        }
        
        $search['category_id'] = $CategoryData['id'];
        
        $InfoData = $this->productRepository->_getDataByPaginate($search,20);
        
        $totalItems = $InfoData->total(); // 總資料數量
        
        foreach ($InfoData as $value) {
            
            $ary_Productname = $this->productRepository->_getNameByPID($value->id,$search['lang_id']);
            
            if(!$ary_Productname){
                        
                $ary_Productname = $this->productRepository->_getNameByPID($value->id,$MainLang['id']);
            }
            
            $value->product_name = $ary_Productname['name'];
                
            $ary_period = $this->productRepository->getPeriodLastDataByPID($value->id);
                
            if($ary_period){
                    
                $jsonData = json_decode($ary_period['jsonData']);
                $periodData = json_decode($jsonData[0]);//抓第一個組合的金額
                
                $value->period = $ary_period['period'];
                $value->period_price = $periodData->monthly_pay;
                
            }else{
                //僅直購
                $value->period = -99;
                $value->period_price = 0;
            }
                
            $ary_image = json_decode($value->image);
                
            foreach($ary_image as $keys => $val){
                    
                if($val->main == 1){
                    $value->src = $this->base_url.'/show?product='.$value->product_no.'&key='.$keys;
                }
                
            }
        }
        
        $totalPages = $InfoData->lastPage();
        $ary_page = [];
        
        for($i=0; $i < $totalPages; $i++){
            array_push($ary_page,$i+1);
        }
        
        $CategoryTitle = $ary_categoryName['name'];
        $CategoryDetailTitle = '';
        
        if($ary_categoryDetailName){
            
            if(count($ary_categoryDetailName) > 0 ){
            
                $CategoryDetailTitle = $ary_categoryDetailName['name'];
            }
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'CarouselList' => $CarouselList ,
            'CategoryList' => $CategoryList ,
            'CategoryTitle' => $CategoryTitle ,
            'CategoryDetailTitle' => $CategoryDetailTitle,
            'CategoryInfo' => $InfoData ,
            'SearchCount' => $totalItems,
            'ary_page' => $ary_page,
        ];
    }
    
    public function _getData()
    {
        $ary_lang = $this->languagesRepository->_getData();
        
        if(!$ary_lang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'ary_lang' => $ary_lang
        ];
    }
    
    public function getInfo(int $id)
    {
        $Info = $this->categoryRepository->getDataByID($id);
        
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
        
        $Info['image'] = $this->base_url.'/showCategory?category='.$Info['customize_id'];
        
        $ary_lang = $this->languagesRepository->_getData();
        
        if(!$ary_lang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $ary_name = $this->categoryRepository->getCategoryNameByCategoryID($id);
        
        if(!$ary_name){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $Detail = $this->categoryRepository->getCategoryDetailByCategoryID($id);
        
        if(!$Detail){
            $Detail = [];
        }
        
        $Detail_name = $this->categoryRepository->getCategoryDetailNameByCategoryID($id);
        
        if(!$Detail_name){
            $Detail_name = [];
        }
        
        $DetailInfo = $this->categoryRepository->getCategoryDetailInfoByCategoryID($id);
        
        if(!$DetailInfo){
            $DetailInfo = [];
        }
        
        $DetailInfo_name = $this->categoryRepository->getCategoryDetailInfoNameByCategoryID($id);
        
        if(!$DetailInfo_name){
            $DetailInfo_name = [];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $Info,
            'ary_lang' => $ary_lang,
            'ary_name' => $ary_name,
            'Detail' => $Detail ,
            'Detail_name' => $Detail_name,
            'DetailInfo' => $DetailInfo ,
            'DetailInfo_name' => $DetailInfo_name
        ];
    }
    
    public function getCategoryName(string $name,int $lang_id, int $id=0)
    {
        $result = $this->categoryRepository->getCategoryName($name, $lang_id, $id);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'data' => $result
        ];
    }
    
    public function getCategoryDetailName(string $name,int $lang_id, int $id=0, int $c_id=0)
    {
        $result = $this->categoryRepository->getCategoryDetailName($name, $lang_id, $id, $c_id);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'data' => $result
        ];
    }
    
    public function searchData(array $array)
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
        
        $CategoryList = $this->categoryRepository->_getData($search);
        
        if(!$CategoryList){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $CarouselList = $this->carouselRepository->_getData($search);
        
        if(!$CarouselList){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $cate_key = 0;
        $ary_category = [];
        $CategoryInfo = [];
        
        foreach ($CarouselList as $k => $value) {
            $CarouselList[$k]['src'] = $this->base_url.'/showCarousel?carousel='.$value['customize_id'];
        }
        
        // foreach ($CategoryList as $k => $value) {
            
        //     $ary_name = $this->categoryRepository->_getNameByLangId($search['lang_id'],$value['id']);
            
        //     if(!$ary_name){
                
        //         $ary_name = $this->categoryRepository->_getNameByLangId($MainLang['id'],$value['id']);
        //     }
            
        //     $CategoryList[$k]['name'] = $ary_name['name']; 
            
        //     $search['c_id'] = $value['id'];
        //     $CategoryDetail = $this->categoryRepository->_getDetailData($search);
            
        //     if(!$CategoryDetail){
        //         $CategoryList[$k]['detail'] = new \stdClass();
        //     }
            
        //     foreach($CategoryDetail as $key => $item) {
                
        //         $CategoryList[$k]['detail'][$key] = $item;
                
        //         $ary_Detailname = $this->categoryRepository->_getDetailNameByLangId($search['lang_id'],$item['id']);
                
        //         if(!$ary_name){
                
        //             $ary_Detailname = $this->categoryRepository->_getDetailNameByLangId($MainLang['id'],$item['id']);
        //         }
            
        //         $CategoryList[$k]['detail'][$key]['name'] = $ary_Detailname['name']; 
        //     }
        // }
        
        if(array_key_exists('tag',$array)){
            
            if($array['tag'] != ''){
                $search['tag'] = $array['tag'];
            }
            
        }
        
        if(array_key_exists('data',$array)){
            
            if($array['data'] != ''){
                $search['name'] = $array['data'];
            }
        }
        
        $InfoData = $this->productRepository->getSearchByPaginate($search,20);
        
        $totalItems = $InfoData->total(); // 總資料數量
        
        foreach ($InfoData as $value) {
            
            $ary_Productname = $this->productRepository->_getNameByPID($value->id,$search['lang_id']);
            
            if(!$ary_Productname){
                        
                $ary_Productname = $this->productRepository->_getNameByPID($value->id,$MainLang['id']);
            }
            
            $value->product_name = $ary_Productname['name'];
                
            $ary_period = $this->productRepository->getPeriodLastDataByPID($value->id);
                
            if($ary_period){
                    
                $jsonData = json_decode($ary_period['jsonData']);
                $periodData = json_decode($jsonData[0]);//抓第一個組合的金額
                
                $value->period = $ary_period['period'];
                $value->period_price = $periodData->monthly_pay;
                
            }else{
                //僅直購
                $value->period = -99;
                $value->period_price = 0;
            }
                
            $ary_image = json_decode($value->image);
                
            foreach($ary_image as $keys => $val){
                    
                if($val->main == 1){
                    $value->src = $this->base_url.'/show?product='.$value->product_no.'&key='.$keys;
                }
                
            }
        }
        
        $totalPages = $InfoData->lastPage();
        $ary_page = [];
        
        for($i=0; $i < $totalPages; $i++){
            array_push($ary_page,$i+1);
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'CarouselList' => $CarouselList ,
            'CategoryList' => $CategoryList ,
            'CategoryInfo' => $InfoData ,
            'SearchCount' => $totalItems,
            'ary_page' => $ary_page
        ];
    }
    
    public function saveData(array $array, array $ary_name, array $ary_new_category_detail)
    {
        $Strings='0123456789ABCDEFGHJKMNPQRSTUVWXYZ';
        $alphabet = 'ABCDEFGHJKMNPQRSTUVWXYZ';
        
        $array['customize_id'] =  substr(str_shuffle($alphabet), 0, 3).date('ymd').substr(str_shuffle($Strings), 0, 3);
        
        $array['is_delete'] = 0;
        
        $Data = $this->categoryRepository->saveData($array);
        
        if($Data == 'bad'){
            
            return [
                'status' => false,
                'message' => '新增失敗',
            ];
        }
            
        foreach($ary_name as $k => $val){
                
            if(!empty($val['name'])){
                $name[] = [
                        'category_id'   => $Data,
                        'name'          => $val['name'],
                        'lang_id'       => $val['lang'],
                        'created_at'    => date('Y-m-d H:i'),
                        'updated_at'    => date('Y-m-d H:i'),
                ];
            }
        }
            
        DB::beginTransaction();
        try {
            DB::table('category_name')->insert($name);
                            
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
            
        if(isset($ary_new_category_detail)){
                    
            $ary_cDetail = [];
                
            foreach($ary_new_category_detail as $val){
                        
                $lastInsertedId = '';
                        
                $cDtail = [
                        'c_id'          => $Data,
                        'is_life'       => $val['is_life'],
                        'is_delete'     => $val['is_delete'],
                        'created_at'    => date('Y-m-d H:i'),
                        'updated_at'    => date('Y-m-d H:i'),
                ];
                    
                DB::beginTransaction();
                try {
                    DB::table('category_detail')->insert($cDtail);
                        
                    $ary_cDetail[] = $cDtail;
                            
                    $lastInsertedId = DB::getPdo()->lastInsertId();
                            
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
                        
                if($lastInsertedId != ''){
                            
                    foreach ($val['_name'] as $k => $item) {
                                
                        if(isset($item)){
                            $_ary_cd[] = [
                                'c_detail_id'   => $lastInsertedId,
                                'lang_id'       => $k,
                                'name'          => $item,
                                'created_at'    => date('Y-m-d H:i'),
                                'updated_at'    => date('Y-m-d H:i'),
                            ];
                        }
                    }
                        
                    DB::beginTransaction();
                    try {
                        DB::table('category_detail_name')->insert($_ary_cd);
                                    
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
                        
                    foreach ($val['detail'] as $k => $item) {
                            
                        if(isset($item)){
                            $_ary_cdi = [
                                'c_detail_id'   => $lastInsertedId,
                                'is_life'       => 1,
                                'is_delete'     => 0,
                                'created_at'    => date('Y-m-d H:i'),
                                'updated_at'    => date('Y-m-d H:i'),
                            ];
                                
                            DB::beginTransaction();
                                
                            try {
                                DB::table('category_detail_info')->insert($_ary_cdi);
                                    
                                $lastInsertedId = DB::getPdo()->lastInsertId();
                                                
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
                            
                            $_ary_cdi_name = [];
                            foreach ($item['value'] as $_k => $_val) {
                                    
                                if($_val != "") {
                                        
                                    $_ary_cdi_name[] = [
                                        'name'              => $_val,
                                        'lang_id'           => $_k,
                                        'c_detail_info_id'  => $lastInsertedId,
                                        'created_at'        => date('Y-m-d H:i'),
                                        'updated_at'        => date('Y-m-d H:i'),
                                    ];
                                }
                            }
                                
                            DB::beginTransaction();
                            try {
                                DB::table('category_detail_info_name')->insert($_ary_cdi_name);
                                                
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
                }
            }
        }
        
        return [
            'status' => true,
            'message' => '新增成功',
            'data' => $array,
            'ary_name' => $ary_name,
            'ary_new_category_detail' => $ary_new_category_detail,
            
        ];
    }
    
    public function updateData(array $array, array $ary_name, array $ary_category_detail, array $ary_new_category_detail)
    {
        $ary_cd = [];
        
        foreach($ary_name as $k => $val){
            
            $ary_name = $this->categoryRepository->_getNameByLangId($val['lang'],$array['id']); 
            
            if($ary_name){
                    
                $_Data = [];
                $_Data['id']        = $ary_name['id'];
                $_Data['name']      = $val['name'];
                $_Data['lang_id']   = $val['lang'];
                    
                $Data_name = $this->categoryRepository->updateCategoryName($_Data);
                
                if($Data_name == 'bad'){
            
                    return [
                        'status' => false,
                        'message' => '更新失敗',
                    ];
                }
                    
                $name[] = $_Data;
                    
            }else{
                    
                if(!empty($val['name'])){
                    $ary_data = [
                        'category_id'   => $array['id'],
                        'name'          => $val['name'],
                        'lang_id'       => $val['lang'],
                        'created_at'    => date('Y-m-d H:i'),
                        'updated_at'    => date('Y-m-d H:i'),
                    ];
                        
                    DB::beginTransaction();
                    try {
                        DB::table('category_name')->insert($ary_data);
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
        
        if($array['is_update']){
        
            if(isset($ary_category_detail)){
                
                foreach($ary_category_detail as $val){ 
                        
                    foreach($val['_name'] as $key => $item){
                        
                        $cDtailName = $this->categoryRepository->_getDetailNameByLangId($key,$val['id']); 
                        
                        if(!$cDtailName){
                            
                            $_ary_cd= [
                                'c_detail_id'       => $val['id'],
                                'lang_id'           => $key,
                                'name'              => $item,
                                'created_at'        => date('Y-m-d H:i'),
                                'updated_at'        => date('Y-m-d H:i'),
                            ];
                                        
                            DB::beginTransaction();
                            try {
                                DB::table('category_detail_name')->insert($_ary_cd);
                                                    
                                $cDtailName['id'] = DB::getPdo()->lastInsertId();
                                                    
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
                        }else{
                            
                            $ary_cDetail = [];
                            $ary_cDetail['id']       = $cDtailName['id'];
                            $ary_cDetail['lang_id']  = $key;
                            $ary_cDetail['name']     = $item;
                                
                            $DB_CDetail = $this->categoryRepository->updateCategoryDetailName($ary_cDetail);
                            
                            if($DB_CDetail == 'bad'){
                    
                                return [
                                    'status' => false,
                                    'message' => '更新失敗',
                                ];
                            }
                        }
                    }
                            
                    $ary_cd[] = $ary_cd;
                        
                    foreach ($val['detail'] as $k => $items) {
                                
                        $_ary_cdi_name = [];
                                
                        foreach ($items['value'] as $_k => $_item) {
                                
                            $cDtailInfoName = $this->categoryRepository->_getDetailInfoNameByCDInfoId($_k,$items['c_detail_info_id']); 
                                
                            if(!$cDtailInfoName){
                                        
                                if($_item != "") {
                                        
                                    $_ary_cdi_name = [
                                        'name'              => $_item,
                                        'lang_id'           => $_k,
                                        'c_detail_info_id'  => $items['c_detail_info_id'],
                                        'created_at'        => date('Y-m-d H:i'),
                                        'updated_at'        => date('Y-m-d H:i'),
                                    ];
                                        
                                    
                                    if(count($_ary_cdi_name) > 0){
                                        DB::beginTransaction();
                                        try {
                                            DB::table('category_detail_info_name')->insert($_ary_cdi_name);
                                                                    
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
                                    
                            }else{
                                        
                                $_Data = [];
                                $_Data['id']            = $cDtailInfoName['id'];
                                $_Data['name']          = $_item;
                                $_Data['updated_at']    = date('Y-m-d H:i:s');
                                        
                                $Data_name = $this->categoryRepository->updateCategoryDetailInfoName($_Data);
                                            
                                if($Data_name == 'bad'){
                    
                                    return [
                                        'status' => false,
                                        'message' => '更新失敗',
                                    ];
                                }
                            }
                        } 
                    }
                         
                    foreach ($val['detail_new'] as $k => $item) {
                                
                        if(isset($item)){
                            $_ary_cdi = [
                                'c_detail_id'   => $val['id'],
                                'is_life'       => 1,
                                'is_delete'     => 0,
                                'created_at'    => date('Y-m-d H:i'),
                                'updated_at'    => date('Y-m-d H:i'),
                            ];
                                        
                            DB::beginTransaction();
                                        
                            try {
                                DB::table('category_detail_info')->insert($_ary_cdi);
                                            
                                $lastInsertedId = DB::getPdo()->lastInsertId();
                                                        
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
                                    
                            $_ary_cdi_name = [];
                                    
                            foreach ($item['value'] as $_k => $_val) {
                                            
                                if($_val != "") {
                                        
                                    $_ary_cdi_name[] = [
                                        'name'              => $_val,
                                        'lang_id'           => $_k,
                                        'c_detail_info_id'  => $lastInsertedId,
                                        'created_at'        => date('Y-m-d H:i'),
                                        'updated_at'        => date('Y-m-d H:i'),
                                    ];
                                }
                            }
                                        
                            DB::beginTransaction();
                            try {
                                DB::table('category_detail_info_name')->insert($_ary_cdi_name);
                                                    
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
            }
                
            if(isset($ary_new_category_detail)){
                        
                $ary_cDetail = [];
                    
                foreach($ary_new_category_detail as $val){
                            
                    $lastInsertedId = '';
                            
                    $cDtail = [
                            'c_id'          => $array['id'],
                            'is_life'       => $val['is_life'],
                            'is_delete'     => $val['is_delete'],
                            'created_at'    => date('Y-m-d H:i'),
                            'updated_at'    => date('Y-m-d H:i'),
                    ];
                            
                    DB::beginTransaction();
                    try {
                        DB::table('category_detail')->insert($cDtail);
                            
                        $ary_cDetail[] = $cDtail;
                                
                        $lastInsertedId = DB::getPdo()->lastInsertId();
                                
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
                            
                    if($lastInsertedId != ''){
                                
                        foreach ($val['_name'] as $k => $item) {
                                    
                            if(isset($item)){
                                $_ary_cd[] = [
                                    'c_detail_id'   => $lastInsertedId,
                                    'lang_id'       => $k,
                                    'name'          => $item,
                                    'created_at'    => date('Y-m-d H:i'),
                                    'updated_at'    => date('Y-m-d H:i'),
                                ];
                            }
                        }
                            
                        DB::beginTransaction();
                        try {
                            DB::table('category_detail_name')->insert($_ary_cd);
                                        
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
                            
                        foreach ($val['detail'] as $k => $item) {
                                
                            if(isset($item)){
                                $_ary_cdi = [
                                    'c_detail_id'   => $lastInsertedId,
                                    'is_life'       => 1,
                                    'is_delete'     => 0,
                                    'created_at'    => date('Y-m-d H:i'),
                                    'updated_at'    => date('Y-m-d H:i'),
                                ];
                                    
                                DB::beginTransaction();
                                    
                                try {
                                    DB::table('category_detail_info')->insert($_ary_cdi);
                                        
                                    $lastInsertedId = DB::getPdo()->lastInsertId();
                                                    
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
                                
                                $_ary_cdi_name = [];
                                
                                foreach ($item['value'] as $_k => $_val) {
                                        
                                    if($_val != "") {
                                        
                                        $_ary_cdi_name[] = [
                                            'name'              => $_val,
                                            'lang_id'           => $_k,
                                            'c_detail_info_id'  => $lastInsertedId,
                                            'created_at'        => date('Y-m-d H:i'),
                                            'updated_at'        => date('Y-m-d H:i'),
                                        ];
                                    }
                                }
                                    
                                DB::beginTransaction();
                                try {
                                    DB::table('category_detail_info_name')->insert($_ary_cdi_name);
                                                    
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
                }
            }
        }
        
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $array,
            'ary_name' => $ary_name,
            'ary_category_detail' => $ary_category_detail,
            'ary_new_category_detail' => $ary_new_category_detail
        ];
    }
    
    public function changeLife($id,$is_life)
    {
        $array = [];
        $array['id']            = $id;
        $array['is_life']       = $is_life;
        
        $result = $this->categoryRepository->updateData($array); 
        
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
        
        $result = $this->categoryRepository->updateData($array); 
        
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
    
    public function changeDetailLife($id,$is_life)
    {
        $array = [];
        $array['id']            = $id;
        $array['is_life']       = $is_life;
        
        $result = $this->categoryRepository->updateCategoryDetail($array); 
        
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
    
    public function deleteDetailData($id)
    {
        $array = [];
        $array['id']                = $id;
        $array['is_delete']         = 1;
        
        $result = $this->categoryRepository->updateCategoryDetail($array); 
        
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
    
    public function changeDetailInfoLife($id,$is_life)
    {
        $array = [];
        $array['id']            = $id;
        $array['is_life']       = $is_life;
        
        $result = $this->categoryRepository->updateCategoryDetailInfo($array); 
        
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
    
    public function deleteDetailInfoData($id)
    {
        $array = [];
        $array['id']                = $id;
        $array['is_delete']         = 1;
        
        $result = $this->categoryRepository->updateCategoryDetailInfo($array); 
        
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