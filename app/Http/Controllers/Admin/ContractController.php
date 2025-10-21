<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\ContractService;

use Validator;
use Auth;
use DB;
use Log;
use Storage;

class ContractController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public ContractService $contractService
    )
    {
        parent::__construct();
        $this->base_url = url('/');
        $this->AuthData = Auth::guard('admin')->user();
        
    }
    
    public function getData(Request $request){
        
        $input = $request->all();
        
        $result = $this->contractService->getInfo();
        
        return response()->json($result);
    }
    
    public function updateData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input['info'] , [
            'disclaimer_contract'       => 'required',
            'installment_contract'      => 'required',
            'trade_contract'            => 'required',
            'privacy_contract'          => 'required',
            'return_contract'          => 'required',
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
        
        $result = $this->contractService->updateData($input['info']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'updateData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/Admin/Contracts/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
        
    }
}