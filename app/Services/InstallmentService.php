<?php

namespace App\Services;

use App\Repositories\{InstallmentRepository,OrderRepository};
use Log;
use Storage;

final class InstallmentService
{
    /**
     * 建構
     */
    public function __construct(
        public InstallmentRepository $installmentRepository,
        public OrderRepository $orderRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getDataByPaginate(array $array)
    {
        $result = $this->installmentRepository->getDataByPaginate($array);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        foreach ($result as $val) {
            
            $ary_name = json_decode($val->ary_product_name);
           
            foreach($ary_name as $item){
                
                if($item->lang_id == $array['lang_id']){
                    $val->product_name = $item->name;
                }
            }
            
            $val->create_at = date('Y-m-d H:i:s',strtotime($val->created_at));
            
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'list' => $result
        ];
    }
    
    public function getInfo(string $id,int $lang_id)
    {
        $ary_name = [];
        $ary_attr = [];
        
        $Info = $this->installmentRepository->getDataByID($id);
        
        if(!$Info){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        if($Info['is_delete'] == 1)
        {
            return [
                'status' => false,
                'message' => '已刪除'
            ];
        }
        
        $detail = $this->orderRepository->getDetailDataByOID($Info['id']);
        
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
        
        $ary_receiver = json_decode($Info['receiverData'],1);
        $ary_image = json_decode($Info['image'],1);
            
        foreach($ary_name as $k => $item){
                
            if($item[$k]['lang_id'] == $lang_id){
                $detail[$k]['product_name'] = $item[$k]['name'];
            }
        }
        
        foreach ($ary_attr as $k => $item) {
            
            if($item[$k]['lang_id'] == $lang_id){
                $detail[$k]['attribute'] = $item[$k]['name'];
            }
        }
        
        if($ary_receiver != NULL){
            $Info['receiver_name'] = $ary_receiver['receiver_name'];
            $Info['receiver_phone'] = $ary_receiver['receiver_phone'];
            $Info['receiver_tel'] = $ary_receiver['receiver_tel'];
            $Info['receiver_county'] = $ary_receiver['receiver_county'];
            $Info['receiver_district'] = $ary_receiver['receiver_district'];
            $Info['receiver_addr'] = $ary_receiver['receiver_addr'];
            $Info['receiver_need_carrier'] = $ary_receiver['need_carrier'];
            $Info['receiver_has_taxID'] = $ary_receiver['has_taxID'];
            
            if($ary_receiver['has_taxID'] == 1){
                $Info['receiver_taxID'] = $ary_receiver['taxID'];
                $Info['receiver_company'] = $ary_receiver['company'];
            }else{
                $Info['receiver_taxID'] = '-';
                $Info['receiver_company'] = '-';
            }
            
            if($ary_receiver['need_carrier'] == 1){
                $Info['receiver_carrier'] = $ary_receiver['carrier'];
            }else{
                $Info['receiver_carrier'] = '-';
            }
            
            if(isset($ary_receiver['remark'])){
                $Info['receiver_remark'] = $ary_receiver['remark'];
            }else{
                $Info['receiver_remark'] = '-';
            }
            
        }else{
            $Info['receiver_name'] = '-';
            $Info['receiver_phone'] = '-';
            $Info['receiver_tel'] = '-';
            $Info['receiver_county'] = '-';
            $Info['receiver_district'] = '';
            $Info['receiver_addr'] = '';
            $Info['receiver_need_carrier'] = '-';
            $Info['receiver_carrier'] = '-';
            $Info['receiver_has_taxID'] = '-';
            $Info['receiver_taxID'] = '-';
            $Info['receiver_company'] = '-';
            $Info['receiver_remark'] = '-';
        }
        
        $paid = 0;
        $unpaid = 0;
        $period = 0;
        $remain = 0;
        $late_fee = 0;
        
        $InstallmentData = $this->installmentRepository->getDataByOID($Info['o_id']);
        
        if(!$InstallmentData){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $remain = $Info['period'];
        
        foreach ($InstallmentData as $_val) {
                
            $paid = $paid + $_val['payment'];
            
            if($_val['monthly_pay'] == $_val['payment'] && $_val['payment'] != NULL){
                $period = $period + 1;
                $remain = $remain - 1;
            }
            
            $late_fee = $late_fee + $_val['late_fee'];
        }
        
        $unpaid = $Info['price_total'] + $late_fee;
        
        $unpaid = $unpaid - $paid;
        
        $Info['paid'] = $paid;
        $Info['unpaid'] = $unpaid;
        $Info['_period'] = $period;
        $Info['remain'] = $remain;
        $Info['late_fee'] = $late_fee;
        
        $installment = $this->installmentRepository->getDetailDataByPaginate($Info['id']);
        
        foreach($installment as $val){
            $val->customize_id = $Info['order_no'].str_pad($val->period ,3,'0',STR_PAD_LEFT);
            
            if($val->payment == NULL){
                $val->payment = 0;
            }
            
            $val->write_off_image = NULL;
            
            if($val->write_off_type > 1){
                
                $WriteOff = json_decode($val->write_off_Info);  
                
                $val->write_off_image = $this->base_url.'/showIns?order='.$Info['order_no'].'&period='.$val->period.'&type=image';
            }
        }
        $date_start = $installment[0]->deadline;
        $Info['paydate_start'] = date('Y-m-d',strtotime($date_start.'-1 month'));
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $Info,
            'Detail'=> $detail ,
            'installment'=> $installment
        ];
    }
    
    public function getOverdueByPaginate(array $array,int $lang_id)
    {
        $result = $this->installmentRepository->getOverdueByPaginate($array);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗',
            ];
        }
        
        foreach($result as $k => $val){ 
            
            $val->created = date('Y-m-d H:i:s',strtotime($val->created_at));
            
            $overdueDate = date('Y-m-d').'00:00:00';
            
            $val->overdue = round((strtotime($overdueDate)-strtotime($val->deadline))/3600/24);
            
            $writeOffInfo = json_decode($val->write_off_Info);
            
            if($val->write_off_type > 1){
                
                if($val->payment == NULL){
                    $val->payment = 0;
                }
                
                $val->_payment = $writeOffInfo->payment;
                $val->_date = $writeOffInfo->date;
                $val->image = $this->base_url.'/showIns?case='.$val->customize_id.'&period='.$val->_period.'&type=image';
                        
            }
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'list' => $result
        ];
    }
    
