@extends('front.template')

@section('content.main')

    @include('front.layouts.slider')
    <div class="scroll-content">
        <div class="breadcrumb-wrap -back -gray">
            <a class="breadcrumb-lf" href="#">
                <i class="fa-solid fa-chevron-left"></i>
                <h3 class="breadcrumb-title">訂單編號 : @{{ order_no }}</h3>
            </a>
        </div>
        <div class="return">
            <div class="return-info">
                <h3 class="return-info__title">退貨注意事項</h3>
                <ol id="contract"></ol>
            </div>
            <div class="form-group">
                <div id="div_error">
                    <div id="error_alert" class="alert alert-danger" role="alert" style="display: none">
                		<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                	    @{{ str_error }}
                	</div>
            	</div>
                <div class="form">
                    <div class="mb-3">
                        <label for="" class="form-label">訂單編號</label>
                        <input class="form-control" type="text" aria-label="default input example" v-model="order_no" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">選擇退貨原因<span class="text-red">*</span></label>
                        <select class="form-control" type="text" aria-label="default input example" v-model="info.return_type">
                            <option value="-99">請選擇</option>
                            <option value="1">商品缺件</option>
                            <option value="2">賣家寄了不對的商品 (商品、尺寸、顏色等不正確)</option>
                            <option value="3">商品外表瑕疵／毀損</option>
                            <option value="4">商品功能有問題</option>
                            <option value="5">實品與賣場描述／圖片有落差</option>
                            <option value="6">其它(請說明原因)</option>
                        </select>
                    </div>
                    <div class="mb-3" v-if="info.return_type == 6">
                        <label for="" class="form-label">退貨原因<span class="text-red">*</span></label>
                        <textarea class="form-control -textarea" placeholder="" id="floatingTextarea" v-model="info.reason"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">退貨物流廠商<span class="text-red">*</span></label>
                        <select class="form-control" type="text" aria-label="default input example" v-model="info.delivery_freight">
                            <option value="-99">請選擇</option>
                            <option v-for="(row,index) in deliveryService" :value="row.id">@{{ row.freight_carrier }}</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">退貨物流單號<span class="text-red">*</span></label>
                        <input class="form-control" type="text" aria-label="default input example" v-model="info.shipping_no">
                    </div>
                </div>
            </div>
            <div class="btn-group">
                <a class="btn btn-secondary btn-full" @click="saveData()">送出</a>
            </div>
        </div>
    </div>
@stop

@section('jquery')
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url: "{!! URL::route('User.return.getReturnData', ['chain' => $TPL['chain']] ) !!}",
            saveurl: "{!! URL::route('User.return.saveReturnData', ['chain' => $TPL['chain']] ) !!}",
            info: {
                return_type: -99,
                delivery_freight: -99,
                reason: '',
                shipping_no: ''
            },
            CategoryList: @json($BASE_TPL['CategoryList']),
            deliveryService: {},
            order_no: '{!! $TPL["order_no"] !!}',
            str_error: ''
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
                        
                        if(response.data.status){
                            $('#contract').html(response.data.ReturnData.return_contract);
                            vm.deliveryService = response.data.DeliveryData;
                        }
                        
                    }).catch(function(e){
                        console.log(e);
                    });
                }catch(e){
                    console.log(e);
                }
            },
            saveData: function(){
                
                this.info.order_no = this.order_no;
                console.log(this.info);
                
                try{
                    axios.post(this.saveurl,{
                        info: this.info
                    }).then(function(response){
                        console.log(response.data);
                       
                        if(response.data.status){
                            
                            window.location.href="{!! URL::route('User.view.returnSuccess', ['chain' => $TPL['chain']] ) !!}";
                            
                        }else if(!response.data.status && response.data.type == 'error'){
                            
                            //訂單已產生 直接跳轉
                            window.location.href="{!! URL::route('User.view.index', ['chain' => $TPL['chain']] ) !!}";
                            
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                        	
    						let error_data = response.data.core_msg.core_msg;
    						let str_error = '';
                        
                			error_data.forEach(function(item, index){
                				
                				if(item == 'return_type'){
	                				if(str_error == ''){
	                					str_error = '選擇退貨原因';
	                				}else{
	               						if('選擇退貨原因'.indexOf(str_error) < 0 ) { 
	               							str_error = str_error + '、選擇退貨原因';
	               						}
	                				}
	                			}
	                			
	                			if(item == 'reason'){
	                				if(str_error == ''){
	                					str_error = '退貨原因';
	                				}else{
	               						if('退貨原因'.indexOf(str_error) < 0 ) { 
	               							str_error = str_error + '、退貨原因';
	               						}
	                				}
	                			}
	                			
	                			if(item == 'delivery_freight'){
	                				if(str_error == ''){
	                					str_error = '退貨物流廠商';
	                				}else{
	               						if('退貨物流廠商'.indexOf(str_error) < 0 ) { 
	               							str_error = str_error + '、退貨物流廠商';
	               						}
	                				}
	                			}
	                			
	                			if(item == 'shipping_no'){
	                				if(str_error == ''){
	                					str_error = '退貨物流單號';
	                				}else{
	               						if('退貨物流單號'.indexOf(str_error) < 0 ) { 
	               							str_error = str_error + '、退貨物流單號';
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
	                			$('#error_alert').show();
	                				
	                			var headerHeight = $('.main-content').outerHeight(); // 獲取header的高度
    						    var targetOffset = $('#error_alert').offset().top; // 獲取目標 div 的位置
    						    var scrollTo = targetOffset - headerHeight; // 調整滾動位置，減去 header 高度
    						        
    						    window.location.hash = 'error_alert';
	               			}
                			
                        }else{
							$('#error').show();                        
                        }
                        
                    }).catch(function(e){
                        console.log(e);
                    });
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