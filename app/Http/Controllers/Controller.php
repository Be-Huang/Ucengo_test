<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    
    function __construct(){
        $this->modCategory = new \App\Models\Mod_Category();
        $this->modCategoryName = new \App\Models\Mod_CategoryName();
        $this->modCategoryDetail = new \App\Models\Mod_CategoryDetail();
        $this->modCategoryDetailName = new \App\Models\Mod_CategoryDetailName();
        $this->modCategoryDetailInfo = new \App\Models\Mod_CategoryDetailInfo();
        $this->modCategoryDetailInfoName = new \App\Models\Mod_CategoryDetailInfoName();
        $this->modMember = new \App\Models\Mod_Member();
        $this->modPhoneCode = new \App\Models\Mod_PhoneCode();
        $this->modProducts = new \App\Models\Mod_Products();
        $this->modProductAttr = new \App\Models\Mod_ProductAttribute();
        $this->modProductCombination = new \App\Models\Mod_ProductCombination();
        $this->modProductName = new \App\Models\Mod_ProductName();
        $this->modProductPeriod = new \App\Models\Mod_ProductPeriod();
        $this->modAttribute = new \App\Models\Mod_Attribute();
        $this->modAttributeDetail = new \App\Models\Mod_AttributeDetail();
        $this->modAttributeName = new \App\Models\Mod_AttributeName();
        $this->modAttributeDetailName = new \App\Models\Mod_AttributeDetailName();
        $this->modLanguages = new \App\Models\Mod_Languages();
        $this->modBanner = new \App\Models\Mod_Banner();
        $this->modCarousel = new \App\Models\Mod_Carousel();
        $this->modOrder = new \App\Models\Mod_Order();
        $this->modOrderDetail = new \App\Models\Mod_OrderDetail();
        $this->modOrderInstallment = new \App\Models\Mod_OrderInstallment();
        $this->modOrderPurchase = new \App\Models\Mod_OrderPurchase();
        $this->modOrderDirect = new \App\Models\Mod_OrderDirect();
        $this->modInstallment = new \App\Models\Mod_Installment();
        $this->modInstallmentDetail = new \App\Models\Mod_InstallmentDetail();
        $this->modContract = new \App\Models\Mod_Contract();
        $this->modFeatured = new \App\Models\Mod_Featured();
        $this->modFeaturedName = new \App\Models\Mod_FeaturedName();
        $this->modFeaturedDetail = new \App\Models\Mod_FeaturedDetail();
        $this->modSystem = new \App\Models\Mod_System();
        $this->modDirect = new \App\Models\Mod_Direct();
        $this->modCart = new \App\Models\Mod_Cart();
        $this->modSystemWallet = new \App\Models\Mod_SystemWallet();
        $this->modDelivery = new \App\Models\Mod_Delivery();
    }
}
