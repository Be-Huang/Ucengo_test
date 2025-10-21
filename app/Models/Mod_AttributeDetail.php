<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_AttributeDetail extends Model
{
    use HasFactory;
    
    protected $table = "attributes_detail";
    
    public function getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('attributes_detail.*');
        
        $arrData = $arrData->orderBy('attributes_detail.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('attributes_detail.*')->where('attributes_detail.is_life','=',1)->where('attributes_detail.is_delete','=',0);
        
        $arrData = $arrData->orderBy('attributes_detail.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByAttrID($attr_id){
        $arrData = [];
        
        $arrData = $this->select('attributes_detail.*')->where('attr_id','=',$attr_id)->where('attributes_detail.is_delete','=',0)->orderBy('attributes_detail.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDetailByAttrID_isLife($attr_id){
        $arrData = [];
        
        $arrData = $this->select('attributes_detail.*','attributes_detail_name.name')
                        ->leftjoin('attributes_detail_name','attributes_detail.id','attributes_detail_name.attrd_id')
                        ->where('attr_id','=',$attr_id)
                        ->where('attributes_detail.is_life','=',1)
                        ->where('attributes_detail.is_delete','=',0)
                        ->where('attributes_detail_name.lang_id','=',1)
                        ->orderBy('attributes_detail.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByName($name,$id=0){
        $arrData = [];
        
        $arrData = $this->select('attributes_detail.*')->where('name','=',$name)->where('id','!=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('attributes_detail.*')
                        ->whereBetween('attributes_detail.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('attributes_detail.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->attr_id          = $Data['attr_id'];
            $this->is_life          = $Data['is_life'];
            $this->is_delete        = $Data['is_delete'];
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
