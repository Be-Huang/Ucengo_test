@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">收款錢包管理</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#"> 系統管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 收款錢包管理 </li>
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
                                    <label for="name" class="col-sm-6 col-form-label">Ethereum Wallet <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.ethereum != ''">請輸入Ethereum Wallet</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.ethereum_format != ''">Ethereum Wallet格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="ethereum_wallet" placeholder="請輸入Ethereum Wallet" maxlength="250" v-model="info.ethereum_wallet"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">Tron Wallet <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.tron != ''">請輸入Tron Wallet</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.tron_format != ''">Tron Wallet格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="tron_wallet" placeholder="請輸入Tron Wallet" maxlength="250" v-model="info.tron_wallet"/>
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
<!-- content-wrapper ends -->
@stop

@section('jquery')
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('Admin.system.getWallet', [] ) !!}",
            saveUrl:"{!! URL::route('Admin.system.updateWallet', [] ) !!}",
            id:"{{ $TPL['id'] }}",
            error:{
                'ethereum': '',
                'ethereum_format': '',
                'tron': '',
                'tron_format': '',
            },
            info:{
                'ethereum': '',
                'tron': '',
            }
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
                    axios.post(this.saveUrl,{
                        info: this.info
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'success',
			                    title: '編輯成功!',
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
			                    
			                    if(item == 'phone' && vm.info.phone.length > 0){
			                        vm.error['phone'] = '';
			                        vm.error['phone_format'] = '';
			                    }
			                    
			                    if(item == 'facebook' && vm.info.facebook.length > 0){
			                        vm.error['facebook'] = '';
			                        vm.error['facebook_format'] = '';
			                    }
			                    
			                    if(item == 'instagram' && vm.info.instagram.length > 0){
			                        vm.error['instagram'] = '';
			                        vm.error['instagram_format'] = '';
			                    }
			                })
			                
                        }else{
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'warning',
			                    title: '編輯失敗!',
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
                
            }
        }
    });
</script>
@stop