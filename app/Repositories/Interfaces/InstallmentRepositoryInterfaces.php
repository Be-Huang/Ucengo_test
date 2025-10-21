<?php

namespace App\Repositories\Interfaces;

interface InstallmentRepositoryInterfaces
{
    public function createData(array $array);
    
    public function getDataByPaginate(array $array);
    
    public function getDetailDataByPaginate(string $id);
    
    public function getOverdueByPaginate(array $array);
    
    public function getDataByID(string $id);
    
    public function getDataByOID(string $oid);
    
    public function saveData(array $array);
    
    public function updateData(array $array);
}