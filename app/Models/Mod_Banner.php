<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_Banner extends Model
{
    use HasFactory;
    
    protected $table = "banner";
    
    public function getDataByFirst($identit='admin'){
        $arrData = [];
        
        $arrData = $this->select('banner.*');
        
        if($identit != 'admin'){
            $arrData = $arrData->where('is_life','=',1);
        }
        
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
        
        $arrData = $this->select('banner.*')
                        ->whereBetween('banner.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('banner.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function updateData( $_Data ){
        
        $aData = [];
        
        $aData['id'] = $_Data['id'];
        
        if(array_key_exists('title',$_Data['info'])){
            $aData['title'] = $_Data['info']['title'];
        }
        
        if(array_key_exists('link',$_Data['info'])){
            $aData['link'] = $_Data['info']['link'];
        }
        
        if(array_key_exists('image',$_Data['info'])){
            $aData['image'] = $_Data['info']['image'];
        }
        
        if(array_key_exists('is_life',$_Data['info'])){
            $aData['is_life'] = $_Data['info']['is_life'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'title',
                           'link',
                           'image',
                           'is_life' ,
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
