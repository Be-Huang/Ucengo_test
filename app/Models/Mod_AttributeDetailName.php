<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_AttributeDetailName extends Model
{
    use HasFactory;
    
    protected $table = "attributes_detail_name";
    
    public function _getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('attributes_detail_name.*')->where('attributes_detail_name.is_life','=',1);
        
        $arrData = $arrData->orderBy('attributes_detail_name.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByAttrID($id){
        $arrData = [];
        
        $arrData = $this->select('attributes_detail_name.*')
                        ->leftjoin('attributes_detail','attributes_detail.id','attributes_detail_name.attrd_id')
                        ->where('attributes_detail.attr_id','=',$id)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByAttrdID($attrdID,$lang_id){
        $arrData = [];
        
        $arrData = $this->select('attributes_detail_name.*')
                        ->where('attributes_detail_name.attrd_id','=',$attrdID)
                        ->where('attributes_detail_name.lang_id','=',$lang_id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByName($name,$lang_id,$id=0,$attrd_id=0){
        $arrData = [];
        
        $arrData = $this->select('attributes_detail_name.*')
                        ->leftjoin('attributes_detail','attributes_detail.id','attributes_detail_name.attrd_id')
                        ->where('name','=',$name)
                        ->where('lang_id','=',$lang_id)
                        ->where('attributes_detail.attr_id','=',$id)
                        ->where('attributes_detail_name.attrd_id','!=',$attrd_id)
                        ->where('attributes_detail.is_delete','=',0)
                        ->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataByName($name,$lang_id,$id=0){
        $arrData = [];
        
        $arrData = $this->select('attributes_detail_name.*')->where('name','=',$name)->where('lang_id','=',$lang_id)->where('attrd_id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('attributes_detail_name.*')
                        ->whereBetween('attributes_detail_name.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('attributes_detail_name.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->attrd_id         = $Data['attrd_id'];
            $this->lang_id          = $Data['lang_id'];
            $this->name             = $Data['name'];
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
        
        if(array_key_exists('name',$_Data)){
            $aData['name'] = $_Data['name'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'name',
                           'updated_at'
                           ];
           
            $aSave = cxdb_checkArray($aUpdateSet , $aData );
            // dd($aSave);
            $this->where('attrd_id' ,  $_Data['attrd_id']  )
                 ->where('lang_id' ,  $_Data['lang_id']  )
                   ->update( $aSave );
            
            return "ok";
            
        } catch(\Illuminate\Database\QueryException $ex) {
            
            $message =  $ex->getMessage();
            cxcore_logs(public_path("Logs/Active/Store"), $message);
            
            return "bad";
            
        }
       
   }
}
