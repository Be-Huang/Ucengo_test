<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;
use Log;

class Mod_Products extends Model
{
    use HasFactory;
    
    protected $table = "products";
    
    public function getDataByPaginate($search = array(), $_page_number = 20 , $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('products.*','category_name.name as category_name','products_name.name as products_name')
                        ->leftjoin('category_name','category_name.category_id','products.category_id')
                        ->leftjoin('products_name','products_name.p_id','products.id')
                        ->where('category_name.lang_id','=',$search['lang_id'])
                        ->where('products_name.lang_id','=',$search['lang_id'])
                        ->where('products.is_delete','=',0);
        
        if(array_key_exists('is_life',$search)){
            
            if($search['is_life'] != -99){
                
                $arrData = $arrData->where('products.is_life','=', $search['is_life']);
                
            }
        }
        
        if(array_key_exists('status',$search)){
            
            if($search['status'] != -99){
                
                $arrData = $arrData->where('products.status','=', $search['status']);
                
            }
        }
        
        if(array_key_exists('category_id',$search)){
            
            if($search['category_id'] != -99){
                
                $arrData = $arrData->where('products.category_id','=', $search['category_id']);
                
            }
        }
        
        if(array_key_exists('name',$search)){
            
            if($search['name'] != ""){
                
                $arrData = $arrData->where('products_name.name','like', '%'.$search['name'].'%');
                
            }
        }
        
        $arrData = $arrData->orderBy('products.id' , 'asc')->paginate($_page_number , ['*'] , 'cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function _getDataByPaginate($search = array(), $_page_number = 20 , $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('products.*');
        
        $arrData = $arrData->where('category_id','=',$search['category_id'])->where('is_life','=',1)->where('is_delete','=',0);
        
        if(array_key_exists('category_detail_id',$search)){
            
            if($search['category_detail_id'] != ""){
                
                $arrData = $arrData->where('products.category_detail_id','=', $search['category_detail_id']);
                
            }
        }
        
        $arrData = $arrData->orderBy('products.id' , 'asc')->paginate($_page_number , ['*'] , 'cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function getSearchByPaginate($search = array(), $_page_number = 20 , $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('products.*')
                        ->where('products.is_life','=',1)
                        ->where('products.is_delete','=',0);
        
        if(array_key_exists('name',$search)){
            
            if($search['name'] != ""){
                
                $arrData = $arrData->leftjoin('products_name','products_name.p_id','products.id')
                                   ->where('products_name.name','like', '%'.$search['name'].'%');
                
            }
        }
        
        if(array_key_exists('tag',$search)){
            
            if($search['tag'] != ""){
                
                $arrData = $arrData->where('products.tag','like', '%'.$search['tag'].'%');
                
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
        
        $arrData = $this->select('products.*','products_name.name')
                        ->leftjoin('products_name','products.id','products_name.p_id')
                        ->where('products.is_life','=',1)
                        ->where('products.is_delete','=',0);
        
        if(array_key_exists('is_life',$search)){
            
            if($search['is_life'] != 99){
                
                $arrData = $arrData->where('products.is_life','=', $search['is_life']);
                
            }
        }
        
        if(array_key_exists('name',$search)){
            
            if($search['name'] != ""){
                
                $arrData = $arrData->where('products_name.name','like', '%'.$search['name'].'%');
                
            }
        }
        
        if(array_key_exists('lang_id',$search)){
            
            if($search['lang_id'] != ""){
                
                $arrData = $arrData->where('products_name.lang_id','=', $search['lang_id']);
                
            }
        }
        
        $arrData = $arrData->orderBy('products.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('products.*')->where('id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByProductNo($product_no){
        $arrData = [];
        
        $arrData = $this->select('products.*')->where('product_no','=',$product_no)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByCategoryID($category_id){
        
        $arrData = [];
        
        $arrData = $this->select('products.*')
                        ->where('products.status','=',2)
                        ->where('products.is_life','=',1)
                        ->where('products.is_delete','=',0)
                        ->where('products.category_id','=',$category_id)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByName($name,$lang_id,$id=0){
        $arrData = [];
        
        $arrData = $this->select('products.*')
                        ->leftjoin('products_name','products_name.p_id','products.id')
                        ->where('products_name.name','=',$name)
                        ->where('products_name.lang_id','=',$lang_id)
                        ->where('products.id','!=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByNo($productNo,$id=0){
        $arrData = [];
        
        $arrData = $this->select('products.*')
                        ->where('products.product_no','=',$productNo)
                        ->where('products.id','!=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('products.*')
                        ->whereBetween('products.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('products.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->status                   = $Data['status'];
            $this->symbol                   = $Data['symbol'];
            $this->category_id              = $Data['category_id'];
            $this->category_detail_id       = $Data['category_detail_id'];
            $this->category_detail_info_id  = $Data['category_detail_info_id'];
            $this->product_no               = $Data['product_no'];
            $this->price                    = $Data['price'];
            $this->discounted_price         = $Data['discounted_price'];
            $this->fee                      = $Data['fee'];
            $this->fee_type                 = $Data['fee_type'];
            $this->insurance                = $Data['insurance'];
            $this->stock                    = $Data['stock'];
            $this->shipping_fee             = $Data['shipping_fee'];
            $this->payment_type             = $Data['payment_type'];
            $this->shipping                 = $Data['shipping'];
            $this->image                    = $Data['image'];
            
            if(array_key_exists('tag',$Data)){
                $this->tag                  = $Data['tag'];
            }
            
            if(array_key_exists('contents',$Data)){
                $this->contents             = $Data['contents'];
            }
            
            if(array_key_exists('shoppingGuidelines',$Data)){
                $this->shoppingGuidelines   = $Data['shoppingGuidelines'];
            }
            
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
        
        if(array_key_exists('category_id',$_Data)){
            $aData['category_id'] = $_Data['category_id'];
        }
        
        if(array_key_exists('category_detail_id',$_Data)){
            $aData['category_detail_id'] = $_Data['category_detail_id'];
        }
        
        if(array_key_exists('category_detail_info_id',$_Data)){
            $aData['category_detail_info_id'] = $_Data['category_detail_info_id'];
        }
        
        if(array_key_exists('product_no',$_Data)){
            $aData['product_no'] = $_Data['product_no'];
        }
        
        if(array_key_exists('price',$_Data)){
            $aData['price'] = $_Data['price'];
        }
        
        if(array_key_exists('discounted_price',$_Data)){
            $aData['discounted_price'] = $_Data['discounted_price'];
        }
        
        if(array_key_exists('fee',$_Data)){
            $aData['fee'] = $_Data['fee'];
        }
        
        if(array_key_exists('fee_type',$_Data)){
            $aData['fee_type'] = $_Data['fee_type'];
        }
        
        if(array_key_exists('insurance',$_Data)){
            $aData['insurance'] = $_Data['insurance'];
        }
        
        if(array_key_exists('shipping_fee',$_Data)){
            $aData['shipping_fee'] = $_Data['shipping_fee'];
        }
        
        if(array_key_exists('payment_type',$_Data)){
            $aData['payment_type'] = $_Data['payment_type'];
        }
        
        if(array_key_exists('shipping',$_Data)){
            $aData['shipping'] = $_Data['shipping'];
        }
        
        if(array_key_exists('tag',$_Data)){
            $aData['tag'] = $_Data['tag'];
        }
        
        if(array_key_exists('stock',$_Data)){
            $aData['stock'] = $_Data['stock'];
        }
        
        if(array_key_exists('status',$_Data)){
            $aData['status'] = $_Data['status'];
        }
        
        if(array_key_exists('is_life',$_Data)){
            $aData['is_life'] = $_Data['is_life'];
        }
        
        if(array_key_exists('is_delete',$_Data)){
            $aData['is_delete'] = $_Data['is_delete'];
            $aData['deleted_at'] = date('Y-m-d H:i:s');
        }
        
        if(array_key_exists('image',$_Data)){
            $aData['image'] = $_Data['image'];
        }
        
        if(array_key_exists('contents',$_Data)){
            $aData['contents'] = $_Data['contents'];
        }
        
        if(array_key_exists('shoppingGuidelines',$_Data)){
            $aData['shoppingGuidelines'] = $_Data['shoppingGuidelines'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'category_id',
                           'category_detail_id',
                           'category_detail_info_id',
                           'product_no',
                           'price',
                           'discounted_price',
                           'fee',
                           'fee_type',
                           'insurance',
                           'shipping_fee',
                           'stock',
                           'payment_type',
                           'shipping',
                           'tag',
                           'image',
                           'contents' ,
                           'shoppingGuidelines' ,
                           'status',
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
