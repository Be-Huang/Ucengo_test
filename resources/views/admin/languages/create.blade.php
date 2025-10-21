@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">新增語系</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#"> 系統管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.languages', [] ) !!}"> 語系管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 新增語系 </li>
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
                                <h2 class="card-title">新增｜Create</h2>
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
            saveUrl:"{!! URL::route('Admin.languages.saveData', [] ) !!}",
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
            
        },
        methods:{
            
            saveData: function(){
                
                this.info.is_life = 1;
                try{
                    axios.post(this.saveUrl,{
                        info: this.info
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'success',
			                    title: '新增成功!',
			                }).then(function () {
			                    window.location.href="{!! URL::route('Admin.view.languages', [] ) !!}";
			                    return;
			                });
			          		return;
			          		
                        }else if(response.data.type == 'Vali-bad'){
                            
                            let error_data = response.data.core_msg.core_msg;
	        			  
				        	console.log(error_data);
			                        
			                error_data.forEach(function(item, index){
			                    vm.error[item] = true;
			                    
			                    if(item == 'name' && vm.info.name.length > 0){
			                        vm.error['name'] = '';
			                        vm.error['name_format'] = true;
			                    }
			                    
			                    if(item == 'code' && vm.info.code.length > 0){
			                        vm.error['code'] = '';
			                        vm.error['code_format'] = true;
			                    }
			                })
			                
                        }else{
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'warning',
			                    title: '新增失敗!',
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