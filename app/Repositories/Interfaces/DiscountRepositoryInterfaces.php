<?php

namespace App\Repositories\Interfaces;

interface DiscountRepositoryInterfaces
{
    public function getDataByPaginate(array $array);
    
    public function getDataByID(int $id);
    
    public function getDataByCategoryID(int $category_id);
    
    public function getDataByType(int $type, string $date_start, string $date_end);
    
    public function saveData(array $array);
    
    public function updateData(array $array);
}