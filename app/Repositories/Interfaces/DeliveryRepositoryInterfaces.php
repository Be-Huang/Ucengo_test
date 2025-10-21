<?php

namespace App\Repositories\Interfaces;

interface DeliveryRepositoryInterfaces
{
    public function getDataByPaginate(array $array);
    
    public function getDataByFirst();
    
    public function getDetailService();
    
    public function getServiceInfo(int $id);
    
    public function getDataByFreightCarrier(string $freight_carrier,int $id);
    
    public function saveService(array $array);
    
    public function updateData(array $array);
    
    public function updateService(array $array);
}