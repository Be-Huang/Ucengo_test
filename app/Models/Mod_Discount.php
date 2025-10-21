<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_Discount extends Model
{
    use HasFactory;
    
    protected $table = "discount";
    
    public function getDataByPaginate($search = array(), $_page_number = 30 , $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('discount.*','category_name.name as category_name')
                        ->leftJoin('category_name', function($join) use ($search) {
                            $join->on('discount.category_id', '=', 'category_name.category_id')
                                 ->where('category_name.lang_id', '=', $search['lang_id'])
                                 ->where('discount.category_id', '>', 0); // 只有 category_id > 0 時才進行 join
                        })
                        ->where(function($query) {
                            $query->where('discount.category_id', '=', 0) // 確保 category_id = 0 的資料也能被返回
                                  ->orWhere('discount.category_id', '>', 0); // 或者 category_id 大於 0
                        });
        
        if(array_key_exists('type',$search)){
            
            if($search['type'] != -99){
                
                $arrData = $arrData->where('discount.type','=', $search['type']);
                
            }
        }
        
        if(array_key_exists('category_id',$search)){
            
            if($search['category_id'] != -99){
                
                $arrData = $arrData->where('discount.category_id','=', $search['category_id']);
                
            }
        }
        
        if(array_key_exists('is_life',$search)){
            
            if($search['is_life'] != -99){
                
                $arrData = $arrData->where('discount.is_life','=', $search['is_life']);
                
            }
        }
        
        // 優惠是否過期 1:正常 0:過期
        if(array_key_exists('expired',$search)){
            
            $today = now();
            
            if($search['expired'] == 1){
                
                $arrData = $arrData->where('discount.date_start','<=', $today)->where('discount.date_end','>', $today);
                
            }elseif($search['expired'] == 0){
                
                $arrData = $arrData->where('discount.date_start','>', $today)->orwhere('discount.date_end','<', $today);
            }
        }
        
        if(array_key_exists('date_start',$search) && array_key_exists('date_end',$search)){
            
            if($search['date_start'] != "" && $search['date_end'] != ""){
                $arrData = $arrData->where('discount.date_start','>=', date_format(date_create($search['date_start']),"Y-m-d 00:00:00"))->where('discount.date_end','<=', date_format(date_create($search['date_end']),"Y-m-d 23:59:59"));
            }elseif($search['date_start'] != ""){
                $arrData = $arrData->where('discount.date_start', '>=',date_format(date_create($search['date_start']),"Y-m-d 00:00:00") );
                
            }elseif($search['date_end'] != ""){
                $arrData = $arrData->where('discount.date_end', '<=',date_format(date_create($search['date_end']),"Y-m-d 23:59:59") );
            }
            
        }
        
        $arrData = $arrData->where('discount.is_delete','=', 0)->orderBy('discount.id' , 'asc')->paginate($_page_number , ['*'] , 'cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('discount.*');
        
        if(array_key_exists('is_life',$search)){
            
            if($search['is_life'] != -99){
                
                $arrData = $arrData->where('discount.is_life','=', $search['is_life']);
                
            }
        }
        
        $arrData = $arrData->where('discount.is_delete','=', 0)->orderBy('discount.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('discount.*')->where('discount.is_life','=',1)->where('discount.is_delete','=', 0);
        
        $arrData = $arrData->orderBy('discount.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('discount.*')->where('discount.id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByCategoryID(int $category_id){
        
        $arrData = [];
        
        $today = now();
        
        $arrData = $this->select('discount.*')
                        ->where(function($query) use ($category_id) {
                            $query->where('discount.type', '=', 1)
                                  ->orWhere('discount.category_id', '=', $category_id);
                        })
                        ->where('discount.date_start', '<=', $today)
                        ->where('discount.date_end', '>', $today)
                        ->where('discount.is_life', '=', 1)
                        ->where('discount.is_delete', '=', 0)
                        ->orderBy('discount.type','asc')
                        ->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByType($type,$date_start,$date_end){
        $arrData = [];
        
        $arrData = $this->select('discount.*')->where('type','=',$type)->where('date_start','>=',$date_start)->where('date_end','<=',$date_end)->where('is_delete','=',0)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
        
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('discount.*')
                        ->whereBetween('discount.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('discount.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->type                 = $Data['type'];
            $this->category_id          = $Data['category_id'];
            $this->minimum_purchase     = $Data['minimum_purchase'];
            $this->discount             = $Data['discount'];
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
        
        if(array_key_exists('type',$_Data)){
            $aData['type'] = $_Data['type'];
        }
        
        if(array_key_exists('category_id',$_Data)){
            $aData['category_id'] = $_Data['category_id'];
        }
        
        if(array_key_exists('minimum_purchase',$_Data)){
            $aData['minimum_purchase'] = $_Data['minimum_purchase'];
        }
        
        if(array_key_exists('discount',$_Data)){
            $aData['discount'] = $_Data['discount'];
        }
        
        if(array_key_exists('symbol',$_Data)){
            $aData['symbol'] = $_Data['symbol'];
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
                           'type',
                           'category_id',
                           'minimum_purchase',
                           'discount',
                           'symbol',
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
