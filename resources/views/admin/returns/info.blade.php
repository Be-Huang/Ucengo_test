@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">退貨管理</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#"> 退貨管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 退貨明細 </li>
            </ol>
        </nav>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="card">
                            <div class="card-body">
                                <h2 class="card-title">詳情｜Info</h2>
                                <div class="form-group row">
                                    <div class="col-lg-4">
                                        <label for="order_no" class="col-form-label">退貨單編號</label>
                                        <p>
    						                <b>@{{ info.no }}</b>
    						            </p>
    						        </div>
    						        <div class="col-lg-7">
                                        <label for="order_no" class="col-form-label">訂單編號</label>
                                        <p>
    						                <b>@{{ info.order_no }}</b>
    						            </p>
    						        </div>
    						        <div class="col-lg-1">
    					                <button type="button" class="btn btn-primary mr-2" @click="saveData()"> 儲存 </button>
    				                </div>
                                </div>
                                <div class="form-group row">
    						        <div class="col-lg-4">
                                        <label for="order_no" class="col-form-label">退貨貨運商</label>
                                        <p>
    						                <b>@{{ info.freight_carrier }}</b>
    						            </p>
    						        </div>
    						        <div class="col-lg-4">
                                        <label for="order_no" class="col-form-label">退貨貨運單號</label>
                                        <p>
    						                <b>@{{ info.shipping_no }}</b>
    						            </p>
    						        </div>
    						        <div class="col-lg-4">
                                        <label for="order_no" class="col-form-label">退貨時間</label>
                                        <p>
    						                <b>@{{ info.apply_time }}</b>
    						            </p>
    						        </div>
                                </div>
                                <div class="form-group row">
    						        <div class="col-lg-4">
                                        <label for="order_no" class="col-form-label">退貨原因</label>
                                        <p>
    						                <b v-if="info.return_type == 1">商品缺件</b>
    						                <b v-else-if="info.return_type == 2">賣家寄了不對的商品</b>
    						                <b v-else-if="info.return_type == 3">商品外表瑕疵毀損</b>
    						                <b v-else-if="info.return_type == 4">商品功能有問題</b>
    						                <b v-else-if="info.return_type == 5">實品與賣場描述有落差</b>
    						                <b v-else-if="info.return_type == 6">其他</b>
    						            </p>
    						        </div>
    						        <div class="col-lg-4">
                                        <label for="order_no" class="col-form-label">退貨詳細原因</label>
                                        <p>
    						                <b>@{{ info.reason }}</b>
    						            </p>
    						        </div>
    						        <div class="col-lg-4">
                                        <label for="order_no" class="col-form-label">退貨價格</label>
                                        <p>
    						                <b>@{{ price | currency }} @{{ symbol }}</b>
    						            </p>
    						        </div>
                                </div>
                				<div class="form-group row">
                					<div class="col-lg-12">
                						<label>退貨回覆內容</label> <span class="text-warning" v-if="error.reply != ''">退貨回覆內容不得超過50字</span>
                						<textarea class="form-control" v-model="info.reply" rows="8" :disabled="info.status != -99"></textarea>
                					</div>
                                </div>
                            </div>
                            
                        </div>
                        <br>
                        <div class="card">
                            <div class="card-body">
                                <h2 class="card-title">退貨單狀態｜ReturnStatus</h2>
                                <br>
                                <button type="button" class="btn mr-2" :class="( status == -1 ) ? 'btn-warning' : 'btn-light'" @click="changeStatus(-1)" :disabled="info.status != -1">
                                    審核中 
                                </button>
                                <button type="button" class="btn mr-2" :class="( status == 0 ) ? 'btn-danger' : 'btn-light'" @click="changeStatus(0)" :disabled="info.status != -1 && info.status > 0"> 
                                    不通過 
                                </button>
                                <button type="button" class="btn mr-2" :class="( status == 1 ) ? 'btn-info' : 'btn-light'" @click="changeStatus(1)" :disabled="info.status != -1 || info.status == 0 || info.status == 1 || info.status == 2">
                                    通過 待退款
                                </button>
                                <button type="button" class="btn mr-2" :class="( status == 2 ) ? 'btn-success' : 'btn-light'" @click="changeStatus(2)" :disabled="info.status != -1 || info.status == 0 || info.status == 1 || info.status == 2">
                                    通過 已退款 
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="card">
                            <div class="card-body">
                                <h2 class="card-title">商品明細｜ProductDetails</h2>
                                <br>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>商品名稱</th>
                                                    <th>商品規格</th>
                                                    <th>商品數量</th>
                                                    <th>商品金額</th>
                                                    <th>商品總額</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(row,index) in detail">
                                                    <td><p>@{{ row.product_name }}</p></td>
                                                    <td><p>@{{ row.attribute }}</p></td>
                                                    <td><p>@{{ row.num | currency }}</p></td>
                                                    <td><p>@{{ row.price | currency }} @{{ row.symbol }}</p></td>
                                                    <td><p>@{{ row.num * row.price | currency }} @{{ row.symbol }}</p></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="card">
                            <div class="card-body">
                                <h2 class="card-title">訂單明細｜OrderDetails</h2>
                                <br>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label>付款方式</label>
                                        <p>
                                            <b v-if="orderData.payment_status == 0">錢包付款</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>付款類型</label>
                                        <p>
                                            <b v-if="orderData.payment_type == 1">分期付款</b>
                                            <b v-else-if="orderData.payment_type == 2">全額付款</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>配送方式</label>
                                        <p>
                                            <b v-if="orderData.delivery == 1">宅配到府</b>
                                            <b v-else-if="orderData.delivery == 2">直接取貨</b>
                                        </p>
                                    </div>
                                </div>
                                <hr v-if="orderData.price_type == 1">
                                <div class="row" v-if="orderData.price_type == 1">
                                        
                                    <div class="col-sm-3">
                                        <label>期數</label>
                                        <p>
                                            <b v-if="orderData.payment_type == 1">@{{ orderData.period | currency }} 期</b>
                                            <b v-if="orderData.payment_type == 2">直購</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-3">
                                        <label>頭期款/月付款</label>
                                        <p>
                                            <b>@{{ orderData.down_payment | currency }} @{{ orderData.symbol }} / @{{ orderData.monthly_payment | currency }} @{{ orderData.symbol }}</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-3">
                                        <label>利息費用</label>
                                        <p>
                                            <b>@{{ orderData._interest | currency }} @{{ orderData.symbol }}</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-3">
                                        <label>對保費/平台服務費</label>
                                        <p>
                                            <b>@{{ orderData.insurance | currency }} @{{ orderData.symbol }} / @{{ orderData._fee | currency }} @{{ orderData.symbol }}</b>
                                        </p>
                                    </div>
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
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('Admin.return.getInfo', [] ) !!}",
            saveUrl:"{!! URL::route('Admin.return.updateData', [] ) !!}",
            id:"{{ $TPL['id'] }}",
            error:{
                'reply': '',
                'delivery_freight': '',
                'freight_no': '',
                'freight_no_format': ''
            },
            info:{},
            detail:{},
            orderData:{},
            status: -99,
            price: 0,
            symbol: 'USDT'
        },
        watch:{
        },
        created(){
            this.getData();
        },
        methods:{
            getData: function(){
                
                try{
                    axios.post(this.url,{
                        id: this.id
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            vm.info = response.data.Info;
                            vm.detail = response.data.Detail;
                            vm.orderData = response.data.OrderInfo;
                            vm.status = vm.info.status;
                            
                            var reg=new RegExp("<br/>","g");
        			
                			if(vm.info.reply != null){
                				vm.info.reply = vm.info.reply.replace(reg,"\r\n");
                			}
                			
                			for(var i=0; i<Object.keys(vm.detail).length; i++){
                			    
                			    vm.price = parseFloat(vm.price) + (parseFloat(vm.detail[i].price) * parseFloat(vm.detail[i].num));
                			}
                        }else{
                            if(response.data.message == '已刪除'){
                                
                                vm.cancel();
                            }
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
            changeStatus: function(status){
                
                if(status == this.status){
                    return;
                }
                
                switch(status){
                    case -1:
                        var str_status = "審核中";
                        break;
                    case 0:
                        var str_status = "不通過";
                        break;
                    case 1:
                        var str_status = "通過 待退款";
                        break;
                    case 2:
                        var str_status = "通過 已退款";
                        break;
                }
                
                Swal.fire({
                    title: "退貨單狀態變更",
                    text: "是否將退貨單狀態變更為【"+str_status+"】？",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.status = status;
                        
                        Swal.fire({
    				       	icon: 'info',
    				        title: '注意！按下儲存鍵後才完成退貨單狀態變更',
    			        }).then(function () {
    				        return;
    			       	});
                    }
                })
            },
            saveData: function(){
	            
                try{
                    axios.post(this.saveUrl,{
                        info: this.info,
                        status: this.status
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'success',
			                    title: '儲存成功!',
			                }).then(function () {
			                    window.location.href="{!! URL::route('Admin.view.returns', [] ) !!}";
			                    return;
			                });
			          		return;
			          		
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                            
                            let error_data = response.data.core_msg.core_msg;
	        			  
				        	console.log(error_data);
			                        
			                error_data.forEach(function(item, index){
			                    vm.error[item] = true;
			                    
			                })
			                console.log(vm.error);
                        }else{
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'warning',
			                    title: '儲存失敗!',
			                }).then(function () {
			                    
			                    return;
			                });
			          		return;
                        }
                        
                    }).catch(function(e){
                        console.log('error');
                        console.log(e);
                    })
                }catch(e){
                    console.log('ERROR');
                    console.log(e);
                }
                
            },
            cancel: function(){
                window.location.href="{!! URL::route('Admin.view.returns', [] ) !!}";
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