<?php

namespace App\Services;

use App\Repositories\DeliveryRepository;
use Log;
use Storage;

final class DeliveryService
{
    /**
     * 建構
     */
    public function __construct(
        public DeliveryRepository $deliveryRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getDataByPaginate(array $array)
    {
        $result = $this->deliveryRepository->getDataByPaginate($array);
        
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
    
    public function getInfo()
    {
        $result = $this->deliveryRepository->getDataByFirst();
        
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
    
    public function getServiceInfo(int $id)
    {
        $result = $this->deliveryRepository->getServiceInfo($id);
        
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
    
    public function getDataByFreightCarrier(string $freight_carrier, int $id=0)
    {
        $result = $this->deliveryRepository->getDataByFreightCarrier($freight_carrier,$id);
        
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
    
    public function saveService(array $array)
    {
        $_Data = [];
        $_Data['freight_carrier']       = $array['freight_carrier'];
        $_Data['url']                   = $array['url'];
        $_Data['api']                   = $array['api'];
        $_Data['is_life']               = 1;
        $_Data['is_delete']             = 0;
        
        $result = $this->deliveryRepository->saveService($_Data); 
        
        if($result == 'bad'){
            
            return [
                'status' => false,
                'message' => '新增失敗',
            ];
        }
        
        return [
            'status' => true,
            'message' => '新增成功',
            'data' => $_Data
        ];
    }
    
    public function updateData(array $array)
    {
        $_Data = [];
        $_Data['id']                = $array['id'];
        $_Data['shipping_fee']      = $array['shipping_fee'];
        $_Data['free_shipping']     = $array['free_shipping'];
        $_Data['symbol']            = $array['symbol'];
        
        $result = $this->deliveryRepository->updateData($_Data); 
        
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
    
    public function updateService(array $array)
    {
        $_Data = [];
        $_Data['id']                = $array['id'];
        $_Data['freight_carrier']   = $array['freight_carrier'];
        $_Data['url']               = $array['url'];
        $_Data['api']               = $array['api'];
        
        $result = $this->deliveryRepository->updateService($_Data); 
        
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
    
    public function changeLife($id,$is_life)
    {
        $array = [];
        $array['id']            = $id;
        $array['is_life']       = $is_life;
        
        $result = $this->deliveryRepository->updateService($array); 
        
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
        
        $result = $this->deliveryRepository->updateService($array); 
        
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