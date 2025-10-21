<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_Category extends Model
{
    use HasFactory;
    
    protected $table = "category";
    
    public function getDataByPaginate($search = array(), $_page_number = 30 , $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('category.*','category_name.name as name')
                        ->leftjoin('category_name','category.id','category_name.category_id')
                        ->where('category_name.lang_id','=',$search['lang_id'])
                        ->where('category.is_delete','=',0);
        
        if(array_key_exists('is_life',$search)){
            
            if($search['is_life'] != -99){
                
                $arrData = $arrData->where('category.is_life','=', $search['is_life']);
                
            }
        }
        
        
        if(array_key_exists('name',$search)){
            
            if($search['name'] != ""){
                
                $arrData = $arrData->where('category_name.name','like', '%'.$search['name'].'%')->where('category_name.lang_id','=',$search['lang_id']);
                
            }
        }
        
        $arrData = $arrData->orderBy('category.id' , 'asc')->paginate($_page_number , ['*'] , 'cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function _getDataByPaginate($search = array(), $_page_number = 30 , $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('category.*');
        
        $arrData = $arrData->where('is_life','=',1)->where('is_delete','=',0)->orderBy('category.id' , 'asc')->paginate($_page_number , ['*'] , 'cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('category.*')->where('category.is_delete','=',0);
        
        if(array_key_exists('is_life',$search)){
            
            if($search['is_life'] != -99){
                
                $arrData = $arrData->where('category.is_life','=', $search['is_life']);
                
            }
        }
        
        if(array_key_exists('name',$search)){
            
            if($search['name'] != ""){
                
                $arrData = $arrData->where('category_name.name','like', '%'.$search['name'].'%')->where('category_name.lang_id','=',$search['lang_id']);
                
            }
        }
        
        $arrData = $arrData->orderBy('category.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getData($search = array()){
        $arrData = [];
        
        if(array_key_exists('identity',$search)){
            
            $arrData = $this->select('category.*','category_name.name')
                            ->leftjoin('category_name','category_name.category_id','category.id')
                            ->where('category.is_life','=',1)
                            ->where('category.is_delete','=',0);
            
            if($search['identity'] == "admin"){
                
                $arrData = $arrData->where('category_name.lang_id','=',$search['lang_id']);
                
            }
        }else{
            
            $arrData = $this->select('category.*')
                            ->where('category.is_life','=',1)
                            ->where('category.is_delete','=',0);
            
        }          
        
        $arrData = $arrData->orderBy('category.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        
        return $arrData->toArray();
    }
     
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('category.*')->where('id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByCustomizeID($customize_id){
        $arrData = [];
        
        $arrData = $this->select('category.*')->where('customize_id','=',$customize_id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataByShow($search = array()){
        $arrData = [];
        
        $arrData = $this->select('category.*')
                        ->where('category.is_life','=',1)
                        ->where('category.is_delete','=',0);
        
        $arrData = $arrData->orderBy('category.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('category.*')
                        ->whereBetween('category.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('category.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->customize_id     = $Data['customize_id'];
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
