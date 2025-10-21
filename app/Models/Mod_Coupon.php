<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB,Log;


class Mod_Coupon extends Model
{
    use HasFactory;
    
    protected $table = "coupon";
    
    public function getDataByPaginate($search = array(), $_page_number = 30 , $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('coupon.*','category_name.name as category_name','products_name.name as product_name')
                        ->leftJoin('category_name', function($join) use ($search) {
                            $join->on('coupon.category_id', '=', 'category_name.category_id')
                                 ->where('category_name.lang_id', '=', $search['lang_id'])
                                 ->where('coupon.category_id', '>', 0); // 只有 category_id > 0 時才進行 join
                        })
                        ->where(function($query) {
                            $query->where('coupon.category_id', '=', 0) // 確保 category_id = 0 的資料也能被返回
                                  ->orWhere('coupon.category_id', '>=', 0); // 或者 category_id 大於等於 0
                        })
                        ->leftJoin('products_name', function($join) use ($search) {
                            $join->on('coupon.product_id', '=', 'products_name.p_id')
                                 ->where('products_name.lang_id', '=', $search['lang_id'])
                                 ->where('coupon.product_id', '>', 0); // 只有 product_id > 0 時才進行 join
                        })
                        ->where(function($query) {
                            $query->where('coupon.product_id', '=', -99) // 確保 product_id = -99 的資料也能被返回
                                  ->orWhere('coupon.product_id', '>', 0); // 或者 product_id 大於 0
                        });
                     
        if(array_key_exists('code',$search)){
            
            if($search['code'] != ""){
                
                $arrData = $arrData->where('coupon.code','=', $search['code']);
                
            }
        }
        
        if(array_key_exists('type',$search)){
            
            if($search['type'] != -99){
                
                $arrData = $arrData->where('coupon.type','=', $search['type']);
                
            }
        }
        
        if(array_key_exists('category_id',$search)){
            
            if($search['category_id'] > 0){
                
                $arrData = $arrData->where('coupon.category_id','=', $search['category_id']);
                
            }
        }
        
        if(array_key_exists('product_id',$search)){
            
            if($search['product_id'] != -99){
                
                $arrData = $arrData->where('coupon.product_id','=', $search['product_id']);
                
            }
        }
        
        if(array_key_exists('is_life',$search)){
            
            if($search['is_life'] != -99){
                
                $arrData = $arrData->where('coupon.is_life','=', $search['is_life']);
                
            }
        }
        
        // 優惠券是否兌換完畢 1:尚未兌換完畢 0:已兌換完畢
        if(array_key_exists('status',$search)){
            
            if($search['status'] != -99){
                
                if($search['status'] == 1){
                
                    $arrData = $arrData->whereColumn('coupon.redeemable_times','>','coupon.redeemed_times')
                                       ->where('coupon.redeemable_times','>',0)
                                       ->where('coupon.redeemed_times','>=',0);
                    
                }elseif($search['status'] == 0){
                    
                    $arrData = $arrData->whereColumn('coupon.redeemable_times','=','coupon.redeemed_times')
                                       ->where('coupon.redeemable_times','>',0)
                                       ->where('coupon.redeemed_times','>=',0);
                }
                
            }
        }
        
        // 優惠券是否逾期 1:正常 0:逾期
        if(array_key_exists('expired',$search)){
            
            $today = now();
            
            if($search['expired'] == 1){
                
                $arrData = $arrData->where('coupon.date_start','<=', $today)->where('coupon.date_end','>', $today);
                
            }elseif($search['expired'] == 0){
                
                $arrData = $arrData->where('coupon.date_start','>', $today)->orwhere('coupon.date_end','<', $today);
            }
        }
        
        if(array_key_exists('date_start',$search) && array_key_exists('date_end',$search)){
            
            if($search['date_start'] != "" && $search['date_end'] != ""){
                $arrData = $arrData->where('coupon.date_start','>=', date_format(date_create($search['date_start']),"Y-m-d 00:00:00"))->where('coupon.date_end','<=', date_format(date_create($search['date_end']),"Y-m-d 23:59:59"));
            }elseif($search['date_start'] != ""){
                $arrData = $arrData->where('coupon.date_start', '>=',date_format(date_create($search['date_start']),"Y-m-d 00:00:00") );
                
            }elseif($search['date_end'] != ""){
                $arrData = $arrData->where('coupon.date_end', '<=',date_format(date_create($search['date_end']),"Y-m-d 23:59:59") );
            }
            
        }
        
        $arrData = $arrData->where('coupon.is_delete','=', 0)->orderBy('coupon.id' , 'asc')->paginate($_page_number , ['*'] , 'cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('coupon.*');
        
        if(array_key_exists('is_life',$search)){
            
            if($search['is_life'] != -99){
                
                $arrData = $arrData->where('coupon.is_life','=', $search['is_life']);
                
            }
        }
        
        if(array_key_exists('title',$search)){
            
            if($search['title'] != ""){
                
                $arrData = $arrData->where('coupon.title','like', '%'.$search['title'].'%');
                
            }
        }
        
        $arrData = $arrData->where('coupon.is_delete','=', 0)->orderBy('coupon.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('coupon.*')->where('coupon.is_life','=',1)->where('coupon.is_delete','=', 0);
        
        $arrData = $arrData->orderBy('coupon.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('coupon.*')->where('coupon.id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByType($type,$date_start,$date_end){
        $arrData = [];
        
        $arrData = $this->select('coupon.*')->where('type','=',$type)->where('date_start','>=',$date_start)->where('date_end','<=',$date_end)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
        
    }
    
    public function getDataByCoupon($coupon_code)
    {
        $arrData = [];
        
        $today = now();
        
        $arrData = $this->select('coupon.*')
                        ->where('coupon.code','=',$coupon_code)
                        ->where('coupon.date_start', '<=', $today)
                        ->where('coupon.date_end', '>', $today)
                        ->where('coupon.is_life', '=', 1)
                        ->where('coupon.is_delete', '=', 0)
                        ->where('coupon.redeemable_times', '>', \DB::raw('coupon.redeemed_times'))
                        ->first();


        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByProduct($category_id,$product_id)
    {
        $arrData = [];
        
        $today = now();
        
        $arrData = $this->select('coupon.*')
                        ->where(function($query) use ($category_id, $product_id) {
                            $query->where(function($q) {
                                $q->where('coupon.type', '=', 1)
                                  ->where('coupon.category_id', '=', 0);
                            })
                            ->orWhere(function($q) use ($category_id) {
                                $q->where('coupon.type', '=', 2)
                                  ->where('coupon.category_id', '=', $category_id)
                                  ->where('coupon.product_id', '=', -99);
                            })
                            ->orWhere(function($q) use ($category_id, $product_id) {
                                $q->where('coupon.type', '=', 3)
                                  ->where('coupon.category_id', '=', $category_id)
                                  ->where('coupon.product_id', '=', $product_id);
                            });
                        })
                        ->where('coupon.date_start', '<=', $today)
                        ->where('coupon.date_end', '>', $today)
                        ->where('coupon.is_life', '=', 1)
                        ->where('coupon.is_delete', '=', 0)
                        ->where('coupon.redeemable_times', '>', \DB::raw('coupon.redeemed_times'))
                        ->orderBy('coupon.type','desc')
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
        
        $arrData = $this->select('coupon.*')
                        ->whereBetween('coupon.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('coupon.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->code                 = $Data['code'];
            $this->type                 = $Data['type'];
            $this->category_id          = $Data['category_id'];
            $this->product_id           = $Data['product_id'];
            $this->redeemable_times     = $Data['redeemable_times'];
            $this->redeemed_times       = $Data['redeemed_times'];
            $this->amount               = $Data['amount'];
            $this->exception            = $Data['exception'];
            $this->symbol               = $Data['symbol'];
            $this->date_start           = $Data['date_start'];
            $this->date_end             = $Data['date_end'];
            $this->is_life              = 1;
            $this->is_delete            = 0;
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
        
        if(array_key_exists('code',$_Data)){
            $aData['code'] = $_Data['code'];
        }
        
        if(array_key_exists('type',$_Data)){
            $aData['type'] = $_Data['type'];
        }
        
        if(array_key_exists('category_id',$_Data)){
            $aData['category_id'] = $_Data['category_id'];
        }
        
        if(array_key_exists('product_id',$_Data)){
            $aData['product_id'] = $_Data['product_id'];
        }
        
        if(array_key_exists('redeemable_times',$_Data)){
            $aData['redeemable_times'] = $_Data['redeemable_times'];
        }
        
        if(array_key_exists('redeemed_times',$_Data)){
            $aData['redeemed_times'] = $_Data['redeemed_times'];
        }
        
        if(array_key_exists('amount',$_Data)){
            $aData['amount'] = $_Data['amount'];
        }
        
        if(array_key_exists('symbol',$_Data)){
            $aData['symbol'] = $_Data['symbol'];
        }
        
        if(array_key_exists('exception',$_Data)){
            $aData['exception'] = $_Data['exception'];
        }
        
        if(array_key_exists('date_start',$_Data)){
            $aData['date_start'] = $_Data['date_start'];
        }
        
        if(array_key_exists('date_end',$_Data)){
            $aData['date_end'] = $_Data['date_end'];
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
                           'code',
                           'type',
                           'category_id',
                           'product_id',
                           'redeemable_times',
                           'redeemed_times',
                           'amount',
                           'symbol',
                           'exception',
                           'date_start',
                           'date_end',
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
