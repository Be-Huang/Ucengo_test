@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">配送設定</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.delivery_info', [] ) !!}"> 配送管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 配送設定 </li>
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
                                <h2 class="card-title">編輯｜Edit</h2>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">運費 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.shipping_fee != ''">請輸入運費</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.shipping_fee_format != ''">運費格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="number" class="form-control" id="shipping_fee" step="0.001" placeholder="請輸入運費" v-model="info.shipping_fee"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">滿額免運 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.free_shipping != ''">請輸入滿額免運</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.free_shipping_format != ''">滿額免運格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="number" class="form-control" id="free_shipping" step="0.001" placeholder="請輸入滿額免運" v-model="info.free_shipping"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="link" class="col-sm-6 col-form-label">運費幣種 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.symbol != ''">請輸入運費幣種</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="symbol" placeholder="請輸入運費幣種" maxlength="20" v-model="info.symbol" disabled/>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-primary mr-2" @click="saveData()"> 儲存 </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
            url:"{!! URL::route('Admin.delivery.getInfo', [] ) !!}",
            updateUrl:"{!! URL::route('Admin.delivery.updateData', [] ) !!}",
            id:"{{ $TPL['id'] }}",
            error:{
                'shipping_fee': '',
                'shipping_fee_format': '',
                'free_shipping': '',
                'free_shipping_format': '',
                'symbol': ''
            },
            info:{},
        },
        created(){
            this.$nextTick(() => {
                this.getData();
            });
        },
        watch:{
            "info.shipping_fee": function(val){
                
                if(val > 0 || val != ''){
        			this.error.shipping_fee = "";
        			
        			if(val.length <=7){
    	  				this.error.shipping_fee_format = '';
        			}
    				
    				if(parseInt(val) > 0){
    				    var strVal = val.toString();
                        // 移除前导零（但仅在整数部分不是零时）
                        if (!strVal.match(/^0\./)) {
                          this.info.shipping_fee = strVal.replace(/^0+/, '');
                        }
    				}
        		}else{
        		    val = 0;
        		}
        
        	},
        	"info.free_shipping": function(val){
                
                if(val > 0 || val != ''){
        			this.error.free_shipping = "";
        			
        			if(val.length <=7){
    	  				this.error.free_shipping_format = '';
        			}
    				
    				if(parseInt(val) > 0){
    				    var strVal = val.toString();
                        // 移除前导零（但仅在整数部分不是零时）
                        if (!strVal.match(/^0\./)) {
                          this.info.free_shipping = strVal.replace(/^0+/, '');
                        }
    				}
        		}else{
        		    val = 0;
        		}
        
        	},
        },
        methods:{
            getData: function(){
                try{
                    axios.post(this.url,{
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(!response.data.status){
                            Swal.fire({
			                	icon: 'error',
			                    title: '出現錯誤!',
			                }).then(function () {
			                    
			                    return;
			                });
			          		return;
                        }else{
                        
                            vm.info =  response.data.Info;
                        }
                        
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            },
            saveData: function(){
                
                this.info.id = this.id;
                
                try{
                    axios.post(this.updateUrl,{
                        info: this.info
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            $('.loading').hide();
                            
                            Swal.fire({
    			                icon: 'success',
    			                title: '修改成功!',
    			            }).then(function () {
    			                window.location.reload();
    			                return;
    			            });
    			            return;
    			            
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                            
                            let error_data = response.data.core_msg.core_msg;
	        			  
				        	console.log(error_data);
			                        
			                error_data.forEach(function(item, index){
			                    vm.error[item] = true;
			                    
			                    if(item == 'shipping_fee' && vm.info.shipping_fee.length > 0){
			                        vm.error['shipping_fee'] = '';
			                        vm.error['shipping_fee_format'] = true;
			                    }else if(item == 'shipping_fee' && vm.info.shipping_fee.length == 0){
			                        vm.error['shipping_fee'] = true;
			                        vm.error['shipping_fee_format'] = '';
			                    }
			                    
			                    if(item == 'free_shipping' && vm.info.free_shipping.length > 0){
			                        vm.error['free_shipping'] = '';
			                        vm.error['free_shipping_format'] = true;
			                    }else if(item == 'free_shipping' && vm.info.free_shipping.length == 0){
			                        vm.error['free_shipping'] = true;
			                        vm.error['free_shipping_format'] = '';
			                    }
			                })
			                
                        }else{
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'warning',
			                    title: '修改失敗!',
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
        }
    });
</script>
@stop