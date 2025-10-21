<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Show\ShowController;

use App\Http\Controllers\User\View\CommonController;
use App\Http\Controllers\User\CategoryController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\ProductController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\ProduceController;
use App\Http\Controllers\User\MemberController;
use App\Http\Controllers\User\LanguagesController;
use App\Http\Controllers\User\IndexController;
use App\Http\Controllers\User\InstallmentController;
use App\Http\Controllers\User\ContactController;
use App\Http\Controllers\User\ContractController;
use App\Http\Controllers\User\ReviewController;
use App\Http\Controllers\User\ReturnController;
use App\Http\Controllers\User\AuthController;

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

// Route::get('/', function () {
//     return view('welcome');
    
// });

Route::get('/show',[ShowController::class, 'show'])->name('Show.view.index');
Route::get('/showCarousel',[ShowController::class, 'show_carousel'])->name('Show.view.carousel');
Route::get('/showBanner',[ShowController::class, 'show_banner'])->name('Show.view.banner');
Route::get('/showCategory',[ShowController::class, 'show_category'])->name('Show.view.category');
Route::get('/showOrder',[ShowController::class, 'show_order'])->name('Show.view.order');
Route::get('/showIns',[ShowController::class, 'show_installment'])->name('Show.view.installment');
Route::get('/showEditerImg',[ShowController::class, 'showEditerImg'])->name('Show.view.showEditerImg');

Route::get('/', [CommonController::class, 'index']);

Route::get('/{chain?}', [CommonController::class, 'index'])
    ->name('User.view.index')
    ->where('chain', 'tron|ethereum'); // 限制只能是 tron 或 ethereum
    
Route::get('/{chain}/category/{customize}',[CommonController::class, 'category'])->name('User.view.category')->where('chain', 'tron|ethereum');
Route::get('/{chain}/product/{product}',[CommonController::class, 'product'])->name('User.view.product')->where('chain', 'tron|ethereum');
Route::get('/{chain}/search',[CommonController::class, 'search'])->name('User.view.search')->where('chain', 'tron|ethereum');
Route::get('/{chain}/evaluate/{product}',[CommonController::class, 'evaluate'])->name('User.view.evaluate')->where('chain', 'tron|ethereum');
    
Route::get('/{chain}/faq',[CommonController::class, 'faq'])->name('User.view.faq')->where('chain', 'tron|ethereum');
Route::get('/{chain}/contact',[CommonController::class, 'contact'])->name('User.view.contact')->where('chain', 'tron|ethereum');
Route::get('/{chain}/privacy',[CommonController::class, 'privacy'])->name('User.view.privacy')->where('chain', 'tron|ethereum');
Route::get('/{chain}/disclaimer',[CommonController::class, 'disclaimer'])->name('User.view.disclaimer')->where('chain', 'tron|ethereum');
Route::get('/{chain}/installment_contract',[CommonController::class, 'installment_contract'])->name('User.view.installment_contract')->where('chain', 'tron|ethereum');
Route::get('/{chain}/trade_contract',[CommonController::class, 'trade_contract'])->name('User.view.trade_contract')->where('chain', 'tron|ethereum');
        
Route::get('/{chain}/auth', [AuthController::class, 'index'])->name('User.auth.index')->where('chain', 'tron|ethereum');
Route::get('/{chain}/auth/logout', [AuthController::class, 'logout'])->name('User.auth.logout')->where('chain', 'tron|ethereum');
Route::post('/{chain}/auth/check', [AuthController::class, 'checkLogin'])->name('User.auth.check')->where('chain', 'tron|ethereum');
Route::post('auth/login', [AuthController::class, 'kycLogin'])->name('User.auth.login')->where('chain', 'tron|ethereum');
    
Route::post('/{chain}/Languages/changeLang',[LanguagesController::class, 'changeLang'])->name('User.Languages.changeLang')->where('chain', 'tron|ethereum');
    
Route::post('/{chain}/Index/getData',[IndexController::class, 'getData'])->name('User.index.getData')->where('chain', 'tron|ethereum');
    
Route::post('/{chain}/category/getData',[CategoryController::class, 'getData'])->name('User.category.getData')->where('chain', 'tron|ethereum');
Route::post('/{chain}/category/searchData',[CategoryController::class, 'searchData'])->name('User.category.searchData')->where('chain', 'tron|ethereum');
    
