@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">編輯商城</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.languages', [] ) !!}"> 商城管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 編輯商城 </li>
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
                                    <label for="name" class="col-sm-6 col-form-label">語系 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.name != ''">請輸入語系</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.name_format != ''">語系格式有誤，字數應於20字內</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.name_repeat != ''">語系不可重複</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="name" placeholder="請輸入語系" maxlength="20" v-model="info.name"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">語系代碼 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.code != ''">請輸入語系代碼</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.code_format != ''">語系代碼格式有誤，字數應於20字內</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.code_repeat != ''">語系代碼不可重複</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="name" placeholder="請輸入語系代碼" maxlength="2" v-model="info.code"/>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-primary mr-2" @click="saveData()"> 儲存 </button>
                                <button class="btn btn-light" @click="cancel()">取消</button>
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
            url:"{!! URL::route('Admin.languages.getInfo', [] ) !!}",
            saveUrl:"{!! URL::route('Admin.languages.updateData', [] ) !!}",
            id:"{{ $TPL['id'] }}",
            error:{
                'name': '',
                'name_format': '',
                'name_repeat': '',
                'code': '',
                'code_format': '',
                'code_repeat': ''
            },
            info:{}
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
			                    window.location.href="{!! URL::route('Admin.view.languages', [] ) !!}";
			                    return;
			                });
			          		return;
			          		
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                            
                            let error_data = response.data.core_msg.core_msg;
	        			  
				        	console.log(error_data);
			                        
			                error_data.forEach(function(item, index){
			                    vm.error[item] = true;
			                    
			                    if(item == 'name' && vm.info.name.length > 0){
			                        vm.error['name'] = '';
			                        vm.error['name_format'] = '';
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
                
            },
            cancel: function(){
                window.location.href="{!! URL::route('Admin.view.languages', [] ) !!}";
            }
        }
    });
</script>
@stop