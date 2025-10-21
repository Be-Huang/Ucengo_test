<?php

namespace App\Http\Controllers\User;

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
        
        $this->modLanguages = new \App\Models\Mod_Languages();
        $this->modCategory = new \App\Models\Mod_Category();
        $this->modCategoryName = new \App\Models\Mod_CategoryName();
        $this->modCategoryDetail = new \App\Models\Mod_CategoryDetail();
        $this->modCategoryDetailName = new \App\Models\Mod_CategoryDetailName();
        $this->modCart = new \App\Models\Mod_Cart();
        
        $AuthData = [];
        $cart_count = 0;
        
        if (Auth::guard('user')->check()) {
            $AuthData = Auth::guard('user')->user();
            $m_id = $AuthData['id'];
            $ary_cart = $this->modCart->getDataByMember($m_id);
            $cart_count = count($ary_cart);
        }
        
        if(!array_key_exists('page',$TPL)){
            $TPL['page'] = '';
        }
        
        $aView['TPL'] = $TPL;
        
        if(!$AuthData){
            $AuthData['name'] = null;
        }
        
        $MainLang = $this->modLanguages->getDataByMain();
        
        if(Session::has('user_lang')){
            $search['lang_id'] = Session::get('user_lang');
        }else{
            $search['lang_id'] = $MainLang['id'];
            Session::put('user_lang', $MainLang['id']);
        }
        
        $CategoryList = $this->modCategory->_getData($search);
        $Languages = $this->modLanguages->_getData();
        
        foreach ($CategoryList as $k => $value) {  
            
            $ary_name = $this->modCategoryName->_getDataByLangId($search['lang_id'],$value['id']);
            
            if(!$ary_name){
                
                $ary_name = $this->modCategoryName->_getDataByLangId($MainLang['id'],$value['id']);
            }
            
            $CategoryList[$k]['name'] = $ary_name['name']; 
            
            $search['c_id'] = $value['id'];
            $search['identity'] = 'admin';
            $CategoryDetail = $this->modCategoryDetail->_getData($search);
            
            if(!$CategoryDetail){
                $CategoryList[$k]['detail'] = new \stdClass();
            }else{
                $CategoryList[$k]['detail'] = $CategoryDetail;
            }
            
        }
        
        $LangData = $this->modLanguages->getDataByID($search['lang_id']);
        
        // $show = false;
        
        // if(Route::currentRouteName() == 'User.view.product' || Route::currentRouteName() == 'User.view.account' || Route::currentRouteName() == 'User.view.order' ||  Route::currentRouteName() == 'User.view.payhistory'){
        //     $show = true;
        // }
        
        $aView['BASE_TPL'] = array();
        $aView['BASE_TPL']['user'] = $AuthData['name'];
        $aView['BASE_TPL']['CategoryList'] = $CategoryList;
        $aView['BASE_TPL']['Languages'] = $Languages;
        $aView['BASE_TPL']['useLang'] = $LangData['name'];
        $aView['BASE_TPL']['useLangCode'] = $LangData['code'];
        $aView['BASE_TPL']['view'] = Route::currentRouteName();
        $aView['BASE_TPL']['badge'] = $cart_count;
        $aView['BASE_TPL']['loginUrl'] = config("app.kycloginUrl");
        $aView['BASE_TPL']['ethereum_usdt_contract'] = config("app.ethereum_usdt_contract");
        $aView['BASE_TPL']['tron_usdt_contract'] = config("app.tron_usdt_contract");
        $aView['BASE_TPL']['ethereum_transaction_url'] = config("app.ethereum_transaction_url");
        $aView['BASE_TPL']['tron_transaction_url'] = config("app.tron_transaction_url");
        $aView['BASE_TPL']['net'] = config("app.net");
        
        // $aView['BASE_TPL']['show'] = $show;
        
        return View::make($view, $aView);
    }
    
}