Route::post('/{chain}/product/getInfo',[ProductController::class, 'getInfo'])->name('User.product.getInfo')->where('chain', 'tron|ethereum');
Route::post('/{chain}/product/getDataByAttrId',[ProductController::class, 'getDataByAttrId'])->name('User.product.getDataByAttrId')->where('chain', 'tron|ethereum');

Route::post('/{chain}/review/getInfo',[ReviewController::class, 'getInfo'])->name('User.review.getInfo')->where('chain', 'tron|ethereum');
Route::post('/{chain}/review/saveData',[ReviewController::class, 'saveData'])->name('User.review.saveData')->where('chain', 'tron|ethereum');
    
Route::post('/{chain}/member/getPhoneVerified',[MemberController::class, 'getPhoneVerified'])->name('User.member.getPhoneVerified')->where('chain', 'tron|ethereum');
Route::post('/{chain}/member/checkPhoneVerified',[MemberController::class, 'checkPhoneVerified'])->name('User.member.checkPhoneVerified')->where('chain', 'tron|ethereum');
Route::post('/{chain}/member/saveData',[MemberController::class, 'saveData'])->name('User.member.saveData')->where('chain', 'tron|ethereum');
Route::post('/{chain}/member/setForget',[MemberController::class, 'setForget'])->name('User.member.setForget')->where('chain', 'tron|ethereum');
    
Route::post('/{chain}/contact/getData',[ContactController::class, 'getData'])->name('User.contact.getData')->where('chain', 'tron|ethereum');
Route::post('/{chain}/contact/saveData',[ContactController::class, 'saveData'])->name('User.contact.saveData')->where('chain', 'tron|ethereum');
    
Route::post('/{chain}/contract/getData',[ContractController::class, 'getData'])->name('User.contract.getData')->where('chain', 'tron|ethereum');
    
Route::get('/{chain}/member/orderInfo/{order}',[CommonController::class, 'orderInfo'])->name('User.view.orderInfo')->where('chain', 'tron|ethereum');
Route::get('/{chain}/member/payInfo',[CommonController::class, 'payInfo'])->name('User.view.payInfo')->where('chain', 'tron|ethereum');
Route::get('/{chain}/member/payhistory',[CommonController::class, 'payhistory'])->name('User.view.payhistory')->where('chain', 'tron|ethereum');
Route::get('/{chain}/orderReturn/{order}',[CommonController::class, 'orderReturn'])->name('User.view.orderReturn')->where('chain', 'tron|ethereum');
Route::get('/{chain}/order/returnSuccess',[CommonController::class, 'returnSuccess'])->name('User.view.returnSuccess')->where('chain', 'tron|ethereum');
Route::post('/{chain}/order/getData',[OrderController::class, 'getData'])->name('User.order.getData')->where('chain', 'tron|ethereum');
Route::post('/{chain}/order/getInfo',[OrderController::class, 'getInfo'])->name('User.order.getInfo')->where('chain', 'tron|ethereum');
Route::post('/{chain}/order/getPayInfo',[OrderController::class, 'getPayInfo'])->name('User.order.getPayInfo')->where('chain', 'tron|ethereum');
Route::post('/{chain}/order/getDirectCode',[OrderController::class, 'getDirectCode'])->name('User.order.getDirectCode')->where('chain', 'tron|ethereum');
    
