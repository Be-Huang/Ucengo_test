<?php

namespace App\Repositories;

use App\Repositories\Interfaces\ContractRepositoryInterfaces;
use App\Models\{Mod_Contract};
use DB, Log;

class ContractRepository implements ContractRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_Contract $contract
    ) {}
    
    public function getData()
    {
        $result =  $this->contract->getData();
        
        return $result;
    }
    
    public function updateData(array $array)
    {
        $result =  $this->contract->updateData($array);
        
        return $result;
    }
    
}