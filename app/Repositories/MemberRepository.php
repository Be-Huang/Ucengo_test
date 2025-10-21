<?php

namespace App\Repositories;

use App\Repositories\Interfaces\MemberRepositoryInterfaces;
use App\Models\{Mod_Member,Mod_MemberWallet};
use DB, Log;

class MemberRepository implements MemberRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_Member $member,
        public Mod_MemberWallet $memberWallet
    ) {}
    
    public function getDataByPaginate(array $array)
    {
        $result =  $this->member->getDataByPaginate($array);
        
        return $result;
    }
    
    public function getData()
    {
        $result =  $this->member->getData();
        
        return $result;
    }
    
    public function getDataByID(int $id)
    {
        $result =  $this->member->getDataByID($id);
        
        return $result;
    }
    
    public function getDataByEmail(string $email)
    {
        $result =  $this->member->getDataByEmail($email);
        
        return $result;
    }
    
    public function getMemberWalletByChain(int $mid,string $chain)
    {
        $result =  $this->memberWallet->getDataByChain($mid,$chain);
        
        return $result;
    }
    
    public function getMemberWalletByMID(int $mid)
    {
        $result =  $this->memberWallet->getDataByMID($mid);
        
        return $result;
    }
    
    public function saveData(array $array)
    {
        $result =  $this->member->saveData($array);
        
        return $result;
    }
    
    public function saveWalletData(array $array)
    {
        $result =  $this->memberWallet->saveData($array);
        
        return $result;
    }
    
    public function updateData(array $array)
    {
        $result =  $this->member->updateData($array);
        
        return $result;
    }
    
    public function updateWalletData(array $array)
    {
        $result =  $this->memberWallet->updateData($array);
        
        return $result;
    }
    
}