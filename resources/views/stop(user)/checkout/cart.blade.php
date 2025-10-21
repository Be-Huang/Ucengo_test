@extends('user.template')

@section('content.main')
    <!-- breadcrumb_section - start
		================================================== -->
	<section class="breadcrumb_section text-white text-center text-uppercase d-flex align-items-end clearfix"
		data-background="{{ asset('assets/images/page-banner.jpg') }}">
		<div class="overlay" data-bg-color="#864802"></div>
		<div class="container">
			<h1 class="page_title text-white">Cart</h1>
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
	<section class="cart_section sec_ptb_140 clearfix">
		<div class="container">

			<div class="cart_table mb_50">
				<table class="table">
					<thead class="text-uppercase bg-white border-bottom">
						<tr>
						    <th><input type="checkbox" class="checkbox" :checked="checked" @change="chooseItem()"/></th>
							<th>商品</th>
							<!--<th>分期/直購</th>-->
							<th>單價</th>
							<th>數量</th>
							<th>總價</th>
							<th @click="deleteCart()">刪除</th>
						</tr>
					</thead>
					<tbody>
						<tr v-for="(row,index) in info" v-if="Object.keys(info).length > 0">
						    <td><input type="checkbox" class="checkbox" :checked="row.checked" @change="chooseItem(index)"/></td>
							<td @click="gotoPage(row.productData.product_no)" style="cursor:pointer">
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
							<td><span>@{{ row.price_review | currency }} @{{ symbol }}</span></td>
							<td>
							    <input type="number" name="" v-model="row.quantity" :max="row.productData.stock" @input="changeQuantity(index)"/>
							</td>
							<td><span>@{{ row.price_total | currency }} @{{ symbol }}</span></td>
							<td></td>
						</tr>
						<tr v-if="Object.keys(info).length == 0">
							<td colspan=6 style="text-align:center"><span >購物車為空</span></td>
						</tr>
					</tbody>
				</table>
			</div>
			<h5>已套用優惠</h5>
			<div id="discount" class="alert alert-secondary" role="alert" v-for="(row,index) in ary_discount">
    			<i class="fa fa-info-circle" aria-hidden="true"></i>
    	    	<span v-if="row.type == 1">全站滿 @{{ row.minimum_purchase | currency }} @{{ row.symbol }} 可享折扣 @{{ row.discount | currency }} @{{ row.symbol }} </span>
    			<span v-else-if="row.type == 2">@{{ row.category_name }} 滿 @{{ row.minimum_purchase | currency }} @{{ row.symbol }} 可享折扣 @{{ row.discount | currency }} @{{ row.symbol }}</span>
    	    </div>
    	    <div id="coupon" class="alert alert-info" role="alert" v-for="(row,index) in ary_coupon" v-if="row.redeemable_times > row.redeemed_times">
    	        <i class="fa fa-info-circle" aria-hidden="true"></i>
    			<span v-if="row.type == 1">使用折扣碼 @{{ row.code }} 可享折扣 @{{ row.amount | currency }} @{{ row.symbol }} </span>
    			<span v-else-if="row.type == 2">@{{ row.category_name }} 使用折扣碼 @{{ row.code }} 可享折扣 @{{ row.amount | currency }} @{{ row.symbol }}</span>
    			<span v-else-if="row.type == 3">@{{ row.product_name }} 使用折扣碼 @{{ row.code }} 可享折扣 @{{ row.amount | currency }} @{{ row.symbol }}</span>
    		</div>
    	    <br>
			<div class="row">
			    <div class="col-sm-8 d-flex">
    			    <label for="" class="col-sm-2 col-form-label">優惠券代碼</label>
    			    <input type="text" id="btn_coupon" class="form-control mr-2" v-model="coupon" :disabled="check_coupon == 1"> 
    			    <button class="custom_btn bg_default_red text-uppercase text-nowrap p-2" @click="checkCoupon()" v-if="check_coupon == 0">確認使用</button>
    			</div>
			</div>
			<br>
			<div class="billing_form mb_50">
			    <div class="form_wrap">
    			    <div class="row">
            			<div class="col-sm-12 d-flex">
            			    <label for="" class="col-sm-10 col-form-label"><h5 class="item_title">商品總額</h5></label>
            			    <span>@{{ choose_total | currency }} @{{ symbol }}</span>
            			</div>
            			<div class="col-sm-12 d-flex">
            			    <label for="" class="col-sm-10 col-form-label"><h5 class="item_title">運費</h5></label>
            			    <span>@{{ shipping_fee | currency }} @{{ symbol }}</span>
            			</div>
            			<div class="col-sm-12 d-flex">
            			    <label for="" class="col-sm-10 col-form-label"><h5 class="item_title">折抵金額</h5></label>
            			    <span>-@{{ discounted | currency }} @{{ symbol }}</span>
            			</div>
            			<div class="col-sm-12 d-flex">
            			    <label for="" class="col-sm-10 col-form-label"><h5 class="item_title">已選總額</h5></label>
            			    <span>@{{ price_total | currency }} @{{ symbol }}</span>
            			</div>
            		</div>
            	</div>
			</div>
			<br>
			<div id="error_alert" class="alert alert-danger" role="alert" style="display: none">
    			<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    	    	尚未選擇商品
    	    </div>
    	    <div id="nostock" class="alert alert-danger" role="alert" style="display: none">
    			<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                庫存不足！非常抱歉，目前無法訂購
    	    </div>
    	    <div id="coupon" class="alert alert-danger" role="alert" style="display: none">
    			<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    			優惠券使用資格不符，無法使用！
    		</div>
    		<div id="error" class="alert alert-danger" role="alert" style="display: none">
    			<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    			發生錯誤，無法下單！
    		</div>
			
			<div class="text-center mt-5" v-if="Object.keys(info).length > 0">
				<a class="custom_btn bg_default_red" @click="produceOrder()">前往結帳</a>
			</div>

		</div>
	</section>
	<!-- cart_section - end
		================================================== -->
