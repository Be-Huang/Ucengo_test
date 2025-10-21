<?php

namespace App\Services;

use App\Repositories\CarouselRepository;
use Log;
use Storage;

final class CarouselService
{
    /**
     * 建構
     */
    public function __construct(
        public CarouselRepository $carouselRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getDataByPaginate(array $array)
    {
        $result = $this->carouselRepository->getDataByPaginate($array);
        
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
    
    public function getInfo(string $id)
    {
        $result = $this->carouselRepository->getDataByID($id);
        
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
        
        $result['image'] = $this->base_url.'/showCarousel?carousel='.$result['customize_id'];
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $result
        ];
    }
    
    public function getDataByTitle(string $title,int $id)
    {
        
        $result = $this->carouselRepository->getDataByTitle($title, $id);
        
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
        $Strings='0123456789ABCDEFGHJKMNPQRSTUVWXYZ';
        $alphabet = 'ABCDEFGHJKMNPQRSTUVWXYZ';
        
        $array['customize_id'] =  substr(str_shuffle($alphabet), 0, 3).date('ymd').substr(str_shuffle($Strings), 0, 3);
        
        $IDImageArray = '';
        if($array['image'] != ""){
            $origin_image = base64ToImage2($array['image']);
                
            $directory = "carousel/".$array['customize_id']."/";
            $filename = $array['customize_id']."_".time().".png";
                    
            $status = Storage::disk('public')->put('carousel/'.$array['customize_id'].'/'.$filename, $origin_image);
                    
            if(!$status){
                return response()->json(['status' => false, 'message' => '上傳失敗']);
            }
                    
            $IDImageArray = $directory.$filename;
            
        }
        
        $array['image'] = json_encode($IDImageArray,JSON_UNESCAPED_UNICODE);
        
        $result = $this->carouselRepository->saveData($array);
        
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
        $IDImageArray = '';
        if($array['image'] != "" && $array['has_upload'] == 1){
            $origin_image = base64ToImage2($array['image']);
                
            $directory = "carousel/".$array['customize_id']."/";
            $filename = $array['customize_id']."_".time().".png";
                    
            $status = Storage::disk('public')->put('carousel/'.$array['customize_id'].'/'.$filename, $origin_image);
                    
            if(!$status){
                return response()->json(['status' => false, 'message' => '上傳失敗']);
            }
                    
            $IDImageArray = $directory.$filename;
            
        }
        
        if($array['has_upload'] == 1){
            $array['image'] = json_encode($IDImageArray,JSON_UNESCAPED_UNICODE);
        }else{
            unset($array['image']);
        }
        
        $result = $this->carouselRepository->updateData($array); 
        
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
        
        $result = $this->carouselRepository->updateData($array); 
        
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
        
        $result = $this->carouselRepository->updateData($array); 
        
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