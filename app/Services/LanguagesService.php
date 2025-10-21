<?php

namespace App\Services;

use App\Repositories\LanguagesRepository;
use Log;
use Storage;

final class LanguagesService
{
    /**
     * 建構
     */
    public function __construct(
        public LanguagesRepository $languagesRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getDataByPaginate(array $array)
    {
        $result = $this->languagesRepository->getDataByPaginate($array);
        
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
    
    public function _getData(){
        
        $result = $this->languagesRepository->_getData();
        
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
    
    public function getInfo(int $id)
    {
        $result = $this->languagesRepository->getDataByID($id);
        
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
    
    public function getDataByName(string $name)
    {
        $result = $this->languagesRepository->getDataByName($name);
        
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
    
    public function getDataByCode(string $code)
    {
        $result = $this->languagesRepository->getDataByCode($code);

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
    
    public function getDataByMain()
    {
        $result = $this->languagesRepository->getDataByMain();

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
    
    public function saveData(array $array)
    {
        $result = $this->languagesRepository->saveData($array);
        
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
        
        $result = $this->languagesRepository->updateData($array); 
        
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
        
        $result = $this->languagesRepository->updateData($array); 
        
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
        
        $result = $this->languagesRepository->updateData($array); 
        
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