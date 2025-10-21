<?php

namespace App\Repositories;

use App\Repositories\Interfaces\CarouselRepositoryInterfaces;
use App\Models\{Mod_Carousel};
use DB, Log;

class CarouselRepository implements CarouselRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_Carousel $carousel
    ) {}
    
    public function getDataByPaginate(array $array)
    {
        $result =  $this->carousel->getDataByPaginate($array);
        
        return $result;
    }
    
    public function _getData(array $array)
    {
        $result =  $this->carousel->_getData($array);
        
        return $result;
    }
    
    public function getDataByTitle(string $title,int $id)
    {
        $result =  $this->carousel->getDataByTitle($title,$id);
        
        return $result;
    }
    
    public function getDataByID(string $id)
    {
        $result =  $this->carousel->getDataByID($id);
        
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