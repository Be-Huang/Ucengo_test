<?php

namespace App\Services;

use App\Repositories\{FeaturedRepository,LanguagesRepository,ProductRepository};
use DB,Log;
use Storage;

final class FeaturedService
{
    /**
     * 建構
     */
    public function __construct(
        public FeaturedRepository $featuredRepository,
        public LanguagesRepository $languagesRepository,
        public ProductRepository $productRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getDataByPaginate(array $array)
    {
        $result = $this->featuredRepository->getDataByPaginate($array);
        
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
    
    public function _getData(array $array)
    {
        $ary_lang = $this->languagesRepository->_getData();
        
        if(!$ary_lang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $ary_product = $this->productRepository->getData($array);
        
        if(!$ary_product){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'ary_product' => $ary_product,
            'ary_lang' => $ary_lang
        ];
    }
    
    public function getInfo(int $id, int $lang_id)
    {
        $Info = $this->featuredRepository->getDataByID($id,$lang_id);
        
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
        
        $Info_name = $this->featuredRepository->getFeaturedNameByFID($id);
        
        if(!$Info_name){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $Detail = $this->featuredRepository->getFeaturedDetailByFID($id,$lang_id);
        
        if(!$Detail){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        
        $ary_lang = $this->languagesRepository->_getData();
        
        if(!$ary_lang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $array['lang_id'] = $lang_id;
        
        $ary_product = $this->productRepository->getData($array);
        
        if(!$ary_product){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $Info ,
            'Detail' => $Detail ,
            'Info_name' => $Info_name, 
            'ary_lang' => $ary_lang, 
            'ary_product' => $ary_product
        ];
    }
    
    public function getDataByName(string $name,int $lang_id,int $id=0)
    {
        $result = $this->featuredRepository->getDataByName($name,$lang_id,$id);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '已有資料',
            'data' => $result
        ];
    }
    
    public function saveData(array $array,array $ary_featured)
    {
        $result = $this->featuredRepository->saveData($array);
        
        if($result == 'bad'){
            
            return [
                'status' => false,
                'message' => '新增失敗',
            ];
        }
        
        foreach($array['_name'] as $k => $val){
                
            if(isset($val['name'])){
                $ary_name[] = [
                    'f_id'          => $result,
                    'lang_id'       => $k,
                    'name'          => $val['name'],
                    'created_at'    => date('Y-m-d H:i'),
                    'updated_at'    => date('Y-m-d H:i'),
                ];               
            }
            
        }
            
        DB::beginTransaction();
        try {
            DB::table('featured_name')->insert($ary_name);
                    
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
        
        $ary_detail = [];
        
        if(isset($ary_featured) && $array['is_life'] == 1){
                
            foreach($ary_featured as $val){
                    
                $detail = [
                        'f_id'          => $result,
                        'p_id'          => $val['p_id'],
                        'is_life'       => 1,
                        'is_delete'     => 0,
                        'created_at'    => date('Y-m-d H:i'),
                        'updated_at'    => date('Y-m-d H:i'),
                ];
                    
                DB::beginTransaction();
                try {
                    DB::table('featured_detail')->insert($detail);
                        
                    $ary_detail[] = $detail;
                        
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
        
        return [
            'status' => true,
            'message' => '新增成功',
            'data' => $ary_name,
            'ary_featured' => $ary_detail
        ];
    }
    
    public function updateData(int $id, array $array, array $featured, array $featured_new)
    {
        $ary_Info = [];
        $ary_attr = [];
        
        foreach($array['_name'] as $k => $val){
                
            if(isset($val['name'])){
                
                $FeaturedName = $this->featuredRepository->_getFeaturedNameByLangId($k,$id); 
                
                if($FeaturedName){
                    
                    $Info = [];
                    $Info['id']         = $val['id'];
                    $Info['f_id']       = $id;
                    $Info['lang_id']    = $k;
                    $Info['name']       = $val['name'];
                    
                    $DB_Info = $this->featuredRepository->updateFeaturedNameData($Info);
                    
                    if($DB_Info == 'ok'){
                        $ary_Info[] = $Info;
                    }else{
                        return [
                            'status' => false,
                            'message' => '更新失敗',
                        ];
                    }
                    
                }else{
                    
                    $ary_name = [
                        'f_id'          => $id,
                        'lang_id'       => $k,
                        'name'          => $val['name'],
                        'created_at'    => date('Y-m-d H:i'),
                        'updated_at'    => date('Y-m-d H:i'),
                    ];
                    
                    DB::beginTransaction();
                    try {
                        DB::table('featured_name')->insert($ary_name);
                            
                        DB::commit();
                        
                        $Info = $ary_name;
                        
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
            
        if(isset($featured)){
            
            foreach($featured as $val){
                    
                $attrName = $this->featuredRepository->_getFeaturedDetailByPId($val['p_id'],$val['id']); 
                    
                if($attrName){
                        
                    $ary_featured = [];
                    $ary_featured['id']         = $val['id'];
                    $ary_featured['p_id']       = $val['p_id'];
                    $ary_featured['f_id']       = $val['f_id'];
                        
                    $DB_Attr = $this->featuredRepository->updateFeaturedDetailData($ary_featured);
                        
                    if($DB_Attr == 'ok'){
                        $ary_featureds[] = $ary_featured;
                    }else{
                        return [
                            'status' => false,
                            'message' => '更新失敗',
                        ];
                    }
                        
                }else{
                        
                    $_ary_featured = [
                        'f_id'          => $val['p_id'],
                        'p_id'          => $val['f_id'],
                        'is_life'       => 1,
                        'is_delete'     => 0,
                        'created_at'    => date('Y-m-d H:i'),
                        'updated_at'    => date('Y-m-d H:i'),
                    ];
                        
                    DB::beginTransaction();
                    try {
                        DB::table('featured_detail')->insert($_ary_featured);
                                        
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
                        
                    $ary_featured = $_ary_featured;
                }
            }
        }
        
        $ary_featured_new = [];
        
        if(isset($featured_new)){
                
            $ary_attr = [];
            
            foreach($featured_new as $item){
                    
                $_ary_featured = [
                        'f_id'          => $id,
                        'p_id'          => $item['p_id'],
                        'is_life'       => 1,
                        'is_delete'     => 0,
                        'created_at'    => date('Y-m-d H:i'),
                        'updated_at'    => date('Y-m-d H:i'),
                ];
                    
                DB::beginTransaction();
                try {
                    DB::table('featured_detail')->insert($_ary_featured);
                    
                    $ary_featured_new[] = $_ary_featured;
                        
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
        
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $ary_Info,
            'ary_featured' => $ary_featureds,
            'ary_featured_new' => $ary_featured_new
        ];
    }
    
    public function changeLife($id,$is_life)
    {
        $array = [];
        $array['id']            = $id;
        $array['is_life']       = $is_life;
        
        $result = $this->featuredRepository->updateData($array); 
        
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
        
        $result = $this->featuredRepository->updateData($array); 
        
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
    
    public function changeDetailLife(int $id, int $type)
    {
        $array = [];
        $array['id']            = $id;
        $array['is_life']       = $type; 
        
        $result = $this->featuredRepository->updateFeaturedDetailData($array); 
        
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
    
    public function deleteDetailLife(int $id)
    {
        $array = [];
        $array['id']            = $id;
        $array['is_delete']     = 1; 
        
        $result = $this->featuredRepository->updateFeaturedDetailData($array); 
        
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