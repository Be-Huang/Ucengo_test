<?php

namespace App\Services;

use App\Repositories\ContactRepository;
use Log;
use Storage;

final class ContactService
{
    /**
     * 建構
     */
    public function __construct(
        public ContactRepository $contactRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getData(array $array)
    {
        $result = $this->contactRepository->getDataByPaginate($array);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'list' => $result
        ];
    }
    
    public function getInfo(int $id)
    {
        $result = $this->contactRepository->getInfo($id);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $result
        ];
    }
    
    public function saveData(array $array)
    {
        $result = $this->contactRepository->saveData($array);
        
        if($result == 'bad'){
            
            return [
                'status' => false,
                'message' => '新增失敗',
            ];
        }
        
        return [
            'status' => true,
            'message' => '新增成功',
            'data' => $array
        ];
    }
    
}