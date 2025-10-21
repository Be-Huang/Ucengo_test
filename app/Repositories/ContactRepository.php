<?php

namespace App\Repositories;

use App\Repositories\Interfaces\ContactRepositoryInterfaces;
use App\Models\{Mod_Contact};
use DB, Log;

class ContactRepository implements ContactRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_Contact $contact
    ) {}
    
    public function getDataByPaginate(array $array)
    {
        $result =  $this->contact->getDataByPaginate($array);
        
        return $result;
    }
    
    public function getData()
    {
        $result =  $this->contact->getData();
        
        return $result;
    }
    
    public function getInfo(int $id)
    {
        $result =  $this->contact->getInfo($id);
        
        return $result;
    }
    
    public function saveData(array $array)
    {
        $result =  $this->contact->saveData($array);
        
        return $result;
    }
    
}