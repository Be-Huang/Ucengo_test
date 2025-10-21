@extends('user.template')

@section('content.main')
<!--<script src="https://cdn.jsdelivr.net/npm/web3@latest/dist/web3.min.js"></script>-->

<!--<script src="{{ asset('js/Ethereum/app2.js') }}"></script>-->
    <!-- breadcrumb_section - start
		================================================== -->
    <section class="breadcrumb_section text-white text-center text-uppercase d-flex align-items-end clearfix"
      data-background="{{ asset('assets/images/page-banner.jpg') }}">
        <div class="overlay" data-bg-color="#864802"></div>
        <div class="container">
            <h1 class="page_title text-white">Checkout</h1>
            <ul class="breadcrumb_nav ul_li_center clearfix">
                <li><a href="#!">Home</a></li>
                <li>Shop</li>
                <li>Checkout</li>
            </ul>
        </div>
    </section>
    <!-- breadcrumb_section - end
		================================================== -->

    <!-- cart_section - start
		================================================== -->
    <section class="cart_section my-5">
        <div class="container">
            <div class="billing_form mb_50">
                <h3 class="form_title mb_30">商品資訊</h3>
                <div class="form_wrap">
                    <div class="checkout_table">
                        <table class="table text-center">
                            <thead class="text-uppercase text-uppercase">
                                <tr>
                                    <th>商品名稱</th>
                                    <th>規格</th>
                                    <th>單價</th>
                                    <th>數量</th>
                                    <th>總價</th>
                                    <th v-if="info.payment_type == 1">期數</th>
                                    <th v-if="info.payment_type == 1">月付</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(row,index) in detail">
                                    <td>
                                        <div class="cart_product">
                                            <div class="item_image">
                                                <img :src="row.src" alt="image_not_found">
                                            </div>
                                            <div class="item_content">
                                                <h4 class="item_title mb-0">@{{ row.p_name }}</h4>
                                            </div>
                                        </div>
                                    </td>
                                    <td>@{{ row.attribute }}</td>
                                    <td>@{{ row.price_review | currency }}</td>
                                    <td>@{{ row.num | currency }}</td>
                                    <td>@{{ row.price_total | currency }}</td>
                                    <td v-if="row.payment_type == 1">@{{ row.period_review | currency }}期</td>
                                    <td v-if="row.payment_type == 1">@{{ row.monthly_payment | currency }}</td>
                                </tr>
                                <tr>
                                    <td class="text-left" colspan=3>
                                        <h4 class="subtotal_text">總額(@{{ info.symbol }})</h4>
                                    </td>
                                    <td>@{{ num | currency }}</td>
                                    <td v-if="info.payment_type == 1"></td>
                                    <td v-if="info.payment_type == 1"></td>
                                    <td>
                                        <h4 class="total_price">@{{ (price_review - info.shipping_fee) }}</h4>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="billing_form mb_50">
                <h3 class="form_title mb_30">帳務資訊</h3>
                <div class="form_wrap">
                    <div class="row">
                        <div class="col-12">
                            訂單編號：@{{ info.order_no }}
                        </div>
                        <div class="col-6" v-if="info.payment_type == 1">總繳費期數：@{{ info.period_review | currency }}</div>
                        
                        <div class="col-12" v-if="info.payment_type == 2">繳費哈希：@{{ direct.txID }}</div>
                        
                        <div class="col-6" v-if="info.payment_type == 2">交易狀態：@{{ direct.status }}</div>
                        
                        <div class="col-6">總繳費額：@{{ price_review | currency }} @{{ info.symbol }}</div>
                        
                        <div class="col-6 text-success" v-if="info.status >= 3 && info.payment_type == 1">已繳款期數：@{{ info._period | currency }}</div>
                        
                        <div class="col-6 text-success" v-if="info.status >= 3 && info.payment_type == 1">已繳款額：@{{ info.paid }}</div>
                        
                        <div class="col-12" v-if="info.status >= 3">
                            <hr class="my-2">
                        </div>
                        
                        <div class="col-6 text-danger" v-if="info.status >= 3 && info.payment_type == 1">尚未繳款期數：@{{ info.remain | currency }}</div>
                        
                        <div class="col-6 text-danger" v-if="info.status >= 3 && info.payment_type == 1">尚未繳款金額：@{{ info.unpaid }}</div>
                    </div>
                </div>
            </div>
    
            <div class="billing_form mb_50" v-if="info.status >= 3 && info.payment_type == 1">
                <h3 class="form_title mb_30">繳費詳情</h3>
                
                <div class="mb-4 search" v-if="info.status >= 3 && info.payment_type == 1">
                    <div class="row text-center search-table__th d-md-flex d-none py-2 m-0">
                        <div class="col-md-1">
                            <div>期數</div>
                        </div>
                        <div class="col-md-2">
                            <div>繳款編號</div>
                        </div>
                        <div class="col-md-1">
                            <div>本期金額</div>
                        </div>
                        <div class="col-md-1">
                            <div>滯納金</div>
                        </div>
                        <div class="col-md-2">
                            <div>繳費截止日</div>
                        </div>
                        <div class="col-md-1">
                            <div>繳款方式</div>
                        </div>
                        <div class="col-md-1">
                            <div>繳款狀態</div>
                        </div>
                        <div class="col-md-2">
                            <div>繳款日期</div>
                        </div>
                        <div class="col-md-1">
                            <div>立即繳費</div>
                        </div>
                    </div>
                    <div class="row search-table__td text-center align-items-center m-0" v-for="(row,index) in ary_installment">
                        <div class="col-md-1">
                            <div class="table-info" data-tabletitle="期數">第 @{{ row.period }} 期</div>
                        </div>
                        <div class="col-md-2">
                            <div class="table-info" data-tabletitle="繳款編號">@{{ row.customize_id }}</div>
                        </div>
                        <div class="col-md-1">
                            <div class="table-info" data-tabletitle="本期金額">@{{ row.monthly_pay }}</div>
                        </div>
                        <div class="col-md-1">
                            <div class="table-info" data-tabletitle="本期滯納金">@{{ row.late_fee }}</div>
                        </div>
                        <div class="col-md-2">
                            <div class="table-info" data-tabletitle="繳費截止日">@{{ row.deadline }}</div>
                        </div>
                        <div class="col-md-1">
                            <div class="table-info" data-tabletitle="繳款方式">
                                <span v-if="info.payment_status == 1">超商繳費</span>
                                <span v-else-if="info.payment_status == 2">ATM轉帳</span>
                                <span v-else-if="info.payment_status == 3">面交付款</span>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="table-info" data-tabletitle="繳款狀態">
                                <span v-if="info.installment_status == 2 && row.payment == 0" style="color:gray">已提前結案</span>
                				<span v-else-if="nowDate > row.deadline && row.payment == 0" style="color:red">已逾期</span>
            					<span v-else-if="row.payment > (row.monthly_pay + row.late_fee) && row.payment_date > row.deadline && row.payment != 0" style="color:brown">逾期-溢繳</span>
                    			<span v-else-if="row.payment < (row.monthly_pay + row.late_fee) && row.payment_date > row.deadline && row.payment != 0" style="color:orange">逾期-金額不足</span>
                    			<span v-else-if="row.payment_date > row.deadline && row.payment != 0" style="color:gray">逾期繳費完成</span>
            					<span v-else-if="row.payment == 0 && row.write_off_Info != null" style="color:orange">待審核</span>
                    			<span v-else-if="row.payment == 0" style="color:blue">尚未繳費</span>
            					<span v-else-if="row.payment > (row.monthly_pay + row.late_fee)" style="color:green">溢繳</span>
                    			<span v-else-if="row.payment < (row.monthly_pay + row.late_fee)" style="color:brown">金額不足</span>
            					<span v-else-if="row.payment == (row.monthly_pay + row.late_fee)">已繳費</span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="table-info" data-tabletitle="繳款時間">@{{ row.payment_date }}</div>
                        </div>
                        <div class="col-md-1">
                            <div class="table-info" data-tabletitle="立即繳費">
                                <!--<button class="custom_btn btn_border border_electronic h-auto my-1 p-1 px-3"-->
                                <!--    data-tabletitle="立即繳費" @click="pay(row.id)" v-if="row.datediff >= -10 && (row.ecpay_info == null || (row.ecpay_info != null && nowDate > row.ecpay_endDate)) && row.write_off_Info == null">繳費</button>-->
                                <!--<button class="custom_btn btn_border border_electronic h-auto my-1 p-1 px-3" data-tabletitle="繳費資訊" @click="gotoInfo(index)" v-else-if="(row.ecpay_info != null && row.ecpay_return == null) && row.write_off_Info == null">-->
                                <!--    繳費資訊-->
                                <!--</button>-->
                                <button class="custom_btn btn_border border_electronic h-auto my-1 p-1 px-3"
                                    data-tabletitle="立即繳費" @click="payToken(row.id,row.monthly_pay)">繳費</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4 search" v-if="info.status >= 1 && info.payment_type == 2">
                    <div class="row text-center search-table__th d-md-flex d-none py-2 m-0">
                        <div class="col-md-2">
                            <div>繳款編號</div>
                        </div>
                        <div class="col-md-1">
                            <div>繳款金額</div>
                        </div>
                        <div class="col-md-2">
                            <div>繳費截止日</div>
                        </div>
                        <div class="col-md-1">
                            <div>繳款方式</div>
                        </div>
                        <div class="col-md-1">
                            <div>繳款狀態</div>
                        </div>
                        <div class="col-md-2">
                            <div>繳款日期</div>
                        </div>
                        <div class="col-md-1">
                            <div>立即繳費</div>
                        </div>
                    </div>
                    <div class="row search-table__td text-center align-items-center m-0">
                        <div class="col-md-2">
                            <div class="table-info" data-tabletitle="繳款編號">@{{ payData.customize_id }}</div>
                        </div>
                        <div class="col-md-1">
                            <div class="table-info" data-tabletitle="繳款金額">@{{ payData.direct_pay | currency }}</div>
                        </div>
                        <div class="col-md-2">
                            <div class="table-info" data-tabletitle="繳費截止日">@{{ payData.deadline }}</div>
                        </div>
                        <div class="col-md-1">
                            <div class="table-info" data-tabletitle="繳款方式">
                                <span v-if="info.payment_status == 1">超商繳費</span>
                                <span v-else-if="info.payment_status == 2">ATM轉帳</span>
                                <span v-else-if="info.payment_status == 3">面交付款</span>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="table-info" data-tabletitle="繳款狀態">
                				<span v-if="nowDate > payData.deadline && payData.payment == 0" style="color:red">已逾期</span>
            					<span v-else-if="payData.payment > payData.direct_pay && payData.payment_date > payData.deadline && payData.payment != 0" style="color:brown">逾期-溢繳</span>
                    			<span v-else-if="payData.payment < payData.direct_pay && payData.payment_date > payData.deadline && payData.payment != 0" style="color:orange">逾期-金額不足</span>
                    			<span v-else-if="payData.payment_date > payData.deadline && payData.payment != 0" style="color:gray">逾期繳費完成</span>
            					<span v-else-if="payData.payment == 0 && payData.write_off_Info != null" style="color:orange">待審核</span>
                    			<span v-else-if="payData.payment == 0" style="color:blue">尚未繳費</span>
            					<span v-else-if="payData.payment > payData.direct_pay" style="color:green">溢繳</span>
                    			<span v-else-if="payData.payment < payData.direct_pay" style="color:brown">金額不足</span>
            					<span v-else-if="payData.payment == payData.direct_pay">已繳費</span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="table-info" data-tabletitle="繳款時間">@{{ payData.payment_date }}</div>
                        </div>
                        <div class="col-md-1">
                            <div class="table-info" data-tabletitle="立即繳費">
                                <!--<button class="custom_btn btn_border border_electronic h-auto my-1 p-1 px-3"-->
                                <!--    data-tabletitle="立即繳費" @click="payDirect(payData.o_id)" v-if="(payData.ecpay_info == null || (payData.ecpay_info != null && nowDate > payData.ecpay_endDate)) && payData.write_off_Info == null">繳費</button>-->
                                <!--<button class="custom_btn btn_border border_electronic h-auto my-1 p-1 px-3" data-tabletitle="繳費資訊" @click="gotoDirectInfo()" v-else-if="(payData.ecpay_info != null && payData.ecpay_return == null) && payData.write_off_Info == null">-->
                                <!--    繳費資訊-->
                                <!--</button>-->
                                <button class="custom_btn btn_border border_electronic h-auto my-1 p-1 px-3"
                                    data-tabletitle="立即繳費" @click="gotoInfo(payData.o_id)">繳費</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    
            <div class="text-center mt-5 ">
                <a href="{!! URL::route('User.view.order', ['chain' => $TPL['chain']] ) !!}" class="custom_btn bg_default_red">上一頁</a>
            </div>
        </div>
    </section>
    <!-- cart_section - end
		================================================== -->
		
    <form id="sendForm" :action="payurl" method="post">
        {{ csrf_field() }}
        <input type="hidden" name="id" id="sendForm_id"/>
    </form>
    <form id="InfoForm" :action="infourl" method="get">
        <input type="hidden" name="order" id="order"/>
    </form>
    
    <form id="sendDirect" :action="payDirecturl" method="post">
        {{ csrf_field() }}
        <input type="hidden" name="id" id="sendDirect_id"/>
    </form>
    
    <button type="button" class="btn btn-primary" id="eth_test" style="display: none;">交 易</button>
    <input type="hidden" class="form-control" id="balance" value=-99>
    <input type="hidden" class="form-control" id="send_addr">
    <input type="hidden" class="form-control" id="receiver">
    <input type="hidden" class="form-control" id="send_amount">
