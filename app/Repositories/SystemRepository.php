<?php

namespace App\Repositories;

use App\Repositories\Interfaces\SystemRepositoryInterfaces;
use App\Models\{Mod_System,Mod_SystemWallet};
use DB, Log;

class SystemRepository implements SystemRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_System $system,
        public Mod_SystemWallet $systemWallet
    ) {}
    
    public function getSystemDataByFirst()
    {
        $result =  $this->system->getDataByFirst();
        
        return $result;
    }
    
    public function getWallet()
    {
        $result =  $this->systemWallet->getData();
        
        return $result;
    }
    
    public function getDataByChain($chain)
    {
        $result =  $this->systemWallet->getDataByChain($chain);
        
        return $result;
    }
    
    public function updateData(array $array)
    {
        $result =  $this->system->updateData($array);
        
        return $result;
    }
    
    public function updateWallet(array $array)
    {
        $result =  $this->systemWallet->updateData($array);
        
        return $result;
    }
}