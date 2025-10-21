<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\{AttributeService,LanguagesService};

use Validator;
use Auth;
use DB;
use Log;
use Storage;

class AttributeController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public AttributeService $attributeService,
        public LanguagesService $languagesService
    )
    {
        parent::__construct();
        $this->AuthData = Auth::guard('admin')->user();
        
    }
    
    public function getData(Request $request){
        
        $input = $request->all();
        $search = $input['search'];
        
        $msg = [];
        $check_val = Validator::make( $search , [
            'name'          => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:20',
            'is_life'       => 'numeric',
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
        
        $result = $this->attributeService->getDataByPaginate($search,30);
        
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
        
        // 獲取規格資訊
        $ary_info = $this->attributeService->getInfo($input['id']);
        
        if(!$ary_info['status']){
            return response()->json($ary_info);
        }
        
        // 獲取規格名稱
        $ary_InfoName = $this->attributeService->getNameByAttrID($input['id']);
        
        if(!$ary_InfoName['status']){
            return response()->json($ary_InfoName);
        }
        
        // 獲取規格屬性
        $ary_Detail = $this->attributeService->getDetailByAttrID($input['id']);
        
        if(!$ary_Detail['status']){
            return response()->json($ary_Detail);
        }
        
        // 獲取屬性名稱
        $ary_DetailName = $this->attributeService->getDetailNameByAttrID($input['id']);
        
        if(!$ary_DetailName['status']){
            return response()->json($ary_DetailName);
        }
        
        // 獲取語系
        $ary_lang = $this->languagesService->_getData();
        
        if(!$ary_lang['status']){
            return response()->json($ary_lang);
        }
        
        return response()->json(['status' => 'success' ,'Info' => $ary_info['Info'] ,'Detail' => $ary_Detail['data'] ,'Info_name' => $ary_InfoName['data'] ,'Detail_name' => $ary_DetailName['data'], 'ary_lang' => $ary_lang['data']]);
    }
    
    public function _getData(Request $request){
        
        $input = $request->all();
        
        $result = $this->languagesService->_getData();
        
        return response()->json($result);
    }
    
    public function getDataByAttrId(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input , [
            'attr_id'            => 'required|numeric',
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
        
        $result = $this->attributeService->getDetailByAttrID_isLife($input['attr_id']);
        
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
        
        $ary_lang = $this->languagesService->getDataByMain();
        
        if(!$ary_lang['status']){
            return response()->json($ary_lang);
        }
        
        if(isset($input['info']['_name'])){
            
            if(count($input['info']['_name']) == 0){
                $error_pramas[] = '_name';
            }
            
            foreach($input['info']['_name'] as $key => $val){
                
                //預設語系
                if($key == $ary_lang['data']['id']){
                        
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
                
                if($key == $ary_lang['data']['id']){
                
                    $AttrData = $this->attributeService->_getDataByName($val,$ary_lang['data']['id']);
            
                    if($AttrData['status']){
                        $error_pramas[] = 'name_repeat';
                    }
                }
            }
            
        }
        
        if(isset($input['ary_attribute'])){
            
            foreach($input['ary_attribute'] as $key => $val){
                
                $_check_val = Validator::make( $val , [
                    'is_life'       => 'required',
                    'is_delete'     => 'required',
                ]);
                
                if ( $_check_val->fails() )
                {
                    $errors = $check_val->errors()->toArray();
                    foreach($errors as $k => $error){
                        $error_pramas[] = $k;
                    }
                    
                }
                
                foreach($val['_name'] as $k => $item){
                    
                    //預設語系
                    if($k == $ary_lang['data']['id']){
                        
                        $rules = [
                            'string' => 'required|regex:/^[\p{L}0-9\s]+$/u|max:10',
                        ];
                    }else{
                        $rules = [
                            'string' => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:10',
                        ];
                    }
                    
                    $validator = Validator::make(['string' => $item], $rules);
                
                    if ($validator->fails()) {
                        // 驗證失敗，執行相應的操作
                        $errors = $validator->errors();
                        
                        if($item){
                            $error_pramas[] = $key.'_attr_'.$k.'_length';
                        }else{
                            $error_pramas[] = $key.'_attr_'.$k;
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
        
        $result = $this->attributeService->saveData($input['info'],$input['ary_attribute']);
        
        if($result['status']){
            $secret = array( 'function' => 'saveData', 'data' => $result['data'] ,'data_name' => $result['ary_name'], 'detail' => $result['ary_attr'],'detail_name' => $result['_ary_attr'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Attributes/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function updateData(Request $request){
        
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
                if($k == 'image' && $input['info']['image_change'] == 0){
                    continue;
                }
                $error_pramas[] = $k;
            }
            
        }
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        $ary_lang = $this->languagesService->getDataByMain();
        
        if(!$ary_lang['status']){
            return response()->json($ary_lang);
        }
        
        if(isset($input['info']['_name'])){
            
            if(count($input['info']['_name']) == 0){
                $error_pramas[] = '_name';
            }
            
            foreach($input['info']['_name'] as $key => $val){
                
                //預設語系
                if($key == $ary_lang['data']['id']){
                        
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
                
                $AttrData = $this->attributeService->_getDataByName($val,$ary_lang['data']['id'],$input['id']);
            
                if($AttrData['status']){
                    if($AttrData['data']['attr_id'] != $input['id']){
                        $error_pramas[] = 'name_repeat';
                    }
                }
            }
            
        }
        
        if(isset($input['ary_attribute'])){
            
            foreach($input['ary_attribute'] as $key => $val){
                
                $_check_val = Validator::make( $val , [
                    'is_life'       => 'required',
                    'is_delete'     => 'required',
                ]);
                
                if ( $_check_val->fails() )
                {
                    $errors = $check_val->errors()->toArray();
                    foreach($errors as $k => $error){
                        $error_pramas[] = $k;
                    }
                    
                }
                
                foreach($val['_name'] as $k => $item){
                    
                    //預設語系
                    if($k == $ary_lang['data']['id']){
                        
                        $rules = [
                            'string' => 'required|regex:/^[\p{L}0-9\s]+$/u|max:10',
                        ];
                    }else{
                        $rules = [
                            'string' => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:10',
                        ];
                    }
                    
                    $validator = Validator::make(['string' => $item], $rules);
                
                    if ($validator->fails()) {
                        // 驗證失敗，執行相應的操作
                        $errors = $validator->errors();
                        
                        if($item){
                            $error_pramas[] = $key.'_attr_'.$k.'_length';
                        }else{
                            $error_pramas[] = $key.'_attr_'.$k;
                        }
                        
                    }
                    
                    $AttrData = $this->attributeService->getDetailDataByName($item,$k,$input['id'],$val['id']);
            
                    if($AttrData['status']){
                        $error_pramas[] = $key.'_repeat_'.$k;
                    }
                }
            }
        }
        
        if(isset($input['ary_new_attribute'])){
            
            foreach($input['ary_new_attribute'] as $key => $val){
                
                $_check_val = Validator::make( $val , [
                    'is_life'       => 'required',
                    'is_delete'     => 'required',
                ]);
                
                if ( $_check_val->fails() )
                {
                    $errors = $check_val->errors()->toArray();
                    foreach($errors as $k => $error){
                        $error_pramas[] = $k;
                    }
                    
                }
                
                foreach($val['_name'] as $k => $item){
                    
                    //預設語系
                    if($k == $ary_lang['data']['id']){
                        
                        $rules = [
                            'string' => 'required|regex:/^[\p{L}0-9\s]+$/u|max:10',
                        ];
                    }else{
                        $rules = [
                            'string' => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:10',
                        ];
                    }
                    
                    $validator = Validator::make(['string' => $item], $rules);
                
                    if ($validator->fails()) {
                        // 驗證失敗，執行相應的操作
                        $errors = $validator->errors();
                        
                        if($item){
                            $error_pramas[] = $key.'_new_attr_'.$k.'_length';
                        }else{
                            $error_pramas[] = $key.'_new_attr_'.$k;
                        }
                        
                    }
                    // Log::info(print_r($item,1));
                    $AttrData = $this->attributeService->getDetailDataByName($item,$k,$input['id']);
            
                    if($AttrData['status']){
                        $error_pramas[] = $key.'_new_repeat_'.$k;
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
        
        $result = $this->attributeService->updateData($input['info'],$input['ary_attribute'],$input['ary_new_attribute'],$input['id']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'updateData', 'create' => $input['ary_new_attribute'], 'list' => $input['ary_attribute'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Attributes/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function changeLife(Request $request){
        
        $input = $request->all();
        // Log::info(print_r($input,1));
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
        
        $result = $this->attributeService->changeLife($input['id'],$input['type']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'changeLife', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Attributes/Log_".date("Y-m-d");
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
        
        $result = $this->attributeService->changeDetailLife($input['id'],$input['type']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'changeDetailLife', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Attributes/Log_".date("Y-m-d");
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
        
        $result = $this->attributeService->deleteData($input['id']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'deleteData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Attributes/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
        
    }
}