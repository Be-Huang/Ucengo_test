<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_MemberWallet extends Model
{
    use HasFactory;
    
    protected $table = "member_wallet";
    
    public function getDataByID($id){
        $arrData = [];
        
        $arrData = $this->select('member_wallet.*')
                        ->where('member_wallet.id','=',$id)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByChain($m_id,$chain){
        $arrData = [];
        
        $arrData = $this->select('member_wallet.*')
                        ->where('member_wallet.m_id','=',$m_id)->where('member_wallet.chain','=',$chain)->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByMID($m_id){
        $arrData = [];
        
        $arrData = $this->select('member_wallet.*')
                        ->where('member_wallet.m_id','=',$m_id)->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('member_wallet.*')
                        ->whereBetween('member_wallet.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('member_wallet.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->m_id             = $Data['m_id'];
            $this->chain            = $Data['chain'];
            $this->wallet           = $Data['wallet'];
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
        
        if(array_key_exists('chain',$_Data)){
            $aData['chain'] = $_Data['chain'];
        }
        
        if(array_key_exists('wallet',$_Data)){
            $aData['wallet'] = $_Data['wallet'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'm_id',
                           'chain' ,
                           'wallet' ,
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
