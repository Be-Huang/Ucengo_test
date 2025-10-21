@extends('user.template')

@section('content.main')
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


	<!-- checkout_section - start
		================================================== -->
	<section class="checkout_section sec_ptb_140 clearfix">
		<div class="container">
			<ul class="checkout_step ul_li clearfix">
				<li class="activated"><a href="#"><span>01.</span>收件資訊</a></li>
				<li class="active"><a href="#"><span>02.</span> 簽署合約</a></li>
			</ul>

			<div class="cart_table mb_50">
				<table class="table">
					<thead class="text-uppercase bg-white border-bottom">
						<tr>
							<th>商品</th>
							<!--<th>分期/直購</th>-->
							<th>單價</th>
							<th>數量</th>
							<th>總價</th>
						</tr>
					</thead>
					<tbody>
						<tr v-for="(row,index) in detail">
							<td>
								<div class="cart_product">
									<div class="item_image">
										<img :src="row.image" alt="image_not_found">
									</div>
									<div class="item_content">
										<h4 class="item_title">@{{ row.p_name }}</h4>
										<span class="item_type mb-2">@{{ row.attr_name }}</span>
									</div>
								</div>
							</td>
							<!--<td>-->
							<!--    <span v-if="row.period_type == 0">直購</span>-->
							<!--    <span v-else>分期</span>-->
							<!--</td>-->
							<td><span>@{{ row.price_review | currency }} @{{ row.symbol }}</span></td>
							<td>@{{ row.num | currency }}</td>
							<td><span class="total_price">@{{ row.price_total | currency }} @{{ row.symbol }}</span></td>
						</tr>
						<tr>
						    <td colspan=2><h4 class="item_title">總計</h4></td>
							<td><span>@{{ num | currency }}</span></td>
							<td><span class="total_price">@{{ price_review | currency }} @{{ symbol }}</span></td>
						</tr>
					</tbody>
				</table>
			</div>
			<div id="div_error">
				<div id="error_alert" class="alert alert-danger" role="alert" style="display: none">
	    			<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
	    	    	@{{ str_error }}
	    	    </div>
	    	    <div id="error" class="alert alert-danger" role="alert" style="display: none">
	    			<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
	    	        發生錯誤！
	   	        </div>
   	        </div>
			<h3 class="form_title mb_30">合約簽署</h3>
			<div class="order_complete_alart text-center">
				<div class="contract p-2 text-left" id="contract">
					
				</div>
			</div>
			<div class="checkbox_item py-3 mb_50">
				<div class="mb-2">
					<label for="agree_1">
						<input id="agree_1" type="checkbox" disabled>我已閱讀並同意服務條款
					</label>
				</div>
				<div>
					<label for="agree_2">
						<input id="agree_2" type="checkbox">我已閱讀並同意
						<a class="color-main" href="{!! URL::route('User.view.installment_contract', ['chain' => $TPL['chain']] ) !!}" target="_blank" v-if="info.period_review > 0">分期契約</a><label v-if="info.period_review > 0">、</label>
						<a class="color-main" href="{!! URL::route('User.view.privacy', ['chain' => $TPL['chain']] ) !!}" target="_blank">隱私聲明</a><label>、</label>
						<a class="color-main" href="{!! URL::route('User.view.disclaimer', ['chain' => $TPL['chain']] ) !!}" target="_blank">免責聲明</a>
					</label>
				</div>
			</div>
			<h3 class="form_title mb_30" v-if="info.price_type == 1">簽名</h3>
			<div class="order_complete_alart p-0" v-if="info.price_type == 1">
				<div class="w-100">
					<div class="signature-wrap">
						<div class="mx-auto signature signature_1" onclick="signaturePadClick(1)"></div>
					</div>
				</div>
			</div>
		</div>
		<div class="text-center mt-5">
			<a href="#" class="custom_btn bg_default_red mx-2" @click="returnPage()">上一步</a>
			<a href="#" class="custom_btn bg_default_red" @click="checkStock()">送 出</a>
			<button type="hidden" id="sendUSDTTransaction"></button>
		</div>


	</section>
	<!-- checkout_section - end
		================================================== -->
@stop

@section('jquery')
<!-- new 簽名js -->
<script src="{{ asset('assets/js/new-signature.js') }}"></script>
<script src="{{ asset('assets/js/new-signature_2.js') }}"></script>

