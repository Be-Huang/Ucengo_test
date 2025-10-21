<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\{CategoryService,LanguagesService};

use Validator;
use Auth;
use DB;
use Log;
use Storage;

class CategoryController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public CategoryService $categoryService,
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
            'title'         => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:20',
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
        
        $result = $this->categoryService->getDataByPaginate($search);
        
        return response()->json($result);
    }
    
    public function _getData(Request $request){
        
        $input = $request->all();
        
        $result = $this->categoryService->_getData();
        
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
        
        $result = $this->categoryService->getInfo($input['id']);
        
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
        
        if(isset($input['ary_name'])){
            
            if($input['ary_name'][0]['name'] == ''){ //未設置中文名稱
                $error_pramas[] = 'name';
            }
            
            $ary_lang = $this->languagesService->getDataByMain();
        
            if(!$ary_lang['status']){
                return response()->json($ary_lang);
            }
            
            $LangData['id'] = $ary_lang['data']['id'];
            
            foreach($input['ary_name'] as $key => $val){
                
                //預設語系
                if($val['lang'] == $LangData['id']){
                        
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
                        $error_pramas[] = 'name_'.$val['lang'].'_length';
                    }else{
                        $error_pramas[] = 'name_'.$val['lang'];
                    }
                    
                }
                
                if($val['lang'] == $LangData['id']){
                
                    $CategoryData = $this->categoryService->getCategoryName($val['name'],$val['lang']); //檢查名稱有無重複(預設語系)
                    
                    if($CategoryData['status']){
                        $error_pramas[] = 'name_repeat';
                    }
                }
            }
            
        }
        
        if(isset($input['ary_new_category_detail'])){
            
            foreach($input['ary_new_category_detail'] as $key => $val){
                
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
                    if($k == $LangData['id']){
                        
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
                    
                    if($item != ''){
                        $CategoryDetailData = $this->categoryService->getCategoryDetailName($item,$k);
                
                        if($CategoryDetailData['status']){
                            $error_pramas[] = $key.'_new_repeat_'.$k;
                        }
                    }
                }
                
                foreach($val['detail'] as $k => $item){
                    
                    foreach($item['value'] as $_k => $_item){
                        
                        //預設語系
                        if($_k == $LangData['id']){
                            
                            $rules = [
                                'string' => 'required|regex:/^[\p{L}0-9\s]+$/u|max:10',
                            ];
                        }else{
                            $rules = [
                                'string' => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:10',
                            ];
                        }
                        
                        $validator = Validator::make(['string' => $_item], $rules);
                
                        if ($validator->fails()) {
                            // 驗證失敗，執行相應的操作
                            $errors = $validator->errors();
                            
                            if($item){
                                $error_pramas[] = $key.'_new_detail_attr_'.$k.'_length';
                            }else{
                                $error_pramas[] = $key.'_new_detail_attr_'.$k;
                            }
                            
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
        
        $result = $this->categoryService->saveData($input['info'],$input['ary_name'],$input['ary_new_category_detail']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'saveData', 'data' => $result['data'], 'ary_name' => $result['ary_name'], 'ary_new_category_detail' => $result['ary_new_category_detail'],'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Category/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function updateData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input['info'] , [
            'id'            => 'required|numeric',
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
        
        $LangData['id'] = $ary_lang['data']['id'];
        
        if(isset($input['ary_name'])){
            
            if($input['ary_name'][0]['name'] == ''){ //未設置中文名稱
                $error_pramas[] = 'name';
            }
            
            foreach($input['ary_name'] as $key => $val){
                
                //預設語系
                if($val['lang'] == $LangData['id']){
                        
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
                        $error_pramas[] = 'name_'.$val['lang'].'_length';
                    }else{
                        $error_pramas[] = 'name_'.$val['lang'];
                    }
                    
                }
                
                if($val['name'] != null){
                    $CategoryData = $this->categoryService->getCategoryName($val['name'],$val['lang'],$input['info']['id']); //檢查名稱有無重複(預設語系)
                        
                    if($CategoryData['status']){
                        $error_pramas[] = 'name_repeat';
                    }
                }
                
            }
            
        }
        
        if(isset($input['ary_category_detail'])){
            
            foreach($input['ary_category_detail'] as $key => $val){
                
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
                    if($k == $LangData['id']){
                        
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
                    
                    $CategoryDetailData = $this->categoryService->getCategoryDetailName($item,$k,$input['info']['id'],$val['id']);
            
                    if($CategoryDetailData['status']){
                        $error_pramas[] = $key.'_repeat_'.$k;
                    }
                }
                
                foreach($val['detail'] as $k => $item){
                    
                    foreach($item['value'] as $_k => $_item){
                        
                        //預設語系
                        if($_k == $LangData['id']){
                            
                            $rules = [
                                'string' => 'required|regex:/^[\p{L}0-9\s]+$/u|max:10',
                            ];
                        }else{
                            $rules = [
                                'string' => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:10',
                            ];
                        }
                        
                        $validator = Validator::make(['string' => $_item], $rules);
                
                        if ($validator->fails()) {
                            // 驗證失敗，執行相應的操作
                            $errors = $validator->errors();
                            
                            if($item){
                                $error_pramas[] = $key.'_detail_attr_'.$k.'_length';
                            }else{
                                $error_pramas[] = $key.'_detail_attr_'.$k;
                            }
                            
                        }
                    }
                }
            }
        }
        
        if(isset($input['ary_new_category_detail'])){
            
            foreach($input['ary_new_category_detail'] as $key => $val){
                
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
                    if($k == $LangData['id']){
                        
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
                    
                    if($item != ''){
                    
                        $CategoryDetailData = $this->categoryService->getCategoryDetailName($item,$k,$input['info']['id']);
                
                        if($CategoryDetailData['status']){
                            $error_pramas[] = $key.'_new_repeat_'.$k;
                        }
                    }
                }
                
                foreach($val['detail'] as $k => $item){
                    
                    foreach($item['value'] as $_k => $_item){
                        
                        //預設語系
                        if($_k == $LangData['id']){
                            
                            $rules = [
                                'string' => 'required|regex:/^[\p{L}0-9\s]+$/u|max:10',
                            ];
                        }else{
                            $rules = [
                                'string' => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:10',
                            ];
                        }
                        
                        $validator = Validator::make(['string' => $_item], $rules);
                
                        if ($validator->fails()) {
                            // 驗證失敗，執行相應的操作
                            $errors = $validator->errors();
                            
                            if($item){
                                $error_pramas[] = $key.'_new_detail_attr_'.$k.'_length';
                            }else{
                                $error_pramas[] = $key.'_new_detail_attr_'.$k;
                            }
                            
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
        
        $result = $this->categoryService->updateData($input['info'],$input['ary_name'],$input['ary_category_detail'],$input['ary_new_category_detail']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'updateData', 'data' => $result['data'], 'ary_name' => $result['ary_name'], 'ary_new_category_detail' => $result['ary_new_category_detail'],'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Category/Log_".date("Y-m-d");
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
        
        $result = $this->categoryService->changeLife($input['id'],$input['type']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'changeLife', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Category/Log_".date("Y-m-d");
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
        
        $result = $this->categoryService->deleteData($input['id']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'deleteData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Category/Log_".date("Y-m-d");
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
        
        $result = $this->categoryService->changeDetailLife($input['id'],$input['type']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'changeDetailLife', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Category/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function deleteDetailData(Request $request){
        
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
        
        $result = $this->categoryService->deleteDetailData($input['id']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'deleteDetailData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Category/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
        
    }
    
    public function changeDetailInfoLife(Request $request){
        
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
        
        $result = $this->categoryService->changeDetailInfoLife($input['id'],$input['type']);
        
        return response()->json($result);
    }
    
    public function deleteDetailInfoData(Request $request){
        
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
        
        $result = $this->categoryService->deleteDetailInfoData($input['id']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'deleteDetailInfoData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Category/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
        
    }
    
}