@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">系統設置</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#"> 系統管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 系統設置 </li>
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
                                    <label for="name" class="col-sm-6 col-form-label">Email</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.email != ''">Email格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="email" placeholder="請輸入Email" maxlength="250" v-model="info.email"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">聯絡電話 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.phone != ''">請輸入聯絡電話</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.phone_format != ''">聯絡電話格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="phone" placeholder="請輸入聯絡電話" maxlength="20" v-model="info.phone"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">Facebook帳號 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.facebook != ''">請輸入Facebook</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.facebook_format != ''">Facebook格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="facebook" placeholder="請輸入Facebook" maxlength="100" v-model="info.facebook"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">Line帳號</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.line != ''">Line帳號格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="line" placeholder="請輸入Line" maxlength="100" v-model="info.line"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">Instagram帳號 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.instagram != ''">請輸入Instagram帳號</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.instagram_format != ''">Instagram帳號格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="instagram" placeholder="請輸入Instagram" maxlength="100" v-model="info.instagram"/>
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
            url:"{!! URL::route('Admin.system.getInfo', [] ) !!}",
            saveUrl:"{!! URL::route('Admin.system.updateData', [] ) !!}",
            id:"{{ $TPL['id'] }}",
            error:{
                'phone': '',
                'phone_format': '',
                'facebook': '',
                'facebook_format': '',
                'email': '',
                'line': '',
                'instagram': '',
                'instagram_format': '',
            },
            info:{
                'phone': '',
                'email': '',
                'facebook': '',
                'line': '',
                'instagram': '',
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
                            vm.info.has_upload = 0;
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