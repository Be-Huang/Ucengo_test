<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;
use Carbon\Carbon;

class Mod_Order extends Model
{
    use HasFactory;
    
    protected $table = "orders";
    
    public function getDataByPaginate($search = array(), $_page_number = 30 , $oInput = "" ){
        
        $arrData = [];
        
        $arrData = $this->select('orders.*','order_installments.period_review','order_purchaser.name as member_name')
                        ->leftjoin('order_installments','orders.id','order_installments.o_id')
                        ->leftjoin('order_purchaser','orders.id','order_purchaser.o_id')
                        ->where('orders.type','=',1);
                        
        if(array_key_exists('order_no',$search)){
            
            if($search['order_no'] != ""){
                
                $arrData = $arrData->where('orders.order_no','like', '%'.$search['order_no'].'%');
                
            }
        }
        
        if(array_key_exists('m_id',$search)){
            
            if($search['m_id'] != ""){
                
                $arrData = $arrData->where('orders.m_id','=', $search['m_id']);
                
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
        
        if(array_key_exists('status',$search)){
            
            if($search['status'] != -99){
                
                $arrData = $arrData->where('orders.status','=', $search['status']);
                
            }
        }
        
        if(array_key_exists('orderStatus',$search)){
            
            if($search['orderStatus'] != ""){
                
                if($search['orderStatus'] == 1){
                    
                    $arrData = $arrData->whereIn('orders.status', [0,1,2]);
                    
                }elseif($search['orderStatus'] == 2){
                    
                    $arrData = $arrData->whereIn('orders.status', [3,4]);
                    
                }elseif($search['orderStatus'] == 3){
                    
                    $arrData = $arrData->whereIn('orders.status', [-1,-2,-3]);
                    
                }
                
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
        
        if(array_key_exists('date_start',$search) && array_key_exists('date_end',$search)){
            
            if($search['date_start'] != "" && $search['date_end'] != ""){
                $arrData = $arrData->whereBetween('orders.created_at', [date_format(date_create($search['date_start']),"Y-m-d 00:00:00"),date_format(date_create($search['date_end']),"Y-m-d 23:59:59")]);
            }
        }
        
        $arrData = $arrData->orderBy('orders.id' , 'desc')->paginate($_page_number , ['*'] , 'cur_page');
                        
        if( $oInput == "" ){
            $oInput = Request::except('cur_page');
        }
        $arrData->appends( $oInput );
        
        return $arrData;
    }
    
    public function getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('orders.*','order_installments.period_review','order_purchaser.name as member_name')
                        ->leftjoin('order_installments','orders.id','order_installments.o_id')
                        ->leftjoin('order_purchaser','orders.id','order_purchaser.o_id');
        
        if(array_key_exists('order_no',$search)){
            
            if($search['order_no'] != ""){
                
                $arrData = $arrData->where('orders.order_no','like', '%'.$search['order_no'].'%');
                
            }
        }
        
        if(array_key_exists('m_id',$search)){
            
            if($search['m_id'] != ""){
                
                $arrData = $arrData->where('orders.m_id','=', $search['m_id']);
                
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
        
        if(array_key_exists('status',$search)){
            
            if($search['status'] != -99){
                
                $arrData = $arrData->where('orders.status','=', $search['status']);
                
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
        
        if(array_key_exists('date_start',$search) && array_key_exists('date_end',$search)){
            
            if($search['date_start'] != "" && $search['date_end'] != ""){
                $arrData = $arrData->whereBetween('orders.created_at', [date_format(date_create($search['date_start']),"Y-m-d"),date_format(date_create($search['date_end']),"Y-m-d")]);
            }
        }
        
        $arrData = $arrData->where('orders.type','=',1)->orderBy('orders.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('orders.*','order_installments.period','order_installments.period_review','order_installments.monthly_payment','order_installments.down_payment','order_purchaser.name as member_name','order_purchaser.birth','order_purchaser.phone','order_purchaser.current_addr','order_purchaser.email','order_purchaser.current_tel','order_purchaser.receiverData','order_purchaser.image')
                        ->leftjoin('order_installments','orders.id','order_installments.o_id')
                        ->leftjoin('order_purchaser','orders.id','order_purchaser.o_id')
                        ->where('orders.id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByOrderNO($orderNo,$search=array()){
        $arrData = [];
        
        $arrData = $this->select('orders.*','order_purchaser.name as member_name','coupon.code as coupon')
                        ->leftjoin('order_detail','orders.id','order_detail.o_id')
                        ->leftjoin('order_purchaser','orders.id','order_purchaser.o_id')
                        ->leftjoin('coupon','coupon.id','orders.coupon_id');
                        
        if(array_key_exists('m_id',$search)){
            
            if($search['m_id'] != ""){
                
                $arrData = $arrData->where('orders.m_id','=', $search['m_id']);
                
            }
        }
        
        $arrData = $arrData->where('orders.order_no','=',$orderNo)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getRevenueByLast31Days($startDate,$endDate){
        
        $arrData = [];
        
        $arrData = $this->selectRaw('DATE(created_at) as date, SUM(price_review) as revenue')
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->where('orders.type','=',1)
                        ->where('orders.status','>=',1)
                        ->groupBy(DB::raw('DATE(created_at)'))
                        ->orderBy('date')
                        ->get()
                        ->keyBy('date'); // 用日期作為 key，方便查找
        
        if( $arrData == null){
            return false;
        }
        return $arrData;
    }
    
    public function getRevenueByLast12Months($startMonth,$endMonth){
        
        $startDate = Carbon::now()->subMonths(11)->startOfMonth();
        
        $arrData = [];

        $arrData = $this->selectRaw("DATE_FORMAT(orders.created_at, '%Y-%m') as month, SUM(orders.price_review) as revenue")
                        ->whereBetween('created_at', [$startMonth, $endMonth->copy()->endOfMonth()])
                        ->where('orders.type','=',1)
                        ->where('orders.status','>=',1)
                        ->groupBy(DB::raw("DATE_FORMAT(orders.created_at, '%Y-%m')"))
                        ->orderBy('month')
                        ->get()
                        ->keyBy('month'); // 用月份作為 key，方便查找
                        
        if( $arrData == null){
            return false;
        }
        return $arrData;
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
            $this->order_no                 = $Data['order_no'];
            $this->chain                    = $Data['chain'];
            $this->symbol                   = $Data['symbol'];
            $this->m_id                     = $Data['m_id'];
            $this->payment_status           = $Data['payment_status'];
            $this->payment_type             = $Data['payment_type'];
            $this->delivery                 = $Data['delivery'];
            $this->type                     = $Data['type'];
            $this->status                   = $Data['status'];
            $this->products_total           = $Data['products_total'];
            $this->discount_total           = $Data['discount_total'];
            $this->coupon_id                = $Data['coupon_id'];
            $this->price                    = $Data['price'];
            $this->price_review             = $Data['price_review'];
            $this->price_type               = $Data['price_type'];
            $this->fee                      = $Data['fee'];
            $this->fee_type                 = $Data['fee_type'];
            $this->interest                 = $Data['interest'];
            $this->interest_type            = $Data['interest_type'];
            $this->interest_review          = $Data['interest_review'];
            $this->interest_type_review     = $Data['interest_type_review'];
            $this->insurance                = $Data['insurance'];
            $this->shipping_fee             = $Data['shipping_fee'];
            $this->delivery_freight         = $Data['delivery_freight'];
            $this->freight_no               = $Data['freight_no'];
            $this->created_at               = date('Y-m-d H:i:s');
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
        
        if(array_key_exists('payment_status',$_Data)){
            $aData['payment_status'] = $_Data['payment_status'];
        }
        
        if(array_key_exists('delivery',$_Data)){
            $aData['delivery'] = $_Data['delivery'];
        }
        
        if(array_key_exists('shipping_fee',$_Data)){
            $aData['shipping_fee'] = $_Data['shipping_fee'];
        }
        
        if(array_key_exists('type',$_Data)){
            $aData['type'] = $_Data['type'];
        }
        
        if(array_key_exists('status',$_Data)){
            $aData['status'] = $_Data['status'];
        }
        
        if(array_key_exists('reply',$_Data)){
            $aData['reply'] = $_Data['reply'];
        }
        
        if(array_key_exists('price_review',$_Data)){
            $aData['price_review'] = $_Data['price_review'];
        }
        
        if(array_key_exists('interest_review',$_Data)){
            $aData['interest_review'] = $_Data['interest_review'];
        }
        
        if(array_key_exists('interest_type_review',$_Data)){
            $aData['interest_type_review'] = $_Data['interest_type_review'];
        }
        
        if(array_key_exists('delivery_freight',$_Data)){
            $aData['delivery_freight'] = $_Data['delivery_freight'];
        }
        
        if(array_key_exists('freight_no',$_Data)){
            $aData['freight_no'] = $_Data['freight_no'];
        }
        
        if(array_key_exists('freight_date',$_Data)){
            $aData['freight_date'] = $_Data['freight_date'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'shipping_fee',
                           'payment_status',
                           'delivery',
                           'type',
                           'status',
                           'reply' ,
                           'price_review' ,
                           'interest_review' ,
                           'interest_type_review' ,
                           'delivery_freight',
                           'freight_no',
                           'freight_date',
                           'total',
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
