<?php

namespace App\Repositories\Interfaces;

interface AnnouncementRepositoryInterfaces
{
    public function getDataByPaginate(array $array);
    
    public function _getData();
    
    public function getDataByTitle(string $title,int $id);
    
    public function getDataByID(string $id);
    
    public function saveData(array $array);
    
    public function updateData(array $array);
}