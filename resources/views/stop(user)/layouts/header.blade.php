<header class="header_section electronic_header clearfix">
    <div class="header_top clearfix">
        <div class="container maxw_1600">
            <div class="row align-items-center">
                <div class="col-lg-3">
                    <div class="brand_logo">
                        <a class="brand_link" href="{!! URL::route('User.view.index', ['chain' => $TPL['chain'] ] ) !!}">
                            <img src="{{ asset('assets/images/logo/flypay-logo.svg') }}" alt="logo_not_found" />
                        </a>
                
                        <ul class="mh_action_btns ul_li clearfix">
                            <li>
                                <button type="button" class="search_btn" data-toggle="collapse" data-target="#search_body_collapse"
                                    aria-expanded="false" aria-controls="search_body_collapse">
                                    <i class="fal fa-search"></i>
                                </button>
                            </li>
                    
                            <li>
                                <button type="button" class="mobile_menu_btn">
                                    <i class="far fa-bars"></i>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            
                <div class="col-xl-4 col-lg-4 px-0">
                    <div class="d-flex align-items-baseline">
                        <div class="medical_search_bar w-100">
                            <div class="form_item">
                                <input type="search" class="search" name="search" placeholder="請輸入關鍵字" />
                            </div>
                            <button type="button" class="submit_btn">
                                <i class="fal fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            
                <div class="col-xl-5 col-lg-5 d-flex align-items-center">
                    <ul class="electronic_action_btns ul_li_right w-100">
                        <!--<li>-->
                        <!--    <a data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">-->
                        <!--        <i class="icon" style="background-image: url('https://gotc.goldbit.io/imgV3/usdt.svg'); width: 20px; height: 20px; margin-inline: auto"></i>-->
                        <!--        <b>{!! ucfirst($TPL['chain']) !!}</b>-->
                        <!--    </a>-->
                        <!--    <div class="dropdown-menu" aria-labelledby="languageMenuButton">-->
                        <!--        <div class="dropdown-item" onclick="changeSymbol('ethereum')">Ethereum</div>-->
                        <!--        <div class="dropdown-item" onclick="changeSymbol('tron')">Tron</div>-->
                        <!--    </div>-->
                        <!--</li>-->
                    @if($BASE_TPL['user'] == '')
                        <li>
                            <!--<a href="{!! URL::route('User.view.index', ['chain' => $TPL['chain'] ] ) !!}">-->
                            <a onclick="sendMessage()">
                                <i class="fas fa-user"></i>
                                <b>登入</b>
                            </a>
                        </li>
                    @else
                        <!--<li>-->
                        <!--    <a href="{!! URL::route('User.auth.index', ['chain' => $TPL['chain'] ] ) !!}">-->
                        <!--        <i class="fas fa-sign-out-alt"></i>-->
                        <!--        <b>登出</b>-->
                        <!--    </a>-->
                        <!--</li>-->
                    @endif
                        <li>
                            <a href="{!! URL::route('User.view.faq', ['chain' => $TPL['chain'] ] ) !!}">
                                <i class="fab fa-quora"></i>
                                <b>常見問題</b>
                            </a>
                        </li>
                    @if($BASE_TPL['user'] != '')
                        <li>
                            <a href="{!! URL::route('User.view.order', ['chain' => $TPL['chain'] ] ) !!}">
                                <i class="fas fa-history"></i>
                                <b>購買記錄</b>
                            </a>
                        </li>
                    @endif
                        <li>
                            <a href="{!! URL::route('User.view.contact', ['chain' => $TPL['chain'] ] ) !!}">
                                <i class="fas fa-comments"></i>
                                <b>聯絡我們</b>
                            </a>
                        </li>
                        <li>
                            <a href="{!! URL::route('User.view.cart', ['chain' => $TPL['chain'] ] ) !!}">
                                <i class="fab fa-opencart"></i>
                                <div class="badge">0</div>
                                <b>購物車</b>
                            </a>
                        </li>
                        <li>
                            <a data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-globe"></i>
                                <b>語系</b>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="languageMenuButton">
                            @foreach($BASE_TPL['Languages'] as $val)
                                <div class="dropdown-item" onclick="reload({!! $val['id'] !!})">{!! $val['name'] !!}</div>
                            @endforeach
                            </div>
                        </li>
                    </ul>
                </div>
                
            </div>
        </div>
    </div>
    <div id="search_body_collapse" class="search_body_collapse collapse">
        <div class="search_body">
            <div class="container-fluid prl_90">
                <form action="#">
                    <div class="form_item mb-0">
                        <input class="search" type="search" name="search" placeholder="請輸入關鍵字" />
                        <button type="button" class="submit_btn"><i class="fal fa-search"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
            
    <!-- sidebar mobile menu & sidebar cart - start
        ================================================== -->
    <div class="sidebar-menu-wrapper">
        <div class="sidebar_mobile_menu">
            <button type="button" class="close_btn"><i class="fal fa-times"></i></button>
            <div class="msb_widget brand_logo text-center">
                <a href="index.html">
                    <img src="{{ asset('assets/images/logo/flypay-logo.svg') }}">
                </a>
            </div>
            
            <div class="msb_widget mobile_menu_list clearfix">
                <ul class="ul_li_block clearfix">
                    <li>
                        <a>目前使用：{!! ucfirst($TPL['chain']) !!} 鏈</a>
                        <a id="wallet_addr"></a>
                        <ul>
                            <li onclick="changeSymbol('ethereum')">Ethereum</li>
                            <li onclick="changeSymbol('tron')">Tron</li>
                        </ul>
                    </li>
                    <li><a href="{!! URL::route('User.view.faq', ['chain' => $TPL['chain'] ] ) !!}">常見問題</a></li>
                    <li><a href="{!! URL::route('User.view.cart', ['chain' => $TPL['chain'] ] ) !!}">購物車</a></li>
                <!--@if($BASE_TPL['user'] != '')-->
                    <li><a href="{!! URL::route('User.view.order', ['chain' => $TPL['chain'] ] ) !!}">購買記錄</a></li>
                <!--@endif-->
                    <li><a href="{!! URL::route('User.view.contact', [ 'chain' => $TPL['chain'] ] ) !!}">聯絡我們</a></li>
                </ul>
            </div>
            
            <div class="user_info">
                <h3 class="title_text mb_30 text-uppercase"><i class="fas fa-user mr-2"></i>會員中心</h3>
                <ul class="settings_options ul_li_block clearfix">
                @if($BASE_TPL['user'] != '')
                    <li><a href="{!! URL::route('User.view.account', ['chain' => $TPL['chain'] ] ) !!}"><i class="fal fa-user-circle"></i> 個人資訊</a></li>
                    <li><a href="{!! URL::route('User.auth.logout', ['chain' => $TPL['chain'] ] ) !!}"><i class="fal fa-sign-out-alt"></i> 登出</a></li>
                @endif
                @if($BASE_TPL['user'] == '')
                    <!--<li><a href="{!! URL::route('User.view.index', ['chain' => $TPL['chain'] ] ) !!}"><i class="fal fa-user"></i> 登入</a></li>-->
                    <li><a onclick="sendMessage()"><i class="fal fa-user"></i> 登入</a></li>
                @endif
                </ul>
            </div>
        </div>
        
        <div class="overlay"></div>
    </div>
    <!-- sidebar mobile menu & sidebar cart - end
        ================================================== -->
</header>

<!-- product-catrgory - start -->
@if($BASE_TPL['show'])
<div class="product-catrgory">
    <div class="container maxw_1600 px-sm-4 p-0">
        <ul class="overflow-auto">
        @foreach($BASE_TPL['CategoryList'] as $val)
            <li class="nav-link">
                <a onclick="gotoCategory('{!! $val['customize_id'] !!}')" class="text-nowrap">{!! $val['name'] !!}</a>
            </li>
        @endforeach
        </ul>
    </div>
</div>
@endif
<!-- product-catrgory - end -->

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
    
    function gotoCategory(customize_id){
        window.location.href="{!! URL::route('User.view.category', ['chain' => $TPL['chain'] ] ) !!}?page="+customize_id;
    }
    
    $(function(){
        $(".search").on( "keyup", function() {
            var data = $(this).val();
            $(".search").val(data);
        });
        
        $('.submit_btn').click(function(){
            var data = $('.search').val();
            window.location.href="{!! URL::route('User.view.search', ['chain' => $TPL['chain'] ] ) !!}?data="+data;
        });
        
        
    })
</script>