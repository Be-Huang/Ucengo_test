<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_Announcement extends Model
{
    use HasFactory;
    
    protected $table = "announcement";
    
    public function getDataByPaginate($search = array(), $_page_number = 30 , $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('announcement.*');
        
        if(array_key_exists('is_life',$search)){
            
            if($search['is_life'] != -99){
                
                $arrData = $arrData->where('announcement.is_life','=', $search['is_life']);
                
            }
        }
        
        if(array_key_exists('title',$search)){
            
            if($search['title'] != ""){
                
                $arrData = $arrData->where('announcement.title','like', '%'.$search['title'].'%');
                
            }
        }
        
        if(array_key_exists('announcement_time',$search)){
            
            if($search['announcement_time'] != ""){
                
                $arrData = $arrData->where('announcement.announcement_time','=', $search['announcement_time']);
                
            }
        }
        
        $arrData = $arrData->where('announcement.is_delete','=', 0)->orderBy('announcement.id' , 'asc')->paginate($_page_number , ['*'] , 'cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('announcement.*');
        
        if(array_key_exists('is_life',$search)){
            
            if($search['is_life'] != -99){
                
                $arrData = $arrData->where('announcement.is_life','=', $search['is_life']);
                
            }
        }
        
        if(array_key_exists('title',$search)){
            
            if($search['title'] != ""){
                
                $arrData = $arrData->where('announcement.title','like', '%'.$search['title'].'%');
                
            }
        }
        
        if(array_key_exists('announcement_time',$search)){
            
            if($search['announcement_time'] != ""){
                
                $arrData = $arrData->where('announcement.announcement_time','=', $search['announcement_time']);
                
            }
        }
        
        $arrData = $arrData->where('announcement.is_delete','=', 0)->orderBy('announcement.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('announcement.*')->where('announcement.is_life','=',1)->where('announcement.is_delete','=', 0);
        
        $arrData = $arrData->orderBy('announcement.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('announcement.*')->where('id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByTitle($title,$id=0){
        $arrData = [];
        
        $arrData = $this->select('announcement.*')->where('title','=',$title)->where('id','!=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
        
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('announcement.*')
                        ->whereBetween('announcement.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('announcement.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->title                = $Data['title'];
            $this->announcement_time    = $Data['announcement_time'];
            $this->content              = $Data['content'];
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
        
        if(array_key_exists('announcement_time',$_Data)){
            $aData['announcement_time'] = $_Data['announcement_time'];
        }
        
        if(array_key_exists('content',$_Data)){
            $aData['content'] = $_Data['content'];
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
                           'announcement_time',
                           'content',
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
