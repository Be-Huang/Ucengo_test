<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\ContactService;

use Validator;
use Auth;
use DB;
use Log;
use Storage;

class ContactController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public ContactService $contactService
    )
    {
        parent::__construct();
        $this->base_url = url('/');
        
    }
    
    public function getData(Request $request){
        
        $result = $this->systemService->getInfo();
        
        return response()->json($result);
    }
    
    public function saveData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        
        $check_val = Validator::make( $input['info'] , [
            'name'          => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
            'email'         => 'required|email',
            'phone'         => 'nullable|digits:10',
            'content'       => 'required'
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        //檢查手機是否為09開頭
        if(substr($input['info']['phone'],0,2) != '09'){
            $error_pramas[] = "phone";
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json([ 'type' => "Vali-bad", 'core_msg' => $msg]);
        }
        
        $result = $this->contactService->saveData($input['info']);
        
        if($result['status'])
        {
            $secret = array( 'function' => 'saveData', 'status' => $result['status'], 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/User/Contact/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
}