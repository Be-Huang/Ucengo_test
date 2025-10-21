<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_OrderDirect extends Model
{
    use HasFactory;
    
    protected $table = "order_direct";
    
    public function getDirectDataByStatus($status){
        $arrData = [];
        
        $arrData = $this->select('order_direct.*')
                        ->where('order_direct.status','=',$status)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('order_direct.*')
                        ->where('order_direct.id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByOID($Oid){
        $arrData = [];
        
        $arrData = $this->select('order_direct.*')
                        ->where('order_direct.o_id','=',$Oid)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDirectDataByChain($chain,$status){
        $arrData = [];
        
        $arrData = $this->select('order_direct.*')
                        ->where('order_direct.chain','=',$chain)->where('order_direct.status','=',$status)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDirectDataByChainTxhash($chain,$txID,$status)
    {
        $arrData = [];
        
        $arrData = $this->select('order_direct.*')
                        ->where('order_direct.chain','=',$chain)->where('order_direct.status','=',$status)
                        ->where('order_direct.txID','=',$txID)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByOrderNo($order_no,$type=99){
        $arrData = [];
        
        $arrData = $this->select('order_direct.*','orders.order_no')
                        ->leftjoin('orders','orders.id','order_direct.o_id')
                        ->leftjoin('order_purchaser','orders.id','order_purchaser.o_id')
                        ->leftjoin('member','member.id','orders.m_id')
                        ->where('orders.order_no','=',$order_no);
                        
        if($type == 1){
            $arrData = $arrData->where('order_direct.payment','!=',null);
        }elseif($type == 0){
            $arrData = $arrData->where('order_direct.payment','=',null)->where('order_direct.write_off_Info','!=',null);
        }elseif($type == -1){
            $arrData = $arrData->where('order_direct.write_off_Info','=',null);
        }
        
        $arrData = $arrData->orderBy('order_direct.id' , 'desc')->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('order_direct.*')
                        ->whereBetween('order_direct.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('order_direct.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->chain                = $Data['chain'];
            $this->o_id                 = $Data['o_id'];
            $this->txID                 = $Data['txID'];
            $this->status               = $Data['status'];
            $this->amount               = $Data['amount'];
            $this->symbol               = $Data['symbol'];
            $this->timestamp            = $Data['timestamp'];
            $this->created_at           = date('Y-m-d H:i:s');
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
        
        if(array_key_exists('chain',$_Data)){
            $aData['chain'] = $_Data['chain'];
        }
        
        if(array_key_exists('o_id',$_Data)){
            $aData['o_id'] = $_Data['o_id'];
        }
        
        if(array_key_exists('txID',$_Data)){
            $aData['txID'] = $_Data['txID'];
        }
        
        if(array_key_exists('status',$_Data)){
            $aData['status'] = $_Data['status'];
        }
        
        if(array_key_exists('amount',$_Data)){
            $aData['amount'] = $_Data['amount'];
        }
        
        if(array_key_exists('symbol',$_Data)){
            $aData['symbol'] = $_Data['symbol'];
        }
        
        if(array_key_exists('timestamp',$_Data)){
            $aData['timestamp'] = $_Data['timestamp'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'chain',
                           'o_id' ,
                           'txID' ,
                           'status' ,
                           'amount' ,
                           'symbol' ,
                           'timestamp',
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
