<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Request;

use DB;


class Mod_ProductCombination extends Model
{
    use HasFactory;
    
    protected $table = "products_combination";
    
    public function getData($search = array()){
        $arrData = [];
        
        $arrData = $this->select('products_combination.*');
        
        $arrData = $arrData->orderBy('products_combination.id' , 'asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByID($id){
        
        DB::beginTransaction();

        try {
            $arrData = [];
            
            $arrData = $this->select('products_combination.*')->where('id','=',$id)->first();
            
            // 提交事務
            DB::commit();
            
            if( $arrData == null){
                return false;
            }
            
            return $arrData->toArray();
            
        } catch (\Exception $e) {
            // 如果出現錯誤，回滾事務
            DB::rollBack();
            $message =  $e->getMessage();
            cxcore_logs(public_path("Logs/Active/Store"), $message);
            
            return "bad";
        }
    }
    
    public function getNameByID($id,$lang_id){
        
        $arrData = [];
        
        // 查詢 products_combination 表格，獲取 pa_id2
        $paId2 = $this->select('pa_id2')
                      ->from('products_combination')
                      ->where('id', '=', $id)
                      ->first();  // 使用 first() 來取得單一記錄
                      
        // 檢查 pa_id2 是否為 -99，如果是，則不加入相關的 LEFT JOIN 和 WHERE 條件       
        if ($paId2 && $paId2->pa_id2 !== -99) {
            
            $query = $this->select(
                'products_combination.*',
                'attr_1.name as attr1_name',
                'attr_2.name as attr2_name',
                'attrd_1.name as attrd1_name',
                'attrd_2.name as attrd2_name'
            )
            ->leftjoin('products_attribute AS pattr_1', 'pattr_1.id', 'products_combination.pa_id1')
            ->leftjoin('attributes_name AS attr_1', 'attr_1.attr_id', 'pattr_1.attr_id')
            ->leftjoin('attributes_detail_name AS attrd_1', 'attrd_1.attrd_id', 'pattr_1.attrd_id')
            ->leftjoin('products_attribute AS pattr_2', 'pattr_2.id', 'products_combination.pa_id2')
            ->leftjoin('attributes_name AS attr_2', 'attr_2.attr_id', 'pattr_2.attr_id')
            ->leftjoin('attributes_detail_name AS attrd_2', 'attrd_2.attrd_id', 'pattr_2.attrd_id')
            ->where('products_combination.id', '=', $id)
            ->where('pattr_1.is_life', '=', 1)
            ->where('products_combination.is_life', '=', 1)
            ->where('attr_1.lang_id', '=', $lang_id)
            ->where('attrd_1.lang_id', '=', $lang_id)
            ->where('attr_2.lang_id', '=', $lang_id)
            ->where('attrd_2.lang_id', '=', $lang_id)
            ->where('pattr_2.is_life', '=', 1);
            
            $arrData = $query->orderBy('attr_1.id','asc')->orderBy('attr_2.id','asc')->first();
            
        }else{
            
            $query = $this->select(
                'products_combination.*',
                'attr_1.name as attr1_name',
                'attrd_1.name as attrd1_name',
                // 使用 CASE WHEN 設定 attr_2.name 和 attrd_2.name 為 NULL 當 pa_id2 為 -99
                $this->raw('CASE WHEN products_combination.pa_id2 = -99 THEN NULL END as attr2_name'),
                $this->raw('CASE WHEN products_combination.pa_id2 = -99 THEN NULL END as attrd2_name'),
            )
            ->leftjoin('products_attribute AS pattr_1', 'pattr_1.id', 'products_combination.pa_id1')
            ->leftjoin('attributes_name AS attr_1', 'attr_1.attr_id', 'pattr_1.attr_id')
            ->leftjoin('attributes_detail_name AS attrd_1', 'attrd_1.attrd_id', 'pattr_1.attrd_id')
            ->where('products_combination.id', '=', $id)
            ->where('pattr_1.is_life', '=', 1)
            ->where('products_combination.is_life', '=', 1)
            ->where('attr_1.lang_id', '=', $lang_id)
            ->where('attrd_1.lang_id', '=', $lang_id);
            
            $arrData = $query->orderBy('attr_1.id','asc')->first();
        }
        
        
        // 執行查詢並獲取結果
        
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByPID($pid,$identity='admin'){
        $arrData = [];
        
        $arrData = $this->select(
            'products_combination.*',
            'attr_1.attr_id as attr1_id',
            'attr_1.attrd_id as attr1d_id',
            'attr_2.attr_id as attr2_id',
            'attr_2.attrd_id as attr2d_id',
        
            DB::raw('LEAST(attr_1.attr_id, attr_2.attr_id) as attr_min'),
            DB::raw('GREATEST(attr_1.attr_id, attr_2.attr_id) as attr_max'),
        
            // 以下兩行是重點：根據 attr_id 對應正確的 attrd_id
            DB::raw('CASE WHEN attr_1.attr_id <= attr_2.attr_id THEN attr_1.attrd_id ELSE attr_2.attrd_id END as attrd_min'),
            DB::raw('CASE WHEN attr_1.attr_id >  attr_2.attr_id THEN attr_1.attrd_id ELSE attr_2.attrd_id END as attrd_max')
        )
        ->leftJoin('products_attribute AS attr_1', 'attr_1.id', '=', 'products_combination.pa_id1')
        ->leftJoin('products_attribute AS attr_2', 'attr_2.id', '=', 'products_combination.pa_id2')
        ->where('attr_1.p_id', '=', $pid)
        ->where('attr_1.is_life', '=', 1)
        ->where('attr_2.is_life', '=', 1);

        if ($identity != 'admin') {
            $arrData = $arrData->where('products_combination.is_life', '=', 1);
        }

        $arrData = $arrData
            ->orderByRaw('LEAST(attr_1.attr_id, attr_2.attr_id)')
            ->orderByRaw('GREATEST(attr_1.attr_id, attr_2.attr_id)')
            ->orderByRaw('CASE WHEN attr_1.attr_id <= attr_2.attr_id THEN attr_1.attrd_id ELSE attr_2.attrd_id END')
            ->orderByRaw('CASE WHEN attr_1.attr_id > attr_2.attr_id THEN attr_1.attrd_id ELSE attr_2.attrd_id END')
            ->get();
        
        if( $arrData == null){
            return false;
        }
        
        return $arrData->toArray();

    }
    
    public function _getDataByPID($pid,$identity='admin'){
        $arrData = [];
        
        $arrData = $this->select('products_combination.*','attr_1.attrd_id as attrd_min','attr_1.attr_id as attr_1')
                        ->leftjoin('products_attribute AS attr_1','attr_1.id','products_combination.pa_id1')
                        ->where('products_combination.pa_id2','=',-99)
                        ->where('attr_1.p_id','=',$pid)->where('attr_1.is_life','=',1);
                        
        if($identity != 'admin'){
            $arrData = $arrData->where('products_combination.is_life','=',1);
        }
                        
                    
        $arrData = $arrData->orderBy('attr_1.id','asc')->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function getDataByAttrId($attr_id){
        $arrData = [];
        
        $arrData = $this->select('products_combination.*')
                        ->leftjoin('products_attribute AS attr_1','attr_1.id','products_combination.pa_id1')
                        ->leftjoin('products_attribute AS attr_2','attr_2.id','products_combination.pa_id2')
                        ->where('products_combination.is_life','=',1);
                        
        $arrData = $arrData->where(function($query) use ($attr_id){
                              $query->where('attr_1.id', $attr_id)
                                    ->orWhere('attr_2.id', $attr_id);
                            })->get();
        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function _getDataChangeByDate($search = array()){
        $arrData = [];
        
        $new_start_date = date_format(date_create($search['date']),"Y-m-d 00:00:00");
        $new_end_date = date_format(date_create($search['date']),"Y-m-d 23:59:59");
        
        $arrData = $this->select('products_combination.*')
                        ->whereBetween('products_combination.updated_at', [$new_start_date,$new_end_date]);
        
        $arrData = $arrData->orderBy('products_combination.id' , 'desc')->get();
                        
        if( $arrData == null){
            return false;
        }
        return $arrData->toArray();
    }
    
    public function updateData( $_Data ){
        
        $aData = [];
        
        $aData['id'] = $_Data['id'];
        
        if(array_key_exists('difference',$_Data)){
            $aData['difference'] = $_Data['difference'];
        }
        
        if(array_key_exists('type',$_Data)){
            $aData['type'] = $_Data['type'];
        }
        
        if(array_key_exists('is_life',$_Data)){
            $aData['is_life'] = $_Data['is_life'];
        }
        
        if(array_key_exists('stock',$_Data)){
            $aData['stock'] = $_Data['stock'];
        }
        
        $aData['updated_at'] = date('Y-m-d H:i:s');
        
        try {
       
            $aUpdateSet = [ 
                           'difference',
                           'type',
                           'is_life' ,
                           'stock' ,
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
