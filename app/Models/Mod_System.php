<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_System extends Model
{
    use HasFactory;
    
    protected $table = "system";
    
    public function getDataByFirst(){
        $arrData = [];
        
        $arrData = $this->select('system.*')->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('system.*')
                        ->whereBetween('system.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('system.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function updateData( $_Data ){
        
        $aData = [];
        
        $aData['id'] = $_Data['id'];
        
        if(array_key_exists('email',$_Data['info'])){
            $aData['email'] = $_Data['info']['email'];
        }
        
        if(array_key_exists('phone',$_Data['info'])){
            $aData['phone'] = $_Data['info']['phone'];
        }
        
        if(array_key_exists('facebook',$_Data['info'])){
            $aData['facebook'] = $_Data['info']['facebook'];
        }
        
        if(array_key_exists('line',$_Data['info'])){
            $aData['line'] = $_Data['info']['line'];
        }
        
        if(array_key_exists('instagram',$_Data['info'])){
            $aData['instagram'] = $_Data['info']['instagram'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'email',
                           'phone',
                           'facebook',
                           'line' ,
                           'instagram' ,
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
