<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_Member extends Model
{
    use HasFactory;
    
    protected $table = "member";
    
    public function getDataByPaginate($search = array(), $_page_number = 30 , $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('member.*');
        
        if(array_key_exists('member_no',$search)){
            
            if($search['member_no'] != ""){
                
                $arrData = $arrData->where('member.member_no','like', '%'.$search['member_no'].'%');
                
            }
        }
        
        if(array_key_exists('name',$search)){
            
            if($search['name'] != ""){
                
                $arrData = $arrData->where('member.name','like', '%'.$search['name'].'%');
                
            }
        }
        
        if(array_key_exists('phone',$search)){
            
            if($search['phone'] != ""){
                
                $arrData = $arrData->where('member.phone','like', '%'.$search['phone'].'%');
                
            }
        }
        
        if(array_key_exists('TWID',$search)){
            
            if($search['TWID'] != ""){
                
                $arrData = $arrData->where('member.TWID','like', '%'.$search['TWID'].'%');
                
            }
        }
        
        if(array_key_exists('email',$search)){
            
            if($search['email'] != ""){
                
                $arrData = $arrData->where('member.email','like', '%'.$search['email'].'%');
                
            }
        }
        
        if(array_key_exists('type',$search)){
            
            if($search['type'] != -99){

                $arrData = $arrData->where('member.type','=', $search['type']);
                
            }
        }
        
        
        $arrData = $arrData->orderBy('member.id' , 'asc')->paginate($_page_number , ['*'] , 'cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('member.*');
        
        if(array_key_exists('name',$search)){
            
            if($search['name'] != ""){
                
                $arrData = $arrData->where('member.name','like', '%'.$search['name'].'%');
                
            }
        }
        
        if(array_key_exists('phone',$search)){
            
            if($search['phone'] != ""){
                
                $arrData = $arrData->where('member.phone','like', '%'.$search['phone'].'%');
                
            }
        }
        
        if(array_key_exists('TWID',$search)){
            
            if($search['TWID'] != ""){
                
                $arrData = $arrData->where('member.TWID','like', '%'.$search['TWID'].'%');
                
            }
        }
        
        if(array_key_exists('email',$search)){
            
            if($search['email'] != ""){
                
                $arrData = $arrData->where('member.email','like', '%'.$search['email'].'%');
                
            }
        }
        
        if(array_key_exists('type',$search)){
            
            if($search['type'] != -99){

                $arrData = $arrData->where('member.type','=', $search['type']);
                
            }
        }
        
        $arrData = $arrData->orderBy('member.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('member.*')
                        ->where('member.id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByAccountForget($phone,$TWID){
        $arrData = [];
        
        $arrData = $this->select('member.*')
                        ->where('member.phone','=',$phone)->where('member.TWID','=',$TWID)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByPhone($phone){
        $arrData = [];
        
        $arrData = $this->select('member.*')
                        ->where('member.phone','=',$phone)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByEmail($email){
        $arrData = [];
        
        $arrData = $this->select('member.*')
                        ->where('member.email','=',$email)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('member.*')
                        ->whereBetween('member.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('member.id' , 'desc')->get();
                        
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
            $this->addr             = $Data['addr'];
            $this->birth            = $Data['birth'];
            $this->is_black         = $Data['is_black'];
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
        
        if(array_key_exists('name',$_Data)){
            $aData['name'] = $_Data['name'];
        }
        
        if(array_key_exists('email',$_Data)){
            $aData['email'] = $_Data['email'];
        }
        
        if(array_key_exists('phone',$_Data)){
            $aData['phone'] = $_Data['phone'];
        }
        
        if(array_key_exists('addr',$_Data)){
            $aData['addr'] = $_Data['addr'];
        }
        
        if(array_key_exists('birth',$_Data)){
            $aData['birth'] = $_Data['birth'];
        }
        
        if(array_key_exists('is_black',$_Data)){
            $aData['is_black'] = $_Data['is_black'];
        }
        
        if(array_key_exists('remark',$_Data)){
            $aData['remark'] = $_Data['remark'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'name',
                           'birth' ,
                           'email' ,
                           'phone' ,
                           'addr' ,
                           'is_black',
                           'remark' ,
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
