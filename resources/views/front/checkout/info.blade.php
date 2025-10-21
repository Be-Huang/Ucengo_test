@extends('front.template')

@section('content.main')
    
    <div class="breadcrumb-wrap -back">
        <a class="breadcrumb-lf" href="javascript:history.go(-1)">
            <i class="fa-solid fa-arrow-left"></i>
            <h3 class="breadcrumb-title">上一步</h3>
        </a>
        <div class="breadcrumb-rt">
            <p class="breadcrumb-text">目前使用:{!! ucfirst($TPL['chain']) !!}鏈</p>
        </div>
    </div>
    <div id="stepper1" class="bs-stepper linear">
        <div class="stepper-title">
            <h3 class="stepper-title__text">結帳</h3>
            <div class="stepper-title__count">
                <span>@{{ step }}</span> of <span>2</span> Step
            </div>
        </div>
        <div class="bs-stepper-header" role="tablist">
            <div class="step active" data-target="#test-l-1">
                <span class="step-line"></span>
                <button type="button" class="step-trigger" role="tab" id="stepper1trigger1" aria-controls="test-l-1" aria-selected="true">
                    <span class="bs-stepper-circle">1</span>
                    <span class="bs-stepper-label">收件資訊</span>
                </button>
            </div>
            <div class="step" data-target="#test-l-2">
                <span class="step-line"></span>
                <button type="button" class="step-trigger" role="tab" id="stepper1trigger2" aria-controls="test-l-2" aria-selected="false" disabled="disabled">
                    <span class="bs-stepper-circle">2</span>
                    <span class="bs-stepper-label">確認訂單</span>
                </button>
            </div>
        </div>
        <div class="bs-stepper-content">
            <form onsubmit="return false">
                <div id="test-l-1" role="tabpanel" class="bs-stepper-pane active dstepper-block" aria-labelledby="stepper1trigger1">
                    <div class="form-group target" id="personal">
                        <div class="form-title">
                            <div class="form-title__lf">
                                <p class="form-text">訂購人</p>
                            </div>
                        </div>
                        <div id="error_personal" class="alert alert-danger" role="alert" style="display: none">
            				<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
            		        @{{ str_personal }}
            	        </div>
            	        <div id="error" class="alert alert-danger" role="alert" style="display: none">
            				<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
            		        發生錯誤！
            	        </div>
                        <div class="form">
                            <div class="mb-3">
                                <label for="" class="form-label">訂購人名稱<span class="text-red">*</span></label>
                                <input class="form-control" type="text" placeholder="請輸入訂購人名稱" v-model="purchaser.name" aria-label="default input example">
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">電子信箱</label>
                                <input class="form-control" type="email" placeholder="xxxxx＠gmail.com" v-model="purchaser.email" aria-label="default input example">
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">手機號碼<span class="text-red">*</span></label>
                                <input class="form-control" type="tel" placeholder="09xxxxxxxx" v-model="purchaser.phone" aria-label="default input example">
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">聯絡地址<span class="text-red">*</span></label>
                                <div class="row city">
                                    <div class="col">
                                        <select type="text" class="form-control county" id="current_county" v-model="current_county"></select>
                                        <input type="text" class="form-control" placeholder="縣市" class="ml-2" id="inputCity" disabled>
                                    </div>
                                    <div class="col">
                                        <select type="text" class="form-control district" id="current_district" v-model="current_district"></select>
                                        <input type="text" class="form-control" placeholder="鄉鎮" class="ml-2" id="inputState" disabled>
                                    </div>
                                </div>
                                <input class="form-control mt-2" type="text" placeholder="詳細地址" id="current_addr" v-model="current_addr" aria-label="default input example">
                            </div>
                        </div>
                    </div>
                    <div class="form-group target" id="purchaser">
                        <div class="form-title">
                            <div class="form-title__lf">
                                <p class="form-text">配送設定</p>
                            </div>
                            <div class="form-title__rt">
                                <div class="form-check">
                                    <input class="form-check-input purchaser" type="checkbox" value="" id="is_purchaser">
                                    <label class="form-check-label" for="is_purchaser">
                                        同訂購人
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div id="error_purchaser" class="alert alert-danger" role="alert" style="display: none">
                			<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                	        @{{ str_purchaser }}
            	        </div>
                        <div class="form">
                            <div class="mb-3">
                                <label for="" class="form-label">收件人名稱<span class="text-red">*</span></label>
                                <input class="form-control" type="text" placeholder="請輸入收件人名稱" id="receiverName" v-model="receiverData.receiver_name">
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">手機號碼<span class="text-red">*</span></label>
                                <input class="form-control" type="tel" placeholder="09xxxxxxxx" id="receiverPhone" v-model="receiverData.receiver_phone">
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">收件
                                地址<span class="text-red">*</span></label>
                                <div class="row city2">
                                    <div class="col">
                                        <select type="text" class="form-control county2" id="receiver_county" v-model="receiver_county"></select>
                                        <input type="text" class="form-control" id="receiverCity" class="ml-2" disabled>
                                    </div>
                                    <div class="col">
                                        <select type="text" class="form-control district2" id="receiver_district" v-model="receiver_district"></select>
							            <input type="text" class="form-control" id="receiverState" class="ml-2" disabled>
                                    </div>
                                </div>
                                <input class="form-control mt-2" type="text" placeholder="詳細地址" id="receiver_addr" v-model="receiver_addr">
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">收貨備註</label>
                                <input class="form-control" type="text" placeholder="請輸入收貨備註" v-model="receiverData.remark">
                            </div>
                        </div>
                    </div>
                    <div class="form-group target" id="invoice">
                        <div class="form-title">
                            <div class="form-title__lf">
                                <p class="form-text">發票設定</p>
                            </div>
                        </div>
                        <div id="error_invoice" class="alert alert-danger" role="alert" style="display: none">
                			<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                		    @{{ str_invoice }}
                	    </div>
                        <div class="form">
                            <div class="mb-3">
                                <label for="" class="form-label">是否需要載具</label>
                                <div class="form-check-group">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="carrier_true" name="carrier" value="1" v-model="receiverData.need_carrier">
                                        <label class="form-check-label" for="carrier_true">是</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="carrier_false" name="carrier" value="0" v-model="receiverData.need_carrier">
                                        <label class="form-check-label" for="carrier_false">否</label>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3" v-if="receiverData.need_carrier == 1">
                                <label for="" class="form-label">輸入載具</label>
                                <input class="form-control" type="text" placeholder="/0000000" v-model="receiverData.carrier">
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">是否需要統編</label>
                                <div class="form-check-group">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="taxID_true" value="1" v-model="receiverData.has_taxID">
                                        <label class="form-check-label" for="taxID_true">是</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="taxID_false" value="0" v-model="receiverData.has_taxID">
                                        <label class="form-check-label" for="taxID_false">否</label>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3" v-if="receiverData.has_taxID == 1">
                                <label for="" class="form-label">輸入統編</label>
                                <input class="form-control" type="number" placeholder="00000000" v-model="receiverData.taxID">
                            </div>
                            <div class="mb-3" v-if="receiverData.has_taxID == 1">
                                <label for="" class="form-label">公司名稱</label>
                                <input class="form-control" type="text" placeholder="請輸入公司名稱" v-model="receiverData.company">
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-secondary btn-full" @click="checkStep()">下一步</button>
                </div>
                <div id="test-l-2" role="tabpanel" class="bs-stepper-pane" aria-labelledby="stepper1trigger2">
                    <div class="cart-list">
                        <div class="cart-list__item" v-for="(row,index) in detail">
                            <div class="item-img">
                                <img :src="row.image" alt="" class="item-img__img">
                            </div>
                            <div class="item-info">
                                <h5 class="item-info__title">@{{ row.p_name }}</h5>
                                <p class="item-info__text" v-if="row.Combination && row.Combination.attr1_name != null" @click="gotoPage(row.productData.product_no)">
                                    @{{ row.Combination.attr1_name }}: <span>@{{ row.Combination.attrd1_name }}</span>
                                </p>
                                <p class="item-info__text" v-if="row.Combination && row.Combination.attr2_name != null" @click="gotoPage(row.productData.product_no)">
                                    @{{ row.Combination.attr2_name }}: <span>@{{ row.Combination.attrd2_name }}</span>
                                </p>
                                <h6 class="item-info__price">
                                    <p class="price-text">@{{ row.price_review | currency }} @{{ row.symbol }}</p>
                                    <p class="price-txt" v-if="row.original_price != row.price_review">@{{ row.original_price | currency }} @{{ symbol }}</p>
                                </h6>
                                <p class="item-info__text">數量: <span>@{{ row.num }}</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="cart-detail">
                        <p class="cart-detail__title">消費明細 :</p>
                        <div class="cart-detail__item">
                            <p class="item-title">商品總金額</p>
                            <p class="item-text text-red">@{{ info.products_total | currency }} @{{ info.symbol }}</p>
                        </div>
                        <div class="cart-detail__item">
                            <p class="item-title">運費</p>
                            <p class="item-text text-red">@{{ info.shipping_fee | currency }} @{{ info.symbol }}</p>
                        </div>
                        <div class="cart-detail__item">
                            <p class="item-title">活動折抵</p>
                            <p class="item-text text-red">-@{{ info.discount_total | currency }} @{{ info.symbol }}</p>
                        </div>
                    </div>
                    <div class="cart-detail-total">
                        <p class="cart-detail-total__title">總金額 : </p>
                        <p class="cart-detail-total__text text-red">@{{ price_total | currency }} @{{ info.symbol }}</p>
                    </div>
                    <div class="form-group target" id="div_error">
                        <div id="error_alert" class="alert alert-danger" role="alert" style="display: none">
        	    			<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
        	    	    	@{{ str_error }}
        	    	    </div>
        	    	    <div id="error" class="alert alert-danger" role="alert" style="display: none">
        	    			<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
        	    	        發生錯誤！
        	   	        </div>
                        <!--<div class="form-title">-->
                        <!--    <div class="form-title__lf">-->
                        <!--        <p class="form-text">合約簽署</p>-->
                        <!--    </div>-->
                        <!--</div>-->
                        <!--<div class="form contract" id="contract">-->
                        <!--</div>-->
                        <div class="mt-2 mb-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="agree_1">
                                <label class="form-check-label" for="agree_1">
                                    我已閱讀並同意<a class="terms-link" href="#" @click="gotoTrade_contract()">服務條款</a>
                                </label>
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="agree_2">
                                <label class="form-check-label" for="agree_2">
                                    我已閱讀並同意<a class="terms-link" href="#" @click="gotoPrivacy_contract()">隱私聲明</a>
                                    <!--<a class="terms-link" href="{!! URL::route('User.view.disclaimer', ['chain' => $TPL['chain']] ) !!}" target="_blank">免責聲明</a>-->
                                </label>
                            </div>
                        </div>
                        <div class="form-title" v-if="info.price_type == 1">
                            <div class="form-title__lf">
                                <p class="form-text">簽名</p>
                            </div>
                        </div>
                        <div class="form-floating order_complete_alart" v-if="info.price_type == 1">
                            <div class="w-100">
                                <div class="signature-wrap">
            						<div class="mx-auto signature signature_1" onclick="signaturePadClick(1)"></div>
            					</div>
            				</div>
                        </div>
                    </div>
                    <div class="btn-group">
                        <button class="btn btn-ghost btn-full" @click="previous()">上一步</button>
                        <a class="btn btn-secondary btn-full" @click="checkStock()">送出</a>
                    </div>
                    <input type="hidden" id="sendUSDTTransaction">
                </div>
            </form>
        </div>
    </div>
