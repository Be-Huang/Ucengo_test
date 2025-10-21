@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">編輯公告</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.announcement', [] ) !!}"> 公告管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 編輯公告 </li>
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
                                    <label for="name" class="col-sm-6 col-form-label">標題 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.title != ''">請輸入標題</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.title_format != ''">標題格式有誤，字數應於50字內</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.title_repeat != ''">標題不可重複</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="title" placeholder="請輸入標題" maxlength="50" v-model="info.title"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">公告時間 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.announcement_time != ''">請輸入公告時間</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.announcement_time_format != ''">公告時間格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="datetime-local" class="form-control" id="announcement_time" placeholder="請輸入公告時間" v-model="info.announcement_time"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">公告內容 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.content != ''">請輸入公告內容</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.content_format != ''">公告內容格式有誤</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control" id="content" placeholder="請輸入公告內容" v-model="info.content" rows="10"/></textarea>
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
            url:"{!! URL::route('Admin.announcement.getInfo', [] ) !!}",
            saveUrl:"{!! URL::route('Admin.announcement.updateData', [] ) !!}",
            id:"{{ $TPL['id'] }}",
            error:{
                'title': '',
                'title_format': '',
                'title_repeat': '',
                'announcement_time': '',
                'announcement_time_format': '',
                'content': '',
                'content_format': ''
            },
            info:{}
        },
        created(){
            this.getData();
        },
        watch:{
            "info.name": function(val)
            {
                if(val != ''){
                    this.error.title = '';
                    this.error.title_repeat = '';
                    
                    if(val.length > 0 && val.length < 20){
                        this.error.title_format = '';
                    }
                }
            },
            "info.announcement_time": function(val)
            {
                if(val != ''){
                    this.error.announcement_time = '';
                    this.error.announcement_time_format = '';
                }
            },
            "info.content": function(val)
            {
                if(val != ''){
                    this.error.title = '';
                    this.error.title_format = '';
                }
            },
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
			                    window.location.href="{!! URL::route('Admin.view.announcement', [] ) !!}";
			                    return;
			                });
			          		return;
			          		
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                            
                            let error_data = response.data.core_msg.core_msg;
	        			    console.log(vm.info.title.length);
				        	console.log(error_data);
			                        
			                error_data.forEach(function(item, index){
			                    vm.error[item] = true;
			                    
			                    if(item == 'title' && vm.info.title.length > 0){
			                        vm.error['title'] = '';
			                        vm.error['title_format'] = true;
			                    }
			                    
			                    if(item == 'announcement_time' && vm.info.announcement_time.length > 0){
			                        vm.error['announcement_time'] = '';
			                        vm.error['announcement_time_format'] = true;
			                    }
			                    
			                    if(item == 'content' && vm.info.content.length > 0){
			                        vm.error['content'] = '';
			                        vm.error['content_format'] = true;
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
                window.location.href="{!! URL::route('Admin.view.announcement', [] ) !!}";
            }
        }
    });
</script>
@stop