// Route::group(['middleware' => 'CheckUserLevel:user'], function () {
    
    Route::get('/{chain}/member/info',[CommonController::class, 'member'])->name('User.view.member')->where('chain', 'tron|ethereum');
    Route::get('/{chain}/member/order',[CommonController::class, 'order'])->name('User.view.order')->where('chain', 'tron|ethereum');
    // Route::get('/{chain}/member/orderInfo',[CommonController::class, 'orderInfo'])->name('User.view.orderInfo');
    // Route::get('/{chain}/member/payInfo',[CommonController::class, 'payInfo'])->name('User.view.payInfo');
    // Route::get('/{chain}/member/payhistory',[CommonController::class, 'payhistory'])->name('User.view.payhistory');
            
    Route::get('/{chain}/checkout/cart',[CommonController::class, 'cart'])->name('User.view.cart')->where('chain', 'tron|ethereum');
    Route::get('/{chain}/checkout/info',[CommonController::class, 'checkout'])->name('User.view.checkout')->where('chain', 'tron|ethereum');
    Route::get('/{chain}/checkout/success',[CommonController::class, 'checksuccess'])->name('User.view.checksuccess')->where('chain', 'tron|ethereum');
    Route::get('/{chain}/checkout/step1',[CommonController::class, 'step1'])->name('User.view.step1')->where('chain', 'tron|ethereum');
    Route::get('/{chain}/checkout/step2',[CommonController::class, 'step2'])->name('User.view.step2')->where('chain', 'tron|ethereum');
    Route::get('/{chain}/checkout/step3',[CommonController::class, 'step3'])->name('User.view.step3')->where('chain', 'tron|ethereum');
    Route::get('/{chain}/checkout/step4',[CommonController::class, 'step4'])->name('User.view.step4')->where('chain', 'tron|ethereum');
            
    Route::post('/{chain}/member/getData',[MemberController::class, 'getData'])->name('User.member.getData')->where('chain', 'tron|ethereum');
    Route::post('/{chain}/member/changePw',[MemberController::class, 'changePw'])->name('User.member.changePw')->where('chain', 'tron|ethereum');
    Route::post('/{chain}/member/updateData',[MemberController::class, 'updateData'])->name('User.member.updateData')->where('chain', 'tron|ethereum');
            
    // Route::post('/{chain}/order/getData',[OrderController::class, 'getData'])->name('User.order.getData');
    // Route::post('/{chain}/order/getInfo',[OrderController::class, 'getInfo'])->name('User.order.getInfo');
    // Route::post('/{chain}/order/getPayInfo',[OrderController::class, 'getPayInfo'])->name('User.order.getPayInfo');
    // Route::post('/{chain}/order/getDirectCode',[OrderController::class, 'getDirectCode'])->name('User.order.getDirectCode');
    
    Route::post('/{chain}/cart/addCart',[CartController::class, 'addCart'])->name('User.cart.addCart')->where('chain', 'tron|ethereum');
    Route::post('/{chain}/cart/getInfo',[CartController::class, 'getInfo'])->name('User.cart.getInfo')->where('chain', 'tron|ethereum');
    Route::post('/{chain}/cart/updateData',[CartController::class, 'updateData'])->name('User.cart.updateData')->where('chain', 'tron|ethereum');
    Route::post('/{chain}/cart/deleteCart',[CartController::class, 'deleteCart'])->name('User.cart.deleteCart')->where('chain', 'tron|ethereum');
            
    Route::post('/{chain}/produce/produceOrder',[ProduceController::class, 'produceOrder'])->name('User.produce.produceOrder')->where('chain', 'tron|ethereum');
    Route::post('/{chain}/produce/produceCartOrder',[ProduceController::class, 'produceCartOrder'])->name('User.produce.produceCartOrder')->where('chain', 'tron|ethereum');
    Route::post('/{chain}/produce/getInfo',[ProduceController::class, 'getInfo'])->name('User.produce.getInfo')->where('chain', 'tron|ethereum');
    Route::post('/{chain}/produce/checkProductStock',[ProduceController::class, 'checkProductStock'])->name('User.produce.checkProductStock')->where('chain', 'tron|ethereum');
    Route::post('/{chain}/produce/checkProduce',[ProduceController::class, 'checkProduce'])->name('User.produce.checkProduce')->where('chain', 'tron|ethereum');
    Route::post('/{chain}/produce/checkCoupon',[ProduceController::class, 'checkCoupon'])->name('User.produce.checkCoupon')->where('chain', 'tron|ethereum');
    Route::post('/{chain}/produce/checkProduceOrderStock',[ProduceController::class, 'checkProduceOrderStock'])->name('User.produce.checkProduceOrderStock')->where('chain', 'tron|ethereum');
    Route::post('/{chain}/produce/updateData',[ProduceController::class, 'updateData'])->name('User.produce.updateData')->where('chain', 'tron|ethereum');
            
    Route::post('/{chain}/installment/getPayCode',[InstallmentController::class, 'getPayCode'])->name('User.installment.getPayCode')->where('chain', 'tron|ethereum');
    
    Route::post('/{chain}/orderReturn/getReturnData',[ReturnController::class, 'getReturnData'])->name('User.return.getReturnData')->where('chain', 'tron|ethereum');
    Route::post('/{chain}/orderReturn/saveReturnData',[ReturnController::class, 'saveReturnData'])->name('User.return.saveReturnData')->where('chain', 'tron|ethereum');
            
    // Route::post('/{chain}/order/getInfo',[OrderController::class, 'getInfo'])->name('User.order.getInfo');
    // Route::post('/{chain}/order/produceOrder',[OrderController::class, 'produceOrder'])->name('User.order.produceOrder');
    // Route::post('/{chain}/order/updateData',[OrderController::class, 'updateData'])->name('User.order.updateData');
// });