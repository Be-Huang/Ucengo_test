<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;
use Carbon\Carbon;

class Mod_Installment extends Model
{
    use HasFactory;
    
    protected $table = "installments";
    
    public function getDataByPaginate($search = array(), $_page_number = 30 , $oInput = "" ){
        
        $arrData = [];
        
        $arrData = $this->select('installments.*','orders.order_no','order_detail.name as ary_product_name','order_purchaser.name as member_name')
                        ->leftjoin('orders','installments.o_id','orders.id')
                        ->leftjoin('order_detail','installments.o_id','order_detail.o_id')
                        ->leftjoin('order_purchaser','installments.o_id','order_purchaser.o_id')
                        ->where('installments.is_delete','=',0);
                        
        if(array_key_exists('order_no',$search)){
            
            if($search['order_no'] != ""){
                
                $arrData = $arrData->where('orders.order_no','like', '%'.$search['order_no'].'%');
                
            }
        }
        
        if(array_key_exists('payment_status',$search)){
            
            if($search['payment_status'] != -99){
                
                $arrData = $arrData->where('orders.payment_status','=', $search['payment_status']);
                
            }
        }
        
        if(array_key_exists('payment_type',$search)){
            
            if($search['payment_type'] != -99){
                
                $arrData = $arrData->where('orders.payment_type','=', $search['payment_type']);
                
            }
        }
        
        if(array_key_exists('delivery',$search)){
            
            if($search['delivery'] != -99){
                
                $arrData = $arrData->where('orders.delivery','=', $search['delivery']);
                
            }
        }
        
        if(array_key_exists('order_status',$search)){
            
            if($search['order_status'] != -99){
                
                $arrData = $arrData->where('orders.status','=', $search['order_status']);
                
            }
        }
        
        if(array_key_exists('status',$search)){
            
            if($search['status'] != -99){
                
                $arrData = $arrData->where('installments.status','=', $search['status']);
                
            }
        }
        
        if(array_key_exists('name',$search)){
            
            if($search['name'] != ""){
                
                $arrData = $arrData->where('order_purchaser.name','like', '%'.$search['name'].'%');
                
            }
        }
        
        if(array_key_exists('phone',$search)){
            
            if($search['phone'] != ""){
                
                $arrData = $arrData->where('order_purchaser.phone','like', '%'.$search['phone'].'%');
                
            }
        }
        
        if(array_key_exists('email',$search)){
            
            if($search['email'] != ""){
                
                $arrData = $arrData->where('order_purchaser.email','like', '%'.$search['email'].'%');
                
            }
        }
        
        if(array_key_exists('sort',$search)){
            
            if($search['sort'] != -99){
                
                if($search['sort'] == '1A'){
                    $arrData = $arrData->orderBy('installments.created_at' , 'desc');
                }elseif($search['sort'] == '1B'){
                    $arrData = $arrData->orderBy('installments.created_at' , 'asc');
                }elseif($search['sort'] == '2A'){
                    $arrData = $arrData->orderByRaw($search['sortBy']);
                }elseif($search['sort'] == '2B'){
                    $arrData = $arrData->orderByRaw($search['sortBy']);
                }
                
            }else{
                $arrData = $arrData->orderBy('installments.id' , 'desc');
            }
        }
        
        $arrData = $arrData->paginate($_page_number , ['*'] , 'cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function getData($search = array()){
        
        $arrData = [];
        
        $arrData = $this->select('installments.*','orders.order_no','order_detail.name as ary_product_name','order_purchaser.name as member_name')
                        ->leftjoin('orders','installments.o_id','orders.id')
                        ->leftjoin('order_detail','installments.o_id','order_detail.o_id')
                        ->leftjoin('order_purchaser','installments.o_id','order_purchaser.o_id');
                        
        if(array_key_exists('order_no',$search)){
            
            if($search['order_no'] != ""){
                
                $arrData = $arrData->where('orders.order_no','like', '%'.$search['order_no'].'%');
                
            }
        }
        
        if(array_key_exists('payment_status',$search)){
            
            if($search['payment_status'] != -99){
                
                $arrData = $arrData->where('orders.payment_status','=', $search['payment_status']);
                
            }
        }
        
        if(array_key_exists('payment_type',$search)){
            
            if($search['payment_type'] != -99){
                
                $arrData = $arrData->where('orders.payment_type','=', $search['payment_type']);
                
            }
        }
        
        if(array_key_exists('delivery',$search)){
            
            if($search['delivery'] != -99){
                
                $arrData = $arrData->where('orders.delivery','=', $search['delivery']);
                
            }
        }
        
        if(array_key_exists('order_status',$search)){
            
            if($search['order_status'] != -99){
                
                $arrData = $arrData->where('orders.status','=', $search['order_status']);
                
            }
        }
        
        if(array_key_exists('status',$search)){
            
            if($search['status'] != -99){
                
                $arrData = $arrData->where('installments.status','=', $search['status']);
                
            }
        }
        
        if(array_key_exists('name',$search)){
            
            if($search['name'] != ""){
                
                $arrData = $arrData->where('order_purchaser.name','like', '%'.$search['name'].'%');
                
            }
        }
        
        if(array_key_exists('phone',$search)){
            
            if($search['phone'] != ""){
                
                $arrData = $arrData->where('order_purchaser.phone','like', '%'.$search['phone'].'%');
                
            }
        }
        
        if(array_key_exists('email',$search)){
            
            if($search['email'] != ""){
                
                $arrData = $arrData->where('order_purchaser.email','like', '%'.$search['email'].'%');
                
            }
        }
        
        if(array_key_exists('sort',$search)){
            
            if($search['sort'] != -99){
                
                if($search['sort'] == '1A'){
                    $arrData = $arrData->orderBy('installments.created_at' , 'desc');
                }elseif($search['sort'] == '1B'){
                    $arrData = $arrData->orderBy('installments.created_at' , 'asc');
                }elseif($search['sort'] == '2A'){
                    $arrData = $arrData->orderByRaw($search['sortBy']);
                }elseif($search['sort'] == '2B'){
                    $arrData = $arrData->orderByRaw($search['sortBy']);
                }
                
            }else{
                $arrData = $arrData->orderBy('installments.id' , 'desc');
            }
        }
        
        $arrData = $arrData->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('installments.*','orders.order_no','orders.fee','orders.fee_type','orders.shipping_fee','order_detail.name as ary_product_name','order_purchaser.name as member_name','order_purchaser.birth','order_purchaser.phone','order_purchaser.current_addr','order_purchaser.email','order_purchaser.current_tel','order_purchaser.receiverData','order_purchaser.image')
                        ->leftjoin('orders','installments.o_id','orders.id')
                        ->leftjoin('order_detail','installments.o_id','order_detail.o_id')
                        ->leftjoin('order_purchaser','installments.o_id','order_purchaser.o_id')
                        ->where('installments.id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getOverdueByPaginate($search = array(), $_page_number = 30 , $oInput = "" ){
        $arrData = [];
        
        $arrData = $this->select('installments.*','orders.order_no','orders.fee','orders.fee_type','order_detail.name as ary_product_name','order_purchaser.name as member_name','order_purchaser.birth','order_purchaser.phone','order_purchaser.current_addr','order_purchaser.email','order_purchaser.current_tel','order_purchaser.receiverData','order_purchaser.image','installment_detail.deadline','installment_detail.period as _period','installment_detail.monthly_pay as month_pay','installment_detail.late_fee','installment_detail.write_off_type','installment_detail.write_off_Info')
                        ->leftjoin('orders','installments.o_id','orders.id')
                        ->leftjoin('order_detail','installments.o_id','order_detail.o_id')
                        ->leftjoin('order_purchaser','installments.o_id','order_purchaser.o_id')
                        ->leftjoin('installment_detail','installment_detail.installment_id','installments.id')
                        ->where('installment_detail.payment','=',NULL)
                        ->where('installments.status','!=',2)
                        ->where('installments.is_delete','=',0)
                        ->where('installment_detail.deadline','<',Carbon::today());
        
        if(array_key_exists('name',$search)){
            
            if($search['name'] != ""){
                
                $arrData = $arrData->where('order_purchaser.name','like', '%'.$search['name'].'%');
                
            }
        }
        
        if(array_key_exists('order_no',$search)){
            
            if($search['order_no'] != ""){
                
                $arrData = $arrData->where('orders.order_no','like', '%'.$search['order_no'].'%');
                
            }
        }
        
        if(array_key_exists('payment_status',$search)){
            
            if($search['payment_status'] != -99){
                
                $arrData = $arrData->where('installments.payment_status','=', $search['payment_status']);
                
            }
        }
        
        if(array_key_exists('date_start',$search) && array_key_exists('date_end',$search)){
            
            if($search['date_start'] != "" && $search['date_end'] != ""){
                $arrData = $arrData->whereBetween('installment_detail.deadline', [date_format(date_create($search['date_start']),"Y-m-d 00:00:00"),date_format(date_create($search['date_end']),"Y-m-d 23:59:59")]);
            }elseif($search['date_start'] != ""){
                $arrData = $arrData->where('installment_detail.deadline', '>=',date_format(date_create($search['date_start']),"Y-m-d 00:00:00") );
                
            }elseif($search['date_end'] != ""){
                $arrData = $arrData->where('installment_detail.deadline', '<=',date_format(date_create($search['date_end']),"Y-m-d 23:59:59") );
            }
            
        }
        
        $arrData = $arrData->orderBy('installment_detail.deadline' , 'asc')->orderBy('installments.id', 'desc')->paginate($_page_number , ['*'] , 'cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function getOverdue($search = array()){
        $arrData = [];
        
        $arrData = $this->select('installments.*','cases.customize_id','cases.member_info','programs.title','installment_detail.deadline','installment_detail.period as _period','installment_detail.monthly_pay as month_pay')
                        ->leftjoin('cases','cases.id','installments.case_id')
                        ->leftjoin('programs','cases.program_id','programs.id')
                        ->leftjoin('installment_detail','installment_detail.installment_id','installments.id')
                        ->where('installment_detail.payment','=',NULL)
                        ->where('installments.is_delete','=',0)
                        ->where('installment_detail.deadline','<',Carbon::today());
        
        if(array_key_exists('name',$search)){
            
            if($search['name'] != ""){
                
                $arrData = $arrData->where('order_purchaser.name','like', '%'.$search['name'].'%');
                
            }
        }
        
        if(array_key_exists('order_no',$search)){
            
            if($search['order_no'] != ""){
                
                $arrData = $arrData->where('orders.order_no','like', '%'.$search['order_no'].'%');
                
            }
        }
        
        if(array_key_exists('payment_status',$search)){
            
            if($search['payment_status'] != -99){
                
                $arrData = $arrData->where('installments.payment_status','=', $search['payment_status']);
                
            }
        }
        
        if(array_key_exists('date_start',$search) && array_key_exists('date_end',$search)){
            
            if($search['date_start'] != "" && $search['date_end'] != ""){
                $arrData = $arrData->whereBetween('installment_detail.deadline', [date_format(date_create($search['date_start']),"Y-m-d 00:00:00"),date_format(date_create($search['date_end']),"Y-m-d 23:59:59")]);
            }elseif($search['date_start'] != ""){
                $arrData = $arrData->where('installment_detail.deadline', '>=',date_format(date_create($search['date_start']),"Y-m-d 00:00:00") );
                
            }elseif($search['date_end'] != ""){
                $arrData = $arrData->where('installment_detail.deadline', '<=',date_format(date_create($search['date_end']),"Y-m-d 23:59:59") );
            }
            
        }
        
        $arrData = $arrData->orderBy('installment_detail.deadline' , 'asc')->orderBy('installments.id', 'desc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByOrderNO($orderNo){
        $arrData = [];
        
        $arrData = $this->select('installments.*','orders.order_no','order_detail.name as ary_product_name','order_purchaser.name as member_name','order_purchaser.birth','order_purchaser.phone','order_purchaser.current_addr','order_purchaser.current_tel','order_purchaser.email','order_purchaser.receiverData','order_purchaser.image')
                        ->leftjoin('orders','installments.o_id','orders.id')
                        ->leftjoin('order_detail','installments.o_id','order_detail.o_id')
                        ->leftjoin('order_purchaser','installments.o_id','order_purchaser.o_id')
                        ->where('orders.order_no','=',$orderNo)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByOID($o_id){
        $arrData = [];
        
        $arrData = $this->select('installments.*','installment_detail.monthly_pay','installment_detail.payment','installment_detail.late_fee')
                         ->leftjoin('installment_detail','installment_detail.installment_id','installments.id')
                         ->where('installments.o_id','=',$o_id)
                         ->where('installments.is_delete','=',0)
                         ->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataByOID($o_id){
        $arrData = [];
        
        $arrData = $this->select('installments.*')
                        ->where('installments.o_id','=',$o_id)
                        ->where('installments.is_delete','=',0)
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
        
        $arrData = $this->select('orders.*')
                        ->whereBetween('orders.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('orders.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->o_id                 = $Data['o_id'];
            $this->status               = $Data['status'];
            $this->payment_type         = $Data['payment_type'];
            $this->payment_status       = $Data['payment_status'];
            $this->delivery             = $Data['delivery'];
            $this->insurance            = $Data['insurance'];
            $this->period               = $Data['period'];
            $this->price_total          = $Data['price_total'];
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
        
        if(array_key_exists('status',$_Data['info'])){
            $aData['status'] = $_Data['info']['status'];
        }
        
        if(array_key_exists('is_delete',$_Data['info'])){
            $aData['is_delete'] = $_Data['info']['is_delete'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'status',
                           'is_delete' ,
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
