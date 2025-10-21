@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">新增規格</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#"> 商品設定</a> </li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.attribute', [] ) !!}"> 規格管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 新增規格 </li>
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
                                    <label for="name" class="col-sm-3 col-form-label">規格名稱 <b class="text-danger">*</b></label>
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
                                        <label for="name" class="col-sm-3 col-form-label text-secondary" v-for="(row,index) in ary_lang">@{{ row.name }}: @{{ info_lang[row.id].name }}</label>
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
                                                    <button type="button" class="btn btn-danger" @click="delete_attr(key)">
                                                        <i class="fa fa-minus" style="margin-left:0px !important"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan=2>
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <label for="name" class="col-sm-3 col-form-label text-secondary" v-for="(row,index) in ary_lang">@{{ row.name }}: @{{ attributes_lang[key][row.id] }}</label>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <label for="name" class="col-sm-3 text-warning col-form-label" v-if="item.error_null != ''">@{{ main_lang }} 屬性名稱未填寫</label>
                                                            <label for="name" class="col-sm-3 text-warning col-form-label" v-if="item.error_format != ''">@{{ item.format }} 屬性名稱格式不符</label>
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
            url:"{!! URL::route('Admin.attribute._getData', [] ) !!}",
            saveUrl:"{!! URL::route('Admin.attribute.saveData', [] ) !!}",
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
            ary_attribute:{},
            attributes: {},
            attributes_lang: {}
        },
        watch:{
            "info.name": function(val){
                this.info_lang[this.lang_id].name = val;
                
                if(val.length > 0){
                    this.error.name = '';
                    this.error.name_repeat = '';
                    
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
                        
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            vm.ary_lang = response.data.data;
                            vm.lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                            vm.main_lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                            vm.lang_id = vm.ary_lang[0].id;
                            vm.lang_key = 0;
                            
                            vm.attributes_lang[0] = {};
                            
                            for(var i=0; i< Object.keys(vm.ary_lang).length; i++){
                                vm.attributes_lang[0][vm.ary_lang[i]['id']] = '';
                                vm.info_lang[vm.ary_lang[i].id] = {};
                                vm.info_lang[vm.ary_lang[i].id].name = '';
                            }
                            
                            vm.ary_attribute[0] = {};
                            vm.ary_attribute[0]['name'] = '';
                            vm.ary_attribute[0]['error_null'] = '';
                            vm.ary_attribute[0]['error_format'] = '';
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
            create_attr: function(){
                
                var length = parseInt(Object.keys(vm.ary_attribute).length);
                
                var ary_attribute = vm.ary_attribute;
                
                vm.ary_attribute = {};
                
                ary_attribute[length] = {};
                ary_attribute[length].name = '';  
                ary_attribute[length].error_null = '';
                ary_attribute[length].error_format = '';
                
                vm.attributes_lang[length] = {};
                        
                for(var i=0; i< Object.keys(vm.ary_lang).length; i++){
                    vm.attributes_lang[length][vm.ary_lang[i]['id']] = '';
                }
                
                vm.ary_attribute = ary_attribute;
                
            },
            delete_attr: function(index){
                
                if(Object.keys(vm.ary_attribute).length == 1){
                    return;
                }
                
                var ary_attribute = vm.ary_attribute;
                var attributes_lang = vm.attributes_lang;
                
                vm.ary_attribute = {};
                vm.attributes_lang = {};
                var a=0;
                
                for(var i=0; i<Object.keys(ary_attribute).length;i++){
                    
                    if(i != index){
                    
                        vm.ary_attribute[a] = ary_attribute[i];
                        vm.attributes_lang[a] = attributes_lang[i];
                        
                        a++;
                    }
                }
                
                // console.log(vm.ary_attribute);
            },
            saveData: function(){
                $('.btn').prop('disabled',true);
                this.info.is_life = 1;
                this.info._name = this.info_lang;
                
                
                for(var i=0; i<Object.keys(this.ary_attribute).length;i++){
                    this.ary_attribute[i]['_name'] = this.attributes_lang[i];
                    this.ary_attribute[i]['is_life'] = 1;
                    this.ary_attribute[i]['is_delete'] = 0;
                }
                
                try{
                    axios.post(this.saveUrl,{
                        info: this.info,
                        ary_attribute: this.ary_attribute
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'success',
			                    title: '新增成功!',
			                }).then(function () {
			                    window.location.href="{!! URL::route('Admin.view.attribute', [] ) !!}";
			                    return;
			                });
			          		return;
			          		
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                            $('.btn').prop('disabled',false);
                            
                            let error_data = response.data.core_msg.core_msg;
	        			  
				        	console.log(error_data);
				        	
				        	if(typeof(vm.info_lang[vm.lang_id].name) != "undefined" && vm.info_lang[vm.lang_id].name !== null){
			                    vm.info.name = vm.info_lang[vm.lang_id].name;
			                }else{
			                    vm.info.name = '';
			                }
			                
			                for(var i=0; i< Object.keys(vm.ary_attribute).length; i++){
			                    vm.ary_attribute[i].format = '';
			                }
			                        
			                vm.lang_format = '';
			                
			                error_data.forEach(function(item, index){
			                    vm.error[item] = true;
			                    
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
        			                    
    			                    }
    			                    
    			                }
    			                
    			                vm.ary_attribute = ary_attribute;
			                })
			                
                        }else{
                            $('.btn').prop('disabled',false);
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
                window.location.href="{!! URL::route('Admin.view.attribute', [] ) !!}";
            }
        }
    });
</script>
@stop