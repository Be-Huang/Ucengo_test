<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\{ProductService,ReviewService,LanguagesService};

use Validator;
use Auth;
use DB;
use Log;
use Storage;

class ReviewController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public ProductService $productService,
        public ReviewService $reviewService,
        public LanguagesService $languagesService
    )
    {
        parent::__construct();
        $this->base_url = url('/');
        $this->AuthData = Auth::guard('admin')->user();
        
    }
    
    public function getInfo(Request $request){
        
        $input = $request->all();
        
        $productInfo = $this->productService->getDataByProductNo($input['product']);
        
        if(!$productInfo['status'])
        {
            return response()->json($productInfo);
        }
        
        $array = [];
        $array = $input;
        $array['p_id'] = $productInfo['data']['id'];
        
        $result = $this->reviewService->showEvaluate($array);
        
        return response()->json($result);
    }
    
    public function saveData(Request $request){
        
        $input = $request->all();
        
        $msg = [];
        
        $check_val = Validator::make( $input['reviewData'] , [
            'o_id'              => 'required|numeric|min:0|not_in:0',
            'p_id'              => 'required|numeric|min:0|not_in:0',
            'star_rating'       => 'required|numeric',
            'review'            => 'required|regex:/^[\p{L}0-9\s]+$/u|max:50',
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
            return response()->json([ 'type' => "Vali-bad", 'core_msg' => $msg]);
        }
        
        $AuthData = Auth::guard('user')->user();
        
        // $AuthData['id'] = 1;
        $input['reviewData']['m_id'] = $AuthData['id'];
        $input['reviewData']['review_time'] = date('Y-m-d H:i:s');
        
        $result = $this->reviewService->saveData($input['reviewData']);
        
        if($result['status'])
        {
            $secret = array( 'function' => 'saveData', 'status' => $result['status'], 'data' => $input['reviewData'], 'datetime' => date("Y-m-d H:i:s"));
        
            $filename = "Logs/User/Review/Log_".date("Y-m-d");
            cxcore_logs(public_path($filename), print_r( $secret, 1 ));
        }
        
        return response()->json($result);
    }
}