<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\View\CommonController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\FeaturedController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\InstallmentController;
use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\LanguagesController;
use App\Http\Controllers\Admin\CarouselController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\ContractController;
use App\Http\Controllers\Admin\SystemController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DeliveryController;
use App\Http\Controllers\Admin\DiscountController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ReturnController;
use App\Http\Controllers\Admin\DashboardController;

use App\Http\Controllers\Show\ShowController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/show',[ShowController::class, 'show'])->name('Show.view.index');
Route::get('/showCarousel',[ShowController::class, 'show_carousel'])->name('Show.view.carousel');
Route::get('/showBanner',[ShowController::class, 'show_banner'])->name('Show.view.banner');
Route::get('/showCategory',[ShowController::class, 'show_category'])->name('Show.view.category');
Route::get('/showOrder',[ShowController::class, 'show_order'])->name('Show.view.order');
Route::get('/showIns',[ShowController::class, 'show_installment'])->name('Show.view.installment');
Route::get('/showEditerImg',[ShowController::class, 'showEditerImg'])->name('Show.view.showEditerImg');

Route::get('/login', function () {
    return view('admin.login');
});

Route::get('auth', [AuthController::class, 'index'])->name('Admin.auth.index');
Route::get('auth/logout', [AuthController::class, 'logout'])->name('Admin.auth.logout');
Route::post('auth/check', [AuthController::class, 'checkLogin'])->name('Admin.auth.check');
    
