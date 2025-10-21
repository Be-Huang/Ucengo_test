<?php

namespace App\Repositories\Interfaces;

interface CategoryRepositoryInterfaces
{
    public function getDataByPaginate(array $array);
    
    public function _getData(array $array);
    
    public function getDataByID(int $id);
    
    public function getDataByCustomizeID(string $customizeID);
    
    public function _getDataByShow(array $array);
    
    public function getCategoryNameByCategoryID(int $id);
    
    public function getCategoryName(string $name,int $lang_id, int $id);
    
    public function _getNameByLangId(int $lang_id, int $id);
    
    public function _getDetailData(array $array);
    
    public function getCategoryDetailByCategoryID(int $id);
    
    public function getCategoryDetailName(string $name,int $lang_id,int $id, int $c_id);
    
    public function getCategoryDetailNameByCategoryID(int $id);
    
    public function _getDetailNameByLangId(int $lang_id,int $id);
    
    public function _getDetailInfoData(array $array);
    
    public function getCategoryDetailInfoByCategoryID(int $id);
    
    public function getCategoryDetailInfoByCategoryDetailID(int $id);
    
    public function getCategoryDetailInfoNameByCategoryID(int $id);
    
    public function _getDetailInfoNameByLangId(int $lang_id,int $id);
    
    public function _getDetailInfoNameByCDInfoId(int $lang_id,int $id);
    
    public function saveData(array $array);
    
    public function updateData(array $array);
    
    public function updateCategoryName(array $array);
    
    public function updateCategoryDetail(array $array);
    
    public function updateCategoryDetailName(array $array);
    
    public function updateCategoryDetailInfo(array $array);
    
    public function updateCategoryDetailInfoName(array $array);
}