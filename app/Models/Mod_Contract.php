<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_Contract extends Model
{
    use HasFactory;
    
    protected $table = "contract";
    
    public function getData(){
        $arrData = [];
        
        $arrData = $this->select('contract.*');
        
        $arrData = $arrData->orderBy('contract.id' , 'asc')->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('contract.*')
                        ->whereBetween('contract.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('contract.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function updateData( $_Data ){
        
        $aData = [];
        
        $aData['id'] = $_Data['id'];
        
        if(array_key_exists('disclaimer_contract',$_Data['info'])){
            $aData['disclaimer_contract'] = $_Data['info']['disclaimer_contract'];
        }
        
        if(array_key_exists('trade_contract',$_Data['info'])){
            $aData['trade_contract'] = $_Data['info']['trade_contract'];
        }
        
        if(array_key_exists('installment_contract',$_Data['info'])){
            $aData['installment_contract'] = $_Data['info']['installment_contract'];
        }
        
        if(array_key_exists('privacy_contract',$_Data['info'])){
            $aData['privacy_contract'] = $_Data['info']['privacy_contract'];
        }
        
        if(array_key_exists('return_contract',$_Data['info'])){
            $aData['return_contract'] = $_Data['info']['return_contract'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'disclaimer_contract',
                           'trade_contract',
                           'installment_contract',
                           'privacy_contract' ,
                           'return_contract' ,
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
