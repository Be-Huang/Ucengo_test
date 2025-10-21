<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_FeaturedName extends Model
{
    use HasFactory;
    
    protected $table = "featured_name";
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('featured_name.*')->where('id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByFID($f_id){
        $arrData = [];
        
        $arrData = $this->select('featured_name.*')->where('f_id','=',$f_id)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByLangId($lang_id,$id=0){
        $arrData = [];
        
        $arrData = $this->select('featured_name.*')->where('lang_id','=',$lang_id)->where('f_id','!=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataByLangId($lang_id,$id=0){
        $arrData = [];
        
        $arrData = $this->select('featured_name.*')->where('lang_id','=',$lang_id)->where('f_id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByName($name,$lang_id,$id=0){
        $arrData = [];
        
        $arrData = $this->select('featured_name.*')->where('lang_id','=',$lang_id)->where('name','=',$name)->where('f_id','!=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataByName($name,$lang_id,$id=0){
        $arrData = [];
        
        $arrData = $this->select('featured_name.*')->where('lang_id','=',$lang_id)->where('name','=',$name)->where('f_id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('featured_name.*')
                        ->whereBetween('featured_name.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('featured_name.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->name             = $Data['name'];
            $this->lang_id          = $Data['lang_id'];
            $this->f_id             = $Data['f_id'];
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
        
        if(array_key_exists('name',$_Data)){
            $aData['name'] = $_Data['name'];
        }
        
        if(array_key_exists('lang_id',$_Data)){
            $aData['lang_id'] = $_Data['lang_id'];
        }
        
        if(array_key_exists('f_id',$_Data)){
            $aData['f_id'] = $_Data['f_id'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'name',
                           'lang_id' ,
                           'f_id' ,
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
