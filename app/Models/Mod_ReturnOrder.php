<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_ReturnOrder extends Model
{
    use HasFactory;
    
    protected $table = "return_order";
    
    public function getDataByFirst(){
        $arrData = [];
        
        $arrData = $this->select('return_order.*')->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByPaginate($search = array(), $_page_number = 30 , $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('return_order.*','orders.order_no')
                        ->leftjoin('orders','orders.id','return_order.o_id');
        
        if(array_key_exists('status',$search)){
            
            if($search['status'] != -99){
                
                $arrData = $arrData->where('return_order.status','=', $search['status']);
                
            }
        }
        
        if(array_key_exists('return_type',$search)){
            
            if($search['return_type'] != -99){
                
                $arrData = $arrData->where('return_order.return_type','=', $search['return_type']);
                
            }
        }
        
        if(array_key_exists('no',$search)){
            
            if($search['no'] != ""){
                
                $arrData = $arrData->where('return_order.no','like', '%'.$search['no'].'%');
                
            }
        }
        
        if(array_key_exists('order_no',$search)){
            
            if($search['order_no'] != ""){
                
                $arrData = $arrData->where('return_order.order_no','like', '%'.$search['order_no'].'%');
                
            }
        }
        
        if(array_key_exists('shipping_no',$search)){
            
            if($search['shipping_no'] != ""){
                
                $arrData = $arrData->where('return_order.shipping_no','like', '%'.$search['shipping_no'].'%');
                
            }
        }
        
        if(array_key_exists('date_start',$search) && array_key_exists('date_end',$search)){
            
            if($search['date_start'] != "" && $search['date_end'] != ""){
                $arrData = $arrData->where('return_order.date_start','>=', date_format(date_create($search['date_start']),"Y-m-d 00:00:00"))->where('return_order.date_end','<=', date_format(date_create($search['date_end']),"Y-m-d 23:59:59"));
            }elseif($search['date_start'] != ""){
                $arrData = $arrData->where('return_order.date_start', '>=',date_format(date_create($search['date_start']),"Y-m-d 00:00:00") );
                
            }elseif($search['date_end'] != ""){
                $arrData = $arrData->where('return_order.date_end', '<=',date_format(date_create($search['date_end']),"Y-m-d 23:59:59") );
            }
            
        }
        
        $arrData = $arrData->orderBy('return_order.id' , 'asc')->paginate($_page_number , ['*'] , 'cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function getData($search = array()){
        
        $arrData = [];
        
        $arrData = $this->select('return_order.*');
        
        if(array_key_exists('status',$search)){
            
            if($search['status'] != -99){
                
                $arrData = $arrData->where('return_order.status','=', $search['status']);
                
            }
        }
        
        if(array_key_exists('return_type',$search)){
            
            if($search['return_type'] != -99){
                
                $arrData = $arrData->where('return_order.return_type','=', $search['return_type']);
                
            }
        }
        
        if(array_key_exists('no',$search)){
            
            if($search['no'] != ""){
                
                $arrData = $arrData->where('return_order.no','like', '%'.$search['no'].'%');
                
            }
        }
        
        if(array_key_exists('order_no',$search)){
            
            if($search['order_no'] != ""){
                
                $arrData = $arrData->where('return_order.order_no','like', '%'.$search['order_no'].'%');
                
            }
        }
        
        if(array_key_exists('shipping_no',$search)){
            
            if($search['shipping_no'] != ""){
                
                $arrData = $arrData->where('return_order.shipping_no','like', '%'.$search['shipping_no'].'%');
                
            }
        }
        
        if(array_key_exists('date_start',$search) && array_key_exists('date_end',$search)){
            
            if($search['date_start'] != "" && $search['date_end'] != ""){
                $arrData = $arrData->where('return_order.date_start','>=', date_format(date_create($search['date_start']),"Y-m-d 00:00:00"))->where('return_order.date_end','<=', date_format(date_create($search['date_end']),"Y-m-d 23:59:59"));
            }elseif($search['date_start'] != ""){
                $arrData = $arrData->where('return_order.date_start', '>=',date_format(date_create($search['date_start']),"Y-m-d 00:00:00") );
                
            }elseif($search['date_end'] != ""){
                $arrData = $arrData->where('return_order.date_end', '<=',date_format(date_create($search['date_end']),"Y-m-d 23:59:59") );
            }
            
        }
        
        $arrData = $arrData->where('return_order.is_delete','=', 0)->orderBy('return_order.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('return_order.*')->where('return_order.is_life','=',1)->where('return_order.is_delete','=', 0);
        
        $arrData = $arrData->orderBy('return_order.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('return_order.*','orders.order_no','delivery_service.freight_carrier')
                        ->leftjoin('orders','orders.id','return_order.o_id')
                        ->leftjoin('delivery_service','delivery_service.id','return_order.delivery_freight')
                        ->where('return_order.id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByOID($Oid){
        $arrData = [];
        
        $arrData = $this->select('return_order.*','orders.order_no','delivery_service.freight_carrier')
                        ->leftjoin('orders','orders.id','return_order.o_id')
                        ->leftjoin('delivery_service','delivery_service.id','return_order.delivery_freight')
                        ->where('return_order.o_id','=',$Oid)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByMID($Mid,$_page_number = 30, $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('return_order.*')
                        ->leftjoin('orders','orders.id','return_order.o_id')
                        ->leftjoin('member','member.id','orders.m_id')
                        ->where('member.id','=',$Mid);
        
        $arrData = $arrData->orderBy('return_order.id' , 'desc')->paginate($_page_number , ['*'] , 'return_cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('return_cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('return_order.*')
                        ->whereBetween('return_order.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('return_order.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        $Strings='0123456789ABCDEFGHJKMNPQRSTUVWXYZ';
        $alphabet = 'ABCDEFGHJKMNPQRSTUVWXYZ';
        
        $no =  substr(str_shuffle($alphabet), 0, 3).date('ymd').substr(str_shuffle($Strings), 0, 3);
        
        DB::beginTransaction();
        try {
            $this->no               = $no;
            $this->o_id             = $Data['o_id'];
            $this->shipping_no      = $Data['shipping_no'];
            $this->delivery_freight = $Data['delivery_freight'];
            $this->status           = $Data['status'];
            $this->apply_time       = date('Y-m-d H:i:s');
            $this->return_type      = $Data['return_type'];
            $this->reason           = $Data['reason'];
            $this->refund_type      = $Data['refund_type'];
            $this->created_at       = date('Y-m-d H:i:s');
            $this->save();
            
            DB::commit();
            
            return $this->id;
            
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
        
        if(array_key_exists('no',$_Data)){
            $aData['no'] = $_Data['no'];
        }
        
        if(array_key_exists('o_id',$_Data)){
            $aData['o_id'] = $_Data['o_id'];
        }
        
        if(array_key_exists('shipping_no',$_Data)){
            $aData['shipping_no'] = $_Data['shipping_no'];
        }
        
        if(array_key_exists('status',$_Data)){
            $aData['status'] = $_Data['status'];
        }
        
        if(array_key_exists('apply_time',$_Data)){
            $aData['apply_time'] = $_Data['apply_time'];
        }
        
        if(array_key_exists('return_type',$_Data)){
            $aData['return_type'] = $_Data['return_type'];
        }
        
        if(array_key_exists('reason',$_Data)){
            $aData['reason'] = $_Data['reason'];
        }
        
        if(array_key_exists('attached_image',$_Data)){
            $aData['attached_image'] = $_Data['attached_image'];
        }
        
        if(array_key_exists('reply',$_Data)){
            $aData['reply'] = $_Data['reply'];
        }
        
        if(array_key_exists('reply_time',$_Data)){
            $aData['reply_time'] = $_Data['reply_time'];
        }
        
        if(array_key_exists('refund_type',$_Data)){
            $aData['refund_type'] = $_Data['refund_type'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'no',
                           'o_id',
                           'shipping_no',
                           'status' ,
                           'apply_time' ,
                           'return_type' ,
                           'reason' ,
                           'attached_image' ,
                           'reply' ,
                           'reply_time' ,
                           'refund_type' ,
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
