<?php

namespace App\Repositories\Interfaces;

interface MemberRepositoryInterfaces
{
    public function getDataByPaginate(array $array);
    
    public function getData();
    
    public function getDataByID(int $id);
    
    public function getDataByEmail(string $email);
    
    public function getMemberWalletByChain(int $mid,string $chain);
    
    public function getMemberWalletByMID(int $mid);
    
    public function saveData(array $array);
    
    public function saveWalletData(array $array);
    
    public function updateData(array $array);
    
    public function updateWalletData(array $array);
}