<?php

namespace App\Http\Controllers\User;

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
    
}