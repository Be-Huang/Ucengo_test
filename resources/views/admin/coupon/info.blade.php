@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">編輯優惠券</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#"> 優惠管理 </a> </li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.coupon', [] ) !!}"> 優惠券設定 </a></li>
                <li class="breadcrumb-item active" aria-current="page"> 編輯優惠券 </li>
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
                                    <label for="code" class="col-sm-6 col-form-label">優惠券代碼 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.code != ''">請輸入優惠券代碼</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.code_format != ''">優惠券代碼格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="code" placeholder="請輸入優惠券代碼" v-model="info.code"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="type" class="col-sm-6 col-form-label">可兌換類別 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.type != ''">請選擇可兌換類別</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" v-model="info.type">
                                            <option value="-99"> 請選擇</option>
                                            <option value="1"> 全站</option>
                                            <option value="2"> 商城</option>
                                            <option value="3"> 商品</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="category_id" class="col-sm-6 col-form-label">優惠券使用商城 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.category_id != ''">請選擇優惠券使用商城</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" v-model="info.category_id" :disabled="info.type < 2">
                                            <option value="-99"> 請選擇</option>
                                            <option value="0" v-if="info.type == 1"> 全站</option>
                                            <option v-for="(row,index) in ary_category" :value="row.id" v-if="info.type >= 2"> @{{ row.name }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="product_id" class="col-sm-6 col-form-label">優惠券使用商品 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.product_id != ''">請選擇優惠券使用商品</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" v-model="info.product_id" :disabled="info.type != 3">
                                            <option value="-99"> 請選擇</option>
                                            <option v-for="(row,index) in ary_product" :value="row.id" v-if="info.type == 3"> @{{ row.name }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="minimum_purchase" class="col-sm-6 col-form-label">可兌換次數 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.redeemable_times != ''">請輸入可兌換次數</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.redeemable_times_format != ''">可兌換次數格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="number" class="form-control" id="redeemable_times" placeholder="請輸入可兌換次數" v-model="info.redeemable_times"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="redeemed_times" class="col-sm-6 col-form-label">已兌換次數 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.redeemed_times != ''">請輸入已兌換次數</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.redeemed_times_format != ''">已兌換次數格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="number" class="form-control" id="redeemed_times" placeholder="請輸入已兌換次數" v-model="info.redeemed_times" disabled/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="amount" class="col-sm-6 col-form-label">折扣金額 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.amount != ''">請輸入折扣金額</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.amount_format != ''">折扣金額格式有誤</label>
                                    <div class="col-sm-9">
                                        <input type="number" step="0.01" class="form-control" id="amount" placeholder="請輸入折扣金額" v-model="info.amount"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="symbol" class="col-sm-6 col-form-label">折扣幣種 <b class="text-danger">*</b></label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="symbol" placeholder="請輸入折扣幣種" v-model="info.symbol" disabled/>
                                    </div>
                                </div>
                                <div class="form-group row" v-if="info.type == 2">
                                    <label for="symbol" class="col-sm-6 col-form-label">優惠券不適用商品 <b class="text-danger">*</b></label>
                                    <div class="col-sm-8">
                                        <select class="form-control" v-model="info.exception">
                                            <option value="-99"> 請選擇</option>
                                            <option v-for="(row,index) in exception_products" :value="row.id"> @{{ row.name }}</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-2">
                                        <button type="button" class="btn btn-success" @click="addException()">
                                            <i class="fa fa-plus" style="margin-left:0px !important"></i>
                                        </button>
                                    </div>
                                    <div class="col-sm-10">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th># </th>
                                                    <th>商品貨號 </th>
                                                    <th>商品名稱 </th>
                                                    <th> </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(row,index) in ary_exception">
                                                    <td>@{{ parseInt(index)+1 }}</td>
                                                    <td>@{{ row.product_no }}</td>
                                                    <td>@{{ row.name }}</td>
                                                    <td>
                                                        <button type="button" class="btn btn-danger" @click="removeException(index)">
                                                            <i class="fa fa-remove" style="margin-left:0px !important"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                <tr v-for="(row,index) in ary_exception_info">
                                                    <td>@{{ parseInt(Object.keys(ary_exception).length) + parseInt(index)+1 }}</td>
                                                    <td>@{{ row.product_no }}</td>
                                                    <td>@{{ row.name }}</td>
                                                    <td>
                                                        <button type="button" class="btn btn-danger" @click="deleteException(index)">
                                                            <i class="fa fa-minus" style="margin-left:0px !important"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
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
            url:"{!! URL::route('Admin.coupon.getInfo', [] ) !!}",
            updateUrl:"{!! URL::route('Admin.coupon.updateData', [] ) !!}",
            removeUrl:"{!! URL::route('Admin.coupon.removeData', [] ) !!}",
            error:{
                'code': '',
                'code_format': '',
                'type': '',
                'category_id': '',
                'product_id': '',
                'redeemable_times': '',
                'redeemable_times_format': '',
                'redeemed_times': '',
                'redeemed_times_format': '',
                'amount': '',
                'amount_format': '',
                'date': '',
                'date_format': ''
            },
            info:{
            },
            ary_category: {},
            ary_product: {},
            products: {},
            exception_products: {},
            ary_exception: {},
            ary_exception_info: {},
            id: "{{ $TPL['id'] }}",
        },
        watch:{
            "info.code": function(val)
            {
                if(val != ''){
                    this.error.code = '';
                }
            },
            "info.type": function(val)
            {
                if(val == -99){
                    this.info.category_id = -99;
                }else if(val == 1){
                    this.error.type = "";
                    this.error.category_id = "";
                    this.error.product_id = "";
                    this.info.category_id = 0;
                }else if(val == 2){
                    this.error.type = "";
                    this.error.product_id = "";
                    // if(this.info.category_id == 0){
                    //     this.info.category_id = -99;
                    // }
                    this.info.product_id = -99;
                    this.info.exception = -99;
                    
                }else if(val == 3){
                    this.error.type = "";
                }
            },
            "info.category_id": function(val){
                
        		console.log(val);
        		
        		if(typeof val === 'undefined'){
        		    this.info.category_id = -99;
        		}
        		
        		if(val > 0){
        			this.error.category_id = "";
        			
        			var category_key = 0;
        			var _exception_products;
                    
                    this.ary_product = {};

                    // 商品類型設定
                    for(var i=0; i< Object.keys(this.products).length; i++)
                    {
                        if(val == this.products[i]['category_id'])
                        {
                            this.ary_product[category_key] = this.products[i];
                            category_key ++ ;
                        }
                    }
                    
                    if(Object.keys(this.ary_product).length == 0){
                        
                        this.info.type = 2;
                        this.info.product_id = -99;
                    }
                    
                    var exception_key = 0;
                    this.info.exception = -99;
                    
                    this.exception_products = {};

                    // 商品類型設定
                    for(var i=0; i< Object.keys(this.products).length; i++)
                    {
                        if(this.info.category_id == this.products[i]['category_id'])
                        {
                            this.exception_products[exception_key] = this.products[i];
                            exception_key ++ ;
                        }
                    }
                    
                    for(var i=0;i<Object.keys(this.exception_products).length;i++)
                    {
                        for(var k=0;k<Object.keys(this.ary_exception).length;k++)
                        {
                            if(this.ary_exception[k]['id'] == this.exception_products[i]['id'])
                            { 
                                // 轉成 Array，移除 key
                                let values = Object.values(this.exception_products);
                                values.splice(i, 1); // 刪除 key 
                                
                                // 轉回連續 key 的 Object
                                _exception_products = Object.assign({}, values);
                                this.exception_products = _exception_products; 
                                continue;
                            }
                        }
                    }
                    
                    if(Object.keys(this.exception_products).length == 0){
                        
                        this.info.type = 2;
                        this.info.exception = -99;
                    }
        		}
        		
        		if(val == -99){
        		    this.ary_product = {};
        		    this.info.product_id = -99;
        		}
        	},
        	"info.product_id": function(val)
            {
                if(typeof val === 'undefined'){
        		    this.info.product_id = -99;
        		}
        		
                if(val != -99){
                    this.error.product_id = '';
                }
            },
            "info.redeemable_times": function(val)
            {
                if(val.length > 0){
                    this.error.redeemable_times = '';
                }
            },
            "info.redeemed_times": function(val)
            {
                if(val.length > 0){
                    this.error.redeemed_times = '';
                }
            },
            "info.amount": function(val)
            {
                // 使用正則表達式驗證用戶輸入，不允許小數點
                // if (parseInt(val) < 0 || parseInt(val) != parseFloat(val) || val == '-') {
                //   // 如果輸入不是有效的浮點數，您可以執行適當的處理，例如清除輸入
                //   this.info.amount = 0;
                //   return;
                // }
        		
        		if(val > 0 || val != ''){
        			this.error.amount = "";
        			
        			if(val.length <=7){
    	  				this.error.amount_format = '';
        			}
        			
                    if(parseInt(val) > 0){
                        var strVal = val.toString();
                        // 移除前導零（但僅在整數部分不是零）
                        if (!strVal.match(/^0\./)) {
                          this.info.amount = strVal.replace(/^0+/, '');
                        }
                    }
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
                            vm.products = response.data.ary_product;
                            vm.ary_exception = JSON.parse(vm.info.exception);
                            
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
            addException: function(){
                
                var key = parseInt(Object.keys(this.ary_exception_info).length);
                
                var new_exception_products;
                
                this.ary_exception_info[key] = {};
                
                for(var i=0;i<Object.keys(this.exception_products).length;i++)
                {
                    if(this.info.exception == this.exception_products[i]['id'])
                    {
                        this.ary_exception_info[key].id = this.exception_products[i].id;
                        this.ary_exception_info[key].product_no = this.exception_products[i].product_no;
                        this.ary_exception_info[key].name = this.exception_products[i].name;
                        
                        // 轉成 Array，移除 key
                        let values = Object.values(this.exception_products); 
                        values.splice(i, 1); // 刪除 key
                        
                        // 轉回連續 key 的 Object
                        new_exception_products = Object.assign({}, values);
                        
                        break;
                    }
                }
                
                this.exception_products = new_exception_products;
                
                this.info.exception = -99;
            },
            deleteException: function(index){
                var length = Object.keys(vm.exception_products).length;
                
                var ary_exception_info = vm.ary_exception_info;
                
                vm.ary_exception_info = {};
                var a=0;
                for(var i=0; i<Object.keys(ary_exception_info).length;i++){
                    
                    if(i == index){
                                
                        console.log(ary_exception_info);
                        console.log(this.exception_products[length]);
                        this.exception_products[length] = {};
                        this.exception_products[length] = ary_exception_info[i];
                                
                    }
                    
                }
                
                for(var i=0; i<Object.keys(ary_exception_info).length;i++){
                    
                    if(i != index){
                    
                        vm.ary_exception_info[a] = ary_exception_info[i];
                        
                        a++;
                    }
                }
            },
            removeException: function(index){
                
                var name = this.ary_exception[index].name; 
                var _title = '刪除';
            	var _text = '是否要刪除商品 【'+name+'】?';
            	
                Swal.fire({
                    title: _title,
                    text: _text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('.loading').show();
                
                        try{
                            
                            var length = Object.keys(vm.ary_exception).length;
                        
                            var ary_exception = vm.ary_exception;
                            var a=0;
                            vm.ary_exception = {};
                            
                            for(var i=0; i<Object.keys(ary_exception).length;i++){
                                                        
                                if(i != index){
                                                        
                                    vm.ary_exception[a] = ary_exception[i];
                                                            
                                    a++;
                                }
                            }
                        	
                        	this.info.ary_exception = this.ary_exception;
                        	
                            axios.post(this.removeUrl,{
                                info: this.info
                            }).then(function(response){
                                console.log(response.data);
                                if(response.data.status){
                                    Swal.fire({
        			                	icon: 'success',
        			                    title: '刪除成功!',
        			                }).then(function () {
                                        
                                        for(var i=0; i<Object.keys(ary_exception).length;i++){
                                            
                                            if(i == index){
                                                                                
                                                vm.exception_products[length] = {};
                                                vm.exception_products[length] = ary_exception[i];
                                                                                    
                                            }         
                                        }
                                        
                			        });
        			          		return;
        			          		
                                }else{
                                    
                                    Swal.fire({
        			                	icon: 'error',
        			                    title: '刪除失敗!',
        			                }).then(function () {
        			                    window.location.reload();
        			                    return;
        			                })
        			                return;
                                }
                                
                            }).catch(function(e){
                                console.log(e);
                            })
                        }catch(e){
                            console.log(e);
                        }
                    }
                })
            },
            saveData: function(){
                
                this.info.ary_exception = this.ary_exception;
                this.info.ary_exception_info = this.ary_exception_info;
                
                try{
                    axios.post(this.updateUrl,{
                        info: this.info
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'success',
			                    title: '編輯成功!',
			                }).then(function () {
			                    window.location.href="{!! URL::route('Admin.view.coupon', [] ) !!}";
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
        			                    title: '編輯失敗!已有優惠券',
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
                window.location.href="{!! URL::route('Admin.view.coupon', [] ) !!}";
            }
        }
    });
</script>
@stop