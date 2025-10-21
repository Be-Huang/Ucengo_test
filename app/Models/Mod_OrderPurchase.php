<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_OrderPurchase extends Model
{
    use HasFactory;
    
    protected $table = "order_purchaser";
    
    public function getDataByOID($Oid){
        $arrData = [];
        
        $arrData = $this->select('order_purchaser.*','delivery_service.freight_carrier')
                        ->leftjoin('orders','orders.id','order_purchaser.o_id')
                        ->leftjoin('delivery_service','orders.delivery_freight','delivery_service.id')
                        ->where('order_purchaser.o_id','=',$Oid)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('order_purchaser.*')
                        ->whereBetween('order_purchaser.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('order_purchaser.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->o_id             = $Data['o_id'];
            $this->m_id             = $Data['m_id'];
            $this->name             = $Data['name'];
            $this->birth            = $Data['birth'];
            $this->email            = $Data['email'];
            $this->phone            = $Data['phone'];
            $this->current_addr     = $Data['current_addr'];
            $this->created_at       = date('Y-m-d H:i:s');
            $this->save();
            
            DB::commit();
            
            return "ok";
            
        } catch(\Illuminate\Database\QueryException $ex) {
            DB::rollback();
            
            $message =  $ex->getMessage();
            cxcore_logs(public_path("Logs/Active/Store"), $message);
            
            return "bad";
            
        }
    }
    
    public function updateData( $_Data ){
        
        $aData = [];
        
        $aData['id'] = $_Data['id'];
        
        if(array_key_exists('o_id',$_Data)){
            $aData['o_id'] = $_Data['o_id'];
        }
        
        if(array_key_exists('m_id',$_Data)){
            $aData['m_id'] = $_Data['m_id'];
        }
        
        if(array_key_exists('name',$_Data)){
            $aData['name'] = $_Data['name'];
        }
        
        if(array_key_exists('birth',$_Data)){
            $aData['birth'] = $_Data['birth'];
        }
        
        if(array_key_exists('phone',$_Data)){
            $aData['phone'] = $_Data['phone'];
        }
        
        if(array_key_exists('email',$_Data)){
            $aData['email'] = $_Data['email'];
        }
        
        if(array_key_exists('resident_addr',$_Data)){
            $aData['resident_addr'] = $_Data['resident_addr'];
        }
        
        if(array_key_exists('current_addr',$_Data)){
            $aData['current_addr'] = $_Data['current_addr'];
        }
        
        if(array_key_exists('resident_tel',$_Data)){
            $aData['resident_tel'] = $_Data['resident_tel'];
        }
        
        if(array_key_exists('current_tel',$_Data)){
            $aData['current_tel'] = $_Data['current_tel'];
        }
        
        if(array_key_exists('receiverData',$_Data)){
            $aData['receiverData'] = $_Data['receiverData'];
        }
        
        if(array_key_exists('image',$_Data)){
            $aData['image'] = $_Data['image'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'o_id',
                           'm_id' ,
                           'name' ,
                           'birth' ,
                           'phone' ,
                           'resident_addr' ,
                           'current_addr' ,
                           'resident_tel' ,
                           'current_tel' ,
                           'email' ,
                           'receiverData' ,
                           'image' ,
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
