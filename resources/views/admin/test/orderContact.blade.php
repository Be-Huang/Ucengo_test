@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">訂單列表</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page">建立測試訂單</li>
                <li class="breadcrumb-item active" aria-current="page">訂單明細</li>
            </ol>
        </nav>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title">訂單明細｜Info</h2>
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <h4>配送選項</h4>
                                <hr>
                            </div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">付款方式</label>
                                <select class="form-control" v-model="info.payment_status"/>
                                    <option value="-99">請選擇</option>
                                    <option v-for="(row,index) in ary_methods" :value="row.value">@{{ row.name }}</option>
                                </select>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">配送方式</label>
                                <select class="form-control" v-model="info.delivery"/>
                                    <option value="-99">請選擇</option>
                                    <option v-for="(row,index) in ary_shipping" :value="row.value">@{{ row.name }}</option>
                                </select>
            				</div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <h4>收貨人資料</h4>
                                <hr>
                            </div>
                            <div class="col-sm-8">
                                <span class="ms-2 fw-normal pointer"><input type="checkbox" class="h-auto w-auto mx-1" id="is_purchaser">同訂購人</span>
                            </div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">收貨人姓名</label>
                                <input type="text" class="form-control" id="receiverName" v-model="receiverData.name"/>
            				</div>
            				<div class="city col-sm-12">
                				<div class="col-sm-12">
                                    <label for="order_no" class="col-form-label">收貨人地址</label>
                                </div>
                                <div class="col-md-12">
                                    <div id="county">
          							    <!-- 縣市選單 -->
          							    <select class="county form-control" data-value="" id="receiver_county" v-model="receiver_county"></select>
          							    <input type="text" placeholder="縣市" class="form-control p-2 h-auto" id="inputCity" disabled>
      							    </div>
                                </div>
                                <div class="col-md-12">
                                    <div id="district">
          							    <!-- 區域選單 -->
          							    <select class="district form-control" data-value="" id="receiver_district" v-model="receiver_district"></select>
          							    <input type="text" placeholder="鄉鎮" class="form-control p-2 h-auto" id="inputState" disabled>
      							    </div>
                                </div>
                                <div class="col-sm-12">
                                    <input type="text" class="form-control" id="receiver_addr" v-model="receiver_addr"/>
                				</div>
                			</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">收貨人手機</label>
                                <input type="text" class="form-control" id="receiverPhone" v-model="receiverData.phone"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">收貨人市話</label>
                                <input type="text" class="form-control" id="receiverTel" v-model="receiverData.tel"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">是否需要統編</label>
                                <select class="form-control" v-model="receiverData.has_taxID"/>
                                    <option value="-99">請選擇</option>
                                    <option value="1">是</option>
                                    <option value="0">否</option>
                                </select>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">統一編號</label>
                                <input type="text" class="form-control" v-model="receiverData.taxID"/>
            				</div>
            				<div class="col-sm-12">
                                <label for="order_no" class="col-form-label">公司名稱</label>
                                <input type="text" class="form-control" v-model="receiverData.company"/>
            				</div>
            				<div class="col-sm-12">
                                <label for="order_no" class="col-form-label">備註</label>
                                <textarea class="form-control" rows="10" v-model="receiverData.remark"/></textarea>
            				</div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <h4>聯絡人資料</h4>
                                <hr>
                            </div>
            				<div class="col-sm-8">
                                <label for="order_no" class="col-form-label">保密申請案件</label>
                                <label for="order_no" class="col-form-label">(照會親友聯絡人時不告知購買事由)</label>
                                <select class="form-control" v-model="contactData.secret"/>
                                    <option value="-99">請選擇</option>
                                    <option value="1">是</option>
                                    <option value="0">否</option>
                                </select>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">聯絡人1姓名</label>
                                <input type="text" class="form-control" v-model="contactData.name1"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">聯絡人1關係</label>
                                <input type="text" class="form-control" v-model="contactData.relationship1"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">聯絡人1市話</label>
                                <input type="text" class="form-control" v-model="contactData.tel1"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">聯絡人1手機</label>
                                <input type="text" class="form-control" v-model="contactData.phone1"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">聯絡人2姓名</label>
                                <input type="text" class="form-control" v-model="contactData.name2"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">聯絡人2關係</label>
                                <input type="text" class="form-control" v-model="contactData.relationship2"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">聯絡人2市話</label>
                                <input type="text" class="form-control" v-model="contactData.tel2"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">聯絡人2手機</label>
                                <input type="text" class="form-control" v-model="contactData.phone2"/>
            				</div>
                        </div>
                        <div class="row">
            				<div class="col-lg-8">
            				    <div class="template-demo mt-2">
                                    <button class="btn btn-outline-success btn-icon-text" @click="setOrder()">
                                        <span class="d-inline-block text-left">
                                        下一步 </span>
                                    </button>
                                </div>
            			    </div>
            		    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- content-wrapper ends -->
