<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Route;

use Auth;
use Log;
use App;
use Session;


class ViewController extends Controller
{
    
    function __construct(){
        
    }
    
    public function rander( $view="" , $TPL=array()  ){
        
        $AuthData = Auth::guard('admin')->user();
        
        $aView['TPL'] = $TPL;
        
        if(!$AuthData){
            $AuthData['name'] = null;
        }
        
        $aView['BASE_TPL'] = array();
        $aView['BASE_TPL']['user'] = $AuthData['name'];
        return View::make($view, $aView);
    }
    
}
