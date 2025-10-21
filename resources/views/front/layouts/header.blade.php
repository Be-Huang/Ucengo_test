<nav class="navbar navbar-light w-100">
    <div class="container-fluid">
        <a class="navbar-brand" href="{!! URL::route('User.view.index', ['chain' => $TPL['chain'] ] ) !!}">
            <img src="{{ asset('front/images/logo.png') }}" alt="" class="navbar-brand__logo">
        </a>
        <div class="d-flex ms-auto">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link search collapsed" data-bs-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
                        <img src="{{ asset('front/images/icon_search.png') }}" alt="" class="nav-link__icon">
                        <img src="{{ asset('front/images/icon_x.png') }}" alt="" class="nav-link__icon">
                    </a>
                </li>
                <li class="nav-item" onclick="gotopage('cart')">
                    <a class="nav-link" href="#">
                    @if($BASE_TPL['badge'] > 0)
                        <img src="{{ asset('front/images/icon_shopping-cart.png') }}" alt="" class="nav-link__icon">
                    @else
                        <img src="{{ asset('front/images/icon_shopping-cart-non.png') }}" alt="" class="nav-link__icon">
                    @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" aria-controls="offcanvasExample">
                        <img src="{{ asset('front/images/icon_menu.png') }}" alt="" class="nav-link__icon">
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div class="collapse" id="collapseExample">
    <div class="collapse-content">
        <div class="input-group">
            <input type="text" class="form-control search" placeholder="請輸入關鍵字" aria-label="請輸入關鍵字">
            <button class="input-group-icon submit_btn" type="button">
                <img src="{{ asset('front/images/icon_seach_gray.png') }}" alt="" class="input-group-icon__img">
            </button>
        </div>
    </div>
</div>
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="brand-logo">
            <img src="{{ asset('front/images/logo.png') }}" alt="" class="brand-logo__img">
        </div>
        <div class="menu-list-wrap">
            <ul class="menu-list">
                <li class="menu-list__item">
                    <p class="item-title">目前使用：{!! ucfirst($TPL['chain']) !!} 鏈</p>
                    <input type="hidden" id="wallet_addr">
                </li>
                <li class="menu-list__item">
                    <a href="{!! URL::route('User.view.faq', ['chain' => $TPL['chain'] ] ) !!}" class="item-title">常見問題</a>
                </li>
                <li class="menu-list__item">
                    <a href="{!! URL::route('User.view.contact', [ 'chain' => $TPL['chain'] ] ) !!}" class="item-title">聯絡我們</a>
                </li>
            </ul>
        </div>
    </div>
    <div class="offcanvas-footer">
        <div class="login-function">
        @if($BASE_TPL['user'] != '')
            <div class="login-function__item" onclick="gotopage('member')">
                <i class="fas fa-user"></i>
                <p class="item-title">會員中心</p>
            </div>
            <div class="login-function__item" onclick="gotopage('order')">
                <i class="fas fa-user"></i>
                <p class="item-title">訂單管理</p>
            </div>
            <div class="login-function__item" onclick="gotopage('logout')">
                <i class="fas fa-sign-out"></i>
                <p class="item-title">登出</p>
            </div>
        @endif
        @if($BASE_TPL['user'] == '')
            <div class="login-function__item" onclick="sendMessage()">
                <i class="fa-regular fa-user"></i>
                <p class="item-title">會員登入</p>
            </div>
        @endif
        </div>
        <div class="menu-list-wrap" style="padding-top: 10px;">
            <ul class="menu-list">
                <li class="menu-list__item">
                    <p class="item-title" id="show_lang"><span class="fi fi-{!! strtolower($BASE_TPL['useLangCode']) !!} fis"></span> {!! $BASE_TPL['useLang'] !!} 
                    <i class="fa fa-chevron-down" id="lang_icon" aria-hidden="true" ></i></p>
                    <ul class="user-list" id="lang_ul">
                    @foreach($BASE_TPL['Languages'] as $val)
                        <li class="user-list__item" onclick="reload({!! $val['id'] !!})">
                            <span class="fi fi-{!! strtolower($val['code']) !!} fis"></span> {!! $val['name'] !!}
                        </li>
                    @endforeach
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>

<script type="text/javascript">
    
    window.loginUrl = "{{ $BASE_TPL['loginUrl'] }}";
    window.authUrl = "{!! URL::route('User.auth.login') !!}";
    window.chain = "{!! ucfirst($TPL['chain']) !!}";
    
    window.addEventListener('load', function() {
        // 這裡執行函數
        $('.badge').html("{{ $BASE_TPL['badge'] }}");
    });
    
    function changeSymbol(symbol){
        // 獲取當前URL
        let currentUrl = window.location.href;
        
        // 使用正則式替換路徑中的第一部分
        let newUrl = currentUrl.replace(/\/(ethereum|tron|bitcoin)(\/|$)/, `/${symbol}$2`);
    
        // 跳轉到新 URL
        window.location.href = newUrl;
    }

    function reload(id){
        // location.reload();
        try{
            axios.post("{!! URL::route('User.Languages.changeLang', ['chain' => $TPL['chain'] ] ) !!}",{
                lang_id:id
            }).then(function(response){
                location.reload();
            }).catch(function(e){
                console.log('error');
                console.log(e);
            });
        }catch(e){
            console.log("ERROR");
            console.log(e);
        }
    }
    
    function gotopage(type){
        
        if(type == 'member')
        {
            window.location.href="{!! URL::route('User.view.member', ['chain' => $TPL['chain'] ] ) !!}";
            
        }else if(type == 'order')
        {
            window.location.href="{!! URL::route('User.view.order', ['chain' => $TPL['chain'] ] ) !!}";
            
        }else if(type == 'logout')
        {
            window.location.href="{!! URL::route('User.auth.logout', ['chain' => $TPL['chain'] ] ) !!}";
            
        }else if(type == 'cart')
        {
            if("{{ $BASE_TPL['user'] }}" == ''){
                Swal.fire({
        		    title: '錯誤',
			    	text: "請登入會員。",
        			icon: 'info',
        			confirmButtonColor: '#F88600',
        		}).then(function () {
        				                
        		});
            }else{
                window.location.href="{!! URL::route('User.view.cart', ['chain' => $TPL['chain'] ] ) !!}";
            }
        }
        
    }
    
</script>