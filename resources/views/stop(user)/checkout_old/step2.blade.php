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

	<!-- cart_section - start
		================================================== -->
	<section class="cart_section sec_ptb_140 clearfix">
		<div class="container">
			<ul class="checkout_step ul_li clearfix">
			    <li class="activated"><a href="#"><span>01.</span>個人資料</a></li>
				<li class="active"><a href="#"><span>02.</span> 收件資訊</a></li>
				<li><a href="#"><span>03.</span> 證件上傳</a></li>
				<li><a href="#"><span>04.</span> 簽署合約</a></li>
			</ul>

			<div class="cart_table mb_50">
				<table class="table">
					<thead class="text-uppercase bg-white border-bottom">
						<tr>
							<th>商品</th>
							<th>分期/直購</th>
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
										<!--<span class="item_type mb-2">容量：256G</span>-->
									</div>
								</div>
							</td>
							<td>
							    <span v-if="row.period_type == 0">直購</span>
							    <span v-else>分期</span>
							</td>
							<td><span>$@{{ row.price_review | currency }}</span></td>
							<td>@{{ row.num | currency }}</td>
							<td><span class="total_price">$@{{ row.price_total | currency }}</span></td>
						</tr>
						<tr>
						    <td colspan=3><h4 class="item_title">總計</h4></td>
							<td><span>@{{ num | currency }}</span></td>
							<td><span class="total_price">$@{{ price_review | currency }}</span></td>
						</tr>
					</tbody>
				</table>
			</div>

			<div class="billing_form mb_50">
				<h3 class="form_title mb_30">收貨人資料</h3>
				<div id="error_purchaser" class="alert alert-danger" role="alert" style="display: none">
    				<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    		        @{{ str_purchaser }}
    	        </div>
    	        <div id="error" class="alert alert-danger" role="alert" style="display: none">
    				<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    		        發生錯誤！
    	        </div>
				<div class="form_wrap">
					<div class="form_item pb-4">
						<span class="input_title">付款方式<sup>*</sup></span>
						<select name="" class="w-100" v-model="info.payment_status">
							<option value="-99">請選擇</option>
                            <option v-for="(row,index) in ary_methods" :value="row.value">@{{ row.name }}</option>
						</select>
					</div>
					<div class="form_item pb-4">
						<span class="input_title">配送方式<sup>*</sup></span>
						<select name="" class="w-100" v-model="info.delivery">
							<option value="-99">請選擇</option>
                            <option v-for="(row,index) in ary_shipping" :value="row.value">@{{ row.name }}</option>
						</select>
					</div>
					<div class="form_item">
						
						<div class="d-flex align-items-center">
							<span class="input_title">是否同訂購人<sup>*</sup></span>
							<div class="checkbox_item d-flex pl-0">
								<label class="mb-0" for="secret_true">是</label>
								<input id="is_purchaser" class="purchaser" type="radio" value=1 v-model="is_purchaser">
							</div>
							<div class="checkbox_item d-flex pl-0">
								<label class="mb-0" for="secret_true">否</label>
								<input id="not_purchaser" class="purchaser" type="radio" value=0 v-model="is_purchaser">
							</div>
						</div>
					</div>
					<div class="form_item receiver_addr">
						<span class="input_title">收貨地址<sup>*</sup></span>
						<div class="d-flex city">
							<select name="" class="w-100 county" id="receiver_county" v-model="receiver_county">
							</select>
							<select name="" class="w-100 ml-2 district" id="receiver_district" v-model="receiver_district">
							</select>
							<input type="text" name="" id="inputCity" disabled>
							<input type="text" name="" id="inputState" disabled>
							<!--<input type="text" class="ml-2" placeholder="郵遞區號">-->
						</div>
						<input type="text" name="address" placeholder="詳細地址" id="receiver_addr" v-model="receiver_addr">
					</div>
					<div class="form_item">
						<span class="input_title">收貨人姓名<sup>*</sup></span>
						<input type="text" id="receiverName" v-model="receiverData.name">
					</div>
					<div class="form_item">
						<span class="input_title">收貨人手機<sup>*</sup></span>
						<input type="text" id="receiverPhone" v-model="receiverData.phone">
					</div>
					<div class="form_item">
						<span class="input_title">收貨人市話</span>
						<input type="text" id="receiverTel" v-model="receiverData.tel">
					</div>
					<div class="form_item pb-4">
						<span class="input_title">是否需要統編<sup>*</sup></span>
						<div class="checkbox_item d-flex pl-0">
							<div class="d-flex align-items-center">
								<label class="mb-0" for="secret_true">是</label>
								<input id="taxID_true" type="radio" name="taxID" value=1 v-model="receiverData.has_taxID">
							</div>
							<div class="d-flex align-items-center">
								<label class="mb-0" for="secret_false">否</label>
								<input id="taxID_false" type="radio" name="taxID" value=0 v-model="receiverData.has_taxID">
							</div>
						</div>
					</div>
					<div class="form_item">
						<span class="input_title">統一編號(8碼)<sup v-if="receiverData.has_taxID == 1">*</sup></span>
						<input type="mail" name="" v-model="receiverData.taxID" :disabled="receiverData.has_taxID == 0">
					</div>
					<div class="form_item">
						<span class="input_title">公司名稱<sup v-if="receiverData.has_taxID == 1">*</sup></span>
						<input type="mail" name="" v-model="receiverData.company" :disabled="receiverData.has_taxID == 0">
					</div>
					<div class="form_item">
						<span class="input_title">收貨備註</span>
						<input type="text" name="" v-model="receiverData.remark">
					</div>
				</div>
			</div>
			
			<div class="billing_form mb_50">
				<h3 class="form_title mb_30">聯絡人資料</h3>
				<div id="error_contact" class="alert alert-danger" role="alert" style="display: none">
    				<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    		        @{{ str_contact }}
    	        </div>
				<div class="form_wrap">
					<div class="form_item">
						<span class="input_title">保密申請案件<sup>*</sup></span>
						<div class="checkbox_item d-flex pl-0">
							<div class="d-flex align-items-center">
								<label class="mb-0" for="secret_true">是</label>
								<input id="secret_true" type="radio" name="secret" value=1 v-model="contactData.secret">
							</div>
							<div class="d-flex align-items-center">
								<label class="mb-0" for="secret_false">否</label>
								<input id="secret_false" type="radio" name="secret" value=0 v-model="contactData.secret">
							</div>
							(照會親友聯絡人時，不告知購買事由)
						</div>
					</div>
					<div class="form_item">
						<span class="input_title">聯絡人(1)<sup>*</sup></span>
						<input type="text" name="" v-model="contactData.name1">
					</div>
					<div class="form_item">
						<span class="input_title">聯絡人(1)關係<sup>*</sup></span>
						<input type="text" name="" v-model="contactData.relationship1">
					</div>
					<div class="form_item">
						<span class="input_title">聯絡人(1)市話</span>
						<input type="text" name="" v-model="contactData.tel1">
					</div>
					<div class="form_item">
						<span class="input_title">聯絡人(1)手機<sup>*</sup></span>
						<input type="text" name="" v-model="contactData.phone1">
					</div>
					<hr>
					<div class="form_item">
						<span class="input_title">聯絡人(2)<sup>*</sup></span>
						<input type="text" name="" v-model="contactData.name2">
					</div>
					<div class="form_item">
						<span class="input_title">聯絡人(2)關係<sup>*</sup></span>
						<input type="text" name="" v-model="contactData.relationship2">
					</div>
					<div class="form_item">
						<span class="input_title">聯絡人(2)市話</span>
						<input type="text" name="" v-model="contactData.tel2">
					</div>
					<div class="form_item">
						<span class="input_title">聯絡人(2)手機<sup>*</sup></span>
						<input type="text" name="" v-model="contactData.phone2">
					</div>
				</div>
			</div>
			<div class="text-center mt-5">
				<a class="custom_btn bg_default_red mx-2" @click="returnPage()">上一步</a>
				<a class="custom_btn bg_default_red mx-2" @click="setOrder()">下一步</a>
			</div>

		</div>
	</section>
	<!-- cart_section - end
		================================================== -->
