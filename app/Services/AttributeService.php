<?php

namespace App\Services;

use App\Repositories\{AttributeRepository,ProductRepository};
use Log,DB;
use Storage;

final class AttributeService
{
    /**
     * 建構
     */
    public function __construct(
        public AttributeRepository $attributeRepository,
        public ProductRepository $productRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getDataByPaginate(array $array)
    {
        $result = $this->attributeRepository->getDataByPaginate($array);
        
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
    
    public function getInfo(int $id)
    {
        $result = $this->attributeRepository->getDataByID($id);
        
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
    
    public function getDataByName(string $name=null,int $lang_id,int $id=0)
    {
        $result = $this->attributeRepository->getDataByName($name,$lang_id,$id);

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
    
    public function _getDataByName(array $array,int $lang_id,int $id=0)
    {
        
        $result = $this->attributeRepository->_getDataByName($array,$lang_id,$id);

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
    
    public function getNameByAttrID(int $attr_id)
    {
        
        $result = $this->attributeRepository->getNameByAttrID($attr_id);
        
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
    
    public function getDetailByAttrID(int $attr_id)
    {
        $result = $this->attributeRepository->getDetailByAttrID($attr_id);
        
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
    
    public function getDetailByAttrID_isLife(int $attr_id)
    {
        $result = $this->attributeRepository->getDetailByAttrID_isLife($attr_id);
        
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
    
    public function getDetailNameByAttrID(int $attr_id)
    {
        $result = $this->attributeRepository->getDetailNameByAttrID($attr_id);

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
    
    public function getDetailDataByName(string $name=null, int $key, int $attr_id, int $attrd_id=0)
    {
        $result = $this->attributeRepository->getDetailDataByName($name,$key,$attr_id,$attrd_id);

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
    
    public function saveData(array $array, array $ary_attribute)
    {
        $result = $this->attributeRepository->saveData($array);
        
        if($result == 'bad'){
            
            return [
                'status' => false,
                'message' => '新增失敗',
            ];
        }
        
        foreach($array['_name'] as $k => $val){
                
            if(isset($val['name'])){
                $ary_name[] = [
                    'attr_id'       => $result,
                    'lang_id'       => $k,
                    'name'          => $val['name'],
                    'created_at'    => date('Y-m-d H:i'),
                    'updated_at'    => date('Y-m-d H:i'),
                ];
            }
            
        }
            
        DB::beginTransaction();
        try {
            DB::table('attributes_name')->insert($ary_name);
                    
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
        $ary_attr = [];
            
        if(isset($ary_attribute)){
                
            foreach($ary_attribute as $val){
                    
                $lastInsertedId = '';
                    
                $attr = [
                    'attr_id'       => $result,
                    'is_life'       => $val['is_life'],
                    'is_delete'     => $val['is_delete'],
                    'created_at'    => date('Y-m-d H:i'),
                    'updated_at'    => date('Y-m-d H:i'),
                ];
                    
                DB::beginTransaction();
                try {
                    DB::table('attributes_detail')->insert($attr);
                        
                    $ary_attr[] = $attr;
                        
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
                            $_ary_attr[] = [
                                'attrd_id'      => $lastInsertedId,
                                'lang_id'       => $k,
                                'name'          => $item,
                                'created_at'    => date('Y-m-d H:i'),
                                'updated_at'    => date('Y-m-d H:i'),
                            ];
                        }
                        
                    }
                        
                }
            }
                
            DB::beginTransaction();
            try {
                DB::table('attributes_detail_name')->insert($_ary_attr);
                                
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
        
        return [
            'status' => true,
            'message' => '新增成功',
            'data' => $array,
            'ary_name' => $ary_name,
            'ary_attr' => $ary_attr,
            '_ary_attr' => $_ary_attr
        ];
    }
    
    public function updateData(array $array, array $ary_attribute, array $ary_new_attribute,int $id)
    {
        $ary_Info = [];
        $ary_attr = [];
        
        // 更新規格名稱
        foreach($array['_name'] as $k => $val){
                
            if(isset($val['name'])){
                
                $attrName = $this->attributeRepository->_getNameByAttrID($id,$k);
                
                if($attrName){
                    
                    $Info = [];
                    $Info['attr_id'] = $id;
                    $Info['lang_id'] = $k;
                    $Info['name'] = $val['name'];
                    
                    $DB_Info = $this->attributeRepository->updateAttrNameData($Info);
                    
                    if($DB_Info == 'bad'){
                        
                        return [
                            'status' => false,
                            'message' => '更新失敗',
                        ];
                    }
                    
                    $ary_Info[] = $DB_Info;
                    
                }else{
                    
                    $ary_name = [
                        'attr_id'       => $id,
                        'lang_id'       => $k,
                        'name'          => $val['name'],
                        'created_at'    => date('Y-m-d H:i'),
                        'updated_at'    => date('Y-m-d H:i'),
                    ];
                    
                    DB::beginTransaction();
                    try {
                        DB::table('attributes_name')->insert($ary_name);
                            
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
        
        // 更新現有規格屬性名稱
        if(isset($ary_attribute)){
            
            foreach($ary_attribute as $val){
                
                foreach($val['_name'] as $key => $item){
                    
                    $attrName = $this->attributeRepository->getDetailDataByAttrdID($val['id'],$key);
                    
                    if($attrName){
                        
                        $ary_attr = [];
                        $ary_attr['attrd_id'] = $val['id'];
                        $ary_attr['lang_id']  = $key;
                        $ary_attr['name']     = $item;
                        
                        $DB_Attr = $this->attributeRepository->updateDetailNameData($ary_attr);
                        
                        if($DB_Attr == 'bad'){
                        
                            return [
                                'status' => false,
                                'message' => '更新失敗',
                            ];
                        }
                        
                    }else{
                        
                        $_ary_attr = [
                            'attrd_id'      => $val['id'],
                            'lang_id'       => $key,
                            'name'          => $item,
                            'created_at'    => date('Y-m-d H:i'),
                            'updated_at'    => date('Y-m-d H:i'),
                        ];
                        
                        DB::beginTransaction();
                        try {
                            DB::table('attributes_detail_name')->insert($_ary_attr);
                                        
                            DB::commit();
                            
                            $DB_Attr = 'ok';
                        } catch(\Illuminate\Database\QueryException $ex) {
                            DB::rollback();
                                        
                            $message =  $ex->getMessage();
                            cxcore_logs(public_path("Logs/Active/Store"), $message);
                                
                            return [
                                'status' => false,
                                'message' => '更新失敗',
                            ];
                                    
                        }
                        
                        $ary_attr = $_ary_attr;
                    }
                    
                    if($DB_Attr == 'ok'){
                        $ary_attr[] = $ary_attr;
                    }else{
                        return [
                            'status' => false,
                            'message' => '更新失敗',
                        ];
                    }
                }
            }
        }
        
        // 新增規格屬性名稱
        if(isset($ary_new_attribute)){
                
            $ary_attr = [];
            
            foreach($ary_new_attribute as $val){
                    
                $lastInsertedId = '';
                    
                $attr = [
                        'attr_id'       => $id,
                        'is_life'       => $val['is_life'],
                        'is_delete'     => $val['is_delete'],
                        'created_at'    => date('Y-m-d H:i'),
                        'updated_at'    => date('Y-m-d H:i'),
                ];
                    
                DB::beginTransaction();
                try {
                    DB::table('attributes_detail')->insert($attr);
                    
                    $ary_attr[] = $attr;
                        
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
                            $_ary_attr[] = [
                                'attrd_id'      => $lastInsertedId,
                                'lang_id'       => $k,
                                'name'          => $item,
                                'created_at'    => date('Y-m-d H:i'),
                                'updated_at'    => date('Y-m-d H:i'),
                            ];
                        }
                    
                    }
                    
                    DB::beginTransaction();
                    try {
                        DB::table('attributes_detail_name')->insert($_ary_attr);
                                    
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
        
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $array
        ];
    }
    
    public function changeLife($id,$is_life)
    {
        $productData = $this->productRepository->checkProductByAttribute($id); 
        
        if($productData){
            
            return [
                'status' => false,
                'message' => '商品已套用屬性',
            ];
        }
        
        $array = [];
        $array['id']            = $id;
        $array['is_life']       = $is_life;
        
        $result = $this->attributeRepository->updateData($array); 
        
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
        $productData = $this->productRepository->checkProductByAttributeDetail($id);
        
        if($productData){
            
            return [
                'status' => false,
                'message' => '商品已套用屬性',
            ];
        }
        
        $array = [];
        $array['id']            = $id;
        $array['is_life']       = $is_life;
        
        $result = $this->attributeRepository->updateDetailData($array); 
        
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
        $productData = $this->productRepository->checkProductByAttribute($id);
        
        if($productData){
            
            return [
                'status' => false,
                'message' => '商品已套用屬性',
            ];
        }
        
        $array = [];
        $array['id']                = $id;
        $array['is_delete']         = 1;
        
        $result = $this->attributeRepository->updateData($array); 
        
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