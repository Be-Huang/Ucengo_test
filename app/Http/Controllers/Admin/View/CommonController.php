<?php

namespace App\Http\Controllers\Admin\View;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Admin\ViewController;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Route;

use Log;

class CommonController extends ViewController
{
    function __construct(){
        parent::__construct();
    }
    
    
    public function dashboard(Request $request){
        $_view = "admin.dashboard";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function category(Request $request){
        $_view = "admin.category.list";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function category_create(Request $request){
        $_view = "admin.category.create";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function category_info(Request $request){
        $_view = "admin.category.info";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['id'] = $input['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function member(Request $request){
        $_view = "admin.member.list";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function member_info(Request $request){
        $_view = "admin.member.info";
        
        $input = $request->all();
        
        $parameter = array();
        
        $parameter['id'] = $input['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function products(Request $request){
        $_view = "admin.product.list";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function product_create(Request $request){
        $_view = "admin.product.create";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function product_info(Request $request){
        $_view = "admin.product.info";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['product'] = $input['product'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function product_calculation(Request $request){
        $_view = "admin.product.calculation";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['product'] = $input['product'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function featuredList(Request $request){
        $_view = "admin.featured.list";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function featuredCreate(Request $request){
        $_view = "admin.featured.create";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function featuredInfo(Request $request){
        $_view = "admin.featured.info";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['id'] = $input['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function orders(Request $request){
        $_view = "admin.order.list";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function order_info(Request $request){
        $_view = "admin.order.info";
        
        $input = $request->all();
        
        $parameter = array();
        
        $modOrder = new \App\Models\Mod_Order();
        
        $order_info = $modOrder->getDataByOrderNO($input['id']);
        
        $parameter['id'] = $order_info['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function installment(Request $request){
        $_view = "admin.installment.list";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function installment_info(Request $request){
        $_view = "admin.installment.info";
        
        $input = $request->all();
        
        $parameter = array();
        
        $modInstallment = new \App\Models\Mod_Installment();
        
        $order_info = $modInstallment->getDataByOrderNO($input['id']);
        
        $parameter['id'] = $order_info['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function overdue(Request $request){
        $_view = "admin.installment.overdue";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function returns(Request $request){
        $_view = "admin.returns.list";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function returns_info(Request $request){
        $_view = "admin.returns.info";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['id'] = $input['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function delivery_info(Request $request){
        $_view = "admin.delivery.info";
        
        $input = $request->all();
        
        $parameter = array();
        
        $input['id'] = 1;
        
        $parameter['id'] = $input['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function delivery_service(Request $request){
        $_view = "admin.delivery.service";
        
        $input = $request->all();
        
        $parameter = array();
        
        $input['id'] = 1;
        
        $parameter['id'] = $input['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function delivery_serviceCreate(Request $request){
        $_view = "admin.delivery.service_create";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function delivery_serviceInfo(Request $request){
        $_view = "admin.delivery.service_info";
        
        $input = $request->all();
        
        $parameter = array();
        
        $parameter['id'] = $input['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function disclaimer_contract(Request $request){
        $_view = "admin.contract.disclaimer";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function trade_contract(Request $request){
        $_view = "admin.contract.trade";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function installment_contract(Request $request){
        $_view = "admin.contract.installment";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function privacy_contract(Request $request){
        $_view = "admin.contract.privacy";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function return_contract(Request $request){
        $_view = "admin.contract.return";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function coupon(Request $request){
        $_view = "admin.coupon.list";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function coupon_create(Request $request){
        $_view = "admin.coupon.create";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function coupon_info(Request $request){
        $_view = "admin.coupon.info";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['id'] = $input['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function discount(Request $request){
        $_view = "admin.discount.list";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function discount_create(Request $request){
        $_view = "admin.discount.create";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function discount_info(Request $request){
        $_view = "admin.discount.info";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['id'] = $input['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function review(Request $request){
        $_view = "admin.review.list";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function review_info(Request $request){
        $_view = "admin.review.info";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['id'] = $input['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function announcement(Request $request){
        $_view = "admin.announcement.list";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function announcement_create(Request $request){
        $_view = "admin.announcement.create";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function announcement_info(Request $request){
        $_view = "admin.announcement.info";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['id'] = $input['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function contact(Request $request){
        $_view = "admin.contact.list";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function contact_info(Request $request){
        $_view = "admin.contact.info";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['id'] = $input['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function attributes(Request $request){
        $_view = "admin.attribute.list";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function attribute_create(Request $request){
        $_view = "admin.attribute.create";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function attribute_info(Request $request){
        $_view = "admin.attribute.info";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['id'] = $input['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function languages(Request $request){
        $_view = "admin.languages.list";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function language_create(Request $request){
        $_view = "admin.languages.create";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function language_info(Request $request){
        $_view = "admin.languages.info";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['id'] = $input['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function carousel(Request $request){
        $_view = "admin.carousel.list";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function carousel_create(Request $request){
        $_view = "admin.carousel.create";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function carousel_info(Request $request){
        $_view = "admin.carousel.info";
        
        $input = $request->all();
        
        $parameter = array();
        
        $modCarousel = new \App\Models\Mod_Carousel();
        
        $carousel_info = $modCarousel->getDataByCustomizeID($input['id']);
        
        $parameter['id'] = $carousel_info['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function banner_info(Request $request){
        $_view = "admin.banner.info";
        
        $input = $request->all();
        
        $parameter = array();
        
        $input['id'] = 1;
        
        $parameter['id'] = $input['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function system_info(Request $request){
        $_view = "admin.system.info";
        
        $input = $request->all();
        
        $parameter = array();
        
        $input['id'] = 1;
        
        $parameter['id'] = $input['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function system_wallet(Request $request){
        $_view = "admin.system.wallet";
        
        $input = $request->all();
        
        $parameter = array();
        
        $input['id'] = 1;
        
        $parameter['id'] = $input['id'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function TestProductList(Request $request){
        $_view = "admin.test.list";
        
        $input = $request->all();
        
        $parameter = array();
        
        return $this->rander($_view, $parameter);
    }
    
    public function TestProductInfo(Request $request){
        $_view = "admin.test.info";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['product'] = $input['product'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function TestOrderInfo(Request $request){
        $_view = "admin.test.orderInfo";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['order_no'] = $input['order'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function TestOrderContact(Request $request){
        $_view = "admin.test.orderContact";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['order_no'] = $input['order'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function TestOrderUpload(Request $request){
        $_view = "admin.test.orderUpload";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['order_no'] = $input['order'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function TestOrderSign(Request $request){
        $_view = "admin.test.orderSign";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['order_no'] = $input['order'];
        
        return $this->rander($_view, $parameter);
    }
    
    public function TestOrderCheck(Request $request){
        $_view = "admin.test.orderCheck";
        
        $input = $request->all();
        
        $parameter = array();
        $parameter['order_no'] = $input['order'];
        
        return $this->rander($_view, $parameter);
    }
}