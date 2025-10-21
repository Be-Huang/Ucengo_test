<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_OrderDetail extends Model
{
    use HasFactory;
    
    protected $table = "order_detail";
    
    public function getDataByOID($Oid){
        $arrData = [];
        
        $arrData = $this->select('order_detail.*')
                        ->where('order_detail.o_id','=',$Oid)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataBySum($search = array()){
        $arrData = [];
        
        $arrData = $this->select(
                            DB::raw('SUM(order_detail.num) as total_quantity'),
                            'order_detail.p_id',
                            'order_detail.symbol',
                            'order_detail.pc_id'
                        )
                        ->leftJoin('orders', 'orders.id', '=', 'order_detail.o_id')
                        ->groupBy(
                            'order_detail.pc_id',
                            'order_detail.p_id',
                            'order_detail.symbol'
                        );
                        
                        
        if(array_key_exists('date_start',$search) && array_key_exists('date_end',$search)){
            
            if($search['date_start'] != "" && $search['date_end'] != ""){
                $arrData = $arrData->whereBetween('orders.created_at', [date_format(date_create($search['date_start']),"Y-m-d"),date_format(date_create($search['date_end']),"Y-m-d")]);
            }
        }
        
        $arrData = $arrData->where('orders.type','=',1)
                           ->where('orders.status','>=',1)
                           ->orderByDesc('total_quantity') // 注意排序要用 total_quantity，而不是 num
                           ->limit(3)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('order_detail.*')
                        ->whereBetween('order_detail.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('order_detail.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->o_id             = $Data['o_id'];
            $this->p_id             = $Data['p_id'];
            $this->pc_id            = $Data['pc_id'];
            $this->product_no       = $Data['product_no'];
            $this->name             = $Data['name'];
            $this->attributeData    = $Data['attributeData'];
            $this->price            = $Data['price'];
            $this->price_review     = $Data['price_review'];
            $this->symbol           = $Data['symbol'];
            $this->num              = $Data['num'];
            $this->created_at       = date('Y-m-d H:i:s');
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
        
        if(array_key_exists('o_id',$_Data)){
            $aData['o_id'] = $_Data['o_id'];
        }
        
        if(array_key_exists('p_id',$_Data)){
            $aData['p_id'] = $_Data['p_id'];
        }
        
        if(array_key_exists('name',$_Data)){
            $aData['name'] = $_Data['name'];
        }
        
        if(array_key_exists('price',$_Data)){
            $aData['price'] = $_Data['price'];
        }
        
        if(array_key_exists('price_review',$_Data)){
            $aData['price_review'] = $_Data['price_review'];
        }
        
        if(array_key_exists('num',$_Data)){
            $aData['num'] = $_Data['num'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'o_id',
                           'p_id' ,
                           'name' ,
                           'price' ,
                           'price_review' ,
                           'num' ,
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
