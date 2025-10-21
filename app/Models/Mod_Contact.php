<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_Contact extends Model
{
    use HasFactory;
    
    protected $table = "contact";
    
    public function getDataByPaginate($search = array(), $_page_number = 30 , $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('contact.*');
        
        if(array_key_exists('name',$search)){
            
            if($search['name'] != ""){
                
                $arrData = $arrData->where('contact.name','like', '%'.$search['name'].'%');
                
            }
        }
        
        if(array_key_exists('email',$search)){
            
            if($search['email'] != ""){
                
                $arrData = $arrData->where('contact.email','like', '%'.$search['email'].'%');
                
            }
        }
        
        if(array_key_exists('phone',$search)){
            
            if($search['phone'] != ""){
                
                $arrData = $arrData->where('contact.phone','like', '%'.$search['phone'].'%');
                
            }
        }
        
        $arrData = $arrData->orderBy('contact.id' , 'desc')->paginate($_page_number , ['*'] , 'cur_page');
        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function getData(){
        $arrData = [];
        
        $arrData = $this->select('contact.*');
        
        $arrData = $arrData->orderBy('contact.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getInfo($id){
        $arrData = [];
        
        $arrData = $this->select('contact.*')->where('id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->name             = $Data['name'];
            $this->phone            = $Data['phone'];
            $this->email            = $Data['email'];
            $this->content          = $Data['content'];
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
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('contact.*')
                        ->whereBetween('contact.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('contact.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
}
