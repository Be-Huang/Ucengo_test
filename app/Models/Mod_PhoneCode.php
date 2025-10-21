<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_PhoneCode extends Model
{
    use HasFactory;
    
    protected $table = "phone_code";
    
    public function getData($search = array()){
        
        $arrData = [];
        
        $arrData = $this->select('phone_code.*');
        
        $arrData = $arrData->orderBy('phone_code.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByNow($phone){
        
        $arrData = [];
        $now = now(); // 獲取現在的時間
        
        $arrData = $this->select('phone_code.*');
        
        $arrData = $arrData->where('phone','=',$phone)->where('start_time','<=',$now)->where('end_time','>=',$now)->orderBy('phone_code.id' , 'desc')->first();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('phone_code.*')
                        ->whereBetween('phone_code.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('phone_code.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function saveData ( $Data ){
        
        DB::beginTransaction();
        try {
            $this->phone            = $Data['phone'];
            $this->code             = $Data['code'];
            $this->start_time       = $Data['start_time'];
            $this->end_time         = $Data['end_time'];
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
    
}
