@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">評論內容</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.review', [] ) !!}"> 評論管理 </a></li>
                <li class="breadcrumb-item active" aria-current="page"> 評論內容 </li>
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
                                <h2 class="card-title">評論內容｜Info</h2>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">顧客姓名</label>
                                    <div class="col-sm-9">
                                        <span>@{{ info.member_name }}</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">訂單編號</label>
                                    <div class="col-sm-9">
                                        <span>@{{ info.order_no }}</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">商品名稱</label>
                                    <div class="col-sm-9">
                                        <span>@{{ info.product_name }}</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">星等評價</label>
                                    <div class="col-sm-9">
                                        <span>@{{ info.star_rating }}星</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">評論時間</label>
                                    <div class="col-sm-9">
                                        <span>@{{ info.review_time }}</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">評論內容</label>
                                    <div class="col-sm-9">
                                        <span>@{{ info.review }}</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">回覆時間</label>
                                    <div class="col-sm-9">
                                        <span>@{{ info.reply_time }}</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">回覆內容</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.reply != ''">回覆內容不得超過50字</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control" v-model="info.reply" rows="5" :disabled="info.reply != ''"></textarea>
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
            url:"{!! URL::route('Admin.review.getInfo', [] ) !!}",
            saveUrl:"{!! URL::route('Admin.review.updateData', [] ) !!}",
            error:{
                'reply': '',
            },
            info:{
            },
            ary_category:{},
            id: "{{ $TPL['id'] }}",
        },
        watch:{
            "info.reply": function(val){
        		if(val.length <= 50){
        			this.error.reply = "";
        		}
        	},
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
                        
                        if(response.data.status)
                        {
                            vm.info = response.data.Info;
                        }else{
                            if(response.data.message == '已刪除'){
                                
                                vm.cancel();
                            }
                        }
                    });
                }catch(e){
                    console.log('ERROR');
                    console.log(e);
                }
            },
            saveData: function(){
                console.log(this.info);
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
			                    window.location.href="{!! URL::route('Admin.view.review', [] ) !!}";
			                    return;
			                });
			          		return;
			          		
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                            
                            let error_data = response.data.core_msg.core_msg;
	        			  
				        	console.log(error_data);
			                        
			                error_data.forEach(function(item, index){
			                    vm.error[item] = true;
			                    
			                    if(item == 'type_repeat'){
			                        Swal.fire({
        			                	icon: 'warning',
        			                    title: '編輯失敗!已有折扣',
        			                }).then(function () {
        			                    
        			                    return;
        			                });
			                    }
			                    
			                    if((item == 'date_start' || item == 'date_end')){
			                        vm.error['date'] = '';
			                        vm.error['date_format'] = true;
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
                window.location.href="{!! URL::route('Admin.view.review', [] ) !!}";
            }
        }
    });
</script>
@stop