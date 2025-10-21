<footer class="footer_section electronic_footer clearfix">
    <div class="footer_widget_area clearfix">
        <div class="container">
            <div class="row justify-content-lg-between">
                <div class="col-lg-3 col-md-4">
                    <div class="footer_widget footer_about">
                        <div class="brand_logo mb_30">
                            <img src="{{ asset('assets/images/logo/flypay-logo-white.svg') }}" />
                        </div>
                        <ul class="circle_social_links ul_li clearfix">
                            <li>
                                <a href="#!"><i class="fab fa-facebook-f"></i></a>
                            </li>
                            <li>
                                <a href="#!"><i class="fab fa-twitter"></i></a>
                            </li>
                            <li>
                                <a href="#!"><i class="fab fa-pinterest-p"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
    
                <div class="col-lg-3 col-md-4">
                    <div class="footer_widget footer_about">
                        說明說明說明說明說明說明，說明說明說明說明說明說明說明說明說明說明說明說明，說明說明說明說明說明說明，說明說明說明說明說明說明說明說明說明說明說明說明
                    </div>
                </div>
    
    
                <div class="col-lg-6 col-md-4 d-flex justify-content-around">
                    <div class="footer_widget footer_useful_links ">
                        <h3 class="footer_widget_title text-white text-uppercase">
                            會員權益
                        </h3>
                        <ul class="ul_li_block ">
                            <li><a href="#!">合作提案</a></li>
                            <li><a href="{!! URL::route('User.view.contact', ['chain' => $TPL['chain'] ] ) !!}">聯絡我們</a></li>
                        </ul>
                    </div>
        
                    <div class="footer_widget footer_useful_links ">
                        <h3 class="footer_widget_title text-white text-uppercase">
                            相關資訊
                        </h3>
                        <ul class="ul_li_block ">
                            <li><a href="{!! URL::route('User.view.disclaimer', ['chain' => $TPL['chain'] ] ) !!}">免責聲明</a></li>
                            <li><a href="{!! URL::route('User.view.privacy', ['chain' => $TPL['chain'] ] ) !!}">隱私聲明</a></li>
                            <li><a href="{!! URL::route('User.view.trade_contract', ['chain' => $TPL['chain'] ] ) !!}">服務條款</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="text-center bg_black clearfix p-2">
        <div class="container maxw_1600">
            <p class="copyright_text mb-0">
                Copyright © 2021,
                <a href="#!" class="author_link">Neoncart</a> marketplace eCommerce.
                All Rights Reserved
            </p>
        </div>
    </div>
</footer>