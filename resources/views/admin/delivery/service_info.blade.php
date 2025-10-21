@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">貨運商管理</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.delivery_service', [] ) !!}"> 貨運商列表</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 貨運商管理 </li>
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
                                    <label for="name" class="col-sm-6 col-form-label">貨運商名稱 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.freight_carrier != ''">請輸入貨運商名稱</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.freight_carrier_format != ''">貨運商名稱格式有誤</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.freight_carrier_repeat != ''">貨運商名稱重複</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="freight_carrier" placeholder="請輸入貨運商名稱" v-model="info.freight_carrier"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="link" class="col-sm-6 col-form-label">API路徑 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.api != ''">請輸入API路徑</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.api_format != ''">API路徑格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="api" placeholder="請輸入API路徑" v-model="info.api"/>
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
            url:"{!! URL::route('Admin.delivery.getServiceInfo', [] ) !!}",
            updateUrl:"{!! URL::route('Admin.delivery.updateService', [] ) !!}",
            id:"{{ $TPL['id'] }}",
            error:{
                'freight_carrier': '',
                'freight_carrier_format': '',
                'freight_carrier_repeat': '',
                'api': '',
                'api_format': ''
            },
            info:{},
        },
        created(){
            this.$nextTick(() => {
                this.getData();
            });
        },
        methods:{
            getData: function(){
                try{
                    axios.post(this.url,{
                        id: this.id
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(!response.data.status){
                            
                            if(response.data.message == '已刪除'){
                                
                                window.location.href="{!! URL::route('Admin.view.delivery_service', [] ) !!}";
                            }
                        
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
    			                window.location.href="{!! URL::route('Admin.view.delivery_service', [] ) !!}";
    			                return;
    			            });
    			            return;
    			            
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                            
                            let error_data = response.data.core_msg.core_msg;
	        			  
				        	console.log(error_data);
			                        
			                error_data.forEach(function(item, index){
			                    vm.error[item] = true;
			                    
			                    if(item == 'freight_carrier' && vm.info.freight_carrier.length > 0){
			                        vm.error['freight_carrier'] = '';
			                        vm.error['freight_carrier_format'] = true;
			                    }else if(item == 'freight_carrier' && vm.info.freight_carrier.length == 0){
			                        vm.error['freight_carrier'] = true;
			                        vm.error['freight_carrier_format'] = '';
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