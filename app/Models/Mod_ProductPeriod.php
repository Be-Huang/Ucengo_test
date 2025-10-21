<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_ProductPeriod extends Model
{
    use HasFactory;
    
    protected $table = "products_periods";
    
    public function getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('products_periods.*');
        
        $arrData = $arrData->orderBy('products_periods.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('products_periods.*')->where('id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByPID($pid){
        $arrData = [];
        
        $arrData = $this->select('products_periods.*')
                        ->leftjoin('products','products.id','products_periods.p_id')
                        ->where('products_periods.p_id','=',$pid)->where('products_periods.is_life','=',1)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByPeriod($pid,$period){
        $arrData = [];
        
        $arrData = $this->select('products_periods.*')
                        ->leftjoin('products','products.id','products_periods.p_id')
                        ->where('products_periods.p_id','=',$pid)
                        ->where('products_periods.period','=',$period)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getLastDataByPID($pid){
        $arrData = [];
        
        $arrData = $this->select('products_periods.*')
                        ->leftjoin('products','products.id','products_periods.p_id')
                        ->where('products_periods.p_id','=',$pid)
                        ->orderBy('products_periods.period','desc')
                        ->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('products_periods.*')
                        ->whereBetween('products_periods.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('products_periods.id' , 'desc')->get();
                        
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
        
        if(array_key_exists('p_id',$_Data)){
            $aData['p_id'] = $_Data['p_id'];
        }
        
        if(array_key_exists('period',$_Data)){
            $aData['period'] = $_Data['period'];
        }
        
        if(array_key_exists('interest',$_Data)){
            $aData['interest'] = $_Data['interest'];
        }
        
        if(array_key_exists('interest_type',$_Data)){
            $aData['interest_type'] = $_Data['interest_type'];
        }
        
        if(array_key_exists('jsonData',$_Data)){
            $aData['jsonData'] = $_Data['jsonData'];
        }
        
        if(array_key_exists('is_life',$_Data)){
            $aData['is_life'] = $_Data['is_life'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'p_id',
                           'period',
                           'interest',
                           'interest_type',
                           'jsonData',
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
