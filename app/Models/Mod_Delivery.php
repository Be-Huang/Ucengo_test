<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_Delivery extends Model
{
    use HasFactory;
    
    protected $table = "delivery";
    
    public function getDataByFirst(){
        $arrData = [];
        
        $arrData = $this->select('delivery.*');
        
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
        
        $arrData = $this->select('delivery.*')
                        ->whereBetween('delivery.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('delivery.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function updateData( $_Data ){
        
        $aData = [];
        
        $aData['id'] = $_Data['id'];
        
        if(array_key_exists('shipping_fee',$_Data)){
            $aData['shipping_fee'] = $_Data['shipping_fee'];
        }
        
        if(array_key_exists('free_shipping',$_Data)){
            $aData['free_shipping'] = $_Data['free_shipping'];
        }
        
        if(array_key_exists('symbol',$_Data)){
            $aData['symbol'] = $_Data['symbol'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'shipping_fee',
                           'free_shipping',
                           'symbol',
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
