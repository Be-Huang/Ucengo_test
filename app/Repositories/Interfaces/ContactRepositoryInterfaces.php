<?php

namespace App\Repositories\Interfaces;

interface ContactRepositoryInterfaces
{
    public function getDataByPaginate(array $array);
    
    public function getData();
    
    public function getInfo(int $id);
    
    public function saveData(array $array);
}