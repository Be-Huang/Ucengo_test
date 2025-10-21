<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\CategoryService;

use Validator;
use Auth;
use DB;
use Log;
use Storage;
use Session;

class CategoryController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public CategoryService $categoryService
    )
    {
        parent::__construct();
        $this->base_url = url('/');
        // $this->AuthData = Auth::guard('admin')->user();
        
    }
    
    public function getData(Request $request){
        
        $input = $request->all();
        
        $result = $this->categoryService->getData($input);
        
        return response()->json($result);
    }
    
    public function searchData(Request $request){
        
        $input = $request->all();
        
        $result = $this->categoryService->searchData($input);
        
        return response()->json($result);
    }
}