<?php

namespace App\Repositories;

use App\Repositories\Interfaces\CouponRepositoryInterfaces;
use App\Models\{Mod_Coupon};
use DB, Log;

class CouponRepository implements CouponRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_Coupon $coupon
    ) {}
    
    public function getDataByPaginate(array $array)
    {
        $result =  $this->coupon->getDataByPaginate($array);
        
        return $result;
    }
    
    public function getDataByID(int $id)
    {
        $result =  $this->coupon->getDataByID($id);
        
        return $result;
    }
    
    public function getDataByType(int $type, string $date_start, string $date_end)
    {
        $result =  $this->coupon->getDataByType($type,$date_start,$date_end);
        
        return $result;
    }
    
    public function getDataByCoupon(string $coupon)
    {
        $result =  $this->coupon->getDataByCoupon($coupon);
        
        return $result;
    }
    
    public function getDataByProduct(int $category_id,int $product_id)
    {
        $result =  $this->coupon->getDataByProduct($category_id,$product_id);
        
        return $result;
    }
    
    public function saveData(array $array)
    {
        $result =  $this->coupon->saveData($array);
        
        return $result;
    }
    
    public function updateData(array $array)
    {
        $result =  $this->coupon->updateData($array);
        
        return $result;
    }
    
}