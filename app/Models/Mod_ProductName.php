<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_ProductName extends Model
{
    use HasFactory;
    
    protected $table = "products_name";
    
    public function getDataByPaginate($search = array(), $_page_number = 30 , $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('products.*')
                        ->leftjoin('products','products_name.p_id','products.id')
                        ->where('products.is_life','=',1)
                        ->where('products.is_delete','=',0);
        
        if(array_key_exists('name',$search)){
            
            if($search['name'] != ""){
                
                $arrData = $arrData->where('products_name.name','like', '%'.$search['name'].'%');
                
            }
        }
        
        $arrData = $arrData->groupBy('products.id')->orderBy('products.id' , 'asc')->paginate($_page_number , ['*'] , 'cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('products_name.*');
        
        $arrData = $arrData->orderBy('products_name.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('products_name.*')->where('id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByPID($pid){
        $arrData = [];
        
        $arrData = $this->select('products_name.*')
                        ->where('products_name.p_id','=',$pid)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataByPID($pid,$lang_id){
        $arrData = [];
        
        $arrData = $this->select('products_name.*')
                        ->where('products_name.p_id','=',$pid)->where('products_name.lang_id','=',$lang_id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('products_name.*')
                        ->whereBetween('products_name.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('products_name.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function updateData( $_Data ){
        
        $aData = [];
        
        $aData['id'] = $_Data['id'];
        
        if(array_key_exists('name',$_Data)){
            $aData['name'] = $_Data['name'];
        }
        
        if(array_key_exists('lang',$_Data)){
            $aData['lang'] = $_Data['lang'];
        }
        
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'name',
                           'lang',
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
