<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta http-equiv="x-ua-compatible" content="ie=edge" />
        
        <title>FlyPay</title>
        <link rel="shortcut icon" href="{{ asset('assets/images/logo/favourite_icon_01.png') }}" />
        
        <!-- fraimwork - css include -->
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.min.css') }}?t={{time()}}" />
        
        <!-- icon - css include -->
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/fontawesome.css') }}?t={{time()}}" />
        
        <!-- animation - css include -->
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/animate.css') }}?t={{time()}}" />
        
        <!-- nice select - css include -->
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/nice-select.css') }}?t={{time()}}" />
        
        <!-- carousel - css include -->
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/slick.css') }}?t={{time()}}" />
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/slick-theme.css') }}?t={{time()}}" />
        
        <!-- popup images & videos - css include -->
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/magnific-popup.css') }}?t={{time()}}" />
        
        <!-- custom - css include -->
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}?t={{time()}}" />
        
        <!-- new_style -->
        <link rel="stylesheet" href="{{ asset('assets/css/new_style.css') }}" />
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/vue/1.0.18/vue.min.js"></script>
        <!--<script src="https://cdn.jsdelivr.net/npm/vue@2.6.14"></script>-->
        <script src="{{ asset('Core/js/core/vue2.4.2.js') }}"></script>
        <script src="{{ asset('js/plugin/vuejs-paginate/vuejs-paginate-2.0.1.js') }}?t={{time()}}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.0.0-alpha.1/axios.min.js"></script>
        
        <script src="{{ asset('assets/js/jquery-3.5.1.min.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/web3@latest/dist/web3.min.js"></script>
        
        <script src="{{ asset('js/appbridge.js') }}?t={{time()}}" /></script>
        
        @switch($TPL['chain'])
            @case('tron')
                @include('user.chain.tron')
                @break
        
            @case('ethereum')
                @include('user.chain.ethereum')
                @break
        
        @endswitch
        
    </head>
    
    <style>
        /* 定義圖示和數字徽章的樣式 */
        .cart-icon-container {
            position: relative; /* 使子元素能夠絕對定位 */
            display: inline-block; /* 讓圖示和數字都在同一行 */
        }
        
        /* 數字徽章樣式 */
        .badge {
          position: absolute; /* 絕對定位 */
          top: 3px;  /* 向上偏移 */
          right: 130px; /* 向右偏移 */
          /*width: 18px;*/  /* 設置圓形寬度 */
          /*height: 18px;*/  /* 設置圓形高度 */
          border-radius: 50%;  /* 圓形 */
          background-color: red;  /* 背景顏色 */
          color: white;  /* 數字顏色 */
          font-size: 12px;  /* 字體大小 */
          font-weight: bold;  /* 字體加粗 */
          text-align: center;  /* 水平居中 */
          /*line-height: 18px;*/  /* 垂直居中 */
        }
        
        /* 文字樣式 */
        b {
          font-weight: normal;  /* 如果需要，可以取消加粗 */
          color: #333;  /* 設置文字顏色 */
        }

    </style>

    <body class="home_electronic">
        <!-- backtotop - start -->
        <div id="thetop"></div>
        <div class="backtotop bg_electronic_blue">
            <a href="#" class="scroll">
                <i class="far fa-arrow-up"></i>
            </a>
        </div>
        <!-- backtotop - end -->
        
        <!-- header_section - start 
            ================================================== -->
        @include('user.layouts.header')
        <!-- header_section - end
            ================================================== -->
    
        <!-- main body - start
    		================================================== -->
        <main>
            @include('user.layouts.content')
        </main>
        <!-- main body - end
    		================================================== -->
    		
    	<div class="modal fade" id="replyMessage" tabindex="-1" aria-labelledby="textCheckModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="textCheckModalLabel">系統回覆訊息</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <ul>
                            <li v-for="(row,index) in arr_reply" v-if="Object.keys(arr_reply).length > 0">【@{{ row.time }}】 @{{ row.content }}</li>
                            <li v-else>無資料</li>
                        </ul>
                    </div>
                    <div class="modal-footer">
                        <button class="custom_btn bg_secondary px-2 text-nowrap" data-dismiss="modal">關閉</button>
                    </div>
                </div>
            </div>
        </div>
    
        <!-- footer_section - start
    		================================================== -->
        @include('user.layouts.footer')
        <!-- footer_section - end
    		================================================== -->
    
        <!-- fraimwork - jquery include -->
        <script src="{{ asset('assets/js/popper.min.js') }}"></script>
        <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
        
        <!-- mobile menu - jquery include -->
        <script src="{{ asset('assets/js/mCustomScrollbar.js') }}"></script>
    
        <!-- animation - jquery include -->
        <script src="{{ asset('assets/js/parallaxie.js') }}"></script>
        <script src="{{ asset('assets/js/wow.min.js') }}"></script>
        
        <!-- nice select - jquery include -->
        <script src="{{ asset('assets/js/nice-select.min.js') }}"></script>
        
        <!-- carousel - jquery include -->
        <script src="{{ asset('assets/js/slick.min.js') }}"></script>
        
        <!-- countdown timer - jquery include -->
        <script src="{{ asset('assets/js/countdown.js') }}"></script>
        
        <!-- popup images & videos - jquery include -->
        <script src="{{ asset('assets/js/magnific-popup.min.js') }}"></script>
        
        <!-- filtering & masonry layout - jquery include -->
        <script src="{{ asset('assets/js/isotope.pkgd.min.js') }}"></script>
        <script src="{{ asset('assets/js/masonry.pkgd.min.js') }}"></script>
        <script src="{{ asset('assets/js/imagesloaded.pkgd.min.js') }}"></script>
        
        <!-- jquery ui - jquery include -->
        <script src="{{ asset('assets/js/jquery-ui.js') }}"></script>
        
        <!-- custom - jquery include -->
        <script src="{{ asset('assets/js/custom.js') }}"></script>
        
        <!-- sweetalert2 -->
	    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </body>
    
    <script>
		
    	// vue 分頁
    	Vue.component('paginate', VuejsPaginate);
    	
        $(function(){
        	$('.btn_close').bind('click',function(){
        		$('.modal').modal('hide');
        	});
        })
  
        var vm_reply = new Vue({
      	    el: '#replyMessage',
          	data:{
          	    arr_reply: {},
          	},
          	watch:{
          	    arr_reply: function(val){
          	     // console.log(Object.keys(val).length);
          	    }
          	}
      	})
        
    </script>
    
    @yield('jquery')
    @yield('vue')
    
</html>