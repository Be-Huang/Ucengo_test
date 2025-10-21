<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_ReturnOrderInfo extends Model
{
    use HasFactory;
    
    protected $table = "return_order_info";
    
    public function getDataByFirst(){
        $arrData = [];
        
        $arrData = $this->select('return_order_info.*')->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getInfoByRID(int $Rid){
        $arrData = [];
        
        $arrData = $this->select('return_order_info.*','order_detail.p_id','order_detail.name','order_detail.attributeData')
                        ->leftjoin('order_detail','order_detail.id','return_order_info.od_id')
                        ->where('return_order_info.ro_id',$Rid)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('return_order_info.*')
                        ->whereBetween('return_order_info.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('return_order_info.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->ro_id            = $Data['ro_id'];
            $this->od_id            = $Data['od_id'];
            $this->price            = $Data['price'];
            $this->num              = $Data['num'];
            $this->symbol           = $Data['symbol'];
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
        
        if(array_key_exists('ro_id',$_Data)){
            $aData['ro_id'] = $_Data['ro_id'];
        }
        
        if(array_key_exists('od_id',$_Data)){
            $aData['od_id'] = $_Data['od_id'];
        }
        
        if(array_key_exists('price',$_Data)){
            $aData['price'] = $_Data['price'];
        }
        
        if(array_key_exists('num',$_Data)){
            $aData['num'] = $_Data['num'];
        }
        
        if(array_key_exists('symbol',$_Data)){
            $aData['symbol'] = $_Data['symbol'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'ro_id',
                           'od_id',
                           'price',
                           'num' ,
                           'symbol' ,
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
