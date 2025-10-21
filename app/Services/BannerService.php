<?php

namespace App\Services;

use App\Repositories\BannerRepository;
use Log;
use Storage;

final class BannerService
{
    /**
     * 建構
     */
    public function __construct(
        public BannerRepository $bannerRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getInfo()
    {
        $result = $this->bannerRepository->getDataByFirst();
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $result['image'] = $this->base_url.'/showBanner?banner='.$result['id'];
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $result
        ];
    }
    
    public function getDataByTitle(string $title, int $id)
    {
        
        $result = $this->bannerRepository->getDataByTitle();
        
        if(!$result){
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
    
    public function updateData(array $array)
    {
        $IDImageArray = '';
        if($array['image'] != "" && $array['has_upload'] == 1){
            $origin_image = base64ToImage2($array['image']);
                
            $directory = "banner/";
            $filename = "banner_".time().".png";
                    
            $status = Storage::disk('public')->put('banner/'.$filename, $origin_image);
                    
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
        
        $_Data = [];
        $_Data['id']        = $array['id'];
        $_Data['info']      = $array;
        
        $result = $this->bannerRepository->updateData($_Data); 
        
        if($result == 'bad'){
            
            return [
                'status' => false,
                'message' => '更新失敗',
            ];
        }
        
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $_Data
        ];
    }
}