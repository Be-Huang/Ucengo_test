<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_ProductAttribute extends Model
{
    use HasFactory;
    
    protected $table = "products_attribute";
    
    public function getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('products_attribute.*');
        
        $arrData = $arrData->orderBy('products_attribute.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('products_attribute.*')->where('id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByAttrId($id,$attrid){
        $arrData = [];
        
        $arrData = $this->select('products_attribute.*')->where('p_id','=',$id)->where('attr_id','=',$attrid)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByAttrdID($id,$attrdid){
        $arrData = [];
        
        $arrData = $this->select('products_attribute.*')->where('p_id','=',$id)->where('attrd_id','=',$attrdid)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByPID($pid,$identit='admin'){
        $arrData = [];
        
        $arrData = $this->select('products_attribute.*')
                        ->where('products_attribute.p_id','=',$pid);
            
        $arrData = $arrData->where('products_attribute.is_life','=',1);
        
        $arrData = $arrData->orderBy('products_attribute.id','asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataByPID($pid,$lang_id){
        $arrData = [];
        
        $arrData = $this->select('products_attribute.*','attributes_name.name as attr_name','attributes_detail_name.name as attrd_name')
                        ->leftjoin('attributes_name','attributes_name.attr_id','products_attribute.attr_id')
                        ->leftjoin('attributes_detail_name','attributes_detail_name.attrd_id','products_attribute.attrd_id')
                        ->where('products_attribute.p_id','=',$pid)
                        ->where('attributes_name.lang_id','=',$lang_id)
                        ->where('attributes_detail_name.lang_id','=',$lang_id)
                        ->where('products_attribute.is_life','=',1)
                        ->orderBy('products_attribute.id','asc')
                        ->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function checkProductByAttribute($attr_id){
        $arrData = [];
        
        $arrData = $this->select('products_attribute.*')
                        ->leftjoin('products','products.id','products_attribute.p_id')
                        ->where('products_attribute.attr_id','=',$attr_id)
                        ->where('products.is_life','=',1)
                        ->where('products.is_delete','=',0)
                        ->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('products_attribute.*')
                        ->whereBetween('products_attribute.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('products_attribute.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->stauts               = $Data['stauts'];
            $this->category_id          = $Data['category_id'];
            $this->product_no           = $Data['product_no'];
            $this->price                = $Data['price'];
            $this->fee                  = $Data['fee'];
            $this->fee_type             = $Data['fee_type'];
            $this->insurance            = $Data['insurance'];
            $this->shipping_fee         = $Data['shipping_fee'];
            $this->payment_type         = $Data['payment_type'];
            $this->payment_method       = $Data['payment_method'];
            $this->shipping             = $Data['shipping'];
            $this->image                = $Data['image'];
            $this->is_life              = $Data['is_life'];
            $this->is_delete            = $Data['is_delete'];
            $this->created_at           = date('Y-m-d H:i:s');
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
        
        if(array_key_exists('name',$_Data['info'])){
            $aData['name'] = $_Data['info']['name'];
        }
        
        if(array_key_exists('is_life',$_Data['info'])){
            $aData['is_life'] = $_Data['info']['is_life'];
        }
        
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'name',
                           'is_life' ,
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
