<?php

namespace App\Http\Controllers\Show;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Validator;
use Auth;
use DB;
use Log;
use Storage;

use Illuminate\Support\Str;

class ShowController extends Controller
{
    use HasFactory;
    
    public function __construct()
    {
        parent::__construct();
        
    }
    
    public function show(Request $request){
        
        $input = $request->all();
        $Data = $this->modProducts->getDataByProductNo($input['product']);
        
        $imgName = '';
        
        if($Data){
            $ary_image = json_decode($Data['image']);
        }
        
        // usort($ary_image, function($a, $b) {
        //     return $b->main - $a->main;
        // });
        
        foreach($ary_image as $k=> $val){
            
            if($k == $input['key']){
                $imgName = $val->image;
            }
        }
        
        $directory = "app/public/";
        
        // 判斷
        $file = storage_path($directory.$imgName); 
        $filetype =  explode('.',$file);
        
        if(is_file($file)){
            
            if($filetype[1] == 'pdf'){
                $type = 'application/pdf';
            }elseif($filetype[1] == 'xls' || $filetype[1] == 'xlsx'){
                $type = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
            }elseif($filetype[1] == 'doc' || $filetype[1] == 'docx'){
                $type = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
            }else{
                $type = 'image/png,image/jpeg';
            }
            header('Content-Type:'.$type);
            header('Content-Length: ' . filesize($file));
            readfile($file);
            
        }else{
            echo "not file.";
        }
        
        // return asset('storage/' .$ID_images->front);
    }
    
    public function show_installment(Request $request){
        $input = $request->all();
        
        $OrderData = $this->modOrder->getDataByOrderNO($input['order']);
        
        $Data = $this->modInstallmentDetail->getDataByOID($OrderData['id'],$input['period']); 
        
        $imgName = '';
        
        if($Data){
            $_image = json_decode($Data['write_off_Info']);
            
            if($input['type'] == 'image'){
                
                if(isset($_image->image)){
                    $imgName = $_image->image;
                }
            }
        }
        
        $directory = "app/public/";
        
        // 判斷
        $file = storage_path($directory.$imgName); 
        $filetype =  explode('.',$file);
        
        if(is_file($file)){
            
            if($filetype[1] == 'pdf'){
                $type = 'application/pdf';
            }elseif($filetype[1] == 'xls' || $filetype[1] == 'xlsx'){
                $type = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
            }elseif($filetype[1] == 'doc' || $filetype[1] == 'docx'){
                $type = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
            }else{
                $type = 'image/png,image/jpeg';
            }
            header('Content-Type:'.$type);
            header('Content-Length: ' . filesize($file));
            readfile($file);
            
        }else{
            echo "not file.";
        }
        
        // return asset('storage/' .$ID_images->front);
    }
    
    public function show_category(Request $request){
        $input = $request->all();
        
        $Data = $this->modCategory->getDataByCustomizeID($input['category']);
        
        $imgName = '';
        
        if($Data){
            $imgName = json_decode($Data['image']);
        }
        
        $directory = "app/public/";
        
        // 判斷
        $file = storage_path($directory.$imgName); 
        $filetype =  explode('.',$file);
        
        if(is_file($file)){
            
            if($filetype[1] == 'pdf'){
                $type = 'application/pdf';
            }elseif($filetype[1] == 'xls' || $filetype[1] == 'xlsx'){
                $type = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
            }elseif($filetype[1] == 'doc' || $filetype[1] == 'docx'){
                $type = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
            }else{
                $type = 'image/png,image/jpeg';
            }
            header('Content-Type:'.$type);
            header('Content-Length: ' . filesize($file));
            readfile($file);
            
        }else{
            echo "not file.";
        }
        
        // return asset('storage/' .$ID_images->front);
    }
    
