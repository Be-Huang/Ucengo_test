<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\LanguagesService;

use Validator;
use Auth;
use DB;
use Log;
use Storage;

class LanguagesController extends Controller
{
    use HasFactory;
    
    public function __construct(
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
            'code'          => 'nullable|regex:/^[\p{L}0-9\s]+$/u|max:2',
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
        
        $result = $this->languagesService->getDataByPaginate($search);
        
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
        
        $result = $this->languagesService->getInfo($input['id']);
        
        return response()->json($result);
    }
    
    public function saveData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input['info'] , [
            'name'          => 'required|regex:/^[\p{L}0-9\s]+$/u|max:20',
            'code'          => 'required|max:2',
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
        
        $LangData = $this->languagesService->getDataByName($input['info']['name']);
        
        if($LangData['status']){
            
            if($LangData['data']['is_delete'] == 1){
                
                $ary_update = [];
                $ary_update['id'] = $LangData['data']['id'];
                $ary_update['is_delete'] = 0;
                
                $result = $this->languagesService->updateData($ary_update);
                
                if($result['status']){
            
                    $secret = array( 'function' => 'updateDataBySave', 'data' => $ary_update, 'datetime' => date("Y-m-d H:i:s"));
                
                    $filename = "Logs/Admin/Languages/Log_".date("Y-m-d");
                    cxcore_logs(public_path($filename), print_r( $secret, 1 ));
                }
                
                return response()->json($result);
            }
            
            $error_pramas[] = 'name_repeat';
        }
        
        $_LangData = $this->languagesService->getDataByCode($input['info']['code']);
        
        if($_LangData['status']){
            $error_pramas[] = 'code_repeat';
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg, 'message' => '格式有誤']);
        }
        
        $result = $this->languagesService->saveData($input['info']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'saveData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Carousel/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
        
    }
    
    public function updateData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input['info'] , [
            'name'          => 'required|regex:/^[\p{L}0-9\s]+$/u|max:20',
            'code'          => 'required|max:2',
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
        
        $LangData = $this->languagesService->getDataByName($input['info']['name']);
        
        if($LangData['status']){
            
            if($LangData['data']['id'] != $input['info']['id']){
                $error_pramas[] = 'name_repeat';
            }
        }
        
        $_LangData = $this->languagesService->getDataByCode($input['info']['code']);
        
        if($_LangData['status']){
            if($_LangData['data']['id'] != $input['info']['id']){
                $error_pramas[] = 'code_repeat';
            }
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json([ 'type' => "Vali-bad", 'core_msg' => $msg]);
        }
        
        $result = $this->languagesService->updateData($input['info']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'updateData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Languages/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
    public function changeLife(Request $request){
        
        $input = $request->all();
        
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
        
        $result = $this->languagesService->changeLife($input['id'],$input['type']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'changeLife', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Languages/Log_".date("Y-m-d");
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
        
        $result = $this->languagesService->deleteData($input['id']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'deleteData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Languages/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
        
    }
}