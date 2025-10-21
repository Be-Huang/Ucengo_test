<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_DeliveryService extends Model
{
    use HasFactory;
    
    protected $table = "delivery_service";
    
    public function getDataByPaginate($search = array(), $_page_number = 30 , $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('delivery_service.*');
        
        if(array_key_exists('is_life',$search)){
            
            if($search['is_life'] != -99){
                
                $arrData = $arrData->where('delivery_service.is_life','=', $search['is_life']);
                
            }
        }
        
        if(array_key_exists('freight_carrier',$search)){
            
            if($search['freight_carrier'] != ""){
                
                $arrData = $arrData->where('delivery_service.freight_carrier','like', '%'.$search['freight_carrier'].'%');
                
            }
        }
        
        $arrData = $arrData->where('delivery_service.is_delete','=', 0)->orderBy('delivery_service.id' , 'asc')->paginate($_page_number , ['*'] , 'cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function getData(){
        $arrData = [];
        
        $arrData = $this->select('delivery_service.*')->where('is_life','=',1)->where('is_delete','=',0);
        
        $arrData = $arrData->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getInfo($id){
        $arrData = [];
        
        $arrData = $this->select('delivery_service.*')->where('id','=',$id);
        
        $arrData = $arrData->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByFreightCarrier($freight_carrier,$id)
    {
        $arrData = [];
        
        $arrData = $this->select('delivery_service.*')->where('id','!=',$id)->where('freight_carrier','=',$freight_carrier);
        
        $arrData = $arrData->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('delivery_service.*')
                        ->whereBetween('delivery_service.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('delivery_service.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->freight_carrier      = $Data['freight_carrier'];
            $this->url                  = $Data['url'];
            $this->api                  = $Data['api'];
            $this->is_life              = $Data['is_life'];
            $this->is_delete            = $Data['is_delete'];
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
        
        if(array_key_exists('freight_carrier',$_Data)){
            $aData['freight_carrier'] = $_Data['freight_carrier'];
        }
        
        if(array_key_exists('url',$_Data)){
            $aData['url'] = $_Data['url'];
        }
        
        if(array_key_exists('api',$_Data)){
            $aData['api'] = $_Data['api'];
        }
        
        if(array_key_exists('is_life',$_Data)){
            $aData['is_life'] = $_Data['is_life'];
        }
        
        if(array_key_exists('is_delete',$_Data)){
            $aData['is_delete'] = $_Data['is_delete'];
            $aData['deleted_at'] = date('Y-m-d H:i:s');
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'freight_carrier',
                           'url',
                           'api',
                           'is_life' ,
                           'is_delete',
                           'updated_at',
                           'deleted_at'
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