@stop

@section('jquery')
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/tw-city-selector@2.1.1/dist/tw-city-selector.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bs-stepper/dist/js/bs-stepper.min.js"></script>
<script src="{{ asset('assets/js/new-signature.js') }}"></script>
<script src="{{ asset('assets/js/new-signature_2.js') }}"></script>
<script type="text/javascript">

    $(function(){
	    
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
      	        vm.receiverData.receiver_name = vm.purchaser.name;
				vm.receiverData.receiver_tel = vm.purchaser.current_tel;
				vm.receiverData.receiver_phone = vm.purchaser.phone;
				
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
         		
         		vm.receiverData.receiver_name = '';
				vm.receiverData.receiver_tel = '';
				vm.receiverData.receiver_phone = '';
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
		
		let contract = document.getElementById("contract");
        let agree_1 = document.getElementById("agree_1");
        
        contract.onscroll = function () {  
            if (contract.scrollHeight - contract.scrollTop <= contract.clientHeight + 20) {
            	agree_1.disabled = false;
            }
        }
    });	
    
</script>
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('User.produce.getInfo', ['chain' => $TPL['chain']] ) !!}",
            checkUrl:"{!! URL::route('User.produce.checkProduce', ['chain' => $TPL['chain']] ) !!}",
            checkStockUrl:"{!! URL::route('User.produce.checkProduceOrderStock', ['chain' => $TPL['chain']] ) !!}",
            couponUrl:"{!! URL::route('User.produce.checkCoupon', ['chain' => $TPL['chain']] ) !!}",
            updateUrl:"{!! URL::route('User.produce.updateData', ['chain' => $TPL['chain']] ) !!}",
            error:{},
            info: {},
            detail: {},
            purchaser: {},
            receiverData: {
                'receiver_name': '',
                'receiver_tel': '',
                'receiver_phone': '',
                'has_taxID': 0,
                'taxID': '',
                'need_carrier': 0,
                'carrier': '',
                'company': '',
                'remark': '',
            },
            contract: {},
            current_county: '台北市',
            current_district: '中正區',
            current_addr: '',
            receiver_county: '台北市',
            receiver_district: '中正區',
            receiver_addr: '',
            order_no: "{{ $TPL['order_no'] }}",
            step: 1,
            str_personal: '',
            str_purchaser: '',
            str_invoice: '',
            str_error: '',
            ary_methods:[],
            ary_shipping:[],
            price_review: 0,
            price_total: 0,
            num: 0,
            symbol: '',
            from: ''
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
        mounted() {
            // 在 mounted 鉤子中初始化 Stepper
            this.initializeStepper();
        },
        methods:{
            // 用來初始化 stepper
            initializeStepper() {
                // 確保 stepper1 元素已經加載
                const stepper1Node = this.$el.querySelector('#stepper1');
                if (stepper1Node) {
                    this.stepper1 = new Stepper(stepper1Node);
                } else {
                    console.error('Stepper element not found!');
                }
            },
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
                            vm.price_total = parseFloat(vm.info.price_review);
                            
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
                            
                            let str = vm.purchaser.current_addr; 
                        
                            str = str.replace(/臺/g, '台');
                            
                            const county = str.split('縣');
                            const city = str.split('市');
                                  
                            if(typeof(county[1]) != 'undefined'){
                                        
                                vm.current_county = county[0]+'縣';
                                        
                                const city = county[1].split('市');
                                const township = county[1].split('鎮');
                                const country = county[1].split('鄉');
                                
                                if(typeof(city[1]) != 'undefined'){
                                    vm.current_district = city[0]+'市';
                                    vm.current_addr = city[1];
                                          
                                }else if(typeof(township[1]) != 'undefined'){
                                    vm.current_district = township[0]+'鎮';
                                    vm.current_addr = township[1];
                                          
                                }else if(typeof(country[1]) != 'undefined'){
                                    vm.current_district = country[0]+'鄉';
                                    vm.current_addr = country[1];
                                          
                                }
                                        
                            }else{
                                const district = city[1].split('區');
                                
                                vm.current_county = city[0]+'市';
                                vm.current_district = district[0]+'區';
                                vm.current_addr = district[1];
                                        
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
                          	
                          	$('.contract').html(vm.contract.trade_contract);
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
            checkStep: function(){
                
                $('#error').hide();
                $('#error_personal').hide();
                $('#error_purchaser').hide();
                $('#error_invoice').hide();
                
                this.purchaser.current_county = this.current_county;
                this.purchaser.current_district = this.current_district;
                this.purchaser.current_addr = this.current_addr;
                
                if($('#is_purchaser').prop('checked')){
                    this.receiver_county = this.current_county;
                    this.receiver_district = this.current_district;
                    this.receiver_addr = this.current_addr;
                }
                
                this.receiverData.addr = this.receiver_county + this.receiver_district + this.receiver_addr;
                this.receiverData.receiver_county = this.receiver_county;
                this.receiverData.receiver_district = this.receiver_district;
                this.receiverData.receiver_addr = this.receiver_addr;
                
                try{
                    axios.post(this.checkUrl,{
                        info: this.info,
                        purchaser: this.purchaser,
                        receiverData: this.receiverData,
                        
                    }).then(function(response){
                        
                        console.log(response.data);
                        // alert(JSON.stringify(response.data));
                        
                        if(response.data.status){
                            vm.step = 2;
                            vm.stepper1.next();
                            
                            var headerHeight = $('.main-content').outerHeight(); // 獲取header的高度
						    var targetOffset = $('#stepper1').offset().top; // 獲取目標 div 的位置
						    var scrollTo = targetOffset - headerHeight; // 調整滾動位置，減去 header 高度
						        
						    window.location.hash = 'stepper1';
                            
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                            
                            vm.str_personal = '';
                            vm.str_purchaser = '';
                            vm.str_invoice = '';
                            
    						let error_data = response.data.core_msg.core_msg;
    						
    						let str_personal = '';
    						let str_purchaser = '';
    						let str_invoice = '';
                        
                			error_data.forEach(function(item, index){
                				
                				if(item == 'name'){
                					if(str_personal == ''){
                						str_personal = '訂購人姓名';
                					}else{
                					    if (!str_personal.includes("訂購人姓名")) {
                						    str_personal = str_personal + '、訂購人姓名';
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
                				
                				}else if(item == 'receiver_county' || item == 'receiver_district' || item == 'receiver_addr'){
                					if(str_purchaser == ''){
                						str_purchaser = '配送地址';
                					}else{
                						if (!str_purchaser.includes("配送地址")) {
                							str_purchaser = str_purchaser + '、配送地址';
                						}
                					}
                				}else if(item == 'receiver_name'){
                					if(str_purchaser == ''){
                						str_purchaser = '收件人姓名';
                					}else{
                						if (!str_purchaser.includes("收件人姓名")) {
                							str_purchaser = str_purchaser + '、收件人姓名';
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
                					if(str_invoice == ''){
                						str_invoice = '是否需要載具';
                					}else{
                						if (!str_invoice.includes("是否需要載具")) {
                							str_invoice = str_invoice + '、是否需要載具';
                						}
                					}
                				}else if(item == 'carrier'){
                					if(str_invoice == ''){
                						str_invoice = '載具編號';
                					}else{
                						if (!str_invoice.includes("載具編號")) {
                							str_invoice = str_invoice + '、載具編號';
                						}
                					}
                				}else if(item == 'has_taxID'){
                					if(str_invoice == ''){
                						str_invoice = '是否需要統編';
                					}else{
                						if (!str_invoice.includes("是否需要統編")) {
                							str_invoice = str_invoice + '、是否需要統編';
                						}
                					}
                				}else if(item == 'taxID'){
                					if(str_invoice == ''){
                						str_invoice = '統一編號';
                					}else{
                						if (!str_invoice.includes("統一編號")) {
                							str_invoice = str_invoice + '、統一編號';
                						}
                					}
                				}else if(item == 'company'){
                					if(str_invoice == ''){
                						str_invoice = '公司名稱';
                					}else{
                						if (!str_invoice.includes("公司名稱")) {
                							str_invoice = str_invoice + '、公司名稱';
                						}
                					}
                				}else if(item == 'remark'){
                					if(str_invoice == ''){
                						str_invoice = '收貨備註';
                					}else{
                						if (!str_invoice.includes("收貨備註")) {
                							str_invoice = str_invoice + '、收貨備註';
                						}
                					}
	                			}
                			});
                			
                			if(str_personal != ''){
                				vm.str_personal = str_personal + '欄位資料有誤！';
                				
                				Vue.nextTick(function() {
                    				$('#error_personal').show();
                    					
                    				var headerHeight = $('.main-content').outerHeight(); // 獲取header的高度
    						        var targetOffset = $('#personal').offset().top; // 獲取目標 div 的位置
    						        var scrollTo = targetOffset - headerHeight; // 調整滾動位置，減去 header 高度
    						        
    						        window.location.hash = 'personal';
                				});
                			}
                				
                			if(str_purchaser != ''){
                				vm.str_purchaser = str_purchaser + '有誤！';
                				
                				Vue.nextTick(function() {
                    				$('#error_purchaser').show();
                    				
                    				var headerHeight = $('.main-content').outerHeight(); // 獲取header的高度
    					            var targetOffset = $('#purchaser').offset().top; // 獲取目標 div 的位置
    		                        var scrollTo = targetOffset - headerHeight; // 調整滾動位置，減去 header 高度
    								
    							    window.location.hash = 'purchaser';
                				});
               				}
               				
               				if(str_invoice != ''){
                				vm.str_invoice = str_invoice + '有誤！';
                				
                				Vue.nextTick(function() {
                    				$('#error_invoice').show();
                    					
                    				var headerHeight = $('.main-content').outerHeight(); // 獲取header的高度
    							    var targetOffset = $('#invoice').offset().top; // 獲取目標 div 的位置
    							    var scrollTo = targetOffset - headerHeight; // 調整滾動位置，減去 header 高度
    								
    							    window.location.hash = 'invoice';
                				});
               				}
                        }
                        
                    }).catch(function(e){
                        console.log(e);
                    });
                }catch(e){
                    console.log(e);
                }
            },
            previous: function(){
                vm.step = 1;
                vm.stepper1.previous();
            },
            checkStock: function(){
                
                $('#error').hide();
                $('#error_alert').hide();
            	
            	let str_error = '';
                
            	this.sign_image = $('.signature_1').children().attr('src');  
            	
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
                	
                	Vue.nextTick(function() {
                    	$('#error_alert').show();
                    	
                    	var headerHeight = $('.main-content').outerHeight(); // 獲取header的高度
    					var targetOffset = $('#div_error').offset().top; // 獲取目標 div 的位置
    					var scrollTo = targetOffset - headerHeight; // 調整滾動位置，減去 header 高度
    					
    					window.location.hash = 'div_error';
                	});
                }
            	
            	try{
            		axios.post(this.checkStockUrl,{
            			detail: this.detail,
	                    type: 3
            		}).then(function(response){
            			console.log(response.data);
            			
            			if(response.data.status){
            				vm.str_error = '';
            				$('#error_alert').hide();
            				$('#error').hide();
            				vm.checkCoupon();
            			}else{
            				if(response.data.message = "庫存不足"){
            					vm.str_error = '庫存不足，無法下單！';
            				}else{
            					vm.str_error = '發生錯誤，無法下單！';
            				}
            				
            				Vue.nextTick(function() {
                				$('#error_alert').show();
                				
                				var headerHeight = $('.header_section').outerHeight(); // 獲取header的高度
    							var targetOffset = $('#div_error').offset().top; // 獲取目標 div 的位置
    							var scrollTo = targetOffset - headerHeight; // 調整滾動位置，減去 header 高度
    							
							    window.location.hash = 'div_error';
            				});
            			}
            		}).catch(function(e){
            			console.log(e);
            		})
            	}catch(e){
            		console.log(e);
            	}
            },
            checkCoupon: function(){
                
                if(this.info.coupon == null)
                {
                    this.checkOrder();
                    return;
                }
                
                try{
                    axios.post(this.couponUrl,{
                        chain : "{{ $TPL['chain'] }}",
                        symbol : this.info.symbol,
                        info: this.detail,
                        coupon: this.info.coupon
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(!response.data.status){
                            
                            if(response.data.message == '請求失敗，無法使用'){
                                
                                Swal.fire({
        					    	title: '錯誤',
        						   	text: "優惠碼已過期。",
        							icon: 'info',
        							confirmButtonColor: '#F88600',
        						}).then(function () {
        			                return;
        		               	});
        			               	
                            }else{
                                Vue.nextTick(function() {
                                    $('#error').show(); 
                                });
                            }

                            return;
                            
                        }else if(response.data.status){
                            
                            vm.checkOrder();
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
                
            	this.info.txID = txID;
                
                this.purchaser.current_county = this.current_county;
                this.purchaser.current_district = this.current_district;
                this.purchaser.current_addr = this.current_addr;
                
                if($('#is_purchaser').prop('checked')){
                    this.receiver_county = this.current_county;
                    this.receiver_district = this.current_district;
                    this.receiver_addr = this.current_addr;
                }
                
                this.receiverData.addr = this.receiver_county + this.receiver_district + this.receiver_addr;
                this.receiverData.receiver_county = this.receiver_county;
                this.receiverData.receiver_district = this.receiver_district;
                this.receiverData.receiver_addr = this.receiver_addr;
                
                try{
                    axios.post(this.updateUrl,{
                        info: this.info,
                        purchaser: this.purchaser,
                        receiverData: this.receiverData,
                        type: 1
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            var order_no = vm.info.order_no;
                            
                            window.location.href="{!! URL::route('User.view.checksuccess', ['chain' => $TPL['chain']] ) !!}";
                            
                        }else if(!response.data.status && response.data.type == 'error'){
                            
                            //訂單已產生 直接跳轉
                            window.location.href="{!! URL::route('User.view.index', ['chain' => $TPL['chain']] ) !!}";
                            
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                        	
    						let error_data = response.data.core_msg.core_msg;
    						let str_error = '';
                        
                			error_data.forEach(function(item, index){
                				
                				if(item == 'sign_image'){
	                				if(str_error == ''){
	                					str_error = '簽名';
	                				}else{
	               						if('簽名'.indexOf(str_error) < 0 ) { 
	               							str_error = str_error + '、簽名';
	               						}
	                				}
	                			}
	                			
                			    if(item == "not_logged_in"){
                			        Swal.fire({
        					    		title: '錯誤',
        						    	text: "請登入會員。",
        								icon: 'info',
        								confirmButtonColor: '#F88600',
        							}).then(function () {
        				                return;
        			               	});
                			    }
                			});
               				
               				if(str_error != ''){
	                			vm.str_error = str_error + '有誤！';
	                			
	                			Vue.nextTick(function() {
    	                			$('#error_alert').show();
    	                				
    	                			var headerHeight = $('.header_section').outerHeight(); // 獲取header的高度
    						        var targetOffset = $('#div_error').offset().top; // 獲取目標 div 的位置
    							    var scrollTo = targetOffset - headerHeight; // 調整滾動位置，減去 header 高度
    								
    							    // 使用 animate 滾動頁面到目標 div
    							    $('html, body').animate({
    		    						scrollTop: scrollTo
    								}, 1000); // 1000 毫秒表示滾動的速度
	                			});
	               			}
                			
                        }else{
                            Vue.nextTick(function() {
							    $('#error').show();       
                            });
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            },
            gotoTrade_contract: function(){
                
                Swal.fire({
                    title: '服務條款',
                    html: `
                        <style>
                          .swal2-html-container {
                            overflow-x: hidden;
                            text-align: left;
                          }
                          .html-content-box {
                            width: 100%;
                            padding: 10px;
                            border-radius: 4px;
                            font-size: 14px;
                            border: 1px solid #ccc;
                            height: 300px;
                            overflow-y: auto;
                            background-color: #f9f9f9;
                            border:none;
                          }
                        </style>
                        <div class="html-content-box">
                            ${vm.contract.trade_contract}
                        </div>
                      `,
                    confirmButtonText: '關閉',
                    width: 600
                });
            },
            gotoPrivacy_contract: function(){
                
                Swal.fire({
                    title: '隱私聲明',
                    html: `
                        <style>
                          .swal2-html-container {
                            overflow-x: hidden;
                            text-align: left;
                          }
                          .html-content-box {
                            width: 100%;
                            padding: 10px;
                            border-radius: 4px;
                            font-size: 14px;
                            border: 1px solid #ccc;
                            height: 300px;
                            overflow-y: auto;
                            background-color: #f9f9f9;
                            border:none;
                          }
                        </style>
                        <div class="html-content-box">
                            ${vm.contract.privacy_contract}
                        </div>
                      `,
                    confirmButtonText: '關閉',
                    width: 600
                });
            },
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