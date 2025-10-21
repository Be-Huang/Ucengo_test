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
				<li class="active"><a href="#"><span>01.</span>收件資訊</a></li>
				<li><a href="#"><span>02.</span> 簽署合約</a></li>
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


			<div class="billing_form mb_50" id="personal">
				<h3 class="form_title mb_30">個人資料</h3>
				<div id="error_personal" class="alert alert-danger" role="alert" style="display: none">
    				<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    		        @{{ str_personal }}
    	        </div>
    	        <div id="error" class="alert alert-danger" role="alert" style="display: none">
    				<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    		        發生錯誤！
    	        </div>
				<div class="form_wrap">
					<div class="form_item">
						<span class="input_title">申請人姓名<sup>*</sup></span>
						<input type="text" name="" v-model="purchaser.name" disabled>
					</div>
					<div class="form_item">
						<span class="input_title">電子信箱</span>
						<input type="mail" name="" v-model="purchaser.email">
					</div>
					<div class="form_item">
						<span class="input_title">手機號碼<sup>*</sup></span>
						<input type="text" name="" v-model="purchaser.phone" disabled>
					</div>

					<div class="form_item mb-0">
						<span class="input_title">聯絡地址<sup>*</sup></span>
						<div class="d-flex city">
							<select name="" class="w-100 county" id="current_county" v-model="current_county">
							</select>
							<select name="" class="w-100 ml-2 district" id="current_district" v-model="current_district">
							</select>
							<input type="text" placeholder="縣市" class="ml-2" id="inputCity" disabled>
							<input type="text" placeholder="鄉鎮" class="ml-2" id="inputState" disabled>
							<!--<input type="text" class="ml-2 zipcode2" placeholder="郵遞區號" id="current_zip" disabled>-->
						</div>
						<input type="text" name="" placeholder="詳細地址" id="current_addr" v-model="current_addr">
					</div>
					
				</div>
			
			</div>
			
			<div class="billing_form mb_50" id="purchaser">
				<h3 class="form_title mb_30">收貨人資料</h3>
				<div id="error_purchaser" class="alert alert-danger" role="alert" style="display: none">
    				<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    		        @{{ str_purchaser }}
    	        </div>
				<div class="form_wrap">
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
						<div class="d-flex city2">
							<select name="" class="w-100 county2" id="receiver_county" v-model="receiver_county">
							</select>
							<select name="" class="w-100 ml-2 district2" id="receiver_district" v-model="receiver_district">
							</select>
							<input type="text" name="" id="receiverCity" class="ml-2" disabled>
							<input type="text" name="" id="receiverState" class="ml-2" disabled>
							<!--<input type="text" class="zipcode3 ml-2" placeholder="郵遞區號">-->
						</div>
						<input type="text" name="address" placeholder="詳細地址" id="receiver_addr" v-model="receiver_addr">
					</div>
					<div class="form_item">
						<span class="input_title">收貨人姓名<sup>*</sup></span>
						<input type="text" id="receiverName" v-model="receiverData.receiver_name">
					</div>
					<div class="form_item">
						<span class="input_title">收貨人手機<sup>*</sup></span>
						<input type="text" id="receiverPhone" v-model="receiverData.receiver_phone">
					</div>
					<div class="form_item">
						<span class="input_title">收貨人市話</span>
						<input type="text" id="receiverTel" v-model="receiverData.receiver_tel">
					</div>
					<div class="form_item pb-4">
						<span class="input_title">是否需要載具<sup>*</sup></span>
						<div class="checkbox_item d-flex pl-0">
							<div class="d-flex align-items-center">
								<label class="mb-0" for="secret_true">是</label>
								<input id="taxID_true" type="radio" name="carrier" value=1 v-model="receiverData.need_carrier">
							</div>
							<div class="d-flex align-items-center">
								<label class="mb-0" for="secret_false">否</label>
								<input id="taxID_false" type="radio" name="carrier" value=0 v-model="receiverData.need_carrier">
							</div>
						</div>
					</div>
					<div class="form_item" v-if="receiverData.need_carrier == 1">
						<span class="input_title">載具編號<sup v-if="receiverData.need_carrier == 1">*</sup></span>
						<input type="mail" name="" v-model="receiverData.carrier" :disabled="receiverData.need_carrier == 0">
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
					<div class="form_item" v-if="receiverData.has_taxID == 1">
						<span class="input_title">統一編號(8碼)<sup v-if="receiverData.has_taxID == 1">*</sup></span>
						<input type="mail" name="" v-model="receiverData.taxID" :disabled="receiverData.has_taxID == 0">
					</div>
					<div class="form_item" v-if="receiverData.has_taxID == 1">
						<span class="input_title">公司名稱<sup v-if="receiverData.has_taxID == 1">*</sup></span>
						<input type="mail" name="" v-model="receiverData.company" :disabled="receiverData.has_taxID == 0">
					</div>
					<div class="form_item" v-if="receiverData.has_taxID == 1">
						<span class="input_title">收貨備註</span>
						<input type="text" name="" v-model="receiverData.remark">
					</div>
				</div>
			</div>
			
			<div class="text-center mt-5 ">
				<a class="custom_btn bg_default_red" @click="setOrder()">下一步</a>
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
                window.location.assign("{!! URL::route('User.view.step1', ['chain' => $TPL['chain']] ) !!}"); 
            }
        };
	
        $("#is_purchaser").bind('click',function(){
	  	
			if($("#is_purchaser").prop('checked')){
  		            
  		        $('#receiverCity').val(vm.current_county);
    			$('#receiverState').val(vm.current_district);
    			$('#receiver_zip').val($('#current_zip').val());
    			$('#receiver_addr').val($('#current_addr').val());
    				
    			$('#receiver_addr').attr('disabled',true);
    				
    			$('#receiver_county').hide();
                $('#receiver_district').hide();
                $('#receiverCity').show();
                $('#receiverState').show();
            
                if($('#receiver_addr').val() != ""){
      		        vm.error.current_addr = '';
      	        }
      		        
      		    vm.receiver_county = vm.current_county;
      		    vm.receiver_district = vm.current_district;
      	        vm.receiver_addr = $('#current_addr').val();
				
			}else{
				
  		        $('#receiver_county').val('台北市');
    			$('#receiver_district').val('大安區');
    			$('#receiver_zip').val('106');
    			$('#receiver_addr').val('');
    				
    			$('#receiver_county').show();
                $('#receiver_district').show();
                $('#receiverCity').hide();
                $('#receiverState').hide();
                    
                $('#receiver_addr').attr('disabled',false);
            
                if($('#receiver_addr').val() != ""){
              		vm.error.receiver_addr = '';
              	}
              		
              	vm.receiver_county = '台北市';
        	    vm.receiver_district = '大安區';
         		vm.receiver_addr = '';
  		        
			}
		});
		
		$('#current_addr').bind('input',function(){
		  
		    if($('#current_addr').val() != ""){
		        vm.error.current_addr = '';
		    }
		  
  		    // 收貨人同聯絡資料
  		    if($('#is_purchaser').prop('checked')){
  		            
  		        $('#receiverCity').val(vm.current_county);
    			$('#receiverState').val(vm.current_district);
    			$('#receiver_zip').val($('#current_zip').val());
    			$('#receiver_addr').val($('#current_addr').val());
    				
    			$('#receiver_addr').attr('disabled',true);
    				
    			$('#receiver_county').hide();
                $('#receiver_district').hide();
                $('#receiverCity').show();
                $('#receiverState').show();
            
                if($('#receiver_addr').val() != ""){
      	            vm.error.receiver_addr = '';
   		        }
      		        
      		    vm.receiver_county = vm.current_county;
      		    vm.receiver_district = vm.current_district;
    	        vm.receiver_addr = $('#current_addr').val();
  	        }
		});
    });	
	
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
            receiverData: {
                'has_taxID': 0,
                'taxID': '',
                'need_carrier': 0
            },
            years:[],
            months:["1","2","3","4","5","6","7","8","9","10","11","12"],
            days:[],
            current_county: '台北市',
            current_district: '大安區',
            current_addr: '',
            receiver_county: '台北市',
            receiver_district: '大安區',
            receiver_addr: '',
            order_no: "{{ $TPL['order_no'] }}",
            str_personal: '',
            str_purchaser: '',
            ary_methods:[],
            ary_shipping:[],
            is_purchaser: 0,
            price_review: 0,
            num: 0,
            symbol: ''
        },
        watch:{
            "current_county": function(val){
                
                if($("#is_purchaser").prop('checked')){
                    
                    vm.receiver_county = val;
                    
                    $('#receiverCity').val(vm.current_county);
                }
            },
            "current_district": function(val){
                
                if($("#is_purchaser").prop('checked')){
                    
                    vm.receiver_district = val;
                    
    				$('#receiverState').val(vm.current_district);
    				$('#receiver_zip').val($('#current_zip').val());
                }
            },
            "is_purchaser": function(val){
        		
        		if(val == 1){
	       
	                var receiver_county = vm.current_county;
	                var receiver_district = vm.current_district;
	                var receiver_addr = vm.current_addr;
	                
					$('#receiverCity').val(receiver_county);
					$('#receiverState').val(receiver_district);
					vm.receiver_addr = receiver_addr;
					vm.receiverData.receiver_name = vm.purchaser.name;
					vm.receiverData.receiver_tel = vm.purchaser.current_tel;
					vm.receiverData.receiver_phone = vm.purchaser.phone;
					
					$('#receiverName').prop('disabled',true);
					$('#receiver_addr').prop('disabled',true);
					$('#receiverTel').prop('disabled',true);
					$('#receiverPhone').prop('disabled',true);
					
					$('#receiver_county').hide();
	                $('#receiver_district').hide();
	                $('#receiverCity').show();
	                $('#receiverState').show();
					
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
	                $('#receiverCity').hide();
	                $('#receiverState').hide();
	                
	                $('#receiverName').prop('disabled',false);
					$('#receiver_addr').prop('disabled',false);
					$('#receiverTel').prop('disabled',false);
					$('#receiverPhone').prop('disabled',false);
					
					const twzipcode2 = new TwCitySelector({
        	            el: '.city2',
        	            elCounty: '.county2',
        	            elDistrict: '.district2',
        	            elZipcode: '.zipcode2',
        	            countyValue: vm.receiver_county,
        	            districtValue: vm.receiver_district
        	        });
	                
				}
            },
            "receiverData.need_carrier": function(val){
                if(val == 0){
                    vm.receiverData.carrier = '';
                }
            },
            "receiverData.has_taxID": function(val){
                if(val == 0){
                    vm.receiverData.taxID = '';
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
                        order_no: this.order_no,
                        chain: "{{ $TPL['chain'] }}"
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            vm.info = response.data.Info;
                            vm.detail = response.data.Detail;
                            vm.purchaser = response.data.purchaser;
                            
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
                            
                            var payment_type = JSON.parse(response.data.ProductData.payment_type);
                			var shipping = JSON.parse(response.data.ProductData.shipping);
            			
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
                            $('#_company_county').show();
                            $('#_company_district').show();
                            $('#company_county').hide();
                            $('#company_district').hide();
                            $('#receiverCity').hide();
                            $('#receiverState').hide();
                            
                            //已填資料導入
                            if(vm.info.type >= 2){
                                
                                //個人資料 START
                                const str2 = vm.purchaser.current_addr;
                    
                                const county2 = str2.split('縣');
                                const city2 = str2.split('市');
                              
                                if(typeof(county2[1]) != 'undefined'){
                                    
                                    vm.current_county = county2[0]+'縣';
                                    
                                    const city2 = county2[1].split('市');
                                    const township2 = county2[1].split('鎮');
                                    const country2 = county2[1].split('鄉');
                                    
                                    if(typeof(city2[1]) != 'undefined'){
                                        vm.current_district = city2[0]+'市';
                                        vm.current_addr = city2[1];
                                      
                                    }else if(typeof(township2[1]) != 'undefined'){
                                        vm.current_district = township2[0]+'鎮';
                                        vm.current_addr = township2[1];
                                      
                                    }else if(typeof(country2[1]) != 'undefined'){
                                        vm.current_district = country2[0]+'鄉';
                                        vm.current_addr = country2[1];
                                      
                                    }
                                    
                                }else{
                                    const district2 = city2[1].split('區');
                                    vm.current_county = city2[0]+'市';
                                    vm.current_district = district2[0]+'區';
                                    vm.current_addr = district2[1];
                                    
                                }
                                
                                //個人資料 END
                                
                                //收貨人資料 START
                          		
                          		const receiver = JSON.parse(vm.purchaser.receiverData);
                          		
                          		vm.receiver_county = receiver.receiver_county;
                          		vm.receiver_district = receiver.receiver_district;
                          		vm.receiver_addr = receiver.receiver_addr;
                          		vm.receiverData.company = receiver.company;
                          		vm.receiverData.receiverData.name = receiver.name;
								vm.receiverData.receiverData.tel = receiver.tel;
								vm.receiverData.receiverData.phone = receiver.phone;
								vm.receiverData.need_carrier = receiver.need_carrier;
								vm.receiverData.carrier = receiver.carrier;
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
                            }
                            
                          	const twzipcode = new TwCitySelector({
                          	    el: '.city',
                          	    elCounty: '.county',
                          	    elDistrict: '.district',
                          	    elZipcode: '.zipcode',
                          	    countyValue: vm.current_county,
                          	    districtValue: vm.current_district
                          	});
                          	
                          	const twzipcode2 = new TwCitySelector({
		        	            el: '.city2',
		        	            elCounty: '.county2',
		        	            elDistrict: '.district2',
		        	            elZipcode: '.zipcode2',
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
            setOrder: function(){
                
                $('#error').hide();
                $('#error_personal').hide();
                $('#error_purchaser').hide();
                
                this.purchaser.current_county = this.current_county;
                this.purchaser.current_district = this.current_district;
                this.purchaser.current_addr = this.current_addr;
                
                this.receiverData.addr = this.receiver_county + this.receiver_district + this.receiver_addr;
                this.receiverData.receiver_county = this.receiver_county;
                this.receiverData.receiver_district = this.receiver_district;
                this.receiverData.receiver_addr = this.receiver_addr;
                
                try{
                    axios.post(this.updateUrl,{
                        info: this.info,
                        purchaser: this.purchaser,
                        receiverData: this.receiverData,
                        type: 2
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            var order_no = vm.info.order_no;
                            
                            window.location.href="{!! URL::route('User.view.step2', ['chain' => $TPL['chain']] ) !!}";
                            
                        }else if(!response.data.status && response.data.type == 'error'){
                            
                            //訂單已產生 直接跳轉
                            window.location.href="{!! URL::route('User.view.index', ['chain' => $TPL['chain']] ) !!}";
                            
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                        	
                        	vm.str_personal = '';
    						let error_data = response.data.core_msg.core_msg;
    						let str_personal = '';
    						let str_purchaser = '';
                        
                			error_data.forEach(function(item, index){
                				
                				if(item == 'name'){
                					if(str_personal == ''){
                						str_personal = '申請人姓名';
                					}else{
                					    if (!str_personal.includes("申請人姓名")) {
                						    str_personal = str_personal + '、申請人姓名';
                					    }
                					}
                				}else if(item == 'email'){
                					if(str_personal == ''){
                						str_personal = '電子信箱';
                					}else{
                					    if (!str_personal.includes("電子信箱")) {
                						    str_personal = str_personal + '、電子信箱';
                					    }
                					}
                				}else if(item == 'phone'){
                					if(str_personal == ''){
                						str_personal = '手機號碼';
                					}else{
                					    if (!str_personal.includes("手機號碼")) {
                						    str_personal = str_personal + '、手機號碼';
                					    }
                					}
                				
                				}else if(item == 'current_county' || item == 'current_district' || item == 'current_addr'){
                					if(str_personal == ''){
                						str_personal = '聯絡地址';
                					}else{
                					    if (!str_personal.includes("聯絡地址")) {
                						    str_personal = str_personal + '、聯絡地址';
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
                				}else if(item == 'receiver_name'){
                					if(str_purchaser == ''){
                						str_purchaser = '收貨人姓名';
                					}else{
                						if (!str_purchaser.includes("收貨人姓名")) {
                							str_purchaser = str_purchaser + '、收貨人姓名';
                						}
                					}
                				}else if(item == 'receiver_phone'){
                					if(str_purchaser == ''){
                						str_purchaser = '收貨人手機';
                					}else{
                						if (!str_purchaser.includes("收貨人手機")) {
                							str_purchaser = str_purchaser + '、收貨人手機';
                						}
                					}
                				}else if(item == 'receiver_tel'){
                					if(str_purchaser == ''){
                						str_purchaser = '收貨人市話';
                					}else{
                						if (!str_purchaser.includes("收貨人市話")) {
                							str_purchaser = str_purchaser + '、收貨人市話';
                						}
                					}
                				}else if(item == 'need_carrier'){
                					if(str_purchaser == ''){
                						str_purchaser = '是否需要載具';
                					}else{
                						if (!str_purchaser.includes("是否需要載具")) {
                							str_purchaser = str_purchaser + '、是否需要載具';
                						}
                					}
                				}else if(item == 'carrier'){
                					if(str_purchaser == ''){
                						str_purchaser = '載具編號';
                					}else{
                						if (!str_purchaser.includes("載具編號")) {
                							str_purchaser = str_purchaser + '、載具編號';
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
                			});
                			
                			if(str_personal != ''){
                				vm.str_personal = str_personal + '欄位資料有誤！';
                				$('#error_personal').show();
                					
                				var headerHeight = $('.header_section').outerHeight(); // 獲取header的高度
						        var targetOffset = $('#personal').offset().top; // 獲取目標 div 的位置
						        var scrollTo = targetOffset - headerHeight; // 調整滾動位置，減去 header 高度
							
						        // 使用 animate 滾動頁面到目標 div
						        $('html, body').animate({
	    							scrollTop: scrollTo
							    }, 1000); // 1000 毫秒表示滾動的速度
                			}
                				
                			if(str_purchaser != ''){
                				vm.str_purchaser = str_purchaser + '有誤！';
                				$('#error_purchaser').show();
                					
                				if(vm.str_personal == ''){
                					var headerHeight = $('.header_section').outerHeight(); // 獲取header的高度
							        var targetOffset = $('#purchaser').offset().top; // 獲取目標 div 的位置
							        var scrollTo = targetOffset - headerHeight; // 調整滾動位置，減去 header 高度
								
							        // 使用 animate 滾動頁面到目標 div
							        $('html, body').animate({
							          scrollTop: scrollTo
							        }, 1000); // 1000 毫秒表示滾動的速度
               					}
               				}
                			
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