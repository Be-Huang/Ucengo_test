<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\{ReturnService,LanguagesService};

use Validator;
use Auth;
use DB;
use Log;
use Storage;

class ReturnController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public ReturnService $returnService,
        public LanguagesService $languagesService
    )
    {
        parent::__construct();
        $this->base_url = url('/');
        $this->AuthData = Auth::guard('admin')->user();
        
    }
    
    public function getReturnData(Request $request){
        
        $input = $request->all();
        
        $AuthData = Auth::guard('user')->user();
        
        // $AuthData['id'] = 1;
        $input['m_id'] = $AuthData['id'];
        
        $result = $this->returnService->getReturnData($input);
        
        return response()->json($result);
    }
    
    public function saveReturnData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        
        if($input['info']['return_type'] == 6){
            
            $check_val = Validator::make( $input['info'] , [
                'order_no'              => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                'return_type'           => 'required|max:2',
                'reason'                => 'required|regex:/^[\p{L}0-9\s.]+$/u',
                'delivery_freight'      => 'required|max:2',
                'shipping_no'           => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20'
            ]);
        }else{
            
            $check_val = Validator::make( $input['info'] , [
                'order_no'              => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20',
                'return_type'           => 'required|max:2',
                'delivery_freight'      => 'required|max:2',
                'shipping_no'           => 'required|regex:/^[\p{L}0-9\s.]+$/u|max:20'
            ]);
        }
        
        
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
            return response()->json([ 'type' => "Vali-bad", 'core_msg' => $msg]);
        }
        
        $AuthData = Auth::guard('user')->user();
        
        // $AuthData['id'] = 1;
        $input['m_id'] = $AuthData['id'];
        
        $result = $this->returnService->saveReturnData($input['info']);
        
        if($result['status'])
        {
            $secret = array( 'function' => 'saveReturnData', 'status' => $result['status'], 'data' => $input['info'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/User/Return/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
    
}