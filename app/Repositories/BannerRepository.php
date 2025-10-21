<?php

namespace App\Repositories;

use App\Repositories\Interfaces\BannerRepositoryInterfaces;
use App\Models\{Mod_Banner};
use DB, Log;

class BannerRepository implements BannerRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_Banner $banner
    ) {}
    
    public function getDataByFirst()
    {
        $result =  $this->banner->getDataByFirst();
        
        return $result;
    }
    
    public function updateData(array $array)
    {
        $result =  $this->banner->updateData($array);
        
        return $result;
    }
    
}