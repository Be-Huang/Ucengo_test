<?php

namespace App\Services;

use App\Repositories\SystemRepository;
use Log;
final class SystemService
{
    /**
     * 建構
     */
    public function __construct(
        public SystemRepository $systemRepository
    ) {}
    
    public function getInfo()
    {
        
        $result = $this->systemRepository->getSystemDataByFirst();
        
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
    
    public function getWallet()
    {
        
        $result = $this->systemRepository->getWallet();
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $array = [];
        
        foreach ($result as $val) {
            
            if(array_key_exists('chain',$val)){
                
                if($val['chain'] == 'Ethereum'){
                    $array['ethereum_wallet'] = $val['address'];
                }
                
                if($val['chain'] == 'Tron'){
                    $array['tron_wallet'] = $val['address'];
                }
            }
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $array
        ];
    }
    
    public function getDataByChain(string $chain)
    {
        $result = $this->systemRepository->getDataByChain($chain);
        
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
        
        $result = $this->systemRepository->updateData($_Data); 
        
        if($result == 'bad'){
            
            return [
                'status' => false,
                'message' => '更新失敗',
            ];
        }
        
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $_Data
        ];
    }
    
    public function updateWallet(array $ary_data)
    {
        $k = 0;
        $array = [];
        $array[$k] = [];
        
        if(array_key_exists('ethereum_wallet',$ary_data)){
            $array[$k]['chain'] = 'Ethereum';
            $array[$k]['address'] = $ary_data['ethereum_wallet'];
            
            $k++;
        }
            
        if(array_key_exists('tron_wallet',$ary_data)){
            $array[$k]['chain'] = 'Tron';
            $array[$k]['address'] = $ary_data['tron_wallet'];
                
            $k++;
        }
        
        $updateData = [];
        
        for($i=0; $i< $k; $i++){
            
            $updateData[$i] = [];
            
            $WalletData = $this->systemRepository->getDataByChain($array[$i]['chain']);
            
            if(!$WalletData)
            {
                return [
                    'status' => false,
                    'message' => '更新失敗',
                ];
            }
            
            $updateData[$i]['id'] = $WalletData['id'];
            $updateData[$i]['chain'] = $array[$i]['chain'];
            $updateData[$i]['address'] = $array[$i]['address'];
            $updateData[$i]['updated_at'] = date('Y-m-d H:i:s');
            
            $result = $this->systemRepository->updateWallet($updateData[$i]);
            
            if($result == 'bad')
            {
                return [
                    'status' => false,
                    'message' => '更新失敗',
                ];
            }
        }
        
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $updateData
        ];
        
    }
}