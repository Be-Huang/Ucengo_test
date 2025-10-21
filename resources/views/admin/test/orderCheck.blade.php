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
                                <h4>訂單內容</h4>
                                <hr>
                            </div>
                            <div class="col-sm-12">
                                <label for="order_no" class="col-form-label">訂單編號</label>
                                <br>
                                @{{ info.order_no }}
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">商品名稱</label>
                                <br>
                                @{{ info.product_name }}
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">商品明細</label>
                                <br>
                                @{{ info.product_attr }}
            				</div>
            				<div class="col-sm-4">
                                <label for="order_no" class="col-form-label">付款類型</label>
                                <br>
                                <b v-if="info.payment_status == 1">超商繳費</b>
                                <b v-else-if="info.payment_status == 2">ATM匯款</b>
                                <b v-else-if="info.payment_status == 3">面交付款</b>
            				</div>
            				<div class="col-sm-4">
                                <label for="order_no" class="col-form-label">付款方式</label>
                                <br>
                                <b v-if="info.payment_type == 1">分期付款</b>
                                <b v-else-if="info.payment_type == 2">全額付款</b>
            				</div>
            				<div class="col-sm-4">
                                <label for="order_no" class="col-form-label">配送方式</label>
                                <br>
                                <b v-if="info.delivery == 1">宅配到府</b>
                                <b v-else-if="info.delivery == 2">直接取貨</b>
            				</div>
            				<div class="col-sm-3">
                                <label for="order_no" class="col-form-label">訂單金額</label>
                                <br>
                                @{{ info.price_review | currency }}
            				</div>
            				<div class="col-sm-3">
                                <label for="order_no" class="col-form-label">運費</label>
                                <br>
                                @{{ info.shipping_fee | currency }}
            				</div>
            				<div class="col-sm-3">
                                <label for="order_no" class="col-form-label">訂單期數</label>
                                <br>
                                @{{ info.period_review }} 期
            				</div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <h4>個人資料內容</h4>
                                <hr>
                            </div>
                            <div class="col-sm-6">
                                <label for="order_no" class="col-form-label">訂購人姓名</label>
                                <br>
                                @{{ purchaser.name }}
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">訂購人生日</label>
                                <br>
                                @{{ purchaser.birth }}
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">訂購人身份證字號</label>
                                <br>
                                @{{ purchaser.TWID }}
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">訂購人身份證字號發證地</label>
                                <br>
                                @{{ purchaser.TWID_county }}
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">訂購人身份證字號發證日</label>
                                <br>
                                @{{ purchaser.TWID_date }}
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">訂購人身份證字號發證類型</label>
                                <br>
                                <b v-if="purchaser.TWID_type == 1">初發</b>
                                <b v-else-if="purchaser.TWID_type == 2">補發</b>
                                <b v-else-if="purchaser.TWID_type == 3">換發</b>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">訂購人電話</label>
                                <br>
                                @{{ purchaser.phone }}
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">訂購人手機</label>
                                <br>
                                @{{ purchaser.tel }}
            				</div>
                        </div>
                        <div class="row">
            				<div class="col-lg-8">
            				    <div class="template-demo mt-2">
                                    <button class="btn btn-outline-success btn-icon-text" @click="setOrder()">
                                        <span class="d-inline-block text-left">
                                        確認 </span>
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
            purchaser: {},
            ProductData: {},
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
                            
                			var ary_productName = JSON.parse(response.data.Info.product_name);
                			var ary_productAttr = JSON.parse(response.data.Info.attributeData);
                			
                			for(var i=0; i< Object.keys(ary_productName).length; i++){
                			    if(ary_productName[i].lang_id == 1){
                			        vm.info.product_name = ary_productName[i].name; 
                			    }
                			}
                			
                			for(var i=0; i< Object.keys(ary_productAttr).length; i++){
                			    if(ary_productAttr[i].lang_id == 1){
                			        vm.info.product_attr = ary_productAttr[i].name; 
                			    }
                			}
                			
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
            setOrder: function(){
                
                try{
                    axios.post(this.updateUrl,{
                        info: this.info,
                        purchaser: this.purchaser,
                        type: 6
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.type == 'success'){
                            
                            Swal.fire({
			                	icon: 'success',
			                    title: '新增成功!',
			                }).then(function () {
			                    window.location.href="{!! URL::route('Admin.view.order', [] ) !!}";
			                    return;
			                });
			          		return;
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