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
						    <th>#</th>
							<th>商品</th>
							<th>分期/直購</th>
							<th>單價</th>
							<th>數量</th>
							<th>總價</th>
						</tr>
					</thead>
					<tbody>
						<tr v-for="(row,index) in info" v-if="Object.keys(info).length > 0">
						    <td><input type="checkbox" class="checkbox" :checked="row.checked" @change="chooseItem(index)" :disabled="info.choose == 0"/></td>
							<td>
								<div class="cart_product">
									<div class="item_image">
										<img :src="row.image" alt="image_not_found">
									</div>
									<div class="item_content">
										<h4 class="item_title">@{{ row.p_name }}</h4>
										<span class="item_type mb-2">@{{ row.attr_name }}</span>
										<!--<span class="item_type mb-2">容量：256G</span>-->
									</div>
								</div>
							</td>
							<td>
							    <span v-if="row.period_type == 0">直購</span>
							    <span v-else>分期</span>
							</td>
							<td><span>$@{{ row.price_review | currency }}</span></td>
							<td><input type="number" name="" v-model="row.quantity" @input="changeQuantity(index)"/></td>
							<td><span class="total_price">$@{{ row.price_total | currency }}</span></td>
						</tr>
						<tr v-if="Object.keys(info).length > 0">
						    <td colspan=4><h4 class="item_title">已選總計</h4></td>
							<td><span>@{{ quantity | currency }}</span></td>
							<td><span class="total_price">$@{{ price_total | currency }}</span></td>
						</tr>
						<tr v-if="Object.keys(info).length == 0">
							<td colspan=6 style="text-align:center"><span >購物車為空</span></td>
						</tr>
					</tbody>
				</table>
			</div>
			<div id="error_alert" class="alert alert-danger" role="alert" style="display: none">
    			<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    	    	尚未選擇商品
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
            produceUrl:"{!! URL::route('User.produce.produceCartOrder', ['chain' => $TPL['chain']] ) !!}",
            error:{
                'reply': ''
            },
            info: {},
            years:[],
            months:["1","2","3","4","5","6","7","8","9","10","11","12"],
            days:[],
            str_personal: '',
            str_job: '',
            str_bank: '',
            price_total: 0,
            quantity: 0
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
                            
                            for(var i=0;i< Object.keys(vm.info).length;i++){
                                
                                var ary_period = vm.info[i].ary_period;
                                
                                if(ary_period.interest_type == 1){
                                    vm.info[i]._interest = ary_period.interest;
                                    
                                }else{
                                    vm.info[i]._interest = Math.round(parseFloat(vm.info[i].original_price) * (parseFloat(ary_period.interest)/100));
                                }
                                
                                vm.info[i].price_review = parseFloat(vm.info[i].original_price) + parseFloat(vm.info[i]._interest);
                                vm.info[i].price_total = vm.info[i].quantity * vm.info[i].price_review;
                                vm.info[i].choose = 1; // 可勾選/不可勾選(預設為可勾選)
                                vm.info[i].checked = false; // 預設尚未勾選
                            }
                            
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
                
                this.calculate();
                
            },
            chooseItem: function(key){
                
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
                    
                    var has_checked = 0;
                    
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
                
                this.calculate();
            },
            calculate: function(){
                
                this.quantity = 0;
                this.price_total = 0;
                
                //檢查勾起的選項並
                for(var i=0;i<Object.keys(this.info).length; i++){
                    
                    if(this.info[i].checked){
                        this.quantity = parseInt(this.quantity) + parseInt(this.info[i].quantity);
                        this.price_total = parseFloat(this.price_total) + parseFloat(this.info[i].price_total);
                    }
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
                
                try{
                    axios.post(this.produceUrl,{
                        chain : "{{ $TPL['chain'] }}",
                        symbol : "USDT",
                        info: _info,
                        ary_attribute: ary_attribute,
                        periodData: periodData
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            var order_no = vm.info.order_no;
                            
                            window.location.href="{!! URL::route('User.view.step1', ['chain' => $TPL['chain']] ) !!}";
                            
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