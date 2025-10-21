<?php

namespace App\Repositories\Interfaces;

interface FeaturedRepositoryInterfaces
{
    public function getDataByPaginate(array $array);
    
    public function _getData(array $array);
    
    public function getDataByID(int $id,int $lang);
    
    public function getDataByName(string $name,int $lang_id,int $id);
    
    public function getFeaturedNameByFID(int $id);
    
    public function _getFeaturedNameByLangId(int $lang_id,int $id);
    
    public function getFeaturedDetailByFID(int $id,int $lang_id);
    
    public function _getFeaturedDetailByFID(int $id);
    
    public function getFeaturedDetailByPId(int $pid,int $id);
    
    public function _getFeaturedDetailByPId(int $pid,int $id);
    
    public function saveData(array $array);
    
    public function updateData(array $array);
    
    public function updateFeaturedNameData(array $array);
    
    public function updateFeaturedDetailData(array $array);
}