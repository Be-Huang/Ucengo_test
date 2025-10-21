<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_OrderInstallment extends Model
{
    use HasFactory;
    
    protected $table = "order_installments";
    
    public function getDataByOID($Oid){
        $arrData = [];
        
        $arrData = $this->select('order_installments.*')
                        ->where('order_installments.o_id','=',$Oid)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('order_installments.*')
                        ->whereBetween('order_installments.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('order_installments.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->o_id             = $Data['o_id'];
            $this->period           = $Data['period'];
            $this->period_review    = $Data['period_review'];
            $this->monthly_payment  = $Data['monthly_payment'];
            $this->down_payment     = $Data['down_payment'];
            $this->symbol           = $Data['symbol'];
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
        
        if(array_key_exists('period',$_Data)){
            $aData['period'] = $_Data['period'];
        }
        
        if(array_key_exists('period_review',$_Data)){
            $aData['period_review'] = $_Data['period_review'];
        }
        
        if(array_key_exists('monthly_payment',$_Data)){
            $aData['monthly_payment'] = $_Data['monthly_payment'];
        }
        
        if(array_key_exists('down_payment',$_Data)){
            $aData['down_payment'] = $_Data['down_payment'];
        }
        
        if(array_key_exists('period_info',$_Data)){
            $aData['period_info'] = $_Data['period_info'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'o_id',
                           'period' ,
                           'period_review' ,
                           'monthly_payment' ,
                           'down_payment' ,
                           'period_info' ,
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