@stop

@section('jquery')

<script type="text/javascript">
    $(function(){
	  
	    if (!!window.performance && window.performance.navigation.type === 2) {
            // console.log('backforward');
            $('.loader-wrap').show();
        }
	
        window.onpageshow = function(event) {
            if (event.persisted) {
                window.location.assign("{!! URL::route('User.view.step1', ['chain' => $TPL['chain']] ) !!}"); 
            }
        };
	})
	
	function updateZip(){
	    $('#current_zip').val($('#resident_zip').val());
		$('#current_addr').val($('#resident_addr').val());
	}
</script>
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('User.cart.getInfo', ['chain' => $TPL['chain']] ) !!}",
            couponUrl:"{!! URL::route('User.produce.checkCoupon', ['chain' => $TPL['chain']] ) !!}",
            produceUrl:"{!! URL::route('User.produce.produceCartOrder', ['chain' => $TPL['chain']] ) !!}",
            updateUrl:"{!! URL::route('User.cart.updateData', ['chain' => $TPL['chain']] ) !!}",
            deleteUrl:"{!! URL::route('User.cart.deleteCart', ['chain' => $TPL['chain']] ) !!}",
            error:{},
            info: {},
            delivery: {},
            ary_discount: {},
            ary_coupon: {},
            checked: true,
            coupon: '',
            coupon_id: null,
            check_coupon: 0,
            choose_total: 0,
            shipping_fee: 0,
            discount_total: 0,
            coupon_total: 0,
            price_total: 0,
            discounted: 0,
            quantity: 0,
            symbol: 'USDT'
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
                        
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            vm.info = response.data.Info;
                            vm.delivery = response.data.Delivery;
                            vm.ary_discount = response.data.ary_discount;
                            vm.ary_coupon = response.data.ary_coupon;
                            
                            for(var i=0;i< Object.keys(vm.info).length;i++){
                                
                                var ary_period = vm.info[i].ary_period;
                                
                                if(ary_period.interest_type == 1){
                                    vm.info[i]._interest = ary_period.interest;
                                    
                                }else{
                                    vm.info[i]._interest = Math.round(parseFloat(vm.info[i].discounted_price) * (parseFloat(ary_period.interest)/100));
                                }
                                
                                vm.info[i].price_review = parseFloat(vm.info[i].discounted_price) + parseFloat(vm.info[i]._interest);
                                vm.info[i].price_total = vm.info[i].quantity * vm.info[i].price_review;
                                vm.info[i].choose = 1; // 可勾選/不可勾選(預設為可勾選)
                                vm.info[i].checked = true; // 預設尚未勾選
                                
                            }
                            
                            vm.calculate();
                            
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
            changeQuantity: function(key){
                console.log(this.info[key]);
                
                if(this.info[key].quantity.length == 0 || parseInt(this.info[key].quantity) <= 0){
                    this.info[key].quantity = 0;
                }
                
                this.info[key].price_total = this.info[key].quantity * this.info[key].price_review;
                
                this.calculate(key);
                
            },
            chooseItem: function(key=null){
                
                if(key == null){
                    for(var i=0;i<Object.keys(this.info).length; i++){
                        
                        if(this.info[i].checked){
                            this.info[i].checked = false;
                            this.checked = false;
                        }else{
                            this.info[i].checked = true;
                            this.checked = true;
                        }
                    }
                }else{
                    
                    var period_type = this.info[key].period_type;
                    
                    if(!this.info[key].checked){
                        
                        //如果勾選直購/分期的某項，則另一類型的商品均不得勾選
                        for(var i=0;i<Object.keys(this.info).length; i++){
                            if(this.info[i].period_type != period_type){
                                this.info[i].choose = 0;
                            }
                        }
                        
                        this.info[key].checked = true;
                        
                    }else{
                        
                        //檢查是否有還有勾選的選項
                        for(var i=0;i<Object.keys(this.info).length; i++){
                            if(this.info[i].checked){
                                has_checked ++ ;
                            }
                        }
                        
                        //若無選擇則開起全部的選項
                        if(has_checked == 0){
                            
                            for(var i=0;i<Object.keys(this.info).length; i++){
                                this.info[i].choose = 1;
                            }
                        }
                        
                        this.info[key].checked = false;
                    }
                    
                    var checked = 0;
                    for(var i=0;i<Object.keys(this.info).length; i++){
                        if(this.info[i].checked){
                            checked++;
                        }
                    }
                    
                    if(has_checked == Object.keys(this.info).length){
                        this.checked = true;
                    }else{
                        this.checked = false;
                    }
                }
                
                for(var i=0;i<Object.keys(this.ary_discount).length; i++){
                    this.ary_discount[i].used = 0;
                }
                
                this.calculate();
            },
            checkCoupon: function(){
                
                var _info = [];
                var key = 0;
                
                for(var i=0;i<Object.keys(this.info).length; i++){
                    
                    if(this.info[i].checked){
                        _info[key] = this.info[i];
                        key ++ ;
                    }
                }
                
                try{
                    axios.post(this.couponUrl,{
                        chain : "{{ $TPL['chain'] }}",
                        symbol : "USDT",
                        info: _info,
                        coupon: this.coupon
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(!response.data.status){
                            
                            if(response.data.message == 'message'){
                                $('#coupon').show(); 
                            }else{
                                $('#error').show(); 
                            }

                            return;
                        }else if(response.data.status){
                            vm.coupon_total = response.data.discount;
                            vm.coupon_id = response.data.coupon_id;
                            vm.discounted = parseFloat(vm.discount_total) + parseFloat(vm.coupon_total);
                            vm.check_coupon = 1;
                            
                            vm.calculate();
                        }
                        
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            },
            calculate: function(key=null){
                
                this.quantity = 0;
                this.choose_total = 0;
                this.price_total = 0;
                this.discount_total = 0;
                
                //檢查勾起的選項並
                for(var i=0;i<Object.keys(this.info).length; i++){
                    
                    if(this.info[i].checked){
                        
                        this.quantity = parseInt(this.quantity) + parseInt(this.info[i].quantity);
                        this.choose_total = parseFloat(this.choose_total) + parseFloat(this.info[i].price_total);
                        
                        for(var k=0;k<Object.keys(this.ary_discount).length; k++){
                            
                            if(this.ary_discount[k].type == 1){
                                
                                if(parseFloat(this.choose_total) >= parseFloat(this.ary_discount[k].minimum_purchase) && this.ary_discount[k].used == 0){
                                    this.discount_total = parseFloat(this.discount_total) + parseFloat(this.ary_discount[k].discount);
                                    this.ary_discount[k].used = 1;
                                }
                            }else{
                                
                                if(this.ary_discount[k].category_id == this.info[i].productData.category_id){
                                    
                                    if(parseFloat(this.info[i].price_total) >= parseFloat(this.ary_discount[k].minimum_purchase) && this.ary_discount[k].used == 0){
                                        
                                        this.discount_total = parseFloat(this.discount_total) + parseFloat(this.ary_discount[k].discount);
                                        this.ary_discount[k].used = 1;
                                    }
                                }
                            }
                        }
                    }
                }
                
                if(this.choose_total >= this.delivery.free_shipping || this.choose_total == 0)
                {
                    this.shipping_fee = 0;
                }else{
                    this.shipping_fee = this.delivery.free_shipping;
                }
                
                this.discounted = parseFloat(this.discount_total) + parseFloat(this.coupon_total);
                
                this.price_total = parseFloat(this.choose_total) + parseFloat(this.shipping_fee) - parseFloat(this.discounted);
                
                if(key != null){
                    this.updateData(key);
                }
                
            },
            updateData: function(key){
                
                try{
                    axios.post(this.updateUrl,{
                        chain : "{{ $TPL['chain'] }}",
                        symbol : "USDT",
                        info: this.info[key],
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(!response.data.status){
                            
                            $('#error').show(); 
                            return;
                        }
                        
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            },
            produceOrder: function(){
                
                var _info = [];
                var ary_attribute = [];
                var periodData = [];
                var key = 0;
                
                for(var i=0;i<Object.keys(this.info).length; i++){
                    
                    if(this.info[i].checked){
                        _info[key] = this.info[i];
                        _info[key].fee = this.info[i]['productData'].fee;
                        _info[key].fee_type = this.info[i]['productData'].fee_type;
                        _info[key].insurance = this.info[i]['productData'].insurance;
                        _info[key].shipping_fee = this.info[i]['productData'].shipping_fee;
                        
                        ary_attribute[key] = JSON.parse(this.info[i].attributeData);
                        periodData[key] = this.info[i].ary_period;
                        key ++ ;
                    }
                }
                
                if(Object.keys(_info).length == 0){
                	$('#error_alert').show();
                }
                
                // console.log(_info);return;
                
                try{
                    axios.post(this.produceUrl,{
                        chain : "{{ $TPL['chain'] }}",
                        symbol : "USDT",
                        shipping_fee: this.shipping_fee,
                        products_total: this.choose_total,
                        discount_total: this.discounted,
                        coupon_id: this.coupon_id,
                        info: _info,
                        ary_attribute: ary_attribute,
                        periodData: periodData,
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            var order_no = vm.info.order_no;
                            
                            window.location.href="{!! URL::route('User.view.step1', ['chain' => $TPL['chain']] ) !!}";
                            
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                        	
                        	let error_data = response.data.core_msg.core_msg;
                        
                			error_data.forEach(function(item, index){
                			    
                			    if(item == "insufficient_stock"){
                			        $('#nostock').show();
                			    }else{
                			        $('#error').show();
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
            },
            deleteCart: function(){
                
                try{
                    axios.post(this.deleteUrl,{
                        chain : "{{ $TPL['chain'] }}",
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            $('.badge').html(response.data.badge);
                            vm.getData();
                            
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                        	
                        	
                        }else{
							$('#error').show();                        
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            },
            gotoPage: function(product_no){
                window.location.href="{!! URL::route('User.view.product', ['chain' => $TPL['chain']] ) !!}?product="+product_no;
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