@stop

@section('jquery')
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/tw-city-selector@2.1.1/dist/tw-city-selector.min.js"></script>

<script type="text/javascript">
    $(function(){
	  
	    if (!!window.performance && window.performance.navigation.type === 2) {
            // console.log('backforward');
            $('.loader-wrap').show();
        }
	
        window.onpageshow = function(event) {
            if (event.persisted) {
                window.location.assign("{!! URL::route('User.view.step2', ['chain' => $TPL['chain']] ) !!}"); 
            }
        };
	
	})
</script>
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('User.produce.getInfo', ['chain' => $TPL['chain']] ) !!}",
            updateUrl:"{!! URL::route('User.produce.updateData', ['chain' => $TPL['chain']] ) !!}",
            error:{
                'reply': ''
            },
            info: {},
            detail: {},
            purchaser: {
            },
            ProductData: {},
            receiverData: {
                'has_taxID': 0,
            },
            contactData: {
                'secret': 1
            },
            ary_methods:[],
            ary_shipping:[],
            years:[],
            months:["1","2","3","4","5","6","7","8","9","10","11","12"],
            days:[],
            Year_of_Issue: -99,
            Month_of_Issue: -99,
            Day_of_Issue: -99,
            receiver_county: '台北市',
            receiver_district: '大安區',
            receiver_addr: '',
            order_no: "{{ $TPL['order_no'] }}",
            str_purchaser: '',
            str_contact: '',
            is_purchaser: 0,
            price_review: 0,
            num: 0
        },
        watch:{
        	"info.delivery":function(val){
        		
        		if(val == 2){
        			$('.receiver_addr').hide();
        			
        			var str = vm.purchaser.current_addr;
			    
				    const county = str.split('縣');
	                const city = str.split('市');
	              
	                if(typeof(county[1]) != 'undefined'){
	                
	                    vm.receiver_county = county[0]+'縣';
	                    
	                    const city = county[1].split('市');
	                    const township = county[1].split('鎮');
	                    const country = county[1].split('鄉');
	                    
	                    if(typeof(city[1]) != 'undefined'){
	                        vm.receiver_district = city[0]+'市';
	                        vm.receiver_addr = city[1];
	                      
	                    }else if(typeof(township[1]) != 'undefined'){
	                        vm.receiver_district = township[0]+'鎮';
	                        vm.receiver_addr = township[1];
	                      
	                    }else if(typeof(country[1]) != 'undefined'){
	                        vm.receiver_district = country[0]+'鄉';
	                        vm.receiver_addr = country[1];
	                      
	                    }
	                
	                }else{
	                    const district = city[1].split('區');
	                    vm.receiver_county = city[0]+'市';
	                    vm.receiver_district = district[0]+'區';
	                    vm.receiver_addr = district[1];
	                    
	                }
					
					$('#inputCity').val(vm.receiver_county);
					$('#inputState').val(vm.receiver_district);
					vm.receiver_addr = vm.receiver_addr;
					vm.receiverData.name = vm.purchaser.name;
					vm.receiverData.tel = vm.purchaser.current_tel;
					vm.receiverData.phone = vm.purchaser.phone;
					
        		}else if(val == 1){
        			
        			$('.receiver_addr').show();
        			
        			$('#receiver_county').val('');
					$('#receiver_district').val('');
					let has_taxID  = vm.receiverData.has_taxID;
					
					vm.receiverData.has_taxID = has_taxID;
					
					$('#receiver_county').show();
	                $('#receiver_district').show();
	                $('#inputCity').hide();
	                $('#inputState').hide();
	                
	                $('#receiverName').prop('disabled',false);
					$('#receiver_addr').prop('disabled',false);
					$('#receiverTel').prop('disabled',false);
					$('#receiverPhone').prop('disabled',false);
					
					$("#not_purchaser").click();
        		}
        	},
        	"is_purchaser": function(val){
        		
        		if(val == 1){
			    
				    var str = vm.purchaser.current_addr;
				    
				    let county = str.split('縣');
	                let city = str.split('市');
	                let receiver_county = '';
	                let receiver_district = '';
	                let receiver_addr = '';
	              
	                if(typeof(county[1]) != 'undefined'){
	                
	                    receiver_county = county[0]+'縣';
	                    
	                    city = county[1].split('市');
	                    let township = county[1].split('鎮');
	                    let country = county[1].split('鄉');
	                    
	                    if(typeof(city[1]) != 'undefined'){
	                        receiver_district = city[0]+'市';
	                        receiver_addr = city[1];
	                      
	                    }else if(typeof(township[1]) != 'undefined'){
	                        receiver_district = township[0]+'鎮';
	                        receiver_addr = township[1];
	                      
	                    }else if(typeof(country[1]) != 'undefined'){
	                        receiver_district = country[0]+'鄉';
	                        receiver_addr = country[1];
	                    }
	                
	                }else{
	                    let district = city[1].split('區');
	                    receiver_county = city[0]+'市';
	                    receiver_district = district[0]+'區';
	                    receiver_addr = district[1];
	                }
	                
					$('#inputCity').val(receiver_county);
					$('#inputState').val(receiver_district);
					vm.receiver_addr = receiver_addr;
					vm.receiverData.name = vm.purchaser.name;
					vm.receiverData.tel = vm.purchaser.current_tel;
					vm.receiverData.phone = vm.purchaser.phone;
					
					$('#receiverName').prop('disabled',true);
					$('#receiver_addr').prop('disabled',true);
					$('#receiverTel').prop('disabled',true);
					$('#receiverPhone').prop('disabled',true);
					
					$('#receiver_county').hide();
	                $('#receiver_district').hide();
	                $('#inputCity').show();
	                $('#inputState').show();
					
				}else{
					
					$('#receiver_county').val('');
					$('#receiver_district').val('');
					
					if(vm.info.type < 3){
						vm.receiver_county = '台北市';
			            vm.receiver_district = '大安區';
			            vm.receiver_addr = '';
					}else{
						const receiver = JSON.parse(vm.purchaser.receiverData);
						
	                    vm.receiver_county = receiver.receiver_county;
	              		vm.receiver_district = receiver.receiver_district;
	                    vm.receiver_addr = receiver.receiver_addr;
					}
					
					$('#receiver_county').show();
	                $('#receiver_district').show();
	                $('#inputCity').hide();
	                $('#inputState').hide();
	                
	                $('#receiverName').prop('disabled',false);
					$('#receiver_addr').prop('disabled',false);
					$('#receiverTel').prop('disabled',false);
					$('#receiverPhone').prop('disabled',false);
					
					const twzipcode = new TwCitySelector({
	                	el: '.city',
	              	    elCounty: '.county',
	                    elDistrict: '.district',
	              	    elZipcode: '.zipcode',
	                    countyValue: vm.receiver_county,
	              	    districtValue: vm.receiver_district
	                });
	                
				}
        	}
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
                        order_no: this.order_no
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            vm.info = response.data.Info;
                            vm.detail = response.data.Detail;
                            vm.purchaser = response.data.purchaser;
                            vm.ProductData = response.data.ProductData;
                            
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
                            }
                            
                            var payment_method = JSON.parse(response.data.ProductData.payment_method);
                            var payment_type = JSON.parse(response.data.ProductData.payment_type);
                			var shipping = JSON.parse(response.data.ProductData.shipping);
            			
                			//付款方式設定
                			for(var i=0; i< Object.keys(payment_method).length; i++){  
                				
                				var methods = {};
                				if(payment_method[i] == 1){
                				    methods.value = 1;
                				    methods.name = '超商繳費';
                				}else if(payment_method[i] == 2){
                				    methods.value = 2;
                				    methods.name = 'ATM轉帳';
                				    
                				}else if(payment_method[i] == 3 && vm.info.payment_type == 2){
                				    methods.value = 3;
                				    methods.name = '面交付款';
                				}
                				
                				if(Object.keys(methods).length != 0){
                					Vue.set(vm.ary_methods, i, methods);
                				}
                				
                			}
                			
                			//配送方式設定
                			for(var i=0; i< Object.keys(shipping).length; i++){
                				
                				var ary_shipping = {};
                				if(shipping[i] == 1){
                				    ary_shipping.value = 1;
                				    ary_shipping.name = '宅配到府';
                				}else if(shipping[i] == 2){
                				    ary_shipping.value = 2;
                				    ary_shipping.name = '直接取貨';
                				}
                				
                				Vue.set(vm.ary_shipping, i, ary_shipping);
                			}
                			
                			
                          	$('#inputCity').hide();
                            $('#inputState').hide();
                            
                          	if(vm.info.type >= 3){
                          		
                          		//收貨人資料 START
                          		
                          		const receiver = JSON.parse(vm.purchaser.receiverData); console.log(receiver);
                          		
                          		vm.receiver_county = receiver.receiver_county;
                          		vm.receiver_district = receiver.receiver_district;
                          		vm.receiver_addr = receiver.receiver_addr;
                          		vm.receiverData.company = receiver.company;
                          		vm.receiverData.name = receiver.name;
								vm.receiverData.tel = receiver.tel;
								vm.receiverData.phone = receiver.phone;
								vm.receiverData.has_taxID = receiver.has_taxID;
								vm.receiverData.taxID = receiver.taxID;
								vm.receiverData.remark = receiver.remark;
								
								if(receiver.addr == vm.purchaser.current_addr && receiver.name == vm.purchaser.name && receiver.tel == vm.purchaser.current_tel && receiver.phone == vm.purchaser.phone){
									
									vm.is_purchaser = 1;
									
									$('#inputCity').val(vm.receiver_county);
									$('#inputState').val(vm.receiver_district);
									
									$('#receiverName').prop('disabled',true);
									$('#receiver_addr').prop('disabled',true);
									$('#receiverTel').prop('disabled',true);
									$('#receiverPhone').prop('disabled',true);
									
									$('#receiver_county').hide();
					                $('#receiver_district').hide();
					                $('#inputCity').show();
					                $('#inputState').show();
								}
								//收貨人資料 END
                          		
	                          	//聯絡人資料 START
	              
					            const _contact = JSON.parse(vm.purchaser.contactData); 
					              
					            vm.contactData.name1 = _contact.name1;
					            vm.contactData.name2 = _contact.name2;
					            vm.contactData.relationship1 = _contact.relationship1;
					            vm.contactData.relationship2 = _contact.relationship2;
					            vm.contactData.phone1 = _contact.phone1;
					            vm.contactData.phone2 = _contact.phone2;
					              
					            if(_contact.tel1 != null){
					                vm.contactData.tel1 = _contact.tel1;
					            }
					            if(_contact.tel2 != null){
					                vm.contactData.tel2 = _contact.tel2;
					            }
					              
					            vm.contactData.secret = _contact.secret;
					              
					            //聯絡人資料 END
                          	}
                            
                            const twzipcode = new TwCitySelector({
                          	    el: '.city',
                          	    elCounty: '.county',
                          	    elDistrict: '.district',
                          	    elZipcode: '.zipcode',
                          	    countyValue: vm.receiver_county,
                          	    districtValue: vm.receiver_district
                          	});
                            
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
            setOrder: function(){
            	
            	$('#error').hide();
                $('#error_purchaser').hide();
                $('#error_contact').hide();
                
                vm.receiverData.addr = vm.receiver_county + vm.receiver_district + vm.receiver_addr;
                vm.receiverData.receiver_county = vm.receiver_county;
                vm.receiverData.receiver_district = vm.receiver_district;
                vm.receiverData.receiver_addr = vm.receiver_addr;
                
                try{
                    axios.post(this.updateUrl,{
                        info: this.info,
                        purchaser: this.purchaser,
                        receiverData: this.receiverData,
                        contactData: this.contactData,
                        type: 3
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            var order_no = vm.info.order_no;
                            
                            window.location.href="{!! URL::route('User.view.step3', ['chain' => $TPL['chain']] ) !!}";
                        
                        }else if(!response.data.status && response.data.type == 'error'){
                            
                            //訂單已產生 直接跳轉
                            window.location.href="{!! URL::route('User.view.index', ['chain' => $TPL['chain']] ) !!}";
                            
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                        	
                        	vm.str_purchaser = '';
                        	vm.str_contact = '';
    						let error_data = response.data.core_msg.core_msg;
    						let str_purchaser = '';
    						let str_contact = '';
                        
                			error_data.forEach(function(item, index){
                				
                				if(item == 'payment_status'){
                					if(str_purchaser == ''){
                						str_purchaser = '付款方式';
                					}else{
                						if (!str_purchaser.includes("付款方式")) {
                							str_purchaser = str_purchaser + '、付款方式';
                						}
                					}
                				}else if(item == 'delivery'){
                					if(str_purchaser == ''){
                						str_purchaser = '配送方式';
                					}else{
                						if (!str_purchaser.includes("配送方式")) {
                							str_purchaser = str_purchaser + '、配送方式';
                						}
                					}
                				}else if(item == 'receiver_county' || item == 'receiver_district' || item == 'receiver_addr'){
                					if(str_purchaser == ''){
                						str_purchaser = '收貨地址';
                					}else{
                						if (!str_purchaser.includes("收貨地址")) {
                							str_purchaser = str_purchaser + '、收貨地址';
                						}
                					}
                				}else if(item == 'name'){
                					if(str_purchaser == ''){
                						str_purchaser = '收貨人姓名';
                					}else{
                						if (!str_purchaser.includes("收貨人姓名")) {
                							str_purchaser = str_purchaser + '、收貨人姓名';
                						}
                					}
                				}else if(item == 'phone'){
                					if(str_purchaser == ''){
                						str_purchaser = '收貨人手機';
                					}else{
                						if (!str_purchaser.includes("收貨人手機")) {
                							str_purchaser = str_purchaser + '、收貨人手機';
                						}
                					}
                				}else if(item == 'tel'){
                					if(str_purchaser == ''){
                						str_purchaser = '收貨人市話';
                					}else{
                						if (!str_purchaser.includes("收貨人市話")) {
                							str_purchaser = str_purchaser + '、收貨人市話';
                						}
                					}
                				}else if(item == 'has_taxID'){
                					if(str_purchaser == ''){
                						str_purchaser = '是否需要統編';
                					}else{
                						if (!str_purchaser.includes("是否需要統編")) {
                							str_purchaser = str_purchaser + '、是否需要統編';
                						}
                					}
                				}else if(item == 'taxID'){
                					if(str_purchaser == ''){
                						str_purchaser = '統一編號';
                					}else{
                						if (!str_purchaser.includes("統一編號")) {
                							str_purchaser = str_purchaser + '、統一編號';
                						}
                					}
                				}else if(item == 'company'){
                					if(str_purchaser == ''){
                						str_purchaser = '公司名稱';
                					}else{
                						if (!str_purchaser.includes("公司名稱")) {
                							str_purchaser = str_purchaser + '、公司名稱';
                						}
                					}
                				}else if(item == 'remark'){
                					if(str_purchaser == ''){
                						str_purchaser = '收貨備註';
                					}else{
                						if (!str_purchaser.includes("收貨備註")) {
                							str_purchaser = str_purchaser + '、收貨備註';
                						}
                					}
                				}
                				
                				
                				if(str_purchaser != ''){
                					vm.str_purchaser = str_purchaser + '有誤！';
                					$('#error_purchaser').show();
                				}
                				
                				if(item == 'secret'){
                					if(str_contact == ''){
                						str_contact = '保密申請案件';
                					}else{
                						if (!str_contact.includes("保密申請案件")) {
                							str_contact = str_contact + '、保密申請案件';
                						}
                					}
                				}else if(item == 'name1'){
                					if(str_contact == ''){
                						str_contact = '聯絡人(1)';
                					}else{
                						if (!str_contact.includes("聯絡人(1)")) {
                							str_contact = str_contact + '、聯絡人(1)';
                						}
                					}
                				}else if(item == 'relationship1'){
                					if(str_contact == ''){
                						str_contact = '聯絡人(1)關係';
                					}else{
                						if (!str_contact.includes("聯絡人(1)關係")) {
                							str_contact = str_contact + '、聯絡人(1)關係';
                						}
                					}
                				}else if(item == 'tel1'){
                					if(str_contact == ''){
                						str_contact = '聯絡人(1)市話';
                					}else{
                						if (!str_contact.includes("聯絡人(1)市話")) {
                							str_contact = str_contact + '、聯絡人(1)市話';
                						}
                					}
                				}else if(item == 'phone1'){
                					if(str_contact == ''){
                						str_contact = '聯絡人(1)手機';
                					}else{
                						if (!str_contact.includes("聯絡人(1)手機")) {
                							str_contact = str_contact + '、聯絡人(1)手機';
                						}
                					}
                				}else if(item == 'name2'){
                					if(str_contact == ''){
                						str_contact = '聯絡人(2)';
                					}else{
                						if (!str_contact.includes("聯絡人(2)")) {
                							str_contact = str_contact + '、聯絡人(2)';
                						}
                					}
                				}else if(item == 'relationship2'){
                					if(str_contact == ''){
                						str_contact = '聯絡人(2)關係';
                					}else{
                						if (!str_contact.includes("聯絡人(2)關係")) {
                							str_contact = str_contact + '、聯絡人(2)關係';
                						}
                					}
                				}else if(item == 'tel2'){
                					if(str_contact == ''){
                						str_contact = '聯絡人(2)市話';
                					}else{
                						if (!str_contact.includes("聯絡人(2)市話")) {
                							str_contact = str_contact + '、聯絡人(2)市話';
                						}
                					}
                				}else if(item == 'phone2'){
                					if(str_contact == ''){
                						str_contact = '聯絡人(2)手機';
                					}else{
                						if (!str_contact.includes("聯絡人(2)手機")) {
                							str_contact = str_contact + '、聯絡人(2)手機';
                						}
                					}
                				}
                				
                				if(str_contact != ''){
                					vm.str_contact = str_contact + '欄位資料有誤！';
                					$('#error_contact').show();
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
              var TWD = parseFloat(price);
              //return TWD.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
              return TWD.toLocaleString('en-US');  /* 寫法二：轉為千分號*/ 
            }
        }
    });
</script>
@stop