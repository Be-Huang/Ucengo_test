<?php

namespace App\Services;

use App\Repositories\ContractRepository;
use Log;
use Storage;

final class ContractService
{
    /**
     * 建構
     */
    public function __construct(
        public ContractRepository $contractRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getInfo()
    {
        $result = $this->contractRepository->getData();
        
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
    
    public function updateData(array $array)
    {
        $_Data = [];
        $_Data['id']        = $array['id'];
        $_Data['info']      = $array;
        
        $result = $this->contractRepository->updateData($_Data); 
        
        if($result == 'bad'){
            
            return [
                'status' => false,
                'message' => '更新失敗',
            ];
        }
        
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $array
        ];
    }
    
}