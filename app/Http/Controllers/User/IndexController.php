<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\IndexService;

use Validator;
use Auth;
use DB;
use Log;
use Storage;
use Session;

class IndexController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public IndexService $indexService
    )
    {
        parent::__construct();
        $this->base_url = url('/');
        // $this->AuthData = Auth::guard('admin')->user();
        
    }
    
    public function getData(Request $request){
        
        $result = $this->indexService->getData();
        
        return response()->json($result);
    }
    
}