<script type="text/javascript">
	
	$(function(){
		
		if (!!window.performance && window.performance.navigation.type === 2) {
            // console.log('backforward');
            $('.loader-wrap').show();
             window.location.href= "{!! URL::route('User.view.index', ['chain' => $TPL['chain']] ) !!}";
        }
	
        window.onpageshow = function(event) {
            if (event.persisted) {
                window.location.assign("{!! URL::route('User.view.index', ['chain' => $TPL['chain']] ) !!}"); 
            }
        };
        
        let contract = document.getElementById("contract");
        let agree_1 = document.getElementById("agree_1");
        
        contract.onscroll = function () {  
            if (contract.scrollHeight - contract.scrollTop <= contract.clientHeight + 20) {
            	agree_1.disabled = false;
            	// agree_1.onclick = function () {
	            //     if (agree_1.checked) {
	            //         button.disabled = false;
	            //         button.onclick = function () {
	            //           // alert("注册成功！");
	            //         }
	            //     }
	            // }
                
            }
        }
	})
</script>
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('User.produce.getInfo', ['chain' => $TPL['chain']] ) !!}",
            checkStockUrl:"{!! URL::route('User.produce.checkProduceOrderStock', ['chain' => $TPL['chain']] ) !!}",
            updateUrl:"{!! URL::route('User.produce.updateData', ['chain' => $TPL['chain']] ) !!}",
            info: {},
            detail: {},
            purchaser: {
            },
            ProductData: {},
            contract: {},
            order_no: "{{ $TPL['order_no'] }}",
            str_error: '',
            price_review: 0,
            num: 0,
            symbol:'',
            from: '',
            to: ''
        },
        watch:{
        },
        created(){
            this.$nextTick( () => {
                this.getData();
            })
        },
        methods:{
            getData: function(){
                
                try{
                    axios.post(this.url,{
                        order_no: this.order_no,
                        chain: "{{ $TPL['chain'] }}"
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            vm.info = response.data.Info;
                            vm.detail = response.data.Detail;
                            vm.purchaser = response.data.purchaser;
                            vm.ProductData = response.data.ProductData;
                            vm.contract = response.data.contract;
                            vm.to = response.data.systemWallet.address;
                            
                            if(vm.info.interest_type_review == 1){
                                vm.info._interest = vm.info.interest;
                                
                            }else{
                                vm.info._interest = Math.round(parseFloat(vm.info.price_review) * (parseFloat(vm.info.interest_review)/100));
                            }
                            
                            vm.price_review = parseFloat(vm.info.price_review) + parseFloat(vm.info._interest);
                            
                            for(var i=0;i< Object.keys(vm.detail).length;i++){
                                
                                vm.detail[i].price_review = parseFloat(vm.detail[i].price_review) + parseFloat(vm.info._interest);
                                vm.detail[i].price_total = vm.detail[i].num * vm.detail[i].price_review;
                                vm.num = parseInt(vm.num) + parseInt(vm.detail[i].num);
                                vm.symbol = vm.detail[i].symbol;
                            }
                            
                            $('.contract').html(vm.contract.trade_contract);
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
            returnPage: function(){
            	window.location.href="{!! URL::route('User.view.step1', ['chain' => $TPL['chain']] ) !!}";
            },
            checkStock: function(){
            	
            	try{
            		axios.post(this.checkStockUrl,{
            			detail: this.detail,
	                    type: 3
            		}).then(function(response){
            			console.log(response.data);
            			
            			if(response.data.status){
            				vm.str_error = '';
            				$('#error_alert').hide();
            				vm.checkOrder();
            			}else{
            				if(response.data.message="庫存不足"){
            					vm.str_error = '庫存不足，無法下單！';
            				}else{
            					vm.str_error = '發生錯誤，無法下單！';
            				}
            				$('#error_alert').show();
            				
            				var headerHeight = $('.header_section').outerHeight(); // 獲取header的高度
							var targetOffset = $('#div_error').offset().top; // 獲取目標 div 的位置
							var scrollTo = targetOffset - headerHeight; // 調整滾動位置，減去 header 高度
										
							// 使用 animate 滾動頁面到目標 div
							$('html, body').animate({
				    			scrollTop: scrollTo
							}, 1000); // 1000 毫秒表示滾動的速度
            			}
            		}).catch(function(e){
            			console.log(e);
            		})
            	}catch(e){
            		console.log(e);
            	}
            },
            checkOrder: function(){
                
                // price_type 1:分期 2:直購
                if(this.info.price_type == 2){
                	
                	$('#sendUSDTTransaction').click();
                	
                }else if(this.info.price_type == 1){
                	
	                this.setOrder();
                }
            },
            setOrder: function(txID=null){
            	
            	$('#error_alert').hide();
            	
            	this.info.txID = txID;
            	this.sign_image = $('.signature_1').children().attr('src');  
            	
            	let str_error = '';
            	
            	if($('#agree_1').prop('checked') == false){
                	if(str_error == ''){
                		str_error = '尚未同意服務條款';
                	}else{
       					str_error = str_error + '、尚未同意服務條款';
   					}
            	}
            	
            	if($('#agree_2').prop('checked') == false){
                	if(str_error == ''){
                		str_error = '尚未同意分期契約、隱私聲明、免責聲明';
                	}else{
       					str_error = str_error + '、尚未同意分期契約 & 隱私聲明 & 免責聲明';
   					}
            	}
            	
            	// price_type 1:分期 2:直購
	            if(vm.info.price_type == 1){
            
		            if(typeof(this.sign_image) == 'undefined'){
		                if(str_error == ''){
	                		str_error = '尚未簽名';
	                	}else{
	       					str_error = str_error + '、尚未簽名';
	   					}
		            }
            	}
	            
	            if(str_error != ''){
                	vm.str_error = str_error;
                	$('#error_alert').show();
                	
                	var headerHeight = $('.header_section').outerHeight(); // 獲取header的高度
					var targetOffset = $('#div_error').offset().top; // 獲取目標 div 的位置
					var scrollTo = targetOffset - headerHeight; // 調整滾動位置，減去 header 高度
								
					// 使用 animate 滾動頁面到目標 div
					$('html, body').animate({
		    			scrollTop: scrollTo
					}, 1000); // 1000 毫秒表示滾動的速度
                	return;
                }
                
                try{
	            	axios.post(this.updateUrl,{
	                	info: this.info,
	                    purchaser: this.purchaser,
	                    sign_image: this.sign_image,
	                    type: 3
	                }).then(function(response){
	                    console.log(response.data);
	                        
	                    if(response.data.status){
	                            
	                        // price_type 1:分期 2:直購
	                        if(vm.info.price_type == 1)
	                        {
		                        Swal.fire({
									title: '成功',
									text: "您的訂單會在三天內審核。",
									icon: 'success',
									confirmButtonColor: '#F88600',
								}).then(function () {
									window.location.href="{!! URL::route('User.view.order', ['chain' => $TPL['chain']] ) !!}";
				                    return;
			                	});
				                	
	                        }else if(vm.info.price_type == 2)
	                        {
	                          	Swal.fire({
									title: '成功',
									text: "您的訂單已完成，請等候出貨通知。",
									icon: 'success',
									confirmButtonColor: '#F88600',
								}).then(function () {
									window.location.href="{!! URL::route('User.view.order', ['chain' => $TPL['chain']] ) !!}";
					                return;
				               	});
	                        }
	                        
	                    }else if(!response.data.status && response.data.type == 'error'){
	                            
	                        //訂單已產生 直接跳轉
	                        window.location.href="{!! URL::route('User.view.index', ['chain' => $TPL['chain']] ) !!}";
	                            
	                    }else if(!response.data.status && response.data.type == 'Vali-bad'){
	                        	
	                        vm.str_error = '';
	    					let error_data = response.data.core_msg.core_msg;
	    					let str_error = '';
	                        
	               			error_data.forEach(function(item, index){
	               				
	                			if(item == 'Year_of_Issue' || item == 'Year_of_Issue' || item == 'Year_of_Issue'){
	                				if(str_error == ''){
	                					str_error = '簽名';
	                				}else{
	               						if('簽名'.indexOf(str_error) < 0 ) { 
	               							str_error = str_error + '、簽名';
	               						}
	                				}
	                			}
	                				
	                			if(str_error != ''){
	                				vm.str_error = str_error + '有誤！';
	                				$('#error_alert').show();
	                				
	                				var headerHeight = $('.header_section').outerHeight(); // 獲取header的高度
							        var targetOffset = $('#div_error').offset().top; // 獲取目標 div 的位置
							        var scrollTo = targetOffset - headerHeight; // 調整滾動位置，減去 header 高度
								
							        // 使用 animate 滾動頁面到目標 div
							        $('html, body').animate({
		    							scrollTop: scrollTo
								    }, 1000); // 1000 毫秒表示滾動的速度
	               				}
	               			});
	               				
	                    }else{
	                      	$('#error').show();          	
	                    }
	                }).catch(function(e){
	                    console.log(e);
	                })
	            }catch(e){
	                console.log(e);
                }
                
            }
        },
        filters:{
        	currency(price){
              var Coin = parseFloat(price);
              var formattedPrice = Coin.toFixed(2);
              return formattedPrice.toLocaleString('en-US');  /* 寫法二：轉為千分號*/ 
            }
        }
    });
</script>
@stop