Route::group(['middleware' => \App\Http\Middleware\CheckUserLevel::class . ':userAdmin'], function () {
        
    Route::get('dashboard/info',[CommonController::class, 'dashboard'])->name('Admin.view.dashboard');
        
    Route::get('category/list',[CommonController::class, 'category'])->name('Admin.view.category');
    Route::get('category/create',[CommonController::class, 'category_create'])->name('Admin.view.category_create');
    Route::get('category/info',[CommonController::class, 'category_info'])->name('Admin.view.category_info');
        
    Route::get('member/list',[CommonController::class, 'member'])->name('Admin.view.member');
    Route::get('member/info',[CommonController::class, 'member_info'])->name('Admin.view.member_info');
        
    Route::get('product/list',[CommonController::class, 'products'])->name('Admin.view.product');
    Route::get('product/create',[CommonController::class, 'product_create'])->name('Admin.view.product_create');
    Route::get('product/info',[CommonController::class, 'product_info'])->name('Admin.view.product_info');
    Route::get('product/calculation',[CommonController::class, 'product_calculation'])->name('Admin.view.product_calculation');
    Route::get('product/featuredList',[CommonController::class, 'featuredList'])->name('Admin.view.featuredList');
    Route::get('product/featuredCreate',[CommonController::class, 'featuredCreate'])->name('Admin.view.featuredCreate');
    Route::get('product/featuredInfo',[CommonController::class, 'featuredInfo'])->name('Admin.view.featuredInfo');
        
    Route::get('order/list',[CommonController::class, 'orders'])->name('Admin.view.order');
    Route::get('order/info',[CommonController::class, 'order_info'])->name('Admin.view.order_info');
        
    Route::get('installment/list',[CommonController::class, 'installment'])->name('Admin.view.installment');
    Route::get('installment/info',[CommonController::class, 'installment_info'])->name('Admin.view.installment_info');
    Route::get('installment/overdue',[CommonController::class, 'overdue'])->name('Admin.view.overdue');
    
    Route::get('returns/list',[CommonController::class, 'returns'])->name('Admin.view.returns');
    Route::get('returns/info',[CommonController::class, 'returns_info'])->name('Admin.view.returns_info');
        
    Route::get('delivery/info',[CommonController::class, 'delivery_info'])->name('Admin.view.delivery_info');
    Route::get('delivery/service',[CommonController::class, 'delivery_service'])->name('Admin.view.delivery_service');
    Route::get('delivery/service_create',[CommonController::class, 'delivery_serviceCreate'])->name('Admin.view.delivery_serviceCreate');
    Route::get('delivery/service_info',[CommonController::class, 'delivery_serviceInfo'])->name('Admin.view.delivery_serviceInfo');
        
    Route::get('discount/list',[CommonController::class, 'discount'])->name('Admin.view.discount');
    Route::get('discount/create',[CommonController::class, 'discount_create'])->name('Admin.view.discount_create');
    Route::get('discount/info',[CommonController::class, 'discount_info'])->name('Admin.view.discount_info');
        
    Route::get('coupon/list',[CommonController::class, 'coupon'])->name('Admin.view.coupon');
    Route::get('coupon/create',[CommonController::class, 'coupon_create'])->name('Admin.view.coupon_create');
    Route::get('coupon/info',[CommonController::class, 'coupon_info'])->name('Admin.view.coupon_info');
        
    Route::get('review/list',[CommonController::class, 'review'])->name('Admin.view.review');
    Route::get('review/info',[CommonController::class, 'review_info'])->name('Admin.view.review_info');
    
    Route::get('announcement/list',[CommonController::class, 'announcement'])->name('Admin.view.announcement');
    Route::get('announcement/create',[CommonController::class, 'announcement_create'])->name('Admin.view.announcement_create');
    Route::get('announcement/info',[CommonController::class, 'announcement_info'])->name('Admin.view.announcement_info');
    
    Route::get('contact/list',[CommonController::class, 'contact'])->name('Admin.view.contact');
    Route::get('contact/info',[CommonController::class, 'contact_info'])->name('Admin.view.contact_info');
        
    Route::get('contract/disclaimer',[CommonController::class, 'disclaimer_contract'])->name('Admin.view.disclaimer_contract');
    Route::get('contract/trade',[CommonController::class, 'trade_contract'])->name('Admin.view.trade_contract');
    Route::get('contract/instalment',[CommonController::class, 'installment_contract'])->name('Admin.view.installment_contract');
    Route::get('contract/privacy',[CommonController::class, 'privacy_contract'])->name('Admin.view.privacy_contract');
    Route::get('contract/return',[CommonController::class, 'return_contract'])->name('Admin.view.return_contract');
        
    Route::get('attribute/list',[CommonController::class, 'attributes'])->name('Admin.view.attribute');
    Route::get('attribute/create',[CommonController::class, 'attribute_create'])->name('Admin.view.attribute_create');
    Route::get('attribute/info',[CommonController::class, 'attribute_info'])->name('Admin.view.attribute_info');
        
    Route::get('languages/list',[CommonController::class, 'languages'])->name('Admin.view.languages');
    Route::get('languages/create',[CommonController::class, 'language_create'])->name('Admin.view.language_create');
    Route::get('languages/info',[CommonController::class, 'language_info'])->name('Admin.view.language_info');
        
    Route::get('carousel/list',[CommonController::class, 'carousel'])->name('Admin.view.carousel');
    Route::get('carousel/create',[CommonController::class, 'carousel_create'])->name('Admin.view.carousel_create');
    Route::get('carousel/info',[CommonController::class, 'carousel_info'])->name('Admin.view.carousel_info');
        
    Route::get('banner/info',[CommonController::class, 'banner_info'])->name('Admin.view.banner_info');
        
    Route::get('system/info',[CommonController::class, 'system_info'])->name('Admin.view.system_info');
    Route::get('system/wallet',[CommonController::class, 'system_wallet'])->name('Admin.view.system_wallet');
    
    Route::post('dashboard/getData',[DashboardController::class, 'getData'])->name('Admin.dashboard.getData');
        
    Route::post('category/getData',[CategoryController::class, 'getData'])->name('Admin.category.getData');
    Route::post('category/_getData',[CategoryController::class, '_getData'])->name('Admin.category._getData');
    Route::post('category/getInfo',[CategoryController::class, 'getInfo'])->name('Admin.category.getInfo');
    Route::post('category/saveData',[CategoryController::class, 'saveData'])->name('Admin.category.saveData');
    Route::post('category/updateData',[CategoryController::class, 'updateData'])->name('Admin.category.updateData');
    Route::post('category/changeLife',[CategoryController::class, 'changeLife'])->name('Admin.category.changeLife');
    Route::post('category/deleteData',[CategoryController::class, 'deleteData'])->name('Admin.category.deleteData');
    Route::post('category/changeDetailLife',[CategoryController::class, 'changeDetailLife'])->name('Admin.category.changeDetailLife');
    Route::post('category/deleteDetailData',[CategoryController::class, 'deleteDetailData'])->name('Admin.category.deleteDetailData');
    Route::post('category/changeDetailInfoLife',[CategoryController::class, 'changeDetailInfoLife'])->name('Admin.category.changeDetailInfoLife');
    Route::post('category/deleteDetailInfoData',[CategoryController::class, 'deleteDetailInfoData'])->name('Admin.category.deleteDetailInfoData');
        
    Route::post('member/getData',[MemberController::class, 'getData'])->name('Admin.member.getData');
    Route::post('member/getInfo',[MemberController::class, 'getInfo'])->name('Admin.member.getInfo');
    Route::post('member/changePw',[MemberController::class, 'changePw'])->name('Admin.member.changePw');
    Route::post('member/updateData',[MemberController::class, 'updateData'])->name('Admin.member.updateData');
        
    Route::post('product/getData',[ProductController::class, 'getData'])->name('Admin.product.getData');
    Route::post('product/_getData',[ProductController::class, '_getData'])->name('Admin.product._getData');
    Route::post('product/getInfo',[ProductController::class, 'getInfo'])->name('Admin.product.getInfo');
    Route::post('product/saveData',[ProductController::class, 'saveData'])->name('Admin.product.saveData');
    Route::post('product/updateData',[ProductController::class, 'updateData'])->name('Admin.product.updateData');
    Route::post('product/updateCalculation',[ProductController::class, 'updateCalculation'])->name('Admin.product.updateCalculation');
    Route::post('product/changeLife',[ProductController::class, 'changeLife'])->name('Admin.product.changeLife');
    Route::post('product/tinymceImg',[ProductController::class, 'tinymceImg'])->name('Admin.product.tinymceImg');
    Route::post('product/removeAttr',[ProductController::class, 'removeAttr'])->name('Admin.product.removeAttr');
    Route::post('product/deleteData',[ProductController::class, 'deleteData'])->name('Admin.product.deleteData');
    Route::post('product/deleteImage',[ProductController::class, 'deleteImage'])->name('Admin.product.deleteImage');
        
    Route::post('featured/getData',[FeaturedController::class, 'getData'])->name('Admin.featured.getData');
    Route::post('featured/_getData',[FeaturedController::class, '_getData'])->name('Admin.featured._getData');
    Route::post('featured/getInfo',[FeaturedController::class, 'getInfo'])->name('Admin.featured.getInfo');
    Route::post('featured/saveData',[FeaturedController::class, 'saveData'])->name('Admin.featured.saveData');
    Route::post('featured/updateData',[FeaturedController::class, 'updateData'])->name('Admin.featured.updateData');
    Route::post('featured/changeLife',[FeaturedController::class, 'changeLife'])->name('Admin.featured.changeLife');
    Route::post('featured/deleteData',[FeaturedController::class, 'deleteData'])->name('Admin.featured.deleteData');
    Route::post('featured/changeDetailLife',[FeaturedController::class, 'changeDetailLife'])->name('Admin.featured.changeDetailLife');
    Route::post('featured/deleteDetailLife',[FeaturedController::class, 'deleteDetailLife'])->name('Admin.featured.deleteDetailLife');
        
    Route::post('order/getData',[OrderController::class, 'getData'])->name('Admin.order.getData');
    Route::post('order/getInfo',[OrderController::class, 'getInfo'])->name('Admin.order.getInfo');
    Route::post('order/updateData',[OrderController::class, 'updateData'])->name('Admin.order.updateData');
        
    Route::post('installment/getData',[InstallmentController::class, 'getData'])->name('Admin.installment.getData');
    Route::post('installment/getInfo',[InstallmentController::class, 'getInfo'])->name('Admin.installment.getInfo');
    Route::post('installment/getOverdue',[InstallmentController::class, 'getOverdue'])->name('Admin.installment.getOverdue');
    Route::post('installment/updateData',[InstallmentController::class, 'updateData'])->name('Admin.installment.updateData');
    Route::post('installment/closeOut',[InstallmentController::class, 'closeOut'])->name('Admin.installment.closeOut');
    Route::post('installment/reviewData',[InstallmentController::class, 'reviewData'])->name('Admin.installment.reviewData');
    Route::post('installment/lateFeeData',[InstallmentController::class, 'lateFeeData'])->name('Admin.installment.lateFeeData');
        
    Route::post('attribute/getData',[AttributeController::class, 'getData'])->name('Admin.attribute.getData');
    Route::post('attribute/_getData',[AttributeController::class, '_getData'])->name('Admin.attribute._getData');
    Route::post('attribute/getInfo',[AttributeController::class, 'getInfo'])->name('Admin.attribute.getInfo');
    Route::post('attribute/getDataByAttrId',[AttributeController::class, 'getDataByAttrId'])->name('Admin.attribute.getDataByAttrId');
    Route::post('attribute/saveData',[AttributeController::class, 'saveData'])->name('Admin.attribute.saveData');
    Route::post('attribute/updateData',[AttributeController::class, 'updateData'])->name('Admin.attribute.updateData');
    Route::post('attribute/changeLife',[AttributeController::class, 'changeLife'])->name('Admin.attribute.changeLife');
    Route::post('attribute/deleteData',[AttributeController::class, 'deleteData'])->name('Admin.attribute.deleteData');
    Route::post('attribute/changeDetailLife',[AttributeController::class, 'changeDetailLife'])->name('Admin.attribute.changeDetailLife');
    
    Route::post('banner/getInfo',[BannerController::class, 'getInfo'])->name('Admin.banner.getInfo');
    Route::post('banner/updateData',[BannerController::class, 'updateData'])->name('Admin.banner.updateData');
    
    Route::post('languages/getData',[LanguagesController::class, 'getData'])->name('Admin.languages.getData');
    Route::post('languages/getInfo',[LanguagesController::class, 'getInfo'])->name('Admin.languages.getInfo');
    Route::post('languages/saveData',[LanguagesController::class, 'saveData'])->name('Admin.languages.saveData');
    Route::post('languages/updateData',[LanguagesController::class, 'updateData'])->name('Admin.languages.updateData');
    Route::post('languages/changeLife',[LanguagesController::class, 'changeLife'])->name('Admin.languages.changeLife');
    Route::post('languages/deleteData',[LanguagesController::class, 'deleteData'])->name('Admin.languages.deleteData');
        
    Route::post('carousel/getData',[CarouselController::class, 'getData'])->name('Admin.carousel.getData');
    Route::post('carousel/getInfo',[CarouselController::class, 'getInfo'])->name('Admin.carousel.getInfo');
    Route::post('carousel/saveData',[CarouselController::class, 'saveData'])->name('Admin.carousel.saveData');
    Route::post('carousel/updateData',[CarouselController::class, 'updateData'])->name('Admin.carousel.updateData');
    Route::post('carousel/changeLife',[CarouselController::class, 'changeLife'])->name('Admin.carousel.changeLife');
    Route::post('carousel/deleteData',[CarouselController::class, 'deleteData'])->name('Admin.carousel.deleteData');
        
    Route::post('delivery/getData',[DeliveryController::class, 'getData'])->name('Admin.delivery.getData');
    Route::post('delivery/getInfo',[DeliveryController::class, 'getInfo'])->name('Admin.delivery.getInfo');
    Route::post('delivery/getServiceInfo',[DeliveryController::class, 'getServiceInfo'])->name('Admin.delivery.getServiceInfo');
    Route::post('delivery/saveService',[DeliveryController::class, 'saveService'])->name('Admin.delivery.saveService');
    Route::post('delivery/updateData',[DeliveryController::class, 'updateData'])->name('Admin.delivery.updateData');
    Route::post('delivery/updateService',[DeliveryController::class, 'updateService'])->name('Admin.delivery.updateService');
    Route::post('delivery/changeLife',[DeliveryController::class, 'changeLife'])->name('Admin.delivery.changeLife');
    Route::post('delivery/deleteData',[DeliveryController::class, 'deleteData'])->name('Admin.delivery.deleteData');
        
    Route::post('discount/getData',[DiscountController::class, 'getData'])->name('Admin.discount.getData');
    Route::post('discount/_getData',[DiscountController::class, '_getData'])->name('Admin.discount._getData');
    Route::post('discount/getInfo',[DiscountController::class, 'getInfo'])->name('Admin.discount.getInfo');
    Route::post('discount/saveData',[DiscountController::class, 'saveData'])->name('Admin.discount.saveData');
    Route::post('discount/updateData',[DiscountController::class, 'updateData'])->name('Admin.discount.updateData');
    Route::post('discount/changeLife',[DiscountController::class, 'changeLife'])->name('Admin.discount.changeLife');
    Route::post('discount/deleteData',[DiscountController::class, 'deleteData'])->name('Admin.discount.deleteData');
        
    Route::post('coupon/getData',[CouponController::class, 'getData'])->name('Admin.coupon.getData');
    Route::post('coupon/_getData',[CouponController::class, '_getData'])->name('Admin.coupon._getData');
    Route::post('coupon/getInfo',[CouponController::class, 'getInfo'])->name('Admin.coupon.getInfo');
    Route::post('coupon/saveData',[CouponController::class, 'saveData'])->name('Admin.coupon.saveData');
    Route::post('coupon/updateData',[CouponController::class, 'updateData'])->name('Admin.coupon.updateData');
    Route::post('coupon/changeLife',[CouponController::class, 'changeLife'])->name('Admin.coupon.changeLife');
    Route::post('coupon/deleteData',[CouponController::class, 'deleteData'])->name('Admin.coupon.deleteData');
    Route::post('coupon/removeData',[CouponController::class, 'removeData'])->name('Admin.coupon.removeData');
        
    Route::post('review/getData',[ReviewController::class, 'getData'])->name('Admin.review.getData');
    Route::post('review/_getData',[ReviewController::class, '_getData'])->name('Admin.review._getData');
    Route::post('review/getInfo',[ReviewController::class, 'getInfo'])->name('Admin.review.getInfo');
    Route::post('review/updateData',[ReviewController::class, 'updateData'])->name('Admin.review.updateData');
    Route::post('review/changeLife',[ReviewController::class, 'changeLife'])->name('Admin.review.changeLife');
    Route::post('review/deleteData',[ReviewController::class, 'deleteData'])->name('Admin.review.deleteData');
    
    Route::post('return/getData',[ReturnController::class, 'getData'])->name('Admin.return.getData');
    Route::post('return/_getData',[ReturnController::class, '_getData'])->name('Admin.return._getData');
    Route::post('return/getInfo',[ReturnController::class, 'getInfo'])->name('Admin.return.getInfo');
    Route::post('return/updateData',[ReturnController::class, 'updateData'])->name('Admin.return.updateData');
    
    Route::post('announcement/getData',[AnnouncementController::class, 'getData'])->name('Admin.announcement.getData');
    Route::post('announcement/getInfo',[AnnouncementController::class, 'getInfo'])->name('Admin.announcement.getInfo');
    Route::post('announcement/saveData',[AnnouncementController::class, 'saveData'])->name('Admin.announcement.saveData');
    Route::post('announcement/updateData',[AnnouncementController::class, 'updateData'])->name('Admin.announcement.updateData');
    Route::post('announcement/changeLife',[AnnouncementController::class, 'changeLife'])->name('Admin.announcement.changeLife');
    Route::post('announcement/deleteData',[AnnouncementController::class, 'deleteData'])->name('Admin.announcement.deleteData');
    
    Route::post('contact/getData',[ContactController::class, 'getData'])->name('Admin.contact.getData');
    Route::post('contact/getInfo',[ContactController::class, 'getInfo'])->name('Admin.contact.getInfo');
        
    Route::post('system/getInfo',[SystemController::class, 'getInfo'])->name('Admin.system.getInfo');
    Route::post('system/updateData',[SystemController::class, 'updateData'])->name('Admin.system.updateData');
    Route::post('system/getWallet',[SystemController::class, 'getWallet'])->name('Admin.system.getWallet');
    Route::post('system/updateWallet',[SystemController::class, 'updateWallet'])->name('Admin.system.updateWallet');
        
    Route::post('contract/getData',[ContractController::class, 'getData'])->name('Admin.contract.getData');
    Route::post('contract/updateData',[ContractController::class, 'updateData'])->name('Admin.contract.updateData');
});
    