<?php

namespace App\Repositories;

use App\Repositories\Interfaces\ProductRepositoryInterfaces;
use App\Models\{Mod_Products, Mod_ProductName, Mod_ProductPeriod, Mod_ProductAttribute, Mod_ProductCombination, Mod_ProductReview};
use DB, Log;

class ProductRepository implements ProductRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_Products $products,
        public Mod_ProductName $productName,
        public Mod_ProductPeriod $productPeriod,
        public Mod_ProductAttribute $productAttribute,
        public Mod_ProductCombination $productCombination
    ) {}
    
    public function getDataByPaginate(array $array)
    {
        $result =  $this->products->getDataByPaginate($array);
        
        return $result;
    }
    
    public function _getDataByPaginate(array $array)
    {
        $result =  $this->products->_getDataByPaginate($array);
        
        return $result;
    }
    
    public function getSearchByPaginate(array $array)
    {
        $result =  $this->products->getSearchByPaginate($array);
        
        return $result;
    }
    
    public function getData(array $array)
    {
        $result =  $this->products->getData($array);
        
        return $result;
    }
    
    public function getDataByProductNo(string $product_no)
    {
        $result =  $this->products->getDataByProductNo($product_no);
        
        return $result;
    }
    
    public function getDataByName(string $name,int $lang_id)
    {
        $result =  $this->products->getDataByName($name,$lang_id);
        
        return $result;
    }
    
    public function getDataByCategoryID(int $category_id)
    {
        $result =  $this->products->getDataByCategoryID($category_id);
        
        return $result;
    }
    
    public function getDataByID(int $id)
    {
        $result =  $this->products->getDataByID($id);
        
        return $result;
    }
    
    public function _getNameByPID(int $PID,int $lang_id)
    {
        $result =  $this->productName->_getDataByPID($PID,$lang_id);
        
        return $result;
    }
    
    public function getNameByPID(int $PID)
    {
        $result =  $this->productName->getDataByPID($PID);
        
        return $result;
    }
    
    public function getPeriodDataByPID(int $PID)
    {
        $result =  $this->productPeriod->getDataByPID($PID);
        
        return $result;
    }
    
    public function getPeriodDataByPeriod(int $id,int $Period)
    {
        $result =  $this->productPeriod->getDataByPeriod($id,$Period);
        
        return $result;
    }
    
    public function getPeriodLastDataByPID(int $PID)
    {
        $result =  $this->productPeriod->getLastDataByPID($PID);
        
        return $result;
    }
    
    public function getAttrDataByID(int $id)
    {
        $result =  $this->productAttribute->getDataByID($id);
        
        return $result;
    }
    
    public function getAttrDataByPID(int $PID, string $identit)
    {
        $result =  $this->productAttribute->getDataByPID($PID,$identit);
        
        return $result;
    }
    
    public function _getAttrDataByPID(int $PID, int $lang_id)
    {
        $result =  $this->productAttribute->_getDataByPID($PID,$lang_id);
        
        return $result;
    }
    
    public function getAttrDataByAttrId(int $id, int $attr_id)
    {
        $result =  $this->productAttribute->getDataByAttrId($id,$attr_id);
        
        return $result;
    }
    
    public function checkProductByAttribute(int $attr_id)
    {
        $result =  $this->productAttribute->checkProductByAttribute($attr_id);
        
        return $result;
    }
    
    public function checkProductByAttributeDetail(int $attrd_id)
    {
        $result =  $this->productAttribute->checkProductByAttributeDetail($attrd_id);
        
        return $result;
    }
    
    public function getCombinationDataByID(int $PCID)
    {
        $result =  $this->productCombination->getDataByID($PCID);
        
        return $result;
    }
    
    public function getCombinationDataByPID(int $PID,string $identity)
    {
        $result =  $this->productCombination->getDataByPID($PID,$identity);
        
        return $result;
    }
    
    public function _getCombinationDataByPID(int $PID,string $identity)
    {
        $result =  $this->productCombination->_getDataByPID($PID,$identity);
        
        return $result;
    }
    
    public function getCombinationDataByAttrID(int $attr_id)
    {
        $result =  $this->productCombination->getDataByAttrId($attr_id);
        
        return $result;
    }
    
    public function getCombinationNameByID(int $PCID,int $lang_id)
    {
        $result =  $this->productCombination->getNameByID($PCID,$lang_id);
        
        return $result;
    }
    
    public function saveData(array $array)
    {
        $result =  $this->products->saveData($array);
        
        return $result;
    }
    
    public function updateData(array $array)
    {
        $result =  $this->products->updateData($array);
        
        return $result;
    }
    
    public function updateNameData(array $array)
    {
        $result =  $this->productName->updateData($array);
        
        return $result;
    }
    
    public function updatePeriodData(array $array)
    {
        $result =  $this->productPeriod->updateData($array);
        
        return $result;
    }
    
    public function updateAttrData(array $array)
    {
        $result =  $this->productAttribute->updateData($array);
        
        return $result;
    }
    
    public function updateCombinationData(array $array)
    {
        $result =  $this->productCombination->updateData($array);
        
        return $result;
    }
}