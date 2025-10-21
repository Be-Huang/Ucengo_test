<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_ProductReview extends Model
{
    use HasFactory;
    
    protected $table = "products_review";
    
    public function getDataByPaginate($search = array(), $_page_number = 10 , $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('products_review.*','products_name.name as product_name','orders.order_no','member.name as member_name')
                        ->leftJoin('orders','orders.id','products_review.o_id')
                        ->leftJoin('member','member.id','products_review.m_id')
                        ->leftJoin('products_name', function($join) use ($search) {
                            $join->on('products_review.p_id', '=', 'products_name.p_id')
                                 ->where('products_name.lang_id', '=', $search['lang_id'])
                                 ->where('products_review.p_id', '>', 0); // 只有 p_id > 0 時才進行 join
                        })
                        ->where(function($query) {
                            $query->where('products_review.p_id', '=', 0) // 確保 p_id = 0 的資料也能被返回
                                  ->orWhere('products_review.p_id', '>', 0); // 或者 product_id 大於 0
                        });
                     
        if(array_key_exists('order_no',$search)){
            
            if($search['order_no'] != ""){
                
                $arrData = $arrData->where('orders.order_no','=', $search['order_no']);
                
            }
        }
        
        if(array_key_exists('star_rating',$search)){
            
            if($search['star_rating'] != -99){
                
                $arrData = $arrData->where('products_review.star_rating','=', $search['star_rating']);
                
            }
        }
        
        if(array_key_exists('p_id',$search)){
            
            if($search['p_id'] > 0){
                
                $arrData = $arrData->where('products_review.p_id','=', $search['p_id']);
                
            }
        }
        
        if(array_key_exists('p_id',$search)){
            
            if($search['p_id'] != -99){
                
                $arrData = $arrData->where('products_review.p_id','=', $search['p_id']);
                
            }
        }
        
        if(array_key_exists('is_life',$search)){
            
            if($search['is_life'] != -99){
                
                $arrData = $arrData->where('products_review.is_life','=', $search['is_life']);
                
            }
        }
        
        // 優惠券是否兌換完畢 1:尚未兌換完畢 0:已兌換完畢
        if(array_key_exists('status',$search)){
            
            if($search['status'] != -99){
                
                if($search['status'] == 1){
                
                    $arrData = $arrData->where('products_review.reply','!=',NULL);
                    
                }elseif($search['status'] == 0){
                    
                    $arrData = $arrData->where('products_review.reply','=',NULL);
                }
                
            }
        }
        
        // 優惠券是否逾期 1:正常 0:逾期
        if(array_key_exists('expired',$search)){
            
            
            
            if($search['expired'] == 1){
                
                $arrData = $arrData->where('products_review.date_start','<=', $today)->where('products_review.date_end','>', $today);
                
            }elseif($search['expired'] == 0){
                
                $arrData = $arrData->where('products_review.date_start','>', $today)->orwhere('products_review.date_end','<', $today);
            }
        }
        
        if(array_key_exists('date_start',$search) && array_key_exists('date_end',$search)){
            
            if($search['date_start'] != "" && $search['date_end'] != ""){
                $arrData = $arrData->whereBetween('products_review.review_time', [date_format(date_create($search['date_start']),"Y-m-d"),date_format(date_create($search['date_end']),"Y-m-d")]);
            }elseif($search['date_start'] != ""){
                $arrData = $arrData->where('products_review.review_time', '>=',date_format(date_create($search['date_start']),"Y-m-d") );
                    
            }elseif($search['date_end'] != ""){
                $arrData = $arrData->where('products_review.review_time', '<=',date_format(date_create($search['date_end']),"Y-m-d") );
            }
            
        }
        
        $arrData = $arrData->where('products_review.is_delete','=', 0)->orderBy('products_review.review_time' , 'desc')->paginate($_page_number , ['*'] , 'cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('products_review.*');
        
        if(array_key_exists('is_life',$search)){
            
            if($search['is_life'] != -99){
                
                $arrData = $arrData->where('products_review.is_life','=', $search['is_life']);
                
            }
        }
        
        if(array_key_exists('title',$search)){
            
            if($search['title'] != ""){
                
                $arrData = $arrData->where('products_review.title','like', '%'.$search['title'].'%');
                
            }
        }
        
        $arrData = $arrData->where('products_review.is_delete','=', 0)->orderBy('products_review.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('products_review.*')->where('products_review.is_life','=',1)->where('products_review.is_delete','=', 0);
        
        $arrData = $arrData->orderBy('products_review.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByID($id,$lang_id){
        $arrData = [];
        
        $arrData = $this->select('products_review.*','products_name.name as product_name','orders.order_no','member.name as member_name')
                        ->leftJoin('orders','orders.id','products_review.o_id')
                        ->leftJoin('member','member.id','products_review.m_id')
                        ->leftJoin('products_name', function($join) use ($lang_id) {
                            $join->on('products_review.p_id', '=', 'products_name.p_id')
                                 ->where('products_name.lang_id', '=', $lang_id)
                                 ->where('products_review.p_id', '>', 0); // 只有 p_id > 0 時才進行 join
                        })
                        ->where(function($query) {
                            $query->where('products_review.p_id', '=', 0) // 確保 p_id = 0 的資料也能被返回
                                  ->orWhere('products_review.p_id', '>', 0); // 或者 product_id 大於 0
                        })
                        ->where('products_review.id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByPID($Pid,$lang_id){
        $arrData = [];
        
        $arrData = $this->select('products_review.*','products_name.name as product_name','orders.order_no','member.name as member_name')
                        ->leftJoin('orders','orders.id','products_review.o_id')
                        ->leftJoin('member','member.id','products_review.m_id')
                        ->leftJoin('products_name', function($join) use ($lang_id) {
                            $join->on('products_review.p_id', '=', 'products_name.p_id')
                                 ->where('products_name.lang_id', '=', $lang_id)
                                 ->where('products_review.p_id', '>', 0); // 只有 p_id > 0 時才進行 join
                        })
                        ->where(function($query) {
                            $query->where('products_review.p_id', '=', 0) // 確保 p_id = 0 的資料也能被返回
                                  ->orWhere('products_review.p_id', '>', 0); // 或者 product_id 大於 0
                        })
                        ->where('products_review.p_id','=',$Pid)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByOID($Oid,$Pid){
        $arrData = [];
        
        $arrData = $this->select('products_review.*')
                        ->where('products_review.o_id','=',$Oid)
                        ->where('products_review.p_id','=',$Pid)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByType($type,$date_start,$date_end){
        $arrData = [];
        
        $arrData = $this->select('products_review.*')->where('type','=',$type)->where('date_start','>=',$date_start)->where('date_end','<=',$date_end)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
        
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('products_review.*')
                        ->whereBetween('products_review.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('products_review.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->m_id                 = $Data['m_id'];
            $this->o_id                 = $Data['o_id'];
            $this->p_id                 = $Data['p_id'];
            $this->star_rating          = $Data['star_rating'];
            $this->review               = $Data['review'];
            $this->review_time          = $Data['review_time'];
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
        
        if(array_key_exists('reply',$_Data)){
            $aData['reply'] = $_Data['reply'];
        }
        
        if(array_key_exists('reply_time',$_Data)){
            $aData['reply_time'] = $_Data['reply_time'];
        }
        
        if(array_key_exists('reply_user',$_Data)){
            $aData['reply_user'] = $_Data['reply_user'];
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
                           'reply',
                           'reply_time',
                           'reply_user',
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
