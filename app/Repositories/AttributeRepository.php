<?php

namespace App\Repositories;

use App\Repositories\Interfaces\AttributeRepositoryInterfaces;
use App\Models\{Mod_Attribute, Mod_AttributeName, Mod_AttributeDetail, Mod_AttributeDetailName};
use DB, Log;

class AttributeRepository implements AttributeRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_Attribute $attribute,
        public Mod_AttributeName $attributename,
        public Mod_AttributeDetail $attributedetail,
        public Mod_AttributeDetailName $attributedetailname,
    ) {}
    
    public function getDataByPaginate(array $array)
    {
        $result =  $this->attribute->getDataByPaginate($array);
        
        return $result;
    }
    
    public function getData()
    {
        $result =  $this->attribute->getData();
        
        return $result;
    }
    
    public function _getData()
    {
        $result =  $this->attribute->_getData();
        
        return $result;
    }
    
    public function getDataByID(string $id)
    {
        $result =  $this->attribute->getDataByID($id);
        
        return $result;
    }
    
    public function getDataByName(string $name,int $lang,int $id)
    {
        $result =  $this->attributename->getDataByName($name,$lang,$id);
        
        return $result;
    }
    
    public function _getDataByName(array $array,int $lang,int $id)
    {
        $result =  $this->attributename->_getDataByName($array,$lang,$id);
        
        return $result;
    }
    
    public function getDetailByAttrID_isLife(int $attr_id)
    {
        $result =  $this->attributedetail->getDetailByAttrID_isLife($attr_id);
        
        return $result;
    }
    
    public function getNameByAttrID(int $attr_id)
    {
        $result =  $this->attributename->getDataByAttrID($attr_id);
        
        return $result;
    }
    
    public function _getNameByAttrID(int $attr_id,int $lang_id)
    {
        $result =  $this->attributename->_getDataByAttrID($attr_id,$lang_id);
        
        return $result;
    }
    
    public function getDetailByAttrID(int $attr_id)
    {
        $result =  $this->attributedetail->getDataByAttrID($attr_id);
        
        return $result;
    }
    
    public function getDetailNameByAttrID(int $attr_id)
    {
        $result =  $this->attributedetailname->getDataByAttrID($attr_id);
        
        return $result;
    }
    
    public function getDetailDataByName(string $name=null, int $key, int $attr_id, int $attrd_id=0)
    {
        $result =  $this->attributedetailname->getDataByName($name,$key,$attr_id,$attrd_id);
        
        return $result;
    }
    
    public function _getDetailDataByName(string $name, int $key, int $attr_id, int $attrd_id=0)
    {
        $result =  $this->attributedetailname->_getDataByName($name,$key,$attr_id,$attrd_id);
        
        return $result;
    }
    
    public function getDetailDataByAttrdID(int $attrd_id=0,int $key)
    {
        $result =  $this->attributedetailname->getDataByAttrdID($attrd_id,$key);
        
        return $result;
    }
    
    public function saveData(array $array)
    {
        $result =  $this->attribute->saveData($array);
        
        return $result;
    }
    
    public function updateData(array $array)
    {
        $result =  $this->attribute->updateData($array);
        
        return $result;
    }
    
    public function updateDetailData(array $array)
    {
        $result =  $this->attributedetail->updateData($array);
        
        return $result;
    }
    
    public function updateAttrNameData(array $array)
    {
        $result =  $this->attributename->updateData($array);
        
        return $result;
    }
    
    public function updateDetailNameData(array $array)
    {
        $result =  $this->attributedetailname->updateData($array);
        
        return $result;
    }
}