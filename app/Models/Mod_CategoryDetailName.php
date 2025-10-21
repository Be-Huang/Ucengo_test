<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_CategoryDetailName extends Model
{
    use HasFactory;
    
    protected $table = "category_detail_name";
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('category_detail_name.*')->where('id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByCategoryDetailID($cid){
        $arrData = [];
        
        $arrData = $this->select('category_detail_name.*')->where('c_detail_id','=',$cid)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByLangId($lang_id,$id=0){
        $arrData = [];
        
        $arrData = $this->select('category_detail_name.*')->where('lang_id','=',$lang_id)->where('c_detail_id','!=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataByLangId($lang_id,$id=0){
        $arrData = [];
        
        $arrData = $this->select('category_detail_name.*')->where('lang_id','=',$lang_id)->where('c_detail_id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByName($name,$lang_id,$id=0,$c_detail_id=0){
        $arrData = [];
        
        $arrData = $this->select('category_detail_name.*')
                        ->leftjoin('category_detail','category_detail.id','category_detail_name.c_detail_id')
                        ->where('name','=',$name)
                        ->where('lang_id','=',$lang_id)
                        ->where('category_detail.id','=',$id)
                        ->where('category_detail_name.c_detail_id','!=',$c_detail_id)
                        ->where('category_detail.is_delete','=',0)
                        ->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataByName($name,$lang_id,$cid=0){
        $arrData = [];
        
        $arrData = $this->select('category_detail_name.*')->where('name','=',$name)->where('lang_id','=',$lang_id)->where('c_detail_id','=',$cid)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByCategoryID($cid){
        $arrData = [];
        
        $arrData = $this->select('category_detail_name.*')
                        ->leftjoin('category_detail','category_detail_name.c_detail_id','category_detail.id')
                        ->where('category_detail.c_id','=',$cid)->where('category_detail.is_delete','=',0)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('category_detail_name.*')
                        ->whereBetween('category_detail_name.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('category_detail_name.id' , 'desc')->get();
                        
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
            $this->c_detail_id      = $Data['c_detail_id'];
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
        
        if(array_key_exists('c_detail_id',$_Data)){
            $aData['c_detail_id'] = $_Data['c_detail_id'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'name',
                           'lang_id' ,
                           'c_detail_id' ,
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
