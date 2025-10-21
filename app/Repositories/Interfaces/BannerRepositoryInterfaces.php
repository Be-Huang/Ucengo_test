<?php

namespace App\Repositories\Interfaces;

interface BannerRepositoryInterfaces
{
    public function getDataByFirst();
    
    public function updateData(array $array);
}