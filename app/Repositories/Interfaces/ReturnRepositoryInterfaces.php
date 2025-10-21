<?php

namespace App\Repositories\Interfaces;

interface ReturnRepositoryInterfaces
{
   
    public function getDataByPaginate(array $array);
    
    public function getDataByID(int $id);
    
    public function getDataByOID(int $Oid);
    
    public function getDataByMID(int $Mid);
    
    public function getInfoByRID(int $Rid);
    
    public function saveData(array $array);
    
    public function saveInfo(array $array);
    
    public function updateData(array $array);
    
}