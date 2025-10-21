<?php

namespace App\Repositories;

use App\Repositories\Interfaces\LanguagesRepositoryInterfaces;
use App\Models\{Mod_Languages};
use DB, Log;

class LanguagesRepository implements LanguagesRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_Languages $languages
    ) {}
    
    public function getDataByPaginate(array $array)
    {
        $result =  $this->languages->getDataByPaginate($array);
        
        return $result;
    }
    
    public function getDataByID(string $id)
    {
        $result =  $this->languages->getDataByID($id);
        
        return $result;
    }
    
    public function getDataByMain()
    {
        $result =  $this->languages->getDataByMain();
        
        return $result;
    }
    
    public function getData()
    {
        $result =  $this->languages->getData();
        
        return $result;
    }
    
    public function _getData()
    {
        $result =  $this->languages->_getData();
        
        return $result;
    }
    
    public function getDataByName(string $name)
    {
        $result =  $this->languages->getDataByName($name);
        
        return $result;
    }
    
    public function getDataByCode(string $code)
    {
        $result =  $this->languages->getDataByCode($code);
        
        return $result;
    }
    
    public function saveData(array $array)
    {
        $result =  $this->languages->saveData($array);
        
        return $result;
    }
    
    public function updateData(array $array)
    {
        $result =  $this->languages->updateData($array);
        
        return $result;
    }
    
}