<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_InstallmentDetail extends Model
{
    use HasFactory;
    
    protected $table = "installment_detail";
    
    public function getDataByPaginate($installment_id, $_page_number = 30 , $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('installment_detail.*','orders.order_no')
                        ->leftjoin('installments','installment_detail.installment_id','installments.id')
                        ->leftjoin('orders','orders.id','installments.o_id')
                        ->where('installments.id','=',$installment_id)
                        ->where('installments.is_delete','=',0);
        
        
        $arrData = $arrData->orderBy('installments.id' , 'desc')->paginate($_page_number , ['*'] , 'cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('installment_detail.*','installments.payment_status','orders.order_no','member.member_no as member_no')
                        ->leftjoin('installments','installment_detail.installment_id','installments.id')
                        ->leftjoin('orders','orders.id','installments.o_id')
                        ->leftjoin('member','member.id','orders.m_id')
                        ->where('installment_detail.id','=',$id)->where('installments.is_delete','=',0)->orderBy('installment_detail.id' , 'desc')->first();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByInstallmentID($id){
        $arrData = [];
        
        $arrData = $this->select('installments.*','orders.order_no','order_detail.name as ary_product_name','order_purchaser.name as member_name','order_purchaser.birth','order_purchaser.phone','order_purchaser.current_addr','order_purchaser.email','order_purchaser.receiverData','order_purchaser.image')
                        ->leftjoin('orders','installments.o_id','orders.id')
                        ->leftjoin('order_detail','installments.o_id','order_detail.o_id')
                        ->leftjoin('order_purchaser','installments.o_id','order_purchaser.o_id')
                        ->where('installments.id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByOID($o_id,$period,$type=99){
        $arrData = [];
        
        $arrData = $this->select('installment_detail.*','installments.payment_type','installments.payment_status','orders.order_no')
                        ->leftjoin('installments','installment_detail.installment_id','installments.id')
                        ->leftjoin('orders','orders.id','installments.o_id')
                        ->leftjoin('order_purchaser','orders.id','order_purchaser.o_id')
                        ->leftjoin('member','member.id','orders.m_id')
                        ->where('orders.id','=',$o_id);
                        
        if($type == 1){
            $arrData = $arrData->where('installment_detail.payment','!=',null);
        }elseif($type == 0){
            $arrData = $arrData->where('installment_detail.payment','=',null)->where('installment_detail.write_off_Info','!=',null);
        }elseif($type == -1){
            $arrData = $arrData->where('installment_detail.write_off_Info','=',null);
        }
        
        $arrData = $arrData->where('installment_detail.period','=',$period)->where('installments.is_delete','=',0)->orderBy('installment_detail.id' , 'desc')->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByOrderNo($order_no,$period,$type=99){
        $arrData = [];
        
        $arrData = $this->select('installment_detail.*','installments.payment_type','installments.payment_status','orders.order_no')
                        ->leftjoin('installments','installment_detail.installment_id','installments.id')
                        ->leftjoin('orders','orders.id','installments.o_id')
                        ->leftjoin('order_purchaser','orders.id','order_purchaser.o_id')
                        ->leftjoin('member','member.id','orders.m_id')
                        ->where('orders.order_no','=',$order_no);
                        
        if($type == 1){
            $arrData = $arrData->where('installment_detail.payment','!=',null);
        }elseif($type == 0){
            $arrData = $arrData->where('installment_detail.payment','=',null)->where('installment_detail.write_off_Info','!=',null);
        }elseif($type == -1){
            $arrData = $arrData->where('installment_detail.write_off_Info','=',null);
        }
        
        $arrData = $arrData->where('installment_detail.period','=',$period)->where('installments.is_delete','=',0)->orderBy('installment_detail.id' , 'desc')->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('orders.*')
                        ->whereBetween('orders.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('orders.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function updateData( $_Data ){
        
        $aData = [];
        
        $aData['id'] = $_Data['id'];
        
        if(array_key_exists('payment_date',$_Data)){
            $aData['payment_date'] = $_Data['payment_date'];
        }
        
        if(array_key_exists('payment',$_Data)){
            $aData['payment'] = $_Data['payment'];
        }
        
        if(array_key_exists('late_fee',$_Data)){
            $aData['late_fee'] = $_Data['late_fee'];
        }
        
        if(array_key_exists('ecpay_info',$_Data)){
            $aData['ecpay_info'] = $_Data['ecpay_info'];
        }
        
        if(array_key_exists('ecpay_return',$_Data)){
            $aData['ecpay_return'] = $_Data['ecpay_return'];
        }
        
        if(array_key_exists('write_off_type',$_Data)){
            $aData['write_off_type'] = $_Data['write_off_type'];
        }
        
        if(array_key_exists('write_off_Info',$_Data)){
            $aData['write_off_Info'] = $_Data['write_off_Info'];
        }
        
        if(array_key_exists('lateFeeLogs',$_Data)){
            $aData['lateFeeLogs'] = $_Data['lateFeeLogs'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'payment_date',
                           'payment',
                           'late_fee',
                           'ecpay_info',
                           'ecpay_return' ,
                           'write_off_type' ,
                           'write_off_Info',
                           'lateFeeLogs', 
                           'updated_at'
                           ];
           
            $aSave = cxdb_checkArray($aUpdateSet , $aData );
            // dd($aSave);
            $this->where('id' ,  $aData['id']  )
                   ->update( $aSave );
            
            return "ok";
            
        } catch(\Illuminate\Database\QueryException $ex) {
            
            $message =  $ex->getMessage();
            cxcore_logs(public_path("Logs/Active/Store"), $message);
            
            return "bad";
            
        }
       
   }
}
