@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">精選商品管理</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#"> 商品設定</a> </li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.featuredList', [] ) !!}"> 精選商品管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 編輯精選分類 </li>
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
                                    <label for="name" class="col-sm-3 col-form-label">精選分類名稱 <b class="text-danger">*</b></label>
                                    <label for="name" class="col-sm-6 text-primary col-form-label">＊ 預設語系為 @{{ main_lang }} ，其他語系未設置將依預設語系為主</label>
                                    <label class="text-warning col-sm-4 col-form-label" v-if="error.name != ''">請輸入分類名稱</label>
                                    <label class="text-warning col-sm-4 col-form-label" v-if="error.name_format != ''">@{{ lang_format }} 分類名稱格式有誤，字數應於20字內</label>
                                    <label class="text-warning col-sm-4 col-form-label" v-if="error.name_repeat != ''">分類名稱不可重複</label>
                                    <div class="col-sm-12">
                                        <div v-for="(rows,indexs) in ary_lang">
                                            <div v-if="rows.id == lang_id">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> @{{ lang }}</button>
                                                        <div class="dropdown-menu">
                                                            <a class="dropdown-item" href="#" v-for="(row,index) in ary_lang" @click="changeLang(index)">@{{ row.code }} @{{ row.name }}</a>
                                                        </div>
                                                    </div> 
                                                    <input type="text" class="form-control" placeholder="請輸入分類名稱" maxlength="20" v-model="info.name"/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <label for="name" class="col-sm-3 col-form-label text-secondary" v-for="(row,index) in ary_lang">@{{ row.name }}: @{{ info_lang[row.id].name }}</label>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-3 col-form-label">精選商品</label>
                                    
                                    <table class="table table-hover col-sm-12">
                                        <tr>
                                            <th>
                                                <select class="form-control" v-model="p_id">
                                                    <option value="-99">請選擇</option>
                                                    <option v-for="(row,index) in ary_product" :value="row.id">( @{{ row.product_no }} )  @{{ row.name }}</option>
                                                </select>
                                            </th>
                                            <th>
                                                <button type="button" class="btn btn-success" @click="create_featured()">
                                                    <i class="fa fa-plus" style="margin-left:0px !important"></i>
                                                </button>
                                            </th>
                                        </tr>
                                    </table>
                                        
                                    <table class="table table-hover col-sm-12">
                                        <tr>
                                            <th>#</th>
                                            <th>商品貨號</th>
                                            <th>商品名稱</th>
                                            <th></th>
                                        </tr>
                                        <tr v-for="(item,key) in ary_featured" v-if="Object.keys(ary_featured).length > 0">
                                            <td>@{{ parseInt(key)+1 }}</td>
                                            <td>@{{ item.product_no }}</td>
                                            <td>@{{ item.name }}</td>
                                            <td>
                                                <button type="button" class="btn btn-dark" v-if="item.is_life == 1" @click="changeLife(item.id,item.p_life,0)">
                                                    <i class="fa fa-remove" style="margin-left:0px !important"></i>
                                                    停用
                                                </button>
                                                <button type="button" class="btn btn-success" v-if="item.is_life == 0" @click="changeLife(item.id,item.p_life,1)">
                                                    <i class="fa fa-check" style="margin-left:0px !important"></i>
                                                    啟用
                                                </button>
                                                <button type="button" class="btn btn-danger" @click="deleteData(item.id)">
                                                    <i class="fa fa-trash" style="margin-left:0px !important"></i>
                                                    刪除
                                                </button>
                                            </td>
                                        </tr>
                                        <tr v-for="(item,key) in ary_featured_new" v-if="Object.keys(ary_featured_new).length > 0">
                                            <td>@{{ Object.keys(ary_featured).length+parseInt(key)+1 }}</td>
                                            <td>@{{ item.product_no }}</td>
                                            <td>@{{ item.name }}</td>
                                            <td>
                                                <button type="button" class="btn btn-danger" @click="delete_featured(key)">
                                                    <i class="fa fa-minus" style="margin-left:0px !important"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr v-if="Object.keys(ary_featured).length + Object.keys(ary_featured_new).length == 0">
                                            <td colspan=4 style="text-align:center">無精選商品</td>
                                        </tr>
                                    </table>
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
            url:"{!! URL::route('Admin.featured.getInfo', [] ) !!}",
            saveUrl:"{!! URL::route('Admin.featured.updateData', [] ) !!}",
            changeUrl: "{!! URL::route('Admin.featured.changeDetailLife', [] ) !!}",
            deleteUrl: "{!! URL::route('Admin.featured.deleteDetailLife', [] ) !!}",
            id:"{{ $TPL['id'] }}",
            error:{
                'name': '',
                'name_format': '',
                'name_repeat': ''
            },
            info:{
                'name': ''
            },
            ary_lang: {},
            main_lang: '',
            lang_format: '',
            lang: '',
            lang_id: 0,
            lang_key: 0,
            info_lang: {},
            ary_product:{},
            ary_featured: {},
            ary_featured_new: {},
            p_id: -99
        },
        watch:{
            "info.name": function(val){
                this.info_lang[this.lang_id].name = val;
                
                if(val.length > 0){
                    this.error.name = '';
                    this.error.name_repeat = '';
                    
                    if(val.length <= 20){
                        console.log(vm.error.name_format);
                        if(vm.lang_format == ''){
                            vm.error.name_format = '';
                        }else{
                            //如果有顯示格式不符則進入
                            if(typeof(vm.lang_format) != "undefined" && vm.lang_format !== null){
                                
                                var split = vm.lang_format.split(" ");
                                var lang_name = vm.ary_lang[vm.lang_key].name;
                                var new_format = '';
                                console.log(split);
                                if(split[1] == ''){
                                    vm.error.name_format = '';
                                }
                                
                                //當前語系若輸入則取消顯示該語系格式錯誤
                                for(var i=0; i< Object.keys(split).length; i++){
                                    if(split[i] != lang_name){
                                        new_format = new_format + split[i] + ' ';
                                    }
                                }
                                vm.lang_format = new_format;
                                console.log(vm.lang_format);
                            }
                            
                        }
                        
                    }
                }
            }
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
                        
                        if(response.data.status){
                        
                            vm.ary_lang = response.data.ary_lang;
                            vm.lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                            vm.main_lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                            vm.lang_id = vm.ary_lang[0].id;
                            vm.lang_key = 0;
                            
                            vm.info.is_life = response.data.Info.is_life;
                            vm.ary_featured = response.data.Detail;
                            
                            var info_lang = response.data.Info_name;
                            var attr_lang = response.data.Detail_name;
                            
                            for(var i=0; i< Object.keys(vm.ary_lang).length; i++){
                                vm.info_lang[vm.ary_lang[i].id] = {};
                                vm.info_lang[vm.ary_lang[i].id].name = '';
                            }
                            
                            for(var i=0; i< Object.keys(info_lang).length; i++){
                                vm.info_lang[info_lang[i].lang_id].name = info_lang[i].name;
                                vm.info_lang[info_lang[i].lang_id].id = info_lang[i].id;
                                vm.info_lang[info_lang[i].lang_id].f_id = info_lang[i].f_id;
                            }
                            
                            vm.info.name = vm.info_lang[vm.lang_id].name;
                            
                            var ary_product = response.data.ary_product;
                            
                            for(var i=0; i<Object.keys(vm.ary_featured).length; i++){
                                
                                for(var a=0; a< Object.keys(ary_product).length; a++){
                                
                                    if(vm.ary_featured[i].p_id == ary_product[a].id){
                                        ary_product.splice(a,1);
                                        break; // 如果找到符合條件的元素，就跳出內層迴圈
                                    }
                                }
                            }
                            
                            vm.ary_product = ary_product;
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
            changeLang: function(index){
                vm.lang = vm.ary_lang[index].code + ' ' +vm.ary_lang[index].name;
                vm.lang_id = vm.ary_lang[index].id;
                vm.lang_key = index;
                
                if(typeof(vm.info_lang[vm.lang_id]) == "undefined" || vm.info_lang[vm.lang_id] == null) {
                    vm.info.name = '';
                }else{
                    vm.info.name = vm.info_lang[vm.lang_id].name;
                }
                
                
                for(var i=0;i<Object.keys(vm.ary_attribute).length;i++){
                    
                    if(vm.attributes_lang[i][vm.lang_id] != ''){
                        vm.ary_attribute[i].name = vm.attributes_lang[i][vm.lang_id];
                    }else{
                        vm.ary_attribute[i].name = '';
                    }
                }
            },
            keyname: function(key){
                
                var ary_attributes_lang = vm.attributes_lang;
                
                vm.attributes_lang = {};
                
                var attributes_lang = vm.ary_attribute[key].name;
                
                if(typeof(ary_attributes_lang[key]) == "undefined" || ary_attributes_lang[key] == null) {
                    ary_attributes_lang[key] = {};
                }
                
                ary_attributes_lang[key][vm.lang_id] = attributes_lang;
                
                vm.attributes_lang = ary_attributes_lang;
                
                //輸入文字的當下將錯誤顯示移除
                vm.ary_attribute[key].error_null = '';
                
                if(vm.ary_attribute[key].format == ''){
                    vm.ary_attribute[key].error_format = '';
                }else{
                    //如果有顯示格式不符則進入
                    if(typeof(vm.ary_attribute[key].format) != "undefined" && vm.ary_attribute[key].format !== null){
                        
                        var split = vm.ary_attribute[key].format.split(" ");
                        var lang_name = vm.ary_lang[vm.lang_key].name;
                        var new_format = '';
                        console.log(split);
                        if(split[1] == ''){
                            vm.ary_attribute[key].error_format = '';
                        }
                        
                        //當前語系若輸入則取消顯示該語系格式錯誤
                        for(var i=0; i< Object.keys(split).length; i++){
                            if(split[i] != lang_name){
                                new_format = new_format + split[i] + ' ';
                            }
                        }
                        vm.ary_attribute[key].format = new_format;
                    }
                    
                }
            },
            changeLife: function(id,product_life,type){
                
                if(type == 1){
            		var _title = '啟用';
            		var _text = '是否要啟用精選商品?';
            	}else{
            		var _title = '停用';
            		var _text = '是否要停用精選商品?';
            	}
            	
            	if(product_life == 0){
            	    
            	    Swal.fire({
					   icon: 'error',
					   title: '商品停用中，啟用失敗!',
					}).then(function () {
					   return;
				    });
				    $('.loading').hide();
					return;
            	}
            	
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
                
                        try{
                            axios.post(this.changeUrl,{
                                id: id,
                                type: type
                            }).then(function(response){
                                console.log(response.data);
                                
                                if(response.data.status){
		            				
		            				Swal.fire({
					                	icon: 'success',
					                    title: '已'+_title+'!',
					                }).then(function () {
					                    window.location.reload();
					                    return;
					                });
					                $('.loading').hide();
					          		return;
					          		
		            			}else{
			                        	
			                        Swal.fire({
					                   	icon: 'error',
					                    title: _title+'失敗!',
					            	}).then(function () {
					                    return;
				                	});
				                	$('.loading').hide();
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
            deleteData: function(id){
                
                Swal.fire({
                    title: '刪除',
                    text: '是否要刪除商品',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {
                
                        try{
                            axios.post(this.deleteUrl,{
                                id: id,
                            }).then(function(response){
                                console.log(response.data);
                                
                                if(response.data.status){
		            				
		            				Swal.fire({
					                	icon: 'success',
					                    title: '已刪除!',
					                }).then(function () {
					                    window.location.reload();
					                    return;
					                });
					                $('.loading').hide();
					          		return;
					          		
		            			}else{
			                        	
			                        Swal.fire({
					                   	icon: 'error',
					                    title: '刪除失敗!',
					            	}).then(function () {
					                    return;
				                	});
				                	$('.loading').hide();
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
            create_featured: function(){
                
                var length = parseInt(Object.keys(vm.ary_featured_new).length);
                
                if(this.p_id == -99){
                    return;
                }
                
                var p_name = '';
                var p_no = '';
                var p_id = '';
                
                var ary_featured = vm.ary_featured_new;
                
                vm.ary_featured_new = {};
                
                for(var i=0; i< Object.keys(this.ary_product).length; i++){
                    if(this.ary_product[i].id == this.p_id){
                        p_name = this.ary_product[i].name;
                        p_no = this.ary_product[i].product_no;
                        p_id = this.p_id;
                        
                        this.ary_product.splice(i,1);
                    }
                }
                
                ary_featured[length] = {};
                ary_featured[length].name = p_name;  
                ary_featured[length].product_no = p_no;  
                ary_featured[length].p_id = p_id;
                
                vm.ary_featured_new = ary_featured;
                this.p_id = -99;
            },
            delete_featured: function(index){
                
                // if(Object.keys(vm.ary_featured).length == 1){
                //     return;
                // }
                
                var length = Object.keys(vm.ary_product).length;
                
                var ary_featured = vm.ary_featured_new;
                
                vm.ary_featured_new = {};
                var a=0;
                
                for(var i=0; i<Object.keys(ary_featured).length;i++){
                    
                    if(i == index){
                                
                        this.ary_product[length] = {};
                        this.ary_product[length].id = ary_featured[i].p_id;
                        this.ary_product[length].name = ary_featured[i].name;
                        this.ary_product[length].product_no = ary_featured[i].product_no;
                                
                    }
                    
                }
                
                for(var i=0; i<Object.keys(ary_featured).length;i++){
                    
                    if(i != index){
                    
                        vm.ary_featured_new[a] = ary_featured[i];
                        
                        a++;
                    }
                }
                
                // console.log(vm.ary_attribute);
            },
            saveData: function(){
                
                if(Object.keys(this.ary_featured).length + Object.keys(this.ary_featured_new).length > 0){
                    this.info.is_life = 1;
                }else{
                    this.info.is_life = 0;
                }
                
                this.info._name = this.info_lang;
                
                try{
                    axios.post(this.saveUrl,{
                        id: this.id,
                        info: this.info,
                        ary_featured: this.ary_featured,
                        ary_featured_new: this.ary_featured_new
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'success',
			                    title: '編輯成功!',
			                }).then(function () {
			                    window.location.href="{!! URL::route('Admin.view.featuredList', [] ) !!}";
			                    return;
			                });
			          		return;
			          		
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                            
                            let error_data = response.data.core_msg.core_msg;
	        			  
				        	console.log(error_data);
				        	
				        	if(typeof(vm.info_lang[vm.lang_id].name) != "undefined" && vm.info_lang[vm.lang_id].name !== null){
			                    vm.info.name = vm.info_lang[vm.lang_id].name;
			                }else{
			                    vm.info.name = '';
			                }
			                
			                vm.lang_format = '';
			                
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
                window.location.href="{!! URL::route('Admin.view.featuredList', [] ) !!}";
            }
        }
    });
</script>
@stop