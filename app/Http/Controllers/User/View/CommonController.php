<?php

namespace App\Http\Controllers\User\View;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\User\ViewController;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Route;

use Log;
use Session;
use Auth;

class CommonController extends ViewController
{
    function __construct(){
        
        parent::__construct();
        $this->base_url = url('/');
        
        $this->modCategory = new \App\Models\Mod_Category();
        $this->modCategoryName = new \App\Models\Mod_CategoryName();
        $this->modBanner = new \App\Models\Mod_Banner();
        $this->modCarousel = new \App\Models\Mod_Carousel();
        $this->modFeatured = new \App\Models\Mod_Featured();
        $this->modFeaturedDetail = new \App\Models\Mod_FeaturedDetail();
        $this->modFeaturedName = new \App\Models\Mod_FeaturedName();
        $this->modProductPeriod = new \App\Models\Mod_ProductPeriod();
        $this->modProducts = new \App\Models\Mod_Products();
        $this->modProductName = new \App\Models\Mod_ProductName();
        $this->modLanguages = new \App\Models\Mod_Languages();
        $this->modContract = new \App\Models\Mod_Contract();
    } 
    
    
    public function index(Request $request, $chain='tron'){
        $_view = "front.index";
        
        $input = $request->all();
        
        // 確保 chain 參數只有 tron 或 ethereum，如果沒有提供則默認為 tron
        $allowedChains = ['tron', 'ethereum'];
        
        if (!in_array($chain, $allowedChains)) {
            $chain = 'tron';  // 若為不允許的值，則使用預設值 'tron'
        }
        
        $parameter = array();
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function search(Request $request, $chain){
        $_view = "front.category.search";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['tag'] = '';
        $parameter['data'] = '';
        
        if(array_key_exists('tag',$input)){
            $parameter['tag'] = $input['tag'];
        }
        
        if(array_key_exists('data',$input)){
            $parameter['data'] = $input['data'];
        }
        
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function category(Request $request, $chain, $customize){
        $_view = "front.category.products";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['page'] = $customize;
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function product(Request $request, $chain, $product){
        $_view = "front.category.productinfo";
        
        $input = $request->all();
        
        $productData = $this->modProducts->getDataByProductNo($product);
        
        if(!$productData){
            abort(404);
        }
        
        $categoryData = $this->modCategory->getDataByID($productData['category_id']);
        
        if(!$categoryData){
            abort(404);
        }
        
        $parameter = array();
        $parameter['product'] = $product;
        $parameter['page'] = $categoryData['customize_id'];
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function evaluate(Request $request, $chain, $product){
        $_view = "front.category.productevaluate";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['product'] = $product;
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function cart(Request $request, $chain){
        $_view = "front.checkout.cart";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function checkout(Request $request, $chain){
        $_view = "front.checkout.info";
        
        $input = $request->all();
        
        if(Session::has('order')){
            $input['order'] = Session::get('order');
        }else{
            return $this->index($request,$chain);
        }
        
        $parameter = array();
        $parameter['order_no'] = $input['order'];
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function checksuccess(Request $request, $chain){
        $_view = "front.checkout.checksuccess";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function login(Request $request){
        
        $AuthData = Auth::guard('user')->user();
        
        if(!$AuthData){
            $AuthData['UserName'] = null;
            $AuthData['id'] = null;
        }
        
        if($AuthData['id'] == null){
            
            $_view = "user.member.login";
            
            $input = $request->all();
        
            $parameter = array();
                
            return $this->rander($_view, $parameter);
        
        }else{
            
            return redirect()->route("User.view.account");
            
        }
    }
    
    public function member(Request $request, $chain){
        $_view = "front.member.info";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['page'] = 'info';
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function order(Request $request, $chain){
        $_view = "front.member.info";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['page'] = 'order';
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function orderInfo(Request $request, $chain, $order){
        $_view = "front.member.orderInfo";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['page'] = 'order';
        $parameter['order_no'] = $order;
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function orderReturn(Request $request, $chain, $order){
        $_view = "front.member.return";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['page'] = 'order';
        $parameter['order_no'] = $order;
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function returnSuccess(Request $request, $chain){
        $_view = "front.member.returnsuccess";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['page'] = 'order';
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function orderInfo2(Request $request, $chain){
        $_view = "front.member.orderInfo2";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['page'] = 'order';
        $parameter['order_no'] = $input['order_no'];
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function payInfo(Request $request, $chain){
        $_view = "front.member.payInfo";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['order'] = $input['order'];
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function payhistory(Request $request, $chain){
        $_view = "front.member.payhistory";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['page'] = 'payhistory';
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function faq(Request $request, $chain){
        $_view = "front.page.faq";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function contact(Request $request, $chain){
        $_view = "front.page.contact";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function privacy(Request $request, $chain){
        $_view = "front.page.privacy";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function disclaimer(Request $request, $chain){
        $_view = "front.page.disclaimer";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function trade_contract(Request $request, $chain){
        $_view = "front.page.trade_contract";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
    
    public function installment_contract(Request $request, $chain){
        $_view = "front.page.installment_contract";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['chain'] = $chain;
        
        return $this->rander($_view, $parameter);
    }
}