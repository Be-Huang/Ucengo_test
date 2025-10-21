<?php

namespace App\Repositories;

use App\Repositories\Interfaces\DiscountRepositoryInterfaces;
use App\Models\{Mod_Discount};
use DB, Log;

class DiscountRepository implements DiscountRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_Discount $discount
    ) {}
    
    public function getDataByPaginate(array $array)
    {
        $result =  $this->discount->getDataByPaginate($array);
        
        return $result;
    }
    
    public function getDataByID(int $id)
    {
        $result =  $this->discount->getDataByID($id);
        
        return $result;
    }
    
    public function getDataByCategoryID(int $category_id)
    {
        $result =  $this->discount->getDataByCategoryID($category_id);
        
        return $result;
    }
    
    public function getDataByType(int $type, string $date_start, string $date_end)
    {
        $result =  $this->discount->getDataByType($type,$date_start,$date_end);
        
        return $result;
    }
    
    public function saveData(array $array)
    {
        $result =  $this->discount->saveData($array);
        
        return $result;
    }
    
    public function updateData(array $array)
    {
        $result =  $this->discount->updateData($array);
        
        return $result;
    }
    
}