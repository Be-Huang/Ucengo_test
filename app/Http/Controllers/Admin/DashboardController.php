<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\DashboardService;

use Validator;
use Auth;
use DB;
use Log;
use Storage;

class DashboardController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public DashboardService $dashboardService
    )
    {
        parent::__construct();
        $this->base_url = url('/');
        $this->AuthData = Auth::guard('admin')->user();
        
    }
    
    public function getData(Request $request){
        
        $input = $request->all();
        
        $result = $this->dashboardService->getData();
        
        return response()->json($result);
    }
}