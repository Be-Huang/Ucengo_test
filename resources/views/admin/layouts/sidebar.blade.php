<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item nav-profile border-bottom">
            <a href="#" class="nav-link flex-column">
                <div class="nav-profile-image">
                    <img src="{{ asset('admin/assets/images/new_face3.png') }}" alt="profile" />
                    <!--change to offline or busy as needed-->
                </div>
                <div class="nav-profile-text d-flex ml-0 mb-3 flex-column">
                    <span class="font-weight-semibold mb-1 mt-2 text-center">{!! $BASE_TPL['user'] !!}</span>
                    <span class="text-secondary icon-sm text-center">您好，歡迎回來</span>
                </div>
            </a>
        </li>
        <li class="nav-item pt-3">
            <a class="nav-link d-block" href="index.html">
                <img class="sidebar-brand-logo" src="{{ asset('admin/assets/images/ucengo_logo.png') }}" alt="" style="width:90%"/>
                <img class="sidebar-brand-logomini" src="{{ asset('admin/assets/images/logo_icon_mini.png') }}" style="width:40%" alt="" />
                <div class="small font-weight-light pt-1">Ucengo 後台管理系統</div>
            </a>
        </li>
        <li class="pt-2 pb-1">
            <span class="nav-item-head">系統列表</span>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{!! URL::route('Admin.view.dashboard', [] ) !!}">
                <i class="mdi mdi-compass-outline menu-icon"></i>
                <span class="menu-title">儀表板</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{!! URL::route('Admin.view.member', [] ) !!}">
                <i class="mdi mdi-account menu-icon"></i>
                <span class="menu-title">會員管理</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-product" aria-expanded="false" aria-controls="ui-product">
                <i class="mdi mdi-animation menu-icon"></i>
                <span class="menu-title">商品設定</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-product">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{!! URL::route('Admin.view.category', [] ) !!}">商品類型管理</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{!! URL::route('Admin.view.product', [] ) !!}">商品管理</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{!! URL::route('Admin.view.featuredList', [] ) !!}">精選商品管理</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{!! URL::route('Admin.view.attribute', [] ) !!}">規格管理</a>
                    </li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{!! URL::route('Admin.view.order', [] ) !!}">
                <i class="mdi mdi-clipboard-text menu-icon"></i>
                <span class="menu-title">訂單管理</span>
            </a>
        </li>
        <!--<li class="nav-item">-->
        <!--    <a class="nav-link" data-toggle="collapse" href="#ui-installment" aria-expanded="false" aria-controls="ui-installment">-->
        <!--        <i class="mdi mdi-square-inc-cash menu-icon"></i>-->
        <!--        <span class="menu-title">分期系統</span>-->
        <!--        <i class="menu-arrow"></i>-->
        <!--    </a>-->
        <!--    <div class="collapse" id="ui-installment">-->
        <!--        <ul class="nav flex-column sub-menu">-->
        <!--            <li class="nav-item">-->
        <!--                <a class="nav-link" href="{!! URL::route('Admin.view.installment', [] ) !!}">分期總覽</a>-->
        <!--            </li>-->
        <!--            <li class="nav-item">-->
        <!--                <a class="nav-link" href="{!! URL::route('Admin.view.overdue', [] ) !!}">逾期紀錄總覽</a>-->
        <!--            </li>-->
        <!--        </ul>-->
        <!--    </div>-->
        <!--</li>-->
        <li class="nav-item">
            <a class="nav-link" href="{!! URL::route('Admin.view.returns', [] ) !!}">
                <i class="mdi mdi-shopping menu-icon"></i>
                <span class="menu-title">退貨管理</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-delivery" aria-expanded="false" aria-controls="ui-delivery">
                <i class="mdi mdi-truck menu-icon"></i>
                <span class="menu-title">配送管理</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-delivery">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{!! URL::route('Admin.view.delivery_info', [] ) !!}">配送設定</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{!! URL::route('Admin.view.delivery_service', [] ) !!}">貨運商列表</a>
                    </li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-coupon" aria-expanded="false" aria-controls="ui-coupon">
                <i class="mdi mdi-ticket menu-icon"></i>
                <span class="menu-title">優惠管理</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-coupon">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{!! URL::route('Admin.view.discount', [] ) !!}">折扣管理</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{!! URL::route('Admin.view.coupon', [] ) !!}">優惠券管理</a>
                    </li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{!! URL::route('Admin.view.review', [] ) !!}">
                <i class="mdi mdi-message-processing menu-icon"></i>
                <span class="menu-title">評論管理</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{!! URL::route('Admin.view.announcement', [] ) !!}">
                <i class="mdi mdi-bullhorn menu-icon"></i>
                <span class="menu-title">公告管理</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{!! URL::route('Admin.view.contact', [] ) !!}">
                <i class="mdi mdi-message-reply-text menu-icon"></i>
                <span class="menu-title">聯絡我們</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-contract" aria-expanded="false" aria-controls="ui-contract">
                <i class="mdi mdi-content-paste menu-icon"></i>
                <span class="menu-title">合約管理</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-contract">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{!! URL::route('Admin.view.trade_contract', [] ) !!}">服務條款</a>
                    </li>
                    <!--<li class="nav-item">-->
                    <!--    <a class="nav-link" href="{!! URL::route('Admin.view.installment_contract', [] ) !!}">分期付款契約</a>-->
                    <!--</li>-->
                    <li class="nav-item">
                        <a class="nav-link" href="{!! URL::route('Admin.view.privacy_contract', [] ) !!}">個資隱私條款</a>
                    </li>
                    <!--<li class="nav-item">-->
                    <!--    <a class="nav-link" href="{!! URL::route('Admin.view.disclaimer_contract', [] ) !!}">免責聲明</a>-->
                    <!--</li>-->
                    <li class="nav-item">
                        <a class="nav-link" href="{!! URL::route('Admin.view.return_contract', [] ) !!}">退貨聲明</a>
                    </li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-setting" aria-expanded="false" aria-controls="ui-setting">
                <i class="mdi mdi-settings menu-icon"></i>
                <span class="menu-title">系統管理</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-setting">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{!! URL::route('Admin.view.languages', [] ) !!}">語系管理</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{!! URL::route('Admin.view.banner_info', [] ) !!}">首頁橫幅管理</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{!! URL::route('Admin.view.carousel', [] ) !!}">輪播圖管理</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{!! URL::route('Admin.view.system_info', [] ) !!}">系統設置</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{!! URL::route('Admin.view.system_wallet', [] ) !!}">收款錢包管理</a>
                    </li>
                </ul>
            </div>
        </li>
        <!--<li class="nav-item pt-3">-->
        <!--    <a class="nav-link" href="http://bootstrapdash.com/demo/plus-free/documentation/documentation.html" target="_blank">-->
        <!--        <i class="mdi mdi-file-document-box menu-icon"></i>-->
        <!--        <span class="menu-title">Documentation</span>-->
        <!--    </a>-->
        <!--</li>-->
    </ul>
</nav>