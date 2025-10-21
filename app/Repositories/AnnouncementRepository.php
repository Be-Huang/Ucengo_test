<?php

namespace App\Repositories;

use App\Repositories\Interfaces\AnnouncementRepositoryInterfaces;
use App\Models\{Mod_Announcement};
use DB, Log;

class AnnouncementRepository implements AnnouncementRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_Announcement $announcement
    ) {}
    
    public function getDataByPaginate(array $array)
    {
        $result =  $this->announcement->getDataByPaginate($array);
        
        return $result;
    }
    
    public function _getData()
    {
        $result =  $this->announcement->_getData();
        
        return $result;
    }
    
    public function getDataByTitle(string $title,int $id)
    {
        $result =  $this->announcement->getDataByTitle($title,$id);
        
        return $result;
    }
    
    public function getDataByID(string $id)
    {
        $result =  $this->announcement->getDataByID($id);
        
        return $result;
    }
    
    public function saveData(array $array)
    {
        $result =  $this->announcement->saveData($array);
        
        return $result;
    }
    
    public function updateData(array $array)
    {
        $result =  $this->announcement->updateData($array);
        
        return $result;
    }
    
}