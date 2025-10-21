<?php

namespace App\Repositories;

use App\Repositories\Interfaces\ReturnRepositoryInterfaces;
use App\Models\{Mod_ReturnOrder,Mod_ReturnOrderInfo};
use DB, Log;

class ReturnRepository implements ReturnRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_ReturnOrder $return_order,
        public Mod_ReturnOrderInfo $return_orderInfo
    ) {}
    
    public function getDataByPaginate(array $array)
    {
        $result =  $this->return_order->getDataByPaginate($array);
        
        return $result;
    }
    
    public function getDataByID(int $id)
    {
        $result =  $this->return_order->getDataByID($id);
        
        return $result;
    }
    
    public function getDataByOID(int $Oid)
    {
        $result =  $this->return_order->getDataByOID($Oid);
        
        return $result;
    }
    
    public function getDataByMID(int $Mid)
    {
        $result =  $this->return_order->getDataByMID($Mid);
        
        return $result;
    }
    
    public function getInfoByRID(int $Rid)
    {
        $result =  $this->return_orderInfo->getInfoByRID($Rid);
        
        return $result;
    }
    
    public function saveData(array $array)
    {
        $result =  $this->return_order->saveData($array);
        
        return $result;
    }
    
    public function saveInfo(array $array)
    {
        $result =  $this->return_orderInfo->saveData($array);
        
        return $result;
    }
    
    public function updateData(array $array)
    {
        $result =  $this->return_order->updateData($array);
        
        return $result;
    }
    
}