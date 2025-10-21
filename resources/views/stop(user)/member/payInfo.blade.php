@extends('user.template')

@section('content.main')
    <!-- breadcrumb_section - start
		================================================== -->
    <section class="breadcrumb_section text-white text-center d-flex align-items-end clearfix" data-background="{{ asset('assets/images/login-bg.png') }}">
        <div class="overlay" data-bg-color="#ffce97"></div>
        <div class="container">
            <h2 class="page_title text-white">付款資訊</h2>
        </div>
    </section>
    <!-- breadcrumb_section - end
		================================================== -->

    <!-- register_section - start
		================================================== -->
    <section class="register_section has_overlay parallaxie clearfix" style="transform: translateY(-100px);">
        <div class="overlay"></div>
        <div class="container">
            <div class="reg_form_wrap login_form text-center" v-if="info.payment_status == 1">
                <svg class="barcode" jsbarcode-format="CODE39" :jsbarcode-value="info.barcode1" jsbarcode-textmargin="0"
                    jsbarcode-fontoptions="bold" jsbarcode-height="50">
                </svg>
                <br>
                <svg class="barcode" jsbarcode-format="CODE39" :jsbarcode-value="info.barcode2" jsbarcode-textmargin="0"
                    jsbarcode-fontoptions="bold" jsbarcode-height="50">
                </svg>
                <br>
                <svg class="barcode" jsbarcode-format="CODE39" :jsbarcode-value="info.barcode3" jsbarcode-textmargin="0"
                    jsbarcode-fontoptions="bold" jsbarcode-height="50">
                </svg>
                <hr>
                <ul class="text-left">
                    <li>僅能使用此處綁定銀行帳號進行入金和出金</li>
                    <li>每位用戶僅可綁定一個銀行帳戶，且須為本人持有，請勿綁定數位銀行帳戶以免出入金失敗。</li>
                </ul>
                <button type="submit" class="custom_btn bg_default_red px-2 text-nowrap ml-auto" data-toggle="modal"
                    @click="back()">返回</button>
            </div>
            <div class="reg_form_wrap login_form" v-else-if="info.payment_status == 2">
                <div class="mr-4">
                    <b>銀行代碼</b>
                    <h4>@{{ info.BankCode }}</h4>
                </div>
                <div>
                    <b>銀行帳號</b>
                    <h4>@{{ info.vAccount }}</h4>
                </div>
                <hr>
                <ul>
                    <li>僅能使用此處綁定銀行帳號進行入金和出金</li>
                    <li>每位用戶僅可綁定一個銀行帳戶，且須為本人持有，請勿綁定數位銀行帳戶以免出入金失敗。</li>
                </ul>
                <button type="submit" class="custom_btn bg_default_red px-2 text-nowrap ml-auto" data-toggle="modal"
                    @click="back()">返回</button>
    
            </div>
        </div>
    </section>
    <!-- register_section - end
		================================================== -->
@stop

@section('jquery')
<script src="{{ asset('assets/js/JsBarcode.all.min.js') }}"></script>

<script>
    JsBarcode(".barcode").init();
</script>
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url: "{!! URL::route('User.order.getPayInfo', ['chain' => $TPL['chain']] ) !!}",
            info: {
                barcode1: '',
                barcode2: '',
                barcode3: '',
            },
            ary_installment: {},
            period: '{!! $TPL["order"] !!}',
            nowDate: '',
        },
        created() {
            this.getData();
            // this.$nextTick(() => {
            //     this.getData();
            // });  
        },
        methods:{
            getData: function(){
                
                try{
                    axios.post(this.url,{
                        period: this.period
                    }).then(function(response){
                        console.log(response.data);
                        vm.info = response.data.Info;
                        
                        vm.$nextTick(() => {
                            JsBarcode(".barcode").init();
                        })
            			
                    })
                }catch(e){
                    console.log(e);
                }
            },
            back: function(){
                let order_no = this.info.order_no;
                window.location.href="{!! URL::route('User.view.orderInfo', ['chain' => $TPL['chain']] ) !!}?order_no=" + order_no;
            }
        },
        filters:{
        	currency(price){
              var Coin = parseFloat(price);
              var formattedPrice = Coin.toFixed(2);
              return formattedPrice.toLocaleString('en-US');  /* 寫法二：轉為千分號*/ 
            }
        }
    })
</script>
    
@stop