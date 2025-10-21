<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Redirect;

use App\Services\CartService;

use Validator;
use Auth;
use DB;
use Log;
use Storage;
use Session;

class CartController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public CartService $cartService
    )
    {
        parent::__construct();
        $this->base_url = url('/');
        // $this->AuthData = Auth::guard('admin')->user();
        
    }
    
    public function getData(Request $request){
        
        $input = $request->all();
        
        $result = $this->cartService->getData($input);
        
        return response()->json($result);
    }
    
    public function getInfo(Request $request){
        
        $input = $request->all();
        
        $AuthData = Auth::guard('user')->user();
        
        // $AuthData['id'] = 1;
        $input['m_id'] = $AuthData['id'];
        
        $result = $this->cartService->getInfo($input);
        
        return response()->json($result);
    }
    
    public function updateData(Request $request){
        
        $input = $request->all(); 
        
        $check_val = Validator::make( $input['info'] , [
            'id'                    => 'required|numeric',
            'quantity'              => 'required|numeric',
        ]);
        
        $msg = [];
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        if (!Auth::guard('user')->check()) 
        {
            $error_pramas[] = 'not_logged_in';
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json([ 'status' => false, 'type' => "Vali-bad", 'core_msg' => $msg]);
        }
        
        $result = $this->cartService->updateData($input['info']);
        
        if($result['status']){
            
            $secret = array( 'function' => 'updateData', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
            
            $filename = "Logs/User/Cart/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
            
        }
        
        return response()->json($result);
    }
    
    public function addCart(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        $check_val = Validator::make( $input['info'] , [
            'chain'             => 'required',
            'symbol'            => 'required',
            '_price'            => 'required|numeric',
            'quantity'          => 'required|numeric',
            'fee'               => 'required|numeric|min:0|between:0,9999999',
            'fee_type'          => 'required|max:2',
            'insurance'         => 'required|numeric|min:0',
            'shipping_fee'      => 'required|numeric|min:0',
            
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        $_check_val = Validator::make( $input['periodData'] , [
            'period'            => 'required|numeric|min:0',
            'interest'          => 'required|numeric|min:0',
            'interest_type'     => 'required|max:2',
            'monthly_pay'       => 'required|numeric|min:0',
            'down_payment'      => 'required|numeric|min:0',
            'total'             => 'required|numeric|min:0',
        ]);
        
        if ( $_check_val->fails() )
        {
            $errors = $_check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        // 庫存不足
        if($input['info']['stock'] < $input['info']['quantity'])
        {
            $error_pramas[] = 'insufficient_stock';
        }
        
        if (!Auth::guard('user')->check()) 
        {
            $error_pramas[] = 'not_logged_in';
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json([ 'status' => false, 'type' => "Vali-bad", 'core_msg' => $msg]);
        }
        
        $AuthData = Auth::guard('user')->user();
        
        // $AuthData['id'] = 1;
        $input['m_id'] = $AuthData['id'];
        
        $result = $this->cartService->addCart($input);
        
        if($result['status']){
            
            $secret = array( 'function' => 'addCart', 'data' => $result['data'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/User/Cart/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
            
        }
        
        return response()->json($result);
    }
    
    public function deleteCart(Request $request){
        
        $input = $request->all();
        
        $AuthData = Auth::guard('user')->user();
        
        // $AuthData['id'] = 1;
        $input['m_id'] = $AuthData['id'];
        
        $msg = [];
        $check_val = Validator::make( $input , [
            'chain'             => 'required',
            
        ]);
        
        $error_pramas = [];
        
        if ( $check_val->fails() )
        {
            $errors = $check_val->errors()->toArray();
            foreach($errors as $k => $error){
                $error_pramas[] = $k;
            }
            
        }
        
        if (!Auth::guard('user')->check()) 
        {
            $error_pramas[] = 'not_logged_in';
        }
        
        if($error_pramas){
            $messages = $check_val->messages();
            $msg['core_type'] = "bad-params";
            $msg['core_msg'] = $error_pramas;
            return response()->json(['status' => false, 'type' => "Vali-bad", 'core_msg' => $msg]);
        }
        
        $result = $this->cartService->deleteData($input);
        
        if($result['status']){
            
            $secret = array( 'function' => 'deleteCart', 'm_id' => $AuthData['id'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/User/Cart/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
            
        }
        
        return response()->json($result);
    }
}