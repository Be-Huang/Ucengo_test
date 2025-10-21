@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">編輯規格</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#"> 商品設定</a> </li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.attribute', [] ) !!}"> 規格管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 編輯規格 </li>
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
                                    <label for="name" class="col-sm-2 col-form-label">規格名稱 <b class="text-danger">*</b></label>
                                    <label for="name" class="col-sm-6 text-primary col-form-label">＊ 預設語系為 @{{ main_lang }} ，其他語系未設置將依預設語系為主</label>
                                    <label class="text-warning col-sm-4 col-form-label" v-if="error.name != ''">請輸入規格名稱</label>
                                    <label class="text-warning col-sm-4 col-form-label" v-if="error.name_format != ''">@{{ lang_format }} 規格名稱格式有誤，字數應於20字內</label>
                                    <label class="text-warning col-sm-4 col-form-label" v-if="error.name_repeat != ''">規格名稱不可重複</label>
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
                                                    <input type="text" class="form-control" placeholder="請輸入規格名稱" maxlength="20" v-model="info.name"/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <label for="name" class="col-sm-2 col-form-label text-secondary" v-for="(row,index) in ary_lang">@{{ row.name }}: @{{ info_lang[row.id].name }}</label>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-3 col-form-label">規格內含屬性 <b class="text-danger">*</b></label>
                                        
                                    <table class="table table-hover col-sm-12">
                                        <tr>
                                            <th>#</th>
                                            <th>屬性名稱</th>
                                            <th>
                                                <button type="button" class="btn btn-success" @click="create_attr()">
                                                    <i class="fa fa-plus" style="margin-left:0px !important"></i>
                                                </button>
                                            </th>
                                        </tr>
                                        <template v-for="(item,key) in ary_attribute">
                                            <tr>
                                                <td rowspan=2> @{{ parseInt(key)+1 }}</td>
                                                <td>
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
                                                                    <input type="text" class="form-control" placeholder="請輸入屬性名稱" maxlength="10" v-model="item.name" @keyup="keyname(key)"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-dark" v-if="item.is_life == 1" @click="changeLife(item.id,0)">
                                                        <i class="fa fa-remove" style="margin-left:0px !important"></i>
                                                        停用
                                                    </button>
                                                    <button type="button" class="btn btn-success" v-if="item.is_life == 0" @click="changeLife(item.id,1)">
                                                        <i class="fa fa-check" style="margin-left:0px !important"></i>
                                                        啟用
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan=2>
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <label for="name" class="col-sm-2 col-form-label text-secondary" v-for="(row,index) in ary_lang">@{{ row.name }}: @{{ attributes_lang[key][row.id] }}</label>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <label for="name" class="col-sm-2 text-warning col-form-label" v-if="item.error_null != ''">@{{ main_lang }} 屬性名稱未填寫</label>
                                                            <label for="name" class="col-sm-2 text-warning col-form-label" v-if="item.error_format != ''">@{{ item.format }} 屬性名稱格式不符</label>
                                                            <label for="name" class="col-sm-2 text-warning col-form-label" v-if="item.error_repeat != ''">@{{ item.repeat }} 屬性名稱重複</label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-for="(item,key) in ary_new_attribute">
                                            <tr>
                                                <td rowspan=2> @{{ Object.keys(ary_attribute).length + parseInt(key)+1 }}</td>
                                                <td>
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
                                                                    <input type="text" class="form-control" placeholder="請輸入屬性名稱" v-model="item.name" @keyup="keyname(key)"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-danger" @click="delete_attr(key)">
                                                        <i class="fa fa-minus" style="margin-left:0px !important"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan=2>
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <label for="name" class="col-sm-2 col-form-label text-secondary" v-for="(row,index) in ary_lang">@{{ row.name }}: @{{ attributes_new_lang[key][row.id] }}</label>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <label for="name" class="col-sm-3 text-warning col-form-label" v-if="item.error_null != ''">@{{ main_lang }} 屬性名稱未填寫</label>
                                                            <label for="name" class="col-sm-3 text-warning col-form-label" v-if="item.error_format != ''">@{{ item.format }} 屬性名稱格式不符</label>
                                                            <label for="name" class="col-sm-3 text-warning col-form-label" v-if="item.error_repeat != ''">@{{ item.repeat }} 屬性名稱重複</label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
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
            url:"{!! URL::route('Admin.attribute.getInfo', [] ) !!}",
            changeUrl: "{!! URL::route('Admin.attribute.changeDetailLife', [] ) !!}",
            saveUrl:"{!! URL::route('Admin.attribute.updateData', [] ) !!}",
            id:"{{ $TPL['id'] }}",
            error:{
                'name': '',
                'name_format': '',
                'name_repeat': '',
            },
            info:{},
            ary_lang: {},
            main_lang: '',
            lang_format: '',
            lang: '',
            lang_id: 0,
            lang_key: 0,
            info_lang: {},
            ary_attribute:{},
            ary_new_attribute:{},
            attributes: {},
            attributes_lang: {},
            attributes_new_lang: {}
        },
        watch:{
            "info.name": function(val){
                this.info_lang[this.lang_id].name = val;
                
                if(val.length > 0){
                    this.error.name = '';
                    
                    if(val.length <= 20){
                        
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
                            vm.info = response.data.Info;
                            vm.ary_lang = response.data.ary_lang;
                            vm.lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                            vm.main_lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                            vm.lang_id = vm.ary_lang[0].id;
                            vm.lang_key = 0;
                            
                            vm.attributes_lang[0] = {};
                            vm.info.is_life = response.data.Info.is_life;
                            
                            var info_lang = response.data.Info_name;
                            var ary_attribute = response.data.Detail;
                            var attr_lang = response.data.Detail_name;
                            
                            for(var i=0; i< Object.keys(ary_attribute).length; i++){
                                
                                vm.attributes_lang[i] = {};
                                
                                for(var k=0; k<Object.keys(attr_lang).length; k++){
                                    
                                    if(attr_lang[k].attrd_id == ary_attribute[i].id){
                                        
                                        vm.attributes_lang[i][attr_lang[k].lang_id] = attr_lang[k].name;
                                        
                                    }
                                }
                                
                                ary_attribute[i].name = vm.attributes_lang[i][vm.lang_id];
                                ary_attribute[i].error_null = '';
                                ary_attribute[i].error_format = '';
                                ary_attribute[i].error_repeat = '';
                            }
                            
                            vm.ary_attribute = ary_attribute;
                            
                            for(var i=0; i< Object.keys(vm.ary_lang).length; i++){
                                vm.info_lang[vm.ary_lang[i].id] = {};
                                vm.info_lang[vm.ary_lang[i].id].name = '';
                            }
                            
                            for(var i=0; i< Object.keys(info_lang).length; i++){
                                vm.info_lang[info_lang[i].lang_id].name = info_lang[i].name;
                            }
                            
                            vm.info.name = vm.info_lang[vm.lang_id].name;
                        
                            // vm.ary_new_attribute[0] = {};
                            // vm.ary_new_attribute[0]['name'] = '';
                            // vm.ary_new_attribute[0]['error_null'] = '';
                            // vm.ary_new_attribute[0]['error_format'] = '';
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
                
                
                for(var i=0;i<Object.keys(vm.ary_new_attribute).length;i++){
                    
                    if(vm.attributes_new_lang[i][vm.lang_id] != ''){
                        vm.ary_new_attribute[i].name = vm.attributes_new_lang[i][vm.lang_id];
                    }else{
                        vm.ary_new_attribute[i].name = '';
                    }
                }
            },
            keyname: function(key){
                
                var ary_attributes_lang = vm.attributes_lang;
                
                vm.attributes_lang = {};
                
                if(Object.keys(vm.ary_attribute).length > 0){
                    var attributes_lang = vm.ary_attribute[key].name;
                    
                    if(typeof(ary_attributes_lang[key]) == "undefined" || ary_attributes_lang[key] == null) {
                        ary_attributes_lang[key] = {};
                    }
                    
                    ary_attributes_lang[key][vm.lang_id] = attributes_lang;
                    
                    vm.attributes_lang = ary_attributes_lang;
                    
                    //輸入文字的當下將錯誤顯示移除
                    vm.ary_attribute[key].error_null = '';
                    vm.ary_attribute[key].error_repeat = '';
                    
                    if(vm.ary_attribute[key].format == ''){
                        vm.ary_attribute[key].error_format = '';
                    }else{
                        //如果有顯示格式不符則進入
                        if(typeof(vm.ary_attribute[key].format) != "undefined" && vm.ary_attribute[key].format !== null){
                            
                            var split = vm.ary_attribute[key].format.split(" ");
                            var lang_name = vm.ary_lang[vm.lang_key].name;
                            var new_format = '';
                            
                            if(split[1] == ''){
                                vm.ary_attribute[key].error_format = '';
                            }
                            
                            //當前語系若輸入則取消顯示該語系格式錯誤
                            for(var i=0; i< Object.keys(split).length; i++){
                                if(split[i] != lang_name){
                                    new_format = new_format + split[i];
                                }
                            }
                            vm.ary_attribute[key].format = new_format;
                        }
                        
                    }
                }
                
                //START 新增部分處理
                
                if(Object.keys(vm.ary_new_attribute).length > 0){
                    
                    var ary_attributes_new_lang = vm.attributes_new_lang;
                    
                    vm.attributes_new_lang = {};
                    
                    var attributes_new_lang = vm.ary_new_attribute[key].name;
                    
                    if(typeof(ary_attributes_new_lang[key]) == "undefined" || ary_attributes_new_lang[key] == null) {
                        ary_attributes_new_lang[key] = {};
                    }
                    
                    ary_attributes_new_lang[key][vm.lang_id] = attributes_new_lang;
                    
                    vm.attributes_new_lang = ary_attributes_new_lang;
                    
                    //輸入文字的當下將錯誤顯示移除
                    vm.ary_new_attribute[key].error_null = '';
                    
                    if(vm.ary_new_attribute[key].format == ''){
                        vm.ary_new_attribute[key].error_format = '';
                    }else{
                        //如果有顯示格式不符則進入
                        if(typeof(vm.ary_new_attribute[key].format) != "undefined" && vm.ary_new_attribute[key].format !== null){
                            
                            var split = vm.ary_new_attribute[key].format.split(" ");
                            var lang_name = vm.ary_lang[vm.lang_key].name;
                            var new_format = '';
                            console.log(split);
                            if(split[1] == ''){
                                vm.ary_new_attribute[key].error_format = '';
                            }
                            
                            //當前語系若輸入則取消顯示該語系格式錯誤
                            for(var i=0; i< Object.keys(split).length; i++){
                                if(split[i] != lang_name){
                                    new_format = new_format + split[i] + ' ';
                                }
                            }
                            
                            vm.ary_new_attribute[key].format = new_format;
                        }
                        
                    }
                }
            },
            changeLife: function(id,type){
                
                if(type == 1){
            		var _title = '啟用';
            		var _text = '是否要啟用屬性?';
            	}else{
            		var _title = '停用';
            		var _text = '是否要停用屬性?';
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
            create_attr: function(){
                
                var length = parseInt(Object.keys(vm.ary_new_attribute).length);
                
                var ary_new_attribute = vm.ary_new_attribute;
                
                vm.ary_new_attribute = {};
                
                ary_new_attribute[length] = {};
                ary_new_attribute[length].name = '';  
                ary_new_attribute[length].error_null = '';
                ary_new_attribute[length].error_format = '';
                ary_new_attribute[length].error_repeat = '';
                
                vm.attributes_new_lang[length] = {};
                        
                for(var i=0; i< Object.keys(vm.ary_lang).length; i++){
                    vm.attributes_new_lang[length][vm.ary_lang[i]['id']] = '';
                }
                console.log(length);
                vm.ary_new_attribute = ary_new_attribute;
                
            },
            delete_attr: function(index){
                console.log(index);
                var ary_new_attribute = vm.ary_new_attribute;
                var attributes_lang = vm.attributes_new_lang;
                
                vm.ary_new_attribute = {};
                vm.attributes_new_lang = {};
                var a=0;
                
                for(var i=0; i<Object.keys(ary_new_attribute).length;i++){
                    
                    if(i != index){
                    
                        vm.ary_new_attribute[a] = ary_new_attribute[i];
                        vm.attributes_new_lang[a] = attributes_lang[i];
                        
                        a++;
                    }
                }
                
                // console.log(vm.ary_new_attribute);
            },
            saveData: function(){
                
                this.info._name = this.info_lang;
                
                for(var i=0; i<Object.keys(this.ary_attribute).length;i++){
                    this.ary_attribute[i]['_name'] = this.attributes_lang[i];
                }
                
                for(var i=0; i<Object.keys(this.ary_new_attribute).length;i++){
                    this.ary_new_attribute[i]['_name'] = this.attributes_new_lang[i];
                    this.ary_new_attribute[i]['is_life'] = 1;
                    this.ary_new_attribute[i]['is_delete'] = 0;
                }
                
                try{
                    axios.post(this.saveUrl,{
                        id: this.id,
                        info: this.info,
                        ary_attribute: this.ary_attribute,
                        ary_new_attribute: this.ary_new_attribute
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'success',
			                    title: '編輯成功!',
			                }).then(function () {
			                    window.location.href="{!! URL::route('Admin.view.attribute', [] ) !!}";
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
			                
			                for(var i=0; i< Object.keys(vm.ary_attribute).length; i++){
			                    vm.ary_attribute[i].format = '';
			                    vm.ary_attribute[i].repeat = '';
			                }
			                
			                for(var i=0; i< Object.keys(vm.ary_new_attribute).length; i++){
			                    vm.ary_new_attribute[i].format = '';
			                    vm.ary_new_attribute[i].repeat = '';
			                }
			                
			                vm.lang_format = '';
			                        
			                error_data.forEach(function(item, index){
			                    vm.error[item] = true;
			                    
			                    if(item == 'name' && vm.info.name.length > 0){
			                        vm.error['name'] = '';
			                        vm.error['name_format'] = true;
			                    }else if(item == 'name' && vm.info.name.length == 0){
			                        vm.error['name'] = true;
			                        vm.error['name_format'] = '';
			                    }
			                    
			                    var ary_attribute = vm.ary_attribute;
			                    
			                    vm.ary_attribute = {};
			                    
			                    //各語系格式不符
    			                for(var k=0; k< Object.keys(vm.ary_lang).length; k++){
    			                    
    			                    //預設語系未輸入
        			                if(item == 'name_'+vm.ary_lang[0].id){
        			                    vm.error.name = true;
    			                    }
    			                    
    			                    if(item == 'name_'+vm.ary_lang[k].id+'_length'){
    			                        
    			                        if(vm.lang_format !== ''){
        			                        vm.lang_format = vm.lang_format + vm.ary_lang[k].name + ' ';
        			                    }else{
        			                        vm.lang_format = vm.ary_lang[k].name + ' ';
        			                    }
        			                            
        			                    vm.error.name_format = true;
    			                    }
			                    
			                        for(var i=0; i< Object.keys(ary_attribute).length; i++){
			                        
        			                    ary_attribute[i].name = vm.attributes_lang[i][vm.lang_id];
        			                    
        			                    //預設語系未輸入
        			                    if(item == i+'_attr_'+vm.ary_lang[0].id){
        			                        ary_attribute[i].error_null = true;
    			                        }
    			                    
        			                    //各語系格式不符
        			                    if(item == i+'_attr_'+vm.ary_lang[k].id+'_length'){
        			                            
        			                        if(ary_attribute[i].format !== ''){
        			                            ary_attribute[i].format = ary_attribute[i].format + vm.ary_lang[k].name + ' ';
        			                        }else{
        			                            ary_attribute[i].format = vm.ary_lang[k].name + ' ';
        			                        }
        			                            
        			                        ary_attribute[i].error_format = true;
        			                     }
        			                     
        			                    //各語系重複
        			                    if(item == i+'_repeat_'+vm.ary_lang[k].id){
        			                            
        			                        if(ary_attribute[i].repeat !== ''){
        			                            ary_attribute[i].repeat = ary_attribute[i].repeat + vm.ary_lang[k].name + ' ';
        			                        }else{
        			                            ary_attribute[i].repeat = vm.ary_lang[k].name + ' ';
        			                        }
        			                            
        			                        ary_attribute[i].error_repeat = true;
        			                    }
    			                    }
    			                    
    			                }
    			                
    			                vm.ary_attribute = ary_attribute;
    			                
    			                
    			                //START 新增屬性處理
    			                var ary_new_attribute = vm.ary_new_attribute;
			                    
			                    vm.ary_new_attribute = {};
			                    
			                    //各語系格式不符
    			                for(var k=0; k< Object.keys(vm.ary_lang).length; k++){
			                    
			                        for(var i=0; i< Object.keys(ary_new_attribute).length; i++){
			                        
        			                    ary_new_attribute[i].name = vm.attributes_new_lang[i][vm.lang_id];
        			                    
        			                    //預設語系未輸入
        			                    if(item == i+'_new_attr_'+vm.ary_lang[0].id){
        			                        ary_new_attribute[i].error_null = true;
    			                        }
    			                    
    			                    
        			                    //各語系格式不符
        			                    if(item == i+'_new_attr_'+vm.ary_lang[k].id+'_length'){
        			                            
        			                        if(ary_new_attribute[i].format !== ''){
        			                            ary_new_attribute[i].format = ary_new_attribute[i].format + vm.ary_lang[k].name + ' ';
        			                        }else{
        			                            ary_new_attribute[i].format = vm.ary_lang[k].name + ' ';
        			                        }
        			                            
        			                        ary_new_attribute[i].error_format = true;
        			                    }
        			                    
        			                    //各語系重複
        			                    if(item == i+'_new_repeat_'+vm.ary_lang[k].id){
        			                            
        			                        if(ary_new_attribute[i].repeat !== ''){
        			                            ary_new_attribute[i].repeat = ary_new_attribute[i].repeat + vm.ary_lang[k].name + ' ';
        			                        }else{
        			                            ary_new_attribute[i].repeat = vm.ary_lang[k].name + ' ';
        			                        }
        			                            
        			                        ary_new_attribute[i].error_repeat = true;
        			                    }
        			                     
    			                    }
    			                    
    			                }
    			                
    			                vm.ary_new_attribute = ary_new_attribute;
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
                window.location.href="{!! URL::route('Admin.view.attribute', [] ) !!}";
            }
        }
    });
</script>
@stop