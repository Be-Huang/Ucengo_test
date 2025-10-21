<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_Direct extends Model
{
    use HasFactory;
    
    protected $table = "direct_payment";
    
    public function getData(){
        $arrData = [];
        
        $arrData = $this->select('direct_payment.*','orders.order_no','member.member_no as member_no')
                        ->leftjoin('orders','orders.id','direct_payment.o_id')
                        ->leftjoin('member','member.id','orders.m_id')
                        ->where('direct_payment.is_delete','=',0)->orderBy('direct_payment.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('direct_payment.*','orders.order_no','member.member_no as member_no')
                        ->leftjoin('orders','orders.id','direct_payment.o_id')
                        ->leftjoin('member','member.id','orders.m_id')
                        ->where('direct_payment.id','=',$id)->where('direct_payment.is_delete','=',0)->orderBy('direct_payment.id' , 'desc')->first();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByOID($o_id,$type=99){
        $arrData = [];
        
        $arrData = $this->select('direct_payment.*','orders.order_no')
                        ->leftjoin('orders','orders.id','direct_payment.o_id')
                        ->leftjoin('order_purchaser','orders.id','order_purchaser.o_id')
                        ->leftjoin('member','member.id','orders.m_id')
                        ->where('orders.id','=',$o_id);
                        
        if($type == 1){
            $arrData = $arrData->where('direct_payment.payment','!=',null);
        }elseif($type == 0){
            $arrData = $arrData->where('direct_payment.payment','=',null)->where('direct_payment.write_off_Info','!=',null);
        }elseif($type == -1){
            $arrData = $arrData->where('direct_payment.write_off_Info','=',null);
        }
        
        $arrData = $arrData->where('direct_payment.is_delete','=',0)->orderBy('direct_payment.id' , 'desc')->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByOrderNo($order_no,$type=99){
        $arrData = [];
        
        $arrData = $this->select('direct_payment.*','orders.order_no')
                        ->leftjoin('orders','orders.id','direct_payment.o_id')
                        ->leftjoin('order_purchaser','orders.id','order_purchaser.o_id')
                        ->leftjoin('member','member.id','orders.m_id')
                        ->where('orders.order_no','=',$order_no);
                        
        if($type == 1){
            $arrData = $arrData->where('direct_payment.payment','!=',null);
        }elseif($type == 0){
            $arrData = $arrData->where('direct_payment.payment','=',null)->where('direct_payment.write_off_Info','!=',null);
        }elseif($type == -1){
            $arrData = $arrData->where('direct_payment.write_off_Info','=',null);
        }
        
        $arrData = $arrData->where('direct_payment.is_delete','=',0)->orderBy('direct_payment.id' , 'desc')->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('direct_payment.*')
                        ->whereBetween('direct_payment.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('direct_payment.id' , 'desc')->get();
                        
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
        
        if(array_key_exists('is_delete',$_Data['info'])){
            $aData['is_delete'] = $_Data['info']['is_delete'];
            $aData['deleted_at'] = date('Y-m-d H:i:s');
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'payment_date',
                           'payment',
                           'ecpay_info',
                           'ecpay_return' ,
                           'write_off_type' ,
                           'write_off_Info',
                           'is_delete',
                           'updated_at',
                           'deleted_ats'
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
