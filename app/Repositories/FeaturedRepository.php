<?php

namespace App\Repositories;

use App\Repositories\Interfaces\FeaturedRepositoryInterfaces;
use App\Models\{Mod_Featured,Mod_FeaturedDetail,Mod_FeaturedName};
use DB, Log;

class FeaturedRepository implements FeaturedRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_Featured $featured,
        public Mod_FeaturedDetail $featuredDetail,
        public Mod_FeaturedName $featuredName,
    ) {}
    
    public function getDataByPaginate(array $array)
    {
        $result =  $this->featured->getDataByPaginate($array);
        
        return $result;
    }
    
    public function _getData(array $array)
    {
        $result =  $this->featured->_getData($array);
        
        return $result;
    }
    
    public function getDataByID(int $id,int $lang)
    {
        $result =  $this->featured->getDataByID($id,$lang);
        
        return $result;
    }
    
    public function getDataByName(string $name,int $lang_id,int $id)
    {
        $result =  $this->featuredName->getDataByName($name,$lang_id,$id);
        
        return $result;
    }
    
    public function getFeaturedNameByFID(int $id)
    {
        $result =  $this->featuredName->getDataByFID($id);
        
        return $result;
    }
    
    public function _getFeaturedNameByLangId(int $lang_id,int $id)
    {
        $result =  $this->featuredName->_getDataByLangId($lang_id,$id);
        
        return $result;
    }
    
    public function getFeaturedDetailByFID(int $id,int $lang_id)
    {
        $result =  $this->featuredDetail->getDataByFID($id,$lang_id);
        
        return $result;
    }
    
    public function _getFeaturedDetailByFID(int $id)
    {
        $result =  $this->featuredDetail->_getDataByFID($id);
        
        return $result;
    }
    
    public function getFeaturedDetailByPId(int $pid,int $id)
    {
        $result =  $this->featuredDetail->getDataByPID($pid,$id);
        
        return $result;
    }
    
    public function _getFeaturedDetailByPId(int $pid,int $id)
    {
        $result =  $this->featuredDetail->_getDataByPID($pid,$id);
        
        return $result;
    }
    
    public function saveData(array $array)
    {
        $result =  $this->featured->saveData($array);
        
        return $result;
    }
    
    public function updateData(array $array)
    {
        $result =  $this->featured->updateData($array);
        
        return $result;
    }
    
    public function updateFeaturedNameData(array $array)
    {
        $result =  $this->featuredName->updateData($array);
        
        return $result;
    }
    
    public function updateFeaturedDetailData(array $array)
    {
        $result =  $this->featuredDetail->updateData($array);
        
        return $result;
    }
}