    public function show_order(Request $request){
        $input = $request->all();
        
        $OrderData = $this->modOrder->getDataByOrderNO($input['order']);
        
        $Data = $this->modOrderPurchase->getDataByOID($OrderData['id']);
        
        $imgName = '';
        
        if($Data){
            $ary_image = json_decode($Data['image']);
        }
        
        foreach($ary_image as $k=> $val){
            
            if($k == $input['key']){
                $imgName = $val;
            }
        }
        
        $directory = "app/public/";
        
        // 判斷
        $file = storage_path($directory.$imgName); 
        $filetype =  explode('.',$file);
        
        if(is_file($file)){
            
            if($filetype[1] == 'pdf'){
                $type = 'application/pdf';
            }elseif($filetype[1] == 'xls' || $filetype[1] == 'xlsx'){
                $type = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
            }elseif($filetype[1] == 'doc' || $filetype[1] == 'docx'){
                $type = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
            }else{
                $type = 'image/png,image/jpeg';
            }
            header('Content-Type:'.$type);
            header('Content-Length: ' . filesize($file));
            readfile($file);
            
        }else{
            echo "not file.";
        }
        
        // return asset('storage/' .$ID_images->front);
    }
    
    public function show_carousel(Request $request){
        $input = $request->all();
        
        $Data = $this->modCarousel->getDataByCustomizeID($input['carousel']);
        
        $imgName = '';
        
        if($Data){
            $imgName = json_decode($Data['image']);
        }
        
        $directory = "app/public/";
        
        // 判斷
        $file = storage_path($directory.$imgName); 
        $filetype =  explode('.',$file);
        
        if(is_file($file)){
            
            if($filetype[1] == 'pdf'){
                $type = 'application/pdf';
            }elseif($filetype[1] == 'xls' || $filetype[1] == 'xlsx'){
                $type = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
            }elseif($filetype[1] == 'doc' || $filetype[1] == 'docx'){
                $type = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
            }else{
                $type = 'image/png,image/jpeg';
            }
            header('Content-Type:'.$type);
            header('Content-Length: ' . filesize($file));
            readfile($file);
            
        }else{
            echo "not file.";
        }
        
        // return asset('storage/' .$ID_images->front);
    }
    
    public function show_banner(Request $request){
        $input = $request->all();
        
        $Data = $this->modBanner->getDataByFirst();
        
        $imgName = '';
        
        if($Data){
            $imgName = json_decode($Data['image']);
        }
        
        $directory = "app/public/";
        
        // 判斷
        $file = storage_path($directory.$imgName); 
        $filetype =  explode('.',$file);
        
        if(is_file($file)){
            
            if($filetype[1] == 'pdf'){
                $type = 'application/pdf';
            }elseif($filetype[1] == 'xls' || $filetype[1] == 'xlsx'){
                $type = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
            }elseif($filetype[1] == 'doc' || $filetype[1] == 'docx'){
                $type = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
            }else{
                $type = 'image/png,image/jpeg';
            }
            header('Content-Type:'.$type);
            header('Content-Length: ' . filesize($file));
            readfile($file);
            
        }else{
            echo "not file.";
        }
        
        // return asset('storage/' .$ID_images->front);
    }
    
    
    public function showEditerImg(Request $request){
        $input = $request->all();
        
        $directory = "app/public/tinymce/";
        
        $imgName = $input['img'];
        
        // 判斷
        $file = storage_path($directory.$imgName); 
        $filetype =  explode('.',$file);
        
        
        if(is_file($file)){
            
            if($filetype[1] == 'pdf'){
                $type = 'application/pdf';
            }elseif($filetype[1] == 'xls' || $filetype[1] == 'xlsx'){
                $type = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
            }elseif($filetype[1] == 'doc' || $filetype[1] == 'docx'){
                $type = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
            }else{
                $type = 'image/png,image/jpeg';
            }
            header('Content-Type:'.$type);
            header('Content-Length: ' . filesize($file));
            readfile($file);
            
        }else{
            echo "not file.";
        }
    }
}