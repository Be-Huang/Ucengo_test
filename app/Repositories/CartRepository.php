<?php

namespace App\Repositories;

use App\Repositories\Interfaces\CartRepositoryInterfaces;
use App\Models\{Mod_Cart};
use DB, Log;

class CartRepository implements CartRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_Cart $cart
    ) {}
    
    public function getDataByMember(int $m_id)
    {
        $result =  $this->cart->getDataByMember($m_id);
        
        return $result;
    }
    
    public function getDataByOID(int $o_id)
    {
        $result =  $this->cart->getDataByOID($o_id);
        
        return $result;
    }
    
    public function getDataByProduct(int $m_id,int $id, int $pc_id)
    {
        $result =  $this->cart->getDataByProduct($m_id,$id,$pc_id);
        
        return $result;
    }
    
    public function saveData(array $array)
    {
        $result =  $this->cart->saveData($array);
        
        return $result;
    }
    
    public function updateData(array $array)
    {
        $result =  $this->cart->updateData($array);
        
        return $result;
    }
}