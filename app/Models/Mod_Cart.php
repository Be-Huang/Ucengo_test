<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_Cart extends Model
{
    use HasFactory;
    
    protected $table = "cart";
    
    public function getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('cart.*');
        
        if(array_key_exists('is_order',$search)){
            
            if($search['is_order'] != -99){
                
                $arrData = $arrData->where('cart.is_order','=', $search['is_order']);
                
            }
        }
        
        $arrData = $arrData->where('cart.is_delete','=', 0)->orderBy('cart.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('cart.*')->where('cart.is_order','=',1)->where('cart.is_delete','=', 0);
        
        $arrData = $arrData->orderBy('cart.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('cart.*')->where('id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByOID($o_id){
        $arrData = [];
        
        $arrData = $this->select('cart.*')->where('o_id','=',$o_id)->where('cart.is_order','=', 0)->where('cart.is_delete','=', 0)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByMember($m_id){
        $arrData = [];
        
        $arrData = $this->select('cart.*','products.stock','products.is_life','products.is_delete')
                        ->leftjoin('products','cart.p_id','products.id')
                        ->where('m_id','=',$m_id)->where('cart.is_order','=', 0)->where('cart.is_delete','=', 0)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByProduct($m_id,$p_id,$pc_id)
    {
        $arrData = [];
        
        $arrData = $this->select('cart.*')->where('m_id','=',$m_id)->where('p_id','=',$p_id)->where('pc_id','=',$pc_id)->where('cart.is_order','=', 0)->where('cart.is_delete','=', 0)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('cart.*')
                        ->whereBetween('cart.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('cart.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->m_id             = $Data['m_id'];
            $this->p_id             = $Data['p_id'];
            $this->pc_id            = $Data['pc_id'];
            $this->quantity         = $Data['quantity'];
            $this->is_order         = $Data['is_order'];
            $this->is_delete        = $Data['is_delete'];
            $this->attributeData    = $Data['attributeData'];
            $this->periodData       = $Data['periodData'];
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
        
        if(array_key_exists('m_id',$_Data)){
            $aData['m_id'] = $_Data['m_id'];
        }
        
        if(array_key_exists('o_id',$_Data)){
            $aData['o_id'] = $_Data['o_id'];
        }
        
        if(array_key_exists('p_id',$_Data)){
            $aData['p_id'] = $_Data['p_id'];
        }
        
        if(array_key_exists('quantity',$_Data)){
            $aData['quantity'] = $_Data['quantity'];
        }
        
        if(array_key_exists('is_order',$_Data)){
            $aData['is_order'] = $_Data['is_order'];
        }
        
        if(array_key_exists('is_delete',$_Data)){
            $aData['is_delete'] = $_Data['is_delete'];
            $aData['deleted_at'] = date('Y-m-d H:i:s');
        }
        
        if(array_key_exists('attributeData',$_Data)){
            $aData['attributeData'] = $_Data['attributeData'];
        }
        
        if(array_key_exists('periodData',$_Data)){
            $aData['periodData'] = $_Data['periodData'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'm_id',
                           'o_id',
                           'p_id',
                           'quantity',
                           'is_order' ,
                           'is_delete',
                           'attributeData',
                           'periodData',
                           'updated_at',
                           'deleted_at',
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
