<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\ProductService;

use Validator;
use Auth;
use DB;
use Log;
use Storage;
use Session;

class ProductController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public ProductService $productService
    )
    {
        parent::__construct();
        $this->base_url = url('/');
        // $this->AuthData = Auth::guard('users')->user();
        
    }
    
    public function getInfo(Request $request){
        
        $input = $request->all();
        
        $result = $this->productService->getFrontInfo($input['product']);
        
        return response()->json($result);
    }
    
    public function getDataByAttrId(Request $request){
        
        $input = $request->all();
        
        $result = $this->productService->getDataByAttrId($input['attr_id']);
        
        return response()->json($result);
    }
}