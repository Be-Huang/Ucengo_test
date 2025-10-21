<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_Carousel extends Model
{
    use HasFactory;
    
    protected $table = "carousel";
    
    public function getDataByPaginate($search = array(), $_page_number = 30 , $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('carousel.*');
        
        if(array_key_exists('is_life',$search)){
            
            if($search['is_life'] != -99){
                
                $arrData = $arrData->where('carousel.is_life','=', $search['is_life']);
                
            }
        }
        
        if(array_key_exists('title',$search)){
            
            if($search['title'] != ""){
                
                $arrData = $arrData->where('carousel.title','like', '%'.$search['title'].'%');
                
            }
        }
        
        $arrData = $arrData->where('carousel.is_delete','=', 0)->orderBy('carousel.id' , 'asc')->paginate($_page_number , ['*'] , 'cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('carousel.*');
        
        if(array_key_exists('is_life',$search)){
            
            if($search['is_life'] != -99){
                
                $arrData = $arrData->where('carousel.is_life','=', $search['is_life']);
                
            }
        }
        
        if(array_key_exists('title',$search)){
            
            if($search['title'] != ""){
                
                $arrData = $arrData->where('carousel.title','like', '%'.$search['title'].'%');
                
            }
        }
        
        $arrData = $arrData->where('carousel.is_delete','=', 0)->orderBy('carousel.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('carousel.*')->where('carousel.is_life','=',1)->where('carousel.is_delete','=', 0);
        
        $arrData = $arrData->orderBy('carousel.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('carousel.*')->where('id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByCustomizeID($customize_id){
        $arrData = [];
        
        $arrData = $this->select('carousel.*')->where('customize_id','=',$customize_id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByTitle($title,$id=0){
        $arrData = [];
        
        $arrData = $this->select('carousel.*')->where('title','=',$title)->where('id','!=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
        
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('carousel.*')
                        ->whereBetween('carousel.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('carousel.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->customize_id         = $Data['customize_id'];
            $this->title                = $Data['title'];
            $this->link                 = $Data['link'];
            $this->image                = $Data['image'];
            $this->is_life              = $Data['is_life'];
            $this->is_delete            = $Data['is_delete'];
            $this->created_at           = date('Y-m-d H:i:s');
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
        
        if(array_key_exists('title',$_Data)){
            $aData['title'] = $_Data['title'];
        }
        
        if(array_key_exists('link',$_Data)){
            $aData['link'] = $_Data['link'];
        }
        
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
                           'title',
                           'link',
                           'image',
                           'is_life' ,
                           'is_delete',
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
