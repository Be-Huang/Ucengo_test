<?php

namespace App\Repositories\Interfaces;

interface AttributeRepositoryInterfaces
{
    public function getDataByPaginate(array $array);
    
    public function getData();
    
    public function _getData();
    
    public function getDataByID(string $id);
    
    public function getDataByName(string $name,int $lang,int $id);
    
    public function _getDataByName(array $array,int $lang,int $id);
    
    public function getDetailByAttrID_isLife(int $attr_id);
    
    public function getNameByAttrID(int $attr_id);
    
    public function _getNameByAttrID(int $attr_id,int $lang_id);
    
    public function getDetailByAttrID(int $attr_id);
    
    public function getDetailNameByAttrID(int $attr_id);
    
    public function getDetailDataByName(string $name, int $key, int $attr_id, int $attrd_id);
    
    public function _getDetailDataByName(string $name, int $key, int $attr_id, int $attrd_id);
    
    public function getDetailDataByAttrdID(int $attrd_id,int $key);
    
    public function saveData(array $array);
    
    public function updateData(array $array);
    
    public function updateAttrNameData(array $array);
    
    public function updateDetailNameData(array $array);
}