<?php

namespace App\Repositories\Interfaces;

interface CouponRepositoryInterfaces
{
    public function getDataByPaginate(array $array);
    
    public function getDataByID(int $id);
    
    public function getDataByType(int $type, string $date_start, string $date_end);
    
    public function getDataByCoupon(string $coupon);
    
    public function getDataByProduct(int $category_id,int $product_id);
    
    public function saveData(array $array);
    
    public function updateData(array $array);
}