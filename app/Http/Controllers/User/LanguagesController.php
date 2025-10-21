<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Services\LanguagesService;

use Validator;
use Auth;
use DB;
use Log;
use Storage;
use Session;

class LanguagesController extends Controller
{
    use HasFactory;
    
    public function __construct(
        public LanguagesService $languagesService
    )
    {
        parent::__construct();
        $this->base_url = url('/');
        // $this->AuthData = Auth::guard('admin')->user();
        
    }
    
    public function changeLang(Request $request){
        
        $input = $request->all();
        
        if(Session::has('user_lang')){
            Session::forget('user_lang');
        }
        Session::put('user_lang',$input['lang_id']);
        
        return response()->json(['input' => $input]);
    }
    
}