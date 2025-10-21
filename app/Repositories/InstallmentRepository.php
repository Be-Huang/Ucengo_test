<?php

namespace App\Repositories;

use App\Repositories\Interfaces\InstallmentRepositoryInterfaces;
use App\Models\{Mod_Installment,Mod_InstallmentDetail};
use DB, Log;

class InstallmentRepository implements InstallmentRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_Installment $installment,
        public Mod_InstallmentDetail $installmentDetail
    ) {}
    
    public function createData(array $array)
    {
        $result =  $this->installment->saveData($array);
        
        return $result;
    }
    
    public function getDataByPaginate(array $array)
    {
        $result =  $this->installment->getDataByPaginate($array);
        
        return $result;
    }
    
    public function getDetailDataByPaginate(string $id)
    {
        $result =  $this->installmentDetail->getDataByPaginate($id);
        
        return $result;
    }
    
    public function _getDetailDataByPaginate(string $id)
    {
        $result =  $this->installmentDetail->_getDataByPaginate($id);
        
        return $result;
    }
    
    public function getOverdueByPaginate(array $array)
    {
        $result =  $this->installment->getOverdueByPaginate($array);
        
        return $result;
    }
    
    public function getDataByID(string $id)
    {
        $result =  $this->installment->getDataByID($id);
        
        return $result;
    }
    
    public function getDataByOID(string $oid)
    {
        $result =  $this->installment->getDataByOID($oid);
        
        return $result;
    }
    
    public function saveData(array $array)
    {
        $result =  $this->carousel->saveData($array);
        
        return $result;
    }
    
    public function updateData(array $array)
    {
        $result =  $this->carousel->updateData($array);
        
        return $result;
    }
    
}