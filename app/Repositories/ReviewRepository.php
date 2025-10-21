<?php

namespace App\Repositories;

use App\Repositories\Interfaces\ReviewRepositoryInterfaces;
use App\Models\{Mod_ProductReview};
use DB, Log;

class ReviewRepository implements ReviewRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_ProductReview $review
    ) {}
    
    public function getDataByPaginate(array $array)
    {
        $result =  $this->review->getDataByPaginate($array);
        
        return $result;
    }
    
    public function getDataByID(int $id, int $lang_id)
    {
        $result =  $this->review->getDataByID($id,$lang_id);
        
        return $result;
    }
    
    public function getDataByOID(int $Oid, int $Pid)
    {
        $result =  $this->review->getDataByOID($Oid,$Pid);
        
        return $result;
    }
    
    public function getDataByPID(int $Pid, int $lang_id)
    {
        $result =  $this->review->getDataByPID($Pid,$lang_id);
        
        return $result;
    }
    
    public function saveData(array $array)
    {
        $result =  $this->review->saveData($array);
        
        return $result;
    }
    
    public function updateData(array $array)
    {
        $result =  $this->review->updateData($array);
        
        return $result;
    }
    
}