    public function saveData(array $array)
    {
        $Strings='0123456789ABCDEFGHJKMNPQRSTUVWXYZ';
        $alphabet = 'ABCDEFGHJKMNPQRSTUVWXYZ';
        
        $array['customize_id'] =  substr(str_shuffle($alphabet), 0, 3).date('ymd').substr(str_shuffle($Strings), 0, 3);
        
        $IDImageArray = '';
        if($array['image'] != ""){
            $origin_image = base64ToImage2($array['image']);
                
            $directory = "carousel/".$array['customize_id']."/";
            $filename = $array['customize_id']."_".time().".png";
                    
            $status = Storage::disk('public')->put('carousel/'.$array['customize_id'].'/'.$filename, $origin_image);
                    
            if(!$status){
                return response()->json(['status' => false, 'message' => '上傳失敗']);
            }
                    
            $IDImageArray = $directory.$filename;
            
        }
        
        $array['image'] = json_encode($IDImageArray,JSON_UNESCAPED_UNICODE);
        
        $result = $this->carouselRepository->saveData($array);
        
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
    
    public function updateData(array $array)
    {
        $IDImageArray = '';
        if($array['image'] != "" && $array['has_upload'] == 1){
            $origin_image = base64ToImage2($array['image']);
                
            $directory = "carousel/".$array['customize_id']."/";
            $filename = $array['customize_id']."_".time().".png";
                    
            $status = Storage::disk('public')->put('carousel/'.$array['customize_id'].'/'.$filename, $origin_image);
                    
            if(!$status){
                return response()->json(['status' => false, 'message' => '上傳失敗']);
            }
                    
            $IDImageArray = $directory.$filename;
            
        }
        
        if($array['has_upload'] == 1){
            $array['image'] = json_encode($IDImageArray,JSON_UNESCAPED_UNICODE);
        }else{
            unset($array['image']);
        }
        
        $result = $this->carouselRepository->updateData($array); 
        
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
    
    public function changeLife($id,$is_life)
    {
        $array = [];
        $array['id']            = $id;
        $array['is_life']       = $is_life;
        
        $result = $this->carouselRepository->updateData($array); 
        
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
    
    public function deleteData($id)
    {
        $array = [];
        $array['id']                = $id;
        $array['is_delete']         = 1;
        
        $result = $this->carouselRepository->updateData($array); 
        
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