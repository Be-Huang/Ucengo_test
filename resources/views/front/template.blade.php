<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UCENGO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="shortcut icon" href="{{ asset('front/images/logo_icon.png') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bs-stepper/dist/css/bs-stepper.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('front/css/main.css') }}?t={{time()}}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vue/1.0.18/vue.min.js"></script>
    <!--<script src="https://cdn.jsdelivr.net/npm/vue@2.6.14"></script>-->
    <script src="{{ asset('Core/js/core/vue2.4.2.js') }}"></script>
    <script src="{{ asset('js/plugin/vuejs-paginate/vuejs-paginate-2.0.1.js') }}?t={{time()}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.0.0-alpha.1/axios.min.js"></script>
        
    <script src="{{ asset('assets/js/jquery-3.5.1.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/web3@latest/dist/web3.min.js"></script>
        
    <script src="{{ asset('js/appbridge.js') }}?t={{time()}}" /></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.30.1/moment.min.js"></script>
    
    <!-- Vue 2 -->
    <script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js"></script>
    <!-- vuejs-datepicker -->
    <script src="https://unpkg.com/vuejs-datepicker"></script>
        
    @switch($TPL['chain'])
        @case('tron')
            @include('front.chain.tron')
            @break
        
        @case('ethereum')
            @include('front.chain.ethereum')
            @break
        
    @endswitch
</head>

<body>
    <!-- backtop -->
    <div class="backtop-wrap">
        @include('front.layouts.backtop')
    </div>
    <div class="main-content">
        <!-- HEADER -->
        <header class="header-wrap">
            @include('front.layouts.header')
        </header>
        <div class="scroll-content">
            <input type="hidden" id="ethereum_usdt_contract" value="{{ $BASE_TPL['ethereum_usdt_contract'] }}"/>
            <input type="hidden" id="tron_usdt_contract" value="{{ $BASE_TPL['tron_usdt_contract'] }}"/>
            <input type="hidden" id="net" value="{{ $BASE_TPL['net'] }}"/>
            @include('front.layouts.content')
            <!-- FOOTER -->
            <div class="footer-wrap">
                @include('front.layouts.footer')
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous">
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" type="text/javascript"></script>
    <script src="{{ asset('front/js/main.js') }}?t={{time()}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!-- sweetalert2 -->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
        $(window).on('load', function () {
            $('#announcementModal').modal('show');
            
            var swiper = new Swiper(".banner-swiper", {
                slidesPerView: "auto",
                // centeredSlides: true,
                spaceBetween: 8
            });
            
            var swipers = new Swiper(".productSwiper", {
                pagination: {
                    el: ".swiper-pagination",
                    type: "fraction",
                }
            });
            
            $(".search").on( "keyup", function() {
                var data = $(this).val();
                $(".search").val(data);
            });
            
            $('.submit_btn').click(function(){
                var data = $('.search').val();
                window.location.href="{!! URL::route('User.view.search', ['chain' => $TPL['chain'] ] ) !!}?data="+data;
            });
            
            $('#show_lang').bind('click',function(){
                if($('#lang_icon').attr('class') == 'fa fa-chevron-down'){
                    $('#lang_icon').attr('class','fa fa-chevron-up');
                    $('#lang_ul').show();
                }else if($('#lang_icon').attr('class') == 'fa fa-chevron-up'){
                    $('#lang_icon').attr('class','fa fa-chevron-down');
                    $('#lang_ul').hide();
                }
            });
        });
        
    </script>
    @yield('jquery')
    @yield('vue')
</body>

</html>