<?php

namespace App\Repositories\Interfaces;

interface CartRepositoryInterfaces
{
    public function getDataByMember(int $m_id);
    
    public function getDataByOID(int $o_id);
    
    public function getDataByProduct(int $m_id,int $id, int $pc_id);
    
    public function saveData(array $array);
    
    public function updateData(array $array);
}