<?php

namespace App\Services;

use App\Repositories\{ContractRepository,OrderRepository,DeliveryRepository,LanguagesRepository,ReturnRepository};
use Log;
use DB;
use Storage;
use Session;

final class ReturnService
{
    /**
     * 建構
     */
    public function __construct(
        public ContractRepository $contractRepository,
        public OrderRepository $orderRepository,
        public DeliveryRepository $deliveryRepository,
        public LanguagesRepository $languagesRepository,
        public ReturnRepository $returnRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getDataByPaginate(array $array)
    {
        $result = $this->returnRepository->getDataByPaginate($array);
        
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
    
    public function getInfo(int $id, int $lang_id)
    {
        $result = $this->returnRepository->getDataByID($id);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $detail = $this->returnRepository->getInfoByRID($id);
        
        if(!$detail){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        foreach ($detail as $value) {
            $ary_name[] = json_decode($value['name'],1);
            $ary_attr[] = json_decode($value['attributeData'],1);
        }
        
        foreach($ary_name as $k => $item){
            foreach ($item as $val) {
                
                if($val['lang_id'] == $lang_id){
                    $detail[$k]['product_name'] = $val['name'];
                }
            }
        }
        
        foreach ($ary_attr as $k => $item) {
            foreach ($item as $val) {
                
                if($val['lang_id'] == $lang_id){
                    $detail[$k]['attribute'] = $val['name'];
                }
            }
        }
        
        $OrderInfo = $this->orderRepository->getDataByID($result['o_id']);
        
        if(!$OrderInfo){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $result,
            'Detail' => $detail,
            'OrderInfo' => $OrderInfo
        ];
    }
    
    public function getReturnData(array $array)
    {
        $Lang = Session::get('user_lang');
        
        $search = array();
        
        $search['m_id'] = $array['m_id'];
        
        $MainLang = $this->languagesRepository->getDataByMain();
        
        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $ReturnData = $this->contractRepository->getData();
        
        $DeliveryData = $this->deliveryRepository->getDetailService();
        
        return [
            'status' => true,
            'message' => '更新成功',
            'ReturnData' => $ReturnData ,
            'DeliveryData' => $DeliveryData
        ];
    }
    
    public function saveReturnData(array $array)
    {
        $Lang = Session::get('user_lang');
        
        $search = array();
        
        $MainLang = $this->languagesRepository->getDataByMain();
        
        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $Order = $this->orderRepository->getDataByOrderNO($array['order_no'],$search); 
        
        if(!$Order){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $Detail = $this->orderRepository->getDetailDataByOID($Order['id']);
        
        if(!$Detail){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $array['o_id'] = $Order['id'];
        $array['status'] = -1; // 審核中
        $array['refund_type'] = -99;
        
        // 退貨單主檔
        $result = $this->returnRepository->saveData($array);
        
        if($result == 'bad'){
            
            return [
                'status' => false,
                'message' => '新增失敗',
            ];
        }
        
        $ary_detail = [];
        
        foreach($Detail as $k => $val){
            
            $ary_detail[] = [
                'ro_id'         => $result,
                'od_id'         => $val['id'],
                'price'         => $val['price'],
                'num'           => $val['num'],
                'symbol'        => $val['symbol'],
                'created_at'    => date('Y-m-d H:i:s')
            ];
        }
        
        DB::table('return_order_info')->insert($ary_detail);
        
        return [
            'status' => true,
            'message' => '新增成功'
        ];
    }
    
    public function updateReturnData(array $array)
    {
        $result = $this->returnRepository->updateData($array);
        
        if($result == 'bad'){
            
            return [
                'status' => false,
                'message' => '新增失敗',
            ];
        }
        
        $orderInfo = $this->orderRepository->getDataByID($array['o_id']);
        
        if(!$orderInfo){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        if($array['status'] > 0){
            
            $orderInfo['status'] = -3;
            
            $orderResult = $this->orderRepository->updateData($orderInfo);
            
            if($orderResult == 'bad'){
            
                return [
                    'status' => false,
                    'message' => '新增失敗',
                ];
            }
        }
        
        return [
            'status' => true,
            'message' => '新增成功'
        ];
    }
}