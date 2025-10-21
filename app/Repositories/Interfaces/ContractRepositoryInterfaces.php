<?php

namespace App\Repositories\Interfaces;

interface ContractRepositoryInterfaces
{
    public function getData();
    
    public function updateData(array $array);
}