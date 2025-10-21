<?php

namespace App\Repositories\Interfaces;

interface SystemRepositoryInterfaces
{
    public function getSystemDataByFirst();
    
    public function getWallet();
    
    public function getDataByChain($chain);
    
    public function updateData(array $array);
    
    public function updateWallet(array $array);
}