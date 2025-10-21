<?php

namespace App\Repositories\Interfaces;

interface ProductRepositoryInterfaces
{
    public function getDataByPaginate(array $array);
    
    public function _getDataByPaginate(array $array);
    
    public function getSearchByPaginate(array $array);
    
    public function getData(array $array);
    
    public function getDataByProductNo(string $product_no);
    
    public function getDataByName(string $name,int $lang_id);
    
    public function getDataByCategoryID(int $category_id);
    
    public function getDataByID(int $id);
    
    public function _getNameByPID(int $PID,int $lang_id);
    
    public function getNameByPID(int $PID);
    
    public function getPeriodDataByPID(int $PID);
    
    public function getPeriodDataByPeriod(int $id,int $Period);
    
    public function getPeriodLastDataByPID(int $PID);
    
    public function getAttrDataByID(int $id);
    
    public function getAttrDataByPID(int $PID, string $identit);
    
    public function _getAttrDataByPID(int $PID, int $lang_id);
    
    public function getAttrDataByAttrId(int $id, int $attr_id);
    
    public function checkProductByAttribute(int $attr_id);
    
    public function checkProductByAttributeDetail(int $attrd_id);
    
    public function getCombinationDataByID(int $PCID);
    
    public function getCombinationDataByPID(int $PID,string $identity);
    
    public function _getCombinationDataByPID(int $PID,string $identity);
    
    public function getCombinationDataByAttrID(int $attr_id);
    
    public function getCombinationNameByID(int $PCID,int $lang_id);
    
    public function saveData(array $array);
    
    public function updateData(array $array);
    
    public function updateNameData(array $array);
    
    public function updatePeriodData(array $array);
    
    public function updateAttrData(array $array);
    
    public function updateCombinationData(array $array);
}