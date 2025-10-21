<?php

namespace App\Repositories;

use App\Repositories\Interfaces\DeliveryRepositoryInterfaces;
use App\Models\{Mod_Delivery,Mod_DeliveryService};
use DB, Log;

class DeliveryRepository implements DeliveryRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_Delivery $delivery,
        public Mod_DeliveryService $deliveryService,
    ) {}
    
    public function getDataByPaginate(array $array)
    {
        $result =  $this->deliveryService->getDataByPaginate($array);
        
        return $result;
    }
    
    public function getDataByFirst()
    {
        $result =  $this->delivery->getDataByFirst();
        
        return $result;
    }
    
    public function getDetailService()
    {
        $result =  $this->deliveryService->getData();
        
        return $result;
    }
    
    public function getServiceInfo(int $id)
    {
        $result =  $this->deliveryService->getInfo($id);
        
        return $result;
    }
    
    public function getDataByFreightCarrier(string $freight_carrier,int $id)
    {
        $result =  $this->deliveryService->getDataByFreightCarrier($freight_carrier,$id);
        
        return $result;
    }
    
    public function saveService(array $array)
    {
        $result =  $this->deliveryService->saveData($array);
        
        return $result;
    }
    
    public function updateData(array $array)
    {
        $result =  $this->delivery->updateData($array);
        
        return $result;
    }
    
    public function updateService(array $array)
    {
        $result =  $this->deliveryService->updateData($array);
        
        return $result;
    }
}