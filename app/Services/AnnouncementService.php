<?php

namespace App\Services;

use App\Repositories\AnnouncementRepository;
use Log;
use Storage;

final class AnnouncementService
{
    /**
     * 建構
     */
    public function __construct(
        public AnnouncementRepository $announcementRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getDataByPaginate(array $array)
    {
        $result = $this->announcementRepository->getDataByPaginate($array);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        foreach ($result as $val) {
            $val->create_at = date('Y-m-d H:i:s',strtotime($val->created_at));
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'list' => $result
        ];
    }
    
    public function getInfo(string $id)
    {
        $result = $this->announcementRepository->getDataByID($id);
        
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
    
    public function getDataByTitle(string $title,int $id)
    {
        
        $result = $this->announcementRepository->getDataByTitle($title, $id);
        
        if($result){
            return [
                'status' => true,
                'message' => '已有資料'
            ];
        }
        
        return [
            'status' => false,
            'message' => '無資料',
        ];
    }
    
    public function saveData(array $array)
    {
        $result = $this->announcementRepository->saveData($array);
        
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
        $result = $this->announcementRepository->updateData($array); 
        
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
        
        $result = $this->announcementRepository->updateData($array); 
        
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
        
        $result = $this->announcementRepository->updateData($array); 
        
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