<?php

namespace App\Repositories\Interfaces;

interface ReviewRepositoryInterfaces
{
    public function getDataByPaginate(array $array);
    
    public function getDataByID(int $id, int $lang_id);
    
    public function getDataByOID(int $Oid, int $Pid);
    
    public function getDataByPID(int $Pid, int $lang_id);
    
    public function saveData(array $array);
    
    public function updateData(array $array);
}