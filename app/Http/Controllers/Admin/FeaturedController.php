<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\{FeaturedService,LanguagesService};

use Validator;
use Auth;
use DB;
use Log;
use Storage;

class FeaturedController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public FeaturedService $featuredService,
        public LanguagesService $languagesService
    )
    {
        parent::__construct();
        $this->base_url = url('/');
        $this->AuthData = Auth::guard('admin')->user();
        
    }
    
    public function getData(Request $request){
        
        $input = $request->all();
        $search = $input['search'];
        
        $msg = [];
        $check_val = Validator::make( $search , [
            'name'                  => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:100',
            'is_life'               => 'numeric',
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $ary_lang = $this->languagesService->getDataByMain();
        
        if(!$ary_lang['status']){
            return response()->json($ary_lang);
        }
        
        $search['lang_id'] = $ary_lang['data']['id'];
        
        $result = $this->featuredService->getDataByPaginate($search);
        
        return response()->json($result);
    }
    
    public function _getData(Request $request){
        
        $input = $request->all();
        
        $ary_lang = $this->languagesService->getDataByMain();
        
        if(!$ary_lang['status']){
            return response()->json($ary_lang);
        }
        
        $search['lang_id'] = $ary_lang['data']['id'];
        
        $result = $this->featuredService->_getData($search);
        
        return response()->json($result);
    }
    
    public function getInfo(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input , [
            'id'            => 'required|numeric',
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $ary_lang = $this->languagesService->getDataByMain();
        
        if(!$ary_lang['status']){
            return response()->json($ary_lang);
        }
        
        $lang_id = $ary_lang['data']['id'];
        
        $result = $this->featuredService->getInfo($input['id'],$lang_id);
        
        return response()->json($result);
    }
    
    public function saveData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input['info'] , [
            'is_life'       => 'required',
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        $_check_val = Validator::make( $input['ary_featured'] , [
            'p_id'       => 'nullable|numeric',
        ]);
        
        
        if ( $_check_val->fails() )
        {
            $errors = $_check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        $ary_lang = $this->languagesService->getDataByMain();
        
        if(!$ary_lang['status']){
            return response()->json($ary_lang);
        }
        
        $lang_id = $ary_lang['data']['id'];
        
        if(isset($input['info']['_name'])){
            
            if(count($input['info']['_name']) == 0){
                $error_pramas[] = '_name';
            }
            
            foreach($input['info']['_name'] as $key => $val){
                
                //預設語系
                if($key == $lang_id){
                        
                    $rules = [
                        'string' => 'required|regex:/^[\p{L}0-9\s]+$/u|max:20',
                    ];
                }else{
                    $rules = [
                        'string' => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:20',
                    ];
                }
                
                
                $validator = Validator::make(['string' => $val['name']], $rules);
                
                if ($validator->fails()) {
                    // 驗證失敗，執行相應的操作
                    $errors = $validator->errors();
                    
                    if($val['name']){
                        $error_pramas[] = 'name_'.$key.'_length';
                    }else{
                        $error_pramas[] = 'name_'.$key;
                    }
                    
                }
                
                if($key == $lang_id){
                
                    $FeaturedData = $this->featuredService->getDataByName($val['name'],$lang_id);
            
                    if($FeaturedData['status']){
                        $error_pramas[] = 'name_repeat';
                    }
                }
            }
            
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $input['info']['is_delete'] = 0;
        
        $result = $this->featuredService->saveData($input['info'],$input['ary_featured']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'saveData', 'data' => $result['data'], 'ary_featured' => $result['ary_featured'],'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Featured/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function updateData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $error_pramas = [];
        
        $CHECK = Validator::make( $input , [
            'id'            => 'required|numeric',
        ]);
        
        if ( $CHECK->fails() )
        {
            $errors = $CHECK->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        $check_val = Validator::make( $input['info'] , [
            'is_life'       => 'required|numeric',
        ]);
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        $_check_val = Validator::make( $input['ary_featured'] , [
            'p_id'       => 'nullable|numeric',
        ]);
        
        
        if ( $_check_val->fails() )
        {
            $errors = $_check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        $ary_lang = $this->languagesService->getDataByMain();
        
        if(!$ary_lang['status']){
            return response()->json($ary_lang);
        }
        
        $lang_id = $ary_lang['data']['id'];
        
        if(isset($input['info']['_name'])){
            
            if(count($input['info']['_name']) == 0){
                $error_pramas[] = '_name';
            }
            
            foreach($input['info']['_name'] as $key => $val){
                
                //預設語系
                if($key == $lang_id){
                        
                    $rules = [
                        'string' => 'required|regex:/^[\p{L}0-9\s]+$/u|max:20',
                    ];
                }else{
                    $rules = [
                        'string' => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:20',
                    ];
                }
                
                
                $validator = Validator::make(['string' => $val['name']], $rules);
                
                if ($validator->fails()) {
                    // 驗證失敗，執行相應的操作
                    $errors = $validator->errors();
                    
                    if($val['name']){
                        $error_pramas[] = 'name_'.$key.'_length';
                    }else{
                        $error_pramas[] = 'name_'.$key;
                    }
                    
                }
                
                if($val['name'] != null){
                    
                    $FeaturedData = $this->featuredService->getDataByName($val['name'],$lang_id,$input['id']);
                
                    if($FeaturedData['status']){
                        
                        if($input['id'] != $FeaturedData['data']['id']){
                            $error_pramas[] = 'name_repeat';
                        }
                        
                    }
                }
            }
            
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $result = $this->featuredService->updateData($input['id'],$input['info'],$input['ary_featured'],$input['ary_featured_new']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'updateData', 'data' => $result['data'], 'ary_featured' => $result['ary_featured'] ,'ary_featured_new' => $result['ary_featured_new'],'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Featured/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function changeLife(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input , [
            'id'            => 'required',
            'type'          => 'required|numeric',
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $result = $this->featuredService->changeLife($input['id'],$input['type']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'changeLife', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Featured/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
        
    }
    
    public function deleteData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input , [
            'id'            => 'required',
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $result = $this->featuredService->deleteData($input['id']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'deleteData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Featured/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function changeDetailLife(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input , [
            'id'            => 'required',
            'type'          => 'required|numeric',
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $result = $this->featuredService->changeDetailLife($input['id'],$input['type']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'changeDetailLife', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Featured/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
        
    }
    
    public function deleteDetailLife(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input , [
            'id'            => 'required',
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $result = $this->featuredService->deleteDetailLife($input['id']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'deleteDetailLife', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Featured/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
}