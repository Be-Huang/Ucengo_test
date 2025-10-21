@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">編輯折扣</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#"> 優惠管理 </a> </li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.discount', [] ) !!}"> 折扣管理 </a></li>
                <li class="breadcrumb-item active" aria-current="page"> 編輯折扣 </li>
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
                                    <label for="type" class="col-sm-6 col-form-label">類型 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.type != ''">請選擇類型</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" v-model="info.type">
                                            <option value="-99"> 請選擇</option>
                                            <option value="1"> 全站優惠折扣</option>
                                            <option value="2"> 分類優惠折扣</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="link" class="col-sm-6 col-form-label">優惠折扣商城 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.category_id != ''">請選擇優惠折扣商城</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" v-model="info.category_id" :disabled="info.type != 2">
                                            <option value="-99"> 請選擇</option>
                                            <option value="0" v-if="info.type == 1"> 全站</option>
                                            <option v-for="(row,index) in ary_category" :value="row.id" v-if="info.type == 2"> @{{ row.name }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="minimum_purchase" class="col-sm-6 col-form-label">滿額折扣 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.minimum_purchase != ''">請輸入滿額折扣</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.minimum_purchase_format != ''">滿額折扣格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="minimum_purchase" placeholder="請輸入滿額折扣" v-model="info.minimum_purchase"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="discount" class="col-sm-6 col-form-label">折扣額 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.discount != ''">請輸入折扣額</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.discount_format != ''">折扣額格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="discount" placeholder="請輸入折扣額" v-model="info.discount"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="symbol" class="col-sm-6 col-form-label">折扣幣種 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.symbol != ''">請輸入折扣幣種</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.symbol_format != ''">折扣幣種格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="symbol" placeholder="請輸入折扣幣種" v-model="info.symbol" disabled/>
                                    </div>
                                </div>
                                <div class="form-group row col-form-label mb-0">
                                    <label for="date" class="col-sm-6 col-form-label">起迄時間 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.date != ''">請輸入起迄時間</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.date_format != ''">起迄時間設定有誤</label>
                                    <div class="col-sm-9 d-flex align-items-center">
                                        <input type="date" class="form-control" id="date_start" v-model="info.date_start"/>
                                        <span class="mx-2">至</span>
                                        <input type="date" class="form-control" id="date_start" v-model="info.date_end"/>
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
            url:"{!! URL::route('Admin.discount.getInfo', [] ) !!}",
            saveUrl:"{!! URL::route('Admin.discount.updateData', [] ) !!}",
            error:{
                'type': '',
                'category_id': '',
                'minimum_purchase': '',
                'minimum_purchase_format': '',
                'discount': '',
                'discount_format': '',
                'symbol': '',
                'symbol_format': '',
                'date': '',
                'date_format': ''
            },
            info:{
            },
            ary_category:{},
            id: "{{ $TPL['id'] }}",
        },
        watch:{
            "info.type": function(val)
            {
                console.log(typeof val);
                if(val == -99){
                    this.info.category_id = -99;
                }else if(val == 1){
                    this.error.type = "";
                    this.info.category_id = 0;
                }else if(val == 2){
                    if(this.info.category_id == 0){
                        this.error.type = "";
                        this.info.category_id = -99;
                    }
                }
            },
            "info.category_id": function(val)
            {
                
                if(typeof val === 'undefined'){
        		    this.info.category_id = -99;
        		}
        		
                if(val != -99){
                    this.error.category_id = '';
                }
            },
            "info.minimum_purchase": function(val)
            {
                if(val >= 0){
                    this.error.minimum_purchase = '';
                    this.error.minimum_purchase_format = '';
                }
            },
            "info.discount": function(val)
            {
                if(val >= 0){
                    this.error.discount = '';
                    this.error.discount_format = '';
                }
            },
            "info.date_start": function(val)
            {
                if(val != ''){
                    this.error.date = '';
                    this.error.date_format = '';
                }
            },
            "info.date_end": function(val)
            {
                if(val != ''){
                    this.error.date = '';
                    this.error.date_format = '';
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
                            vm.ary_category = response.data.ary_category;
                            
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
			                    window.location.href="{!! URL::route('Admin.view.discount', [] ) !!}";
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
                window.location.href="{!! URL::route('Admin.view.discount', [] ) !!}";
            }
        }
    });
</script>
@stop