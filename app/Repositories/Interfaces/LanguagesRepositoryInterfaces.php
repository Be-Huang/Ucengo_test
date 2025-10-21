<?php

namespace App\Repositories\Interfaces;

interface LanguagesRepositoryInterfaces
{
    public function getDataByPaginate(array $array);
    
    public function getDataByID(string $id);
    
    public function getDataByMain();
    
    public function getData();
    
    public function _getData();
    
    public function getDataByName(string $name);
    
    public function getDataByCode(string $code);
    
    public function saveData(array $array);
    
    public function updateData(array $array);
}