@stop

@section('jquery')
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/tw-city-selector@2.1.1/dist/tw-city-selector.min.js"></script>

<script type="text/javascript">
    $(function(){
	  
	    if (!!window.performance && window.performance.navigation.type === 2) {
            // console.log('backforward');
            $('.loader-wrap').show();
        }
	
	    $("#is_purchaser").bind('click',function(){
	  	
			if($("#is_purchaser").prop('checked')){
			    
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
				
				$('#receiverName').attr('disabled',true);
				$('#receiver_addr').attr('disabled',true);
				$('#receiverTel').attr('disabled',true);
				$('#receiverPhone').attr('disabled',true);
				
				$('#receiver_county').hide();
                $('#receiver_district').hide();
                $('#inputCity').show();
                $('#inputState').show();
        
                if($('#current_addr').val() != ""){
  		            vm.error.current_addr = '';
  		        }
				
			}else{
				
				$('#receiver_county').val('');
				$('#receiver_district').val('');
				vm.receiverData = {};
				vm.receiver_county = '';
                vm.receiver_district = '';
				vm.receiver_addr = '';
				
				$('#receiver_county').show();
                $('#receiver_district').show();
                $('#inputCity').hide();
                $('#inputState').hide();
                
                $('#receiverName').attr('disabled',false);
				$('#receiver_addr').attr('disabled',false);
				$('#receiverTel').attr('disabled',false);
				$('#receiverPhone').attr('disabled',false);
        
                
			}
		});
		
// 		if(vm.CaseData.type >= 2){
// 		  $('#resident_addr').val(vm.form.resident_addr);
// 		}
		
		$('#resident_addr').bind('input',function(){
		  
		    if($('#resident_addr').val() != ""){
		        vm.error.resident_addr = '';
		    }
		  
		    if($("#same_addr").prop('checked')){
    		    $('#current_addr').val($('#resident_addr').val());
    		    
    		    if($('#current_addr').val() != ""){
  		            vm.error.current_addr = '';
  		        }
		    }
		  
		    if($('#resident_addr').val().length <= 30){
                vm.error.resident_addr_format = "";
            }
		});
		
	})
</script>
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('User.order.getInfo', [] ) !!}",
            updateUrl:"{!! URL::route('User.order.updateData', [] ) !!}",
            error:{
                'reply': ''
            },
            info: {},
            purchaser: {
            },
            ProductData: {},
            receiverData: {
                'has_taxID': -99,
            },
            contactData: {
                'secret': -99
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
                        order_no: this.order_no
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.type == 'success'){
                            vm.info = response.data.Info;
                            vm.purchaser = response.data.purchaser;
                            vm.ProductData = response.data.ProductData;
                            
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
                				Vue.set(vm.ary_methods, i, methods);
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
                            
                            const twzipcode = new TwCitySelector({
                          	    el: '.city',
                          	    elCounty: '.county',
                          	    elDistrict: '.district',
                          	    elZipcode: '.zipcode',
                          	    countyValue: vm.receiver_county,
                          	    districtValue: vm.receiver_district
                          	});
                          	
                         
                            for(var i=30;i<= (new Date().getFullYear())-1911 ;i++){
                                vm.years.push(i);
                            }
                            $('#inputCity').hide();
                            $('#inputState').hide();
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
            setOrder: function(){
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
                        
                        if(response.data.type == 'success'){
                            
                            var order_no = vm.info.order_no;
                            
                            window.location.href="{!! URL::route('Admin.view.TestOrderUpload', [] ) !!}?order="+order_no;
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