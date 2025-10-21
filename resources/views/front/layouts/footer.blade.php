<div class="footer d-block">
    <div class="footer-brand">
        <img src="{{ asset('front/images/footer-logo.png') }}" alt="" class="footer-brand__img">
    </div>
    <ul class="ins-link">
        <li class="ins-link__item">
            <a href="#" class="item-icon">
                <i class="fab fa-facebook-f"></i>
            </a>
        </li>
        <li class="ins-link__item">
            <a href="#" class="item-icon">
                <i class="fab fa-twitter"></i>
            </a>
        </li>
        <li class="ins-link__item">
            <a href="#" class="item-icon">
                <i class="fab fa-pinterest-p"></i>
            </a>
        </li>
    </ul>
    <div class="footer-desc">
        <p class="footer-desc__text">
            
        </p>
    </div>
    <div class="footer-link-group">
        <div class="footer-link">
            <h3 class="footer-link__title">會員權益</h3>
            <ul class="link-list">
                <li class="link-list__item">
                    <a href="#!" class="item-text">合作提案</a>
                </li>
                <li class="link-list__item">
                    <a href="{!! URL::route('User.view.contact', ['chain' => $TPL['chain'] ] ) !!}" class="item-text">聯絡我們</a>
                </li>
            </ul>
        </div>
        <div class="footer-link">
            <h3 class="footer-link__title">相關資訊</h3>
            <ul class="link-list">
                <!--<li class="link-list__item">-->
                <!--    <a href="{!! URL::route('User.view.disclaimer', ['chain' => $TPL['chain'] ] ) !!}" class="item-text">免責聲明</a>-->
                <!--</li>-->
                <li class="link-list__item">
                    <a href="{!! URL::route('User.view.privacy', ['chain' => $TPL['chain'] ] ) !!}" class="item-text">隱私聲明</a>
                </li>
                <li class="link-list__item">
                    <a href="{!! URL::route('User.view.trade_contract', ['chain' => $TPL['chain'] ] ) !!}" class="item-text">服務條款</a>
                </li>
            </ul>
        </div>
    </div>
</div>
<div class="copyright">
    <p class="copyright__text">
        Copyright © 2021,
    </p>
    <a href="#" class="copyright__link">Neoncart</a>
    <p class="copyright__text">
        marketplace eCommerce.All Rights Reserved
    </p>
</div>