@stop

@section('jquery')
    <!--<script src="{{ asset('js/Ethereum/app2.js') }}?t={{time()}}"></script>-->
    <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/web3/1.6.1/web3.min.js"></script>-->
    <!--<script src="https://unpkg.com/@metamask/legacy-web3@latest/dist/metamask.web3.js"></script>-->
    <!--<script src="https://cdn.jsdelivr.net/npm/@truffle/contract@latest/dist/truffle-contract.min.js"></script>-->
    <!--<script src="{{ asset('fc_coin/app2_test.js?t=' . time()) }}"></script>-->
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url: "{!! URL::route('User.order.getInfo', ['chain' => $TPL['chain']] ) !!}",
            payurl: "{!! URL::route('User.installment.getPayCode', ['chain' => $TPL['chain']] ) !!}",
            payDirecturl: "{!! URL::route('User.order.getDirectCode', ['chain' => $TPL['chain']] ) !!}",
            infourl: "{!! URL::route('User.view.payInfo', ['chain' => $TPL['chain']] ) !!}",
            info: {},
            detail: {},
            direct: {},
            purchaser: {},
            payData: {},
            list: {},
            ary_installment: {},
            page_type: '{!! $TPL["page"] !!}',
            order_no: '{!! $TPL["order_no"] !!}',
            price_review: 0,
            num: 0,
            nowDate: '',
            page:1,
            cur_page: 1,
            page_total: 1,
            page_size: 1,
            orderStatus: 1,
            selectCoin:'USDT',
            send_toaddr: '0x3EbAc6FaBbe5c15823390506e30cc600aaa2af68'
        },
        created() {
            this.$nextTick(() => {
                this.getData();
            });  
        },
        methods:{
            getData: function(){
                
                try{
                    axios.post(this.url,{
                        order_no: this.order_no
                    }).then(function(response){
                        console.log(response.data);
                        vm.info = response.data.Info;
                        vm.detail = response.data.Detail;
                        vm.direct = response.data.DirectData;
                        vm.ary_installment = response.data.installment.data;
                        vm.payData = response.data.DirectData;
                        vm.purchaser = response.data.PurchaseData;

                        if(vm.info.paymeny_type == 1){
                            
                            if(vm.info.interest_type_review == 1){
                                vm.info._interest = vm.info.interest_review;
                                    
                            }else{
                                vm.info._interest = Math.round(parseFloat(vm.info.price_review) * (parseFloat(vm.info.interest_review)/100));
                            }
                            
                            vm.price_review = parseFloat(vm.info.price_review) + parseFloat(vm.info._interest) + parseFloat(vm.info.shipping_fee);
                        }else{
                            
                            vm.info._interest = 0; //直購無利息
                            vm.price_review = parseFloat(vm.info.price_review) + parseFloat(vm.info.shipping_fee);
                        }
                        
                        for(var i=0;i< Object.keys(vm.detail).length;i++){
                                
                            vm.detail[i].price_review = parseFloat(vm.detail[i].price_review) + parseFloat(vm.info._interest);
                            vm.detail[i].price_total = vm.detail[i].num * vm.detail[i].price_review;
                            vm.num = parseInt(vm.num) + parseInt(vm.detail[i].num);
                        }
                        
                        
                        let day = new Date().getDate();
            			let month = new Date().getMonth();
            			let year = new Date().getFullYear();
            			let hour = new Date().getHours();
            			let min = new Date().getMinutes();
            			let second = new Date().getSeconds();
            			month = month + 1;
            					
            			if(month < 10){
            				month = '0' + month;
            			}
            			if(day < 10){
            				day = '0' + day;
            			}
                        
                        vm.nowDate = year + '-' + month + '-' + day;
                        
                        if(vm.info.status >= 3 && vm.info.payment_type == 1){
                            
                            for(var i=0;i<vm.ary_installment.length; i++){
                				vm.ary_installment[i]['datediff'] = ((new Date(vm.nowDate).getTime()-new Date(vm.ary_installment[i]['deadline']).getTime())/1000/60/60/24); //繳費到期與本日區間(相差10天內才顯示繳款按鈕)
                				
                				vm.ary_installment[i]['ecpay_endDate'] = vm.ary_installment[i]['ecpay_endDate'] + ' ' + vm.ary_installment[i]['ecpay_endTime'];
                				
                				vm.ary_installment[0]['has_payment'] = 0;
                				
                				if(vm.ary_installment[0]['payment'] == 0){
                				    vm.ary_installment[0]['has_payment'] = 1;  //顯示可繳款按鈕(頭期未繳) 1:可繳 0:不可繳(未到繳費||已繳費)
                				}
                				
                				if(i >=1 && vm.ary_installment[i-1]['payment'] != 0 && vm.ary_installment[i]['payment'] == 0 && vm.ary_installment[0]['payment'] != 0){
                				    vm.ary_installment[i]['has_payment'] = 1;  //顯示可繳款按鈕(上期已繳&&這期未繳&&頭期已繳)
                				}
                				
                				// vm.ary_installment[i]['monthly_total'] = parseInt(vm.ary_installment[i]['monthly_pay']) + parseInt(vm.ary_installment[i]['late_fee']);
                				
                			}
                			
                        }
            			
                    })
                }catch(e){
                    console.log(e);
                }
            },
            pay: function(id){
                $('#sendForm_id').val(id);
            	$('#sendForm').submit();
            },
            gotoInfo: function(key){
                var period = (Array(3).join('0') + this.ary_installment[key].period).slice(-3); 
                $('#order').val(this.info.order_no + period);
            	$('#InfoForm').submit();
            },
            payDirect: function(id){
                $('#sendDirect_id').val(id);
            	$('#sendDirect').submit();
            },
            payToken: function(id,amount){
                console.log(id);
                $('#send_addr').val(this.send_toaddr);
                $('#send_amount').val(amount);
                
                $('#eth_test').click();
                // sendTransaction();
            },
            gotoDirectInfo: function(){
                $('#order').val(this.info.order_no);
            	$('#InfoForm').submit();
            },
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