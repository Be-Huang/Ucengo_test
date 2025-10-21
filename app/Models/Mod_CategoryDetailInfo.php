<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_CategoryDetailInfo extends Model
{
    use HasFactory;
    
    protected $table = "category_detail_info";
    
    public function getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('category_detail_info.*')->where('category_detail_info.is_delete','=',0);
        
        if(array_key_exists('is_life',$search)){
            
            if($search['is_life'] != -99){
                
                $arrData = $arrData->where('category_detail_info.is_life','=', $search['is_life']);
                
            }
        }
        
        if(array_key_exists('name',$search)){
            
            if($search['name'] != ""){
                
                $arrData = $arrData->where('category_detail_info_name.name','like', '%'.$search['name'].'%')->where('category_detail_info_name.lang_id','=',$search['lang_id']);
                
            }
        }
        
        $arrData = $arrData->orderBy('category_detail_info.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getData($search = array()){
        $arrData = [];
        
        if(array_key_exists('identity',$search)){
            
            $arrData = $this->select('category_detail_info.*','category_detail_info_name.name')
                            ->leftjoin('category_detail_info_name','category_detail_info_name.c_detail_info_id','category_detail_info.id')
                            ->where('category_detail_info.is_life','=',1)
                            ->where('category_detail_info.is_delete','=',0);
            
            if($search['identity'] == "admin"){
                
                $arrData = $arrData->where('category_detail_info_name.lang_id','=',$search['lang_id']);
                
            }
        }else{
            
            $arrData = $this->select('category_detail_info.*')
                            ->where('category_detail_info.is_life','=',1)
                            ->where('category_detail_info.is_delete','=',0);
            
        }          
        
        $arrData = $arrData->orderBy('category_detail_info.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        
        return $arrData->toArray();
    }
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('category_detail_info.*')->where('id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByCategoryID($cid){
        $arrData = [];
        
        $arrData = $this->select('category_detail_info.*')
                        ->leftjoin('category_detail','category_detail.id','category_detail_info.c_detail_id')
                        ->where('category_detail.c_id','=',$cid)->where('category_detail_info.is_delete','=',0)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByCategoryDetailID($cid){
        $arrData = [];
        
        $arrData = $this->select('category_detail_info.*')
                        ->leftjoin('category_detail','category_detail.id','category_detail_info.c_detail_id')
                        ->where('category_detail.id','=',$cid)->where('category_detail_info.is_delete','=',0)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataByShow($search = array()){
        $arrData = [];
        
        $arrData = $this->select('category_detail_info.*')
                        ->where('category_detail_info.is_life','=',1)
                        ->where('category_detail_info.is_delete','=',0);
        
        $arrData = $arrData->orderBy('category_detail_info.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('category_detail_info.*')
                        ->whereBetween('category_detail_info.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('category_detail_info.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->c_detail_id      = $Data['c_detail_id'];
            // $this->image            = $Data['image'];
            $this->is_life          = $Data['is_life'];
            $this->is_delete        = $Data['is_delete'];
            $this->created_at       = date('Y-m-d H:i:s');
            $this->save();
            
            DB::commit();
            
            return $this->id;
            
            // return "ok";
            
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
        
        if(array_key_exists('image',$_Data)){
            $aData['image'] = $_Data['image'];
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
                           'image' ,
                           'is_life' ,
                           'is_delete' ,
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
