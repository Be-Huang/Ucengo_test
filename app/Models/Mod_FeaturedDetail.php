<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_FeaturedDetail extends Model
{
    use HasFactory;
    
    protected $table = "featured_detail";
    
    public function getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('featured_detail.*');
        
        $arrData = $arrData->orderBy('featured_detail.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('featured_detail.*')->where('featured_detail.is_life','=',1)->where('featured_detail.is_delete','=',0);
        
        $arrData = $arrData->orderBy('featured_detail.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByFID($f_id,$lang_id){
        $arrData = [];
        
        $arrData = $this->select('featured_detail.*','products.product_no','products.price','products.image','products_name.name','products.is_life as p_life')
                        ->leftjoin('products','featured_detail.p_id','products.id')
                        ->leftjoin('products_name','products_name.p_id','products.id')
                        ->where('featured_detail.f_id','=',$f_id)
                        ->where('products_name.lang_id','=',$lang_id)
                        ->where('featured_detail.is_delete','=',0)
                        ->orderBy('featured_detail.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataByFID($f_id){
        $arrData = [];
        
        $arrData = $this->select('featured_detail.*','products.product_no','products.price','products.image','products.discounted_price','products.symbol')
                        ->leftjoin('products','featured_detail.p_id','products.id')
                        ->where('featured_detail.f_id','=',$f_id)
                        ->where('featured_detail.is_life','=',1)
                        ->where('featured_detail.is_delete','=',0)
                        ->where('products.is_delete','=',0)
                        ->where('products.is_life','=',1)
                        ->orderBy('featured_detail.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByPID($pid,$id=0){
        $arrData = [];
        
        $arrData = $this->select('featured_detail.*')->where('p_id','=',$pid)->where('id','!=',$id)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataByPID($pid,$id=0){
        $arrData = [];
        
        $arrData = $this->select('featured_detail.*')->where('p_id','=',$pid)->where('id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('featured_detail.*')
                        ->whereBetween('featured_detail.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('featured_detail.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->f_id             = $Data['f_id'];
            $this->p_id             = $Data['p_id'];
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
        
        if(array_key_exists('f_id',$_Data)){
            $aData['f_id'] = $_Data['f_id'];
        }
        
        if(array_key_exists('p_id',$_Data)){
            $aData['p_id'] = $_Data['p_id'];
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
                           'f_id' ,
                           'p_id' ,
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
