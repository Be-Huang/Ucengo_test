<?php

namespace App\Repositories;

use App\Repositories\Interfaces\CategoryRepositoryInterfaces;
use App\Models\{Mod_Category, Mod_CategoryName , Mod_CategoryDetail, Mod_CategoryDetailName, Mod_CategoryDetailInfo, Mod_CategoryDetailInfoName};
use DB, Log;

class CategoryRepository implements CategoryRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_Category $category,
        public Mod_CategoryName $categoryName,
        public Mod_CategoryDetail $categoryDetail,
        public Mod_CategoryDetailName $categoryDetailName,
        public Mod_CategoryDetailInfo $categoryDetailInfo,
        public Mod_CategoryDetailInfoName $categoryDetailInfoName
    ) {}
    
    public function getDataByPaginate(array $array)
    {
        $result =  $this->category->getDataByPaginate($array);
        
        return $result;
    }
    
    public function _getData(array $array)
    {
        $result =  $this->category->_getData($array);
        
        return $result;
    }
    
    public function getDataByID(int $id)
    {
        $result =  $this->category->getDataByID($id);
        
        return $result;
    }
    
    public function getDataByCustomizeID(string $customizeID)
    {
        $result =  $this->category->getDataByCustomizeID($customizeID);
        
        return $result;
    }
    
    public function _getDataByShow(array $array)
    {
        $result =  $this->category->_getDataByShow($array);
        
        return $result;
    }
    
    public function getCategoryNameByCategoryID(int $id)
    {
        $result =  $this->categoryName->getDataByCategoryID($id);
        
        return $result;
    }
    
    public function getCategoryName(string $name,int $lang_id, int $id)
    {
        $result =  $this->categoryName->getDataByName($name,$lang_id,$id);
        
        return $result;
    }
    
    public function _getNameByLangId(int $lang_id, int $id)
    {
        $result =  $this->categoryName->_getDataByLangId($lang_id,$id);
        
        return $result;
    }
    
    public function _getDetailData(array $array)
    {
        $result =  $this->categoryDetail->_getData($array);
        
        return $result;
    }
    
    public function getCategoryDetailByCategoryID(int $id)
    {
        $result =  $this->categoryDetail->getDataByCategoryID($id);
        
        return $result;
    }
    
    public function getCategoryDetailName(string $name,int $lang_id,int $id, int $c_id)
    {
        $result =  $this->categoryDetailName->getDataByName($name,$lang_id,$id,$c_id);
        
        return $result;
    }
    
    public function getCategoryDetailNameByCategoryID(int $id)
    {
        $result =  $this->categoryDetailName->getDataByCategoryID($id);
        
        return $result;
    }
    
    public function _getDetailNameByLangId(int $lang_id,int $id)
    {
        $result =  $this->categoryDetailName->_getDataByLangId($lang_id,$id);
        
        return $result;
    }
    
    public function _getDetailInfoData(array $array)
    {
        $result =  $this->categoryDetailInfo->_getData($array);
        
        return $result;
    }
    
    public function getCategoryDetailInfoByCategoryID(int $id)
    {
        $result =  $this->categoryDetailInfo->getDataByCategoryID($id);
        
        return $result;
    }
    
    public function getCategoryDetailInfoByCategoryDetailID(int $id)
    {
        $result =  $this->categoryDetailInfo->getDataByCategoryDetailID($id);
        
        return $result;
    }
    
    public function getCategoryDetailInfoNameByCategoryID(int $id)
    {
        $result =  $this->categoryDetailInfoName->getDataByCategoryID($id);
        
        return $result;
    }
    
    public function _getDetailInfoNameByLangId(int $lang_id,int $id)
    {
        $result =  $this->categoryDetailInfoName->_getDataByLangId($lang_id,$id);
        
        return $result;
    }
    
    public function _getDetailInfoNameByCDInfoId(int $lang_id,int $id)
    {
        $result =  $this->categoryDetailInfoName->_getDataByCDInfoId($lang_id,$id);
        
        return $result;
    }
    
    public function saveData(array $array)
    {
        $result =  $this->category->saveData($array);
        
        return $result;
    }
    
    public function updateData(array $array)
    {
        $result =  $this->category->updateData($array);
        
        return $result;
    }
    
    public function updateCategoryName(array $array)
    {
        $result =  $this->categoryName->updateData($array);
        
        return $result;
    }
    
    public function updateCategoryDetail(array $array)
    {
        $result =  $this->categoryDetail->updateData($array);
        
        return $result;
    }
    
    public function updateCategoryDetailName(array $array)
    {
        $result =  $this->categoryDetailName->updateData($array);
        
        return $result;
    }
    
    public function updateCategoryDetailInfo(array $array)
    {
        $result =  $this->categoryDetailInfo->updateData($array);
        
        return $result;
    }
    
    public function updateCategoryDetailInfoName(array $array)
    {
        $result =  $this->categoryDetailInfoName->updateData($array);
        
        return $result;
    }
}