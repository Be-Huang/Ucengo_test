@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">編輯商品類型</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#"> 商品設定</a> </li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.category', [] ) !!}"> 商品類型管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 編輯商品類型 </li>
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
                                    <label for="name" class="col-sm-6 col-form-label">1.商品類型名稱 <b class="text-danger">*</b></label>
                                    <label for="name" class="col-sm-6 text-primary col-form-label">＊ 預設語系為 @{{ main_lang }} ，其他語系未設置將依預設語系為主</label>
                                    <label class="text-warning col-sm-4 col-form-label" v-if="error.name != ''">請輸入商品類型名稱</label>
                                    <label class="text-warning col-sm-4 col-form-label" v-if="error.name_format != ''">@{{ lang_format }} 商品類型名稱格式有誤，字數應於20字內</label>
                                    <label class="text-warning col-sm-4 col-form-label" v-if="error.name_repeat != ''">商品類型名稱不可重複</label>
                                    <div class="col-sm-12">
                                        <div v-for="(rows,indexs) in ary_lang">
                                            <div v-if="rows.id == lang_id">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> @{{ lang }}</button>
                                                        <div class="dropdown-menu">
                                                            <a class="dropdown-item" href="#" v-for="(row,index) in ary_lang" @click="changeLang(index,'info')">@{{ row.code }} @{{ row.name }}</a>
                                                        </div>
                                                    </div> 
                                                    <input type="text" class="form-control" placeholder="請輸入商品名稱" v-model="ary_name[indexs].name" @keyup="keyname(indexs)"/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <label for="name" class="col-sm-2 col-form-label text-secondary" v-for="(row,index) in ary_lang">@{{ row.name }}: @{{ ary_name[index].name }}</label>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-3 col-form-label">2.商品分類選單 <b class="text-danger">*</b></label>
                                        
                                    <table class="table table-hover col-sm-12">
                                        <tr>
                                            <th>#</th>
                                            <th>名稱</th>
                                            <th>
                                                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#info_create" @click="create_detail()">
                                                    <i class="fa fa-plus" style="margin-left:0px !important"></i>
                                                </button>
                                            </th>
                                        </tr>
                                        <tr v-for="(item,key) in ary_category_detail">
                                            <td> @{{ parseInt(key)+1 }}</td>
                                            <td>
                                                @{{ item.name }}
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#info_edit" @click="edit_detail(key)">
                                                    <i class="fa fa-pencil" style="margin-left:0px !important"></i>
                                                    內容
                                                </button>
                                                <button type="button" class="btn btn-dark" v-if="item.is_life == 1" @click="changeLife(item.id,0)">
                                                    <i class="fa fa-remove" style="margin-left:0px !important"></i>
                                                    停用
                                                </button>
                                                <button type="button" class="btn btn-success" v-if="item.is_life == 0" @click="changeLife(item.id,1)">
                                                    <i class="fa fa-check" style="margin-left:0px !important"></i>
                                                    啟用
                                                </button>
                                                <button type="button" class="btn btn-danger" @click="deleteData(item.id)">
                                                    <i class="fa fa-trash" style="margin-left:0px !important"></i>
                                                    刪除
                                                </button>
                                            </td>
                                        </tr>
                                        <tr v-for="(item,key) in ary_new_category_detail_create">
                                            <td> @{{ Object.keys(ary_category_detail).length + parseInt(key)+1 }}</td>
                                            <td>@{{ item.name }}</td>
                                            <td>
                                                <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#info_edit" @click="edit_new_detail(key)">
                                                    <i class="fa fa-pencil" style="margin-left:0px !important"></i>
                                                    內容
                                                </button>
                                                <button type="button" class="btn btn-danger" @click="delete_detail(key)">
                                                    <i class="fa fa-minus" style="margin-left:0px !important"></i>
                                                </button>
                                            </td>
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
    <div class="modal fade" id="info_create" aria-hidden="true">
    	<div class="modal-dialog modal-lg">
            <div class="modal-content">
        	    <div class="popup-block">
        			<div class="card">
                        <div class="card_title_modal">
                            <h3 style="margin-top:0.5rem;margin-left:1rem">
                                新增分類選單 <i class="fa fa-remove btn_close" style="position: absolute;right: 20px;"></i>
                            </h3>
                        </div>
                        <div class="card-body">
                        	<div class="row">
    							<div class="col-sm-12">
        					        <label for="name" class="col-form-label">2.商品類型名稱 <b class="text-danger">*</b></label>
                                    <div v-for="(rows,indexs) in ary_lang">
                                        <div v-if="rows.id == lang_id">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> @{{ lang }}</button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item" href="#" v-for="(row,index) in ary_lang" @click="changeLang(index,'create')">@{{ row.code }} @{{ row.name }}</a>
                                                    </div>
                                                </div> 
                                                <input type="text" class="form-control" placeholder="請輸入名稱" maxlength="10" v-model="category_detail_create.name" @keyup="keydetail(create_new_key,'create')"/>
                                            </div>
                                        </div>
    								</div>
    								<div class="row">
                                        <div class="col-sm-12">
                                            <label for="name" class="col-sm-2 col-form-label text-secondary" v-for="(row,index) in ary_lang">@{{ row.name }}: @{{ category_detail_lang[row.id] }}</label>
                                        </div>
                                        <div class="col-sm-12">
                                            <label for="name" class="col-sm-2 text-warning col-form-label" v-if="category_detail_create.error_null != ''">@{{ main_lang }} 細項名稱未填寫</label>
                                            <label for="name" class="col-sm-2 text-warning col-form-label" v-if="category_detail_create.error_format != ''">選單名稱格式不符</label>
                                            <label for="name" class="col-sm-2 text-warning col-form-label" v-if="category_detail_create.error_repeat != ''">選單名稱重複</label>
                                        </div>
                                    </div>
        					    </div>
        					    <div class="col-sm-12">
        					        <label for="name" class="col-form-label">3.選單內容 <b class="text-danger">*</b></label>
        					        <table class="table table-hover col-sm-12">
                                        <tr>
                                            <th>#</th>
                                            <th>名稱</th>
                                            <th>
                                                <button type="button" class="btn btn-success" @click="create_detail_list()">
                                                    <i class="fa fa-plus" style="margin-left:0px !important"></i>
                                                </button>
                                            </th>
                                        </tr>
        					            <template v-for="(item,key) in new_category_detail_create">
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
                                                                            <a class="dropdown-item" href="#" v-for="(row,index) in ary_lang" @click="changeLang(index,'create')">@{{ row.code }} @{{ row.name }}</a>
                                                                        </div>
                                                                    </div> 
                                                                    <input type="text" class="form-control" placeholder="請輸入細項名稱" v-model="item.name" @keyup="keydetail(key,'create_detail')"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-danger" @click="delete_detail_list(create_new_key)">
                                                        <i class="fa fa-minus" style="margin-left:0px !important"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan=2>
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <label for="name" class="col-sm-2 col-form-label text-secondary" v-for="(row,index) in ary_lang">@{{ row.name }}: @{{ category_detail_create_new_lang[key][row.id] }}</label>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <label for="name" class="col-sm-3 text-warning col-form-label" v-if="item.error_null != ''">@{{ main_lang }} 細項名稱未填寫</label>
                                                            <label for="name" class="col-sm-3 text-warning col-form-label" v-if="item.error_format != ''">@{{ item.format }} 細項名稱格式不符</label>
                                                            <label for="name" class="col-sm-3 text-warning col-form-label" v-if="item.error_repeat != ''">@{{ item.repeat }} 細項名稱重複</label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                    </table>
        					    </div>
        					</div>
        					
        					<br>
            				<button class="btn btn-success btn_save pull-right" style="margin-right:5px !important" @click="add_new_detail()">
        						<i class="fa fa-save"></i> 保存設定
        					</button>
        					<button type="button" class="btn btn-danger pull-right" style="margin-right:5px !important" @click="delete_detail(create_new_key)">
                                <i class="fa fa-minus"></i> 取消
                            </button>
                        </div>
                    </div>
                </div>
            </div> 
        </div>    
    </div>
    <div class="modal fade" id="info_edit" aria-hidden="true">
    	<div class="modal-dialog modal-lg">
            <div class="modal-content">
        	    <div class="popup-block">
        			<div class="card">
                        <div class="card_title_modal">
                            <h3 style="margin-top:0.5rem;margin-left:1rem">
                                編輯分類選單 <i class="fa fa-remove btn_close" style="position: absolute;right: 20px;"></i>
                            </h3>
                        </div>
                        <div class="card-body">
                        	<div class="row">
    							<div class="col-sm-12">
        					        <label for="name" class="col-form-label">2.商品類型名稱 <b class="text-danger">*</b></label>
                                    <div v-for="(rows,indexs) in ary_lang">
                                        <div v-if="rows.id == lang_id">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> @{{ lang }}</button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item" href="#" v-for="(row,index) in ary_lang" @click="changeLang(index,'create')">@{{ row.code }} @{{ row.name }}</a>
                                                    </div>
                                                </div> 
                                                <input type="text" class="form-control" placeholder="請輸入名稱" maxlength="10" v-model="category_detail_create.name" @keyup="keydetail(edit_new_key,'create')"/>
                                            </div>
                                        </div>
    								</div>
    								<div class="row">
                                        <div class="col-sm-12">
                                            <label for="name" class="col-sm-2 col-form-label text-secondary" v-for="(row,index) in ary_lang">@{{ row.name }}: @{{ category_detail_lang[row.id] }}</label>
                                        </div>
                                        <div class="col-sm-12">
                                            <label for="name" class="col-sm-2 text-warning col-form-label" v-if="category_detail_create.error_null != ''">@{{ main_lang }} 細項名稱未填寫</label>
                                            <label for="name" class="col-sm-2 text-warning col-form-label" v-if="category_detail_create.error_format != ''">選單名稱格式不符</label>
                                            <label for="name" class="col-sm-2 text-warning col-form-label" v-if="category_detail_create.error_repeat != ''">選單名稱重複</label>
                                        </div>
                                    </div>
        					    </div>
        					    <div class="col-sm-12">
        					        <label for="name" class="col-form-label">3.選單內容 <b class="text-danger">*</b></label>
        					        <table class="table table-hover col-sm-12">
                                        <tr>
                                            <th>#</th>
                                            <th>名稱</th>
                                            <th>
                                                <button type="button" class="btn btn-success" @click="create_detail_list()">
                                                    <i class="fa fa-plus" style="margin-left:0px !important"></i>
                                                </button>
                                            </th>
                                        </tr>
                                        <template v-for="(item,key) in category_detail_data">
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
                                                                            <a class="dropdown-item" href="#" v-for="(row,index) in ary_lang" @click="changeLang(index,'create')">@{{ row.code }} @{{ row.name }}</a>
                                                                        </div>
                                                                    </div> 
                                                                    <input type="text" class="form-control" placeholder="請輸入細項名稱" v-model="item.name" @keyup="keydetail(key,'create')"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <!--<button type="button" class="btn btn-danger" @click="delete_detail(create_new_key)">-->
                                                    <!--    <i class="fa fa-minus" style="margin-left:0px !important"></i>-->
                                                    <!--</button>-->
                                                    <button type="button" class="btn btn-dark" v-if="item.is_life == 1" @click="changeInfoLife(item.id,0)">
                                                        <i class="fa fa-remove" style="margin-left:0px !important"></i>
                                                        停用
                                                    </button>
                                                    <button type="button" class="btn btn-success" v-if="item.is_life == 0" @click="changeInfoLife(item.id,1)">
                                                        <i class="fa fa-check" style="margin-left:0px !important"></i>
                                                        啟用
                                                    </button>
                                                    <button type="button" class="btn btn-danger" @click="deleteInfoData(item.id)">
                                                        <i class="fa fa-trash" style="margin-left:0px !important"></i>
                                                        刪除
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan=2>
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <label for="name" class="col-sm-2 col-form-label text-secondary" v-for="(row,index) in ary_lang">@{{ row.name }}: @{{ category_detail_info_lang[key][row.id] }}</label>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <label for="name" class="col-sm-3 text-warning col-form-label" v-if="item.error_null != ''">@{{ main_lang }} 細項名稱未填寫</label>
                                                            <label for="name" class="col-sm-3 text-warning col-form-label" v-if="item.error_format != ''">@{{ item.format }} 細項名稱格式不符</label>
                                                            <label for="name" class="col-sm-3 text-warning col-form-label" v-if="item.error_repeat != ''">@{{ item.repeat }} 細項名稱重複</label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
        					            <template v-for="(item,key) in new_category_detail_create">
                                            <tr>
                                                <td rowspan=2> @{{ Object.keys(category_detail_data).length+parseInt(key)+1 }}</td>
                                                <td>
                                                    <div class="col-sm-12">
                                                        <div v-for="(rows,indexs) in ary_lang">
                                                            <div v-if="rows.id == lang_id">
                                                                <div class="input-group">
                                                                    <div class="input-group-prepend">
                                                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> @{{ lang }}</button>
                                                                        <div class="dropdown-menu">
                                                                            <a class="dropdown-item" href="#" v-for="(row,index) in ary_lang" @click="changeLang(index,'create')">@{{ row.code }} @{{ row.name }}</a>
                                                                        </div>
                                                                    </div> 
                                                                    <input type="text" class="form-control" placeholder="請輸入細項名稱" v-model="item.name" @keyup="keydetail(key,'create_detail')"/>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-danger" @click="delete_detail_list(create_new_key)">
                                                        <i class="fa fa-minus" style="margin-left:0px !important"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan=2>
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <label for="name" class="col-sm-2 col-form-label text-secondary" v-for="(row,index) in ary_lang">@{{ row.name }}: @{{ category_detail_create_new_lang[key][row.id] }}</label>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <label for="name" class="col-sm-3 text-warning col-form-label" v-if="item.error_null != ''">@{{ main_lang }} 細項名稱未填寫</label>
                                                            <label for="name" class="col-sm-3 text-warning col-form-label" v-if="item.error_format != ''">@{{ item.format }} 細項名稱格式不符</label>
                                                            <label for="name" class="col-sm-3 text-warning col-form-label" v-if="item.error_repeat != ''">@{{ item.repeat }} 細項名稱重複</label>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                    </table>
        					    </div>
        					</div>
        					
        					<br>
            				<button class="btn btn-success btn_save pull-right" style="margin-right:5px !important" v-if="edit_type == 'new'" @click="update_new_detail()">
        						<i class="fa fa-save"></i> 保存設定
        					</button>
        					<button class="btn btn-success btn_save pull-right" style="margin-right:5px !important" v-if="edit_type == 'info'" @click="update_detail()">
        						<i class="fa fa-save"></i> 保存設定
        					</button>
        					<button type="button" class="btn btn-danger pull-right" style="margin-right:5px !important" @click="delete_detail(create_new_key)">
                                <i class="fa fa-minus"></i> 取消
                            </button>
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
            url:"{!! URL::route('Admin.category.getInfo', [] ) !!}",
            saveUrl:"{!! URL::route('Admin.category.updateData', [] ) !!}",
            changeUrl:"{!! URL::route('Admin.category.changeDetailLife', [] ) !!}",
            deleteUrl:"{!! URL::route('Admin.category.deleteDetailData', [] ) !!}",
            changeInfoUrl:"{!! URL::route('Admin.category.changeDetailInfoLife', [] ) !!}",
            deleteInfoUrl:"{!! URL::route('Admin.category.deleteDetailInfoData', [] ) !!}",
            id:"{{ $TPL['id'] }}",
            error:{
                'name': '',
                'name_format': '',
                'name_repeat': '',
                'image': '',
            },
            info: {},
            ary_lang: {},
            ary_name: {},
            main_lang: '',
            lang: '',
            lang_format: '',
            lang_id: 0,
            ary_category_detail:{}, //既有的選單
            category_detail_data: {}, //既有的選單細項表
            category_detail_lang: {}, //既有的選單語系表
            category_detail_info_lang: {}, //既有的選單細項語系表
            ary_new_category_detail_create:{}, //預計存入資料表的新增選單
            create_new_key: 0, //預計存入資料表的新增選單的key
            new_category_detail_create:{}, //新增選單細項表
            category_detail_create: {}, //新增選單
            category_detail_create_new_lang: {}, //新增選單細項語系表
            edit_new_key: 0,
            edit_type:''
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
                            var ary_category_detail = response.data.Detail;
                            var cDetail_lang = response.data.Detail_name;
                            var cDetail_info = response.data.DetailInfo;
                            var cDetail_info_lang = response.data.DetailInfo_name;
                            
                            vm.ary_lang = response.data.ary_lang;
                            vm.lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                            vm.main_lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                            vm.lang_id = vm.ary_lang[0].id;
                            vm.lang_key = 0;
                            
                            for(var i=0; i< Object.keys(vm.ary_lang).length; i++){
                                vm.ary_name[i] = {};
                                vm.ary_name[i]['lang'] = vm.ary_lang[i]['id'];
                                vm.ary_name[i]['name'] = '';
                                
                                //名稱設定
                                for(var a=0; a< Object.keys(response.data.ary_name).length; a++){
                                    if(vm.ary_name[i]['lang'] == response.data.ary_name[a].lang_id){
                                        vm.ary_name[i]['name'] = response.data.ary_name[a].name;
                                    }
                                }
                                
                            }
                            
                            for(var i=0; i< Object.keys(ary_category_detail).length; i++){
                                
                                var category_detail_lang = {};
                                
                                for(var k=0; k<Object.keys(cDetail_lang).length; k++){
                                    
                                    if(cDetail_lang[k].c_detail_id == ary_category_detail[i].id){
                                        
                                        if(cDetail_lang[k].lang_id == vm.lang_id){
                                            ary_category_detail[i].name = cDetail_lang[k].name;
                                        }
                                        
                                        category_detail_lang[cDetail_lang[k].lang_id] = cDetail_lang[k].name;
                                    }
                                }
                                
                                vm.category_detail_lang[i] = category_detail_lang;
                                
                                ary_category_detail[i].detail = {};
                                ary_category_detail[i].detail_new = {};
                                
                                
                                for(var a=0; a<Object.keys(cDetail_info).length; a++){
                                    
                                    var cDetail_info_value = {};
                                    
                                    for(var b=0; b<Object.keys(cDetail_info_lang).length; b++){
                                        
                                        if(cDetail_info_lang[b].c_detail_info_id == cDetail_info[a].id){
                                            cDetail_info_value[cDetail_info_lang[b].lang_id] = cDetail_info_lang[b].name;
                                            
                                        }
                                    }
                                    
                                    cDetail_info[a].value = cDetail_info_value;
                                    cDetail_info[a].c_detail_info_id = cDetail_info[a].id;
                                    
                                    if(cDetail_info[a].c_detail_id == ary_category_detail[i].id){
                                        
                                        if(Object.keys(ary_category_detail[i]['detail']).length > 0){
                                            
                                            var detail_key = Object.keys(ary_category_detail[i]['detail']).length;
                                            console.log(detail_key);
                                            ary_category_detail[i]['detail'][detail_key] = cDetail_info[a];
                                            console.log(ary_category_detail[i]['detail']);
                                            
                                        }else{
                                            
                                            ary_category_detail[i]['detail'][0] = cDetail_info[a];
                                        }
                                    }
                                }
                                
                                ary_category_detail[i]._name = vm.category_detail_lang[i];
                                ary_category_detail[i].error_null = '';
                                ary_category_detail[i].error_format = '';
                                ary_category_detail[i].error_repeat = '';
                                
                            }
                        
                            vm.ary_category_detail = ary_category_detail;
                            console.log(ary_category_detail);
                            vm.info.has_upload = 0;
                            vm.info.is_update = false;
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
            changeLang: function(index,type){
                
                vm.lang = vm.ary_lang[index].code + ' ' +vm.ary_lang[index].name;
                vm.lang_id = vm.ary_lang[index].id;
                vm.lang_key = index;
                
                console.log(vm.ary_category_detail);
                
                if(type == 'info'){
                    for(var i=0;i<Object.keys(vm.ary_category_detail).length;i++){ 
                        
                        // 檢查 `lang_id` 是否存在於 `vm.category_detail_lang` 中
                        if (!vm.category_detail_lang[i].hasOwnProperty(vm.lang_id)) {
                            // 如果不存在，就跳過
                            continue;
                        }
                        
                        if(vm.category_detail_lang[i][vm.lang_id] != ''){
                            vm.ary_category_detail[i].name = vm.category_detail_lang[i][vm.lang_id];
                        }else{
                            vm.ary_category_detail[i].name = '';
                        }
                    }
                }
                
                if(type == 'create'){
                    
                    if(vm.category_detail_lang[vm.lang_id] != ''){
                        vm.category_detail_create.name = vm.category_detail_lang[vm.lang_id];
                    }else{
                        vm.category_detail_create.name = '';
                    }
                    
                    for(var i=0;i<Object.keys(vm.category_detail_data).length;i++){
                        
                        if(vm.category_detail_info_lang[i][vm.lang_id] != ''){
                            vm.category_detail_data[i].name = vm.category_detail_info_lang[i][vm.lang_id];
                        }else{
                            vm.category_detail_data[i].name = '';
                        }
                    }
                    
                    for(var i=0;i<Object.keys(vm.new_category_detail_create).length;i++){
                        
                        if(vm.category_detail_create_new_lang[i][vm.lang_id] != ''){
                            vm.new_category_detail_create[i].name = vm.category_detail_create_new_lang[i][vm.lang_id];
                        }else{
                            vm.new_category_detail_create[i].name = '';
                        }
                    }
                }
                
            },
            keyname: function(key){
                
                var ary_lang = vm.ary_lang;
                vm.ary_lang = {};
                vm.ary_lang = ary_lang;
                
                this.error.name = '';
                this.error.name_repeat = '';
                var name = vm.ary_name[key].name;
                
                if(vm.ary_name[key].name.length <= 20){
                    if(vm.lang_format == ''){
                        vm.error.name_format = '';
                    }else{
                        //如果有顯示格式不符則進入
                        if(typeof(vm.lang_format) != "undefined" && vm.lang_format !== null){
                                
                            var split = vm.lang_format.split(" ");
                            var lang_name = vm.ary_lang[vm.lang_key].name;
                            var new_format = '';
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
                        }
                        
                    }
                }
            },
            keydetail: function(key,type){
                console.log(key);
                console.log(type);
                var ary_category_detail_lang = vm.category_detail_lang;
                
                if(type == 'create'){
                    
                    if(Object.keys(vm.category_detail_create).length > 0){
                    
                        var ary_category_detail_lang = {};
                        
                        if(Object.keys(vm.category_detail_lang).length > 0){
                            ary_category_detail_lang = vm.category_detail_lang;
                        }
                        
                        vm.category_detail_lang = {};
                    
                        
                        var category_detail_lang = vm.category_detail_create;
                    
                        if(typeof(vm.category_detail_create) == "undefined" || vm.category_detail_create == null) {
                            category_detail_lang = {};
                        }
                        
                        console.log(ary_category_detail_lang);
                        
                        for(var i=0;i<Object.keys(ary_category_detail_lang).length;i++){
                                
                            var detail_langkey = Object.keys(ary_category_detail_lang)[i];
                                
                            // // 檢查 `detail_langkey` 是否存在於 `vm.category_detail_lang` 中
                            if (ary_category_detail_lang.hasOwnProperty(detail_langkey)) {
                                    
                                category_detail_lang[detail_langkey] = ary_category_detail_lang[detail_langkey];
                                //     continue;
                            }
                                
                            category_detail_lang[vm.lang_id] = vm.category_detail_create.name;
                        }
                        
                        vm.category_detail_lang = category_detail_lang;
                        
                        //輸入文字的當下將錯誤顯示移除
                        vm.category_detail_create.error_null = '';
                        vm.category_detail_create.error_repeat = '';
                        
                        if(vm.category_detail_create.format == ''){
                            vm.category_detail_create.error_format = '';
                        }else{
                            //如果有顯示格式不符則進入
                            if(typeof(vm.category_detail_create.format) != "undefined" && vm.category_detail_create.format !== null){
                                
                                var split = vm.category_detail_create.format.split(" ");
                                var lang_name = vm.ary_lang[vm.lang_key].name;
                                var new_format = '';
                                
                                if(split[1] == ''){
                                    vm.category_detail_create.error_format = '';
                                }
                                
                                //當前語系若輸入則取消顯示該語系格式錯誤
                                for(var i=0; i< Object.keys(split).length; i++){
                                    if(split[i] != lang_name){
                                        new_format = new_format + split[i];
                                    }
                                }
                                vm.category_detail_create.format = new_format;
                            }
                            
                        }
                    }
                    
                    if(Object.keys(vm.category_detail_data).length > 0){
                        
                        var ary_category_detail_lang = vm.category_detail_info_lang;
                        
                        vm.category_detail_info_lang = {};
                        console.log(key);
                        console.log(vm.category_detail_data[key]);
                        var category_detail_info_lang = vm.category_detail_data[key].name;
                        
                        if(typeof(ary_category_detail_lang[key]) == "undefined" || ary_category_detail_lang[key] == null) {
                            ary_category_detail_lang[key] = {};
                        }
                        
                        ary_category_detail_lang[key][vm.lang_id] = category_detail_info_lang;
                        
                        vm.category_detail_info_lang = ary_category_detail_lang;
                        
                        //輸入文字的當下將錯誤顯示移除
                        vm.category_detail_data[key].error_null = '';
                        
                        if(vm.category_detail_data[key].format == ''){
                            vm.category_detail_data[key].error_format = '';
                        }else{
                            //如果有顯示格式不符則進入
                            if(typeof(vm.category_detail_data[key].format) != "undefined" && vm.category_detail_data[key].format !== null){
                                
                                var split = vm.category_detail_data[key].format.split(" ");
                                var lang_name = vm.ary_lang[vm.lang_key].name;
                                var new_format = '';
                                if(split[1] == ''){
                                    vm.category_detail_data[key].error_format = '';
                                }
                                
                                //當前語系若輸入則取消顯示該語系格式錯誤
                                for(var i=0; i< Object.keys(split).length; i++){
                                    if(split[i] != lang_name){
                                        new_format = new_format + split[i] + ' ';
                                    }
                                }
                                
                                vm.category_detail_data[key].format = new_format;
                            }
                        }
                    }
                }
                
                if(type == 'create_detail'){
                    //START 新增部分處理
                    if(Object.keys(vm.new_category_detail_create).length > 0){
                        
                        var ary_category_detail_create_new_lang = vm.category_detail_create_new_lang;
                        
                        vm.category_detail_create_new_lang = {};
                        
                        var category_detail_create_new_lang = vm.new_category_detail_create[key].name;
                        
                        if(typeof(ary_category_detail_create_new_lang[key]) == "undefined" || ary_category_detail_create_new_lang[key] == null) {
                            ary_category_detail_create_new_lang[key] = {};
                        }
                        
                        ary_category_detail_create_new_lang[key][vm.lang_id] = category_detail_create_new_lang;
                        
                        vm.category_detail_create_new_lang = ary_category_detail_create_new_lang;
                        
                        //輸入文字的當下將錯誤顯示移除
                        vm.new_category_detail_create[key].error_null = '';
                        
                        if(vm.new_category_detail_create[key].format == ''){
                            vm.new_category_detail_create[key].error_format = '';
                        }else{
                            //如果有顯示格式不符則進入
                            if(typeof(vm.new_category_detail_create[key].format) != "undefined" && vm.new_category_detail_create[key].format !== null){
                                
                                var split = vm.new_category_detail_create[key].format.split(" ");
                                var lang_name = vm.ary_lang[vm.lang_key].name;
                                var new_format = '';
                                if(split[1] == ''){
                                    vm.new_category_detail_create[key].error_format = '';
                                }
                                
                                //當前語系若輸入則取消顯示該語系格式錯誤
                                for(var i=0; i< Object.keys(split).length; i++){
                                    if(split[i] != lang_name){
                                        new_format = new_format + split[i] + ' ';
                                    }
                                }
                                
                                vm.new_category_detail_create[key].format = new_format;
                            }
                        }
                    }
                }
            },
            // 上傳照片
            handleuploadId: function(idFile,event) {
            
                if(idFile != 'document'){
                  
                    var file = $(`#${idFile}`)[0].files[0];
                    var size = (file.size/1024).toFixed(2);
                        
                    //上傳尺寸不得大於5MB
                    if(size >= 5120){
                        Swal.fire({
                            icon: 'error',
                            title: '上傳檔案不得大於5MB!',
                            confirmButtonColor: '#fb7500',
                    	}).then(function () {
                              				    
                            return;
                        });
                        return;
                    }
                  
                    var reader = new FileReader;
                  
                    reader.onload = function (e) {
                    
                        $(`.upload-info-${idFile}`).css('display', 'none');
                        let img = new Image();
                        img.src = e.target.result;
                        let type = 'png';
                        img.onload = function(){
                            let canvas = document.createElement('canvas');
                            let drawer = canvas.getContext('2d');
                            let imageWidth = this.width * 0.7;
                            let imageHeight = this.height * 0.7;
                            canvas.width = imageWidth;
                            canvas.height = imageHeight;
                                    
                            drawer.drawImage(img,0,0,canvas.width,canvas.height);
                                
                            const quality = 0.2;
                            let canvas_url = canvas.toDataURL(type,0.8);
                                    
                            $(`.${idFile}`).attr('src', canvas_url);
                            vm.info.image = canvas_url;
                            vm.error.image = '';
                            vm.info.has_upload = 1;
                        }
                    };
                    
                    reader.readAsDataURL(file);
                  
                }else{
                    // vm.ary_file = {};
                    var file_length = $(`#${idFile}`)[0].files.length;
                    var length = Object.keys(vm.ary_file).length; 
                    var file_total = parseInt(file_length) + parseInt(length);
                    let _i = length;
                    var arr_files = [];
                    var count_file = 0;
                    
                    if(length > 0){
                        for(var a=0; a<length; a++){
                            arr_files.push(vm.ary_file[a].name);
                        }
                    }
                    if(file_total < 11){
                      
                        for(var i=0; i<file_length; i++){
                        
                            var file = $(`#${idFile}`)[0].files[i];
                            
                            var size = (file.size/1024).toFixed(2);
                              
                            //上傳尺寸不得大於5MB
                            if(size >= 5120){
                                Swal.fire({
                                    icon: 'error',
                                    title: '上傳檔案不得大於5MB!',
                                    confirmButtonColor: '#fb7500',
                                }).then(function () {
                                        				    
                                    return;
                                });
                                return;
                            }
                        
                            if(jQuery.inArray(file['name'], arr_files) == -1){
                          
                                var count = length + count_file; 
                            
                                if(typeof(vm.ary_file) == 'undefined'){
                                    vm.ary_file = {};
                                }
                              
                                if(file['name'] == 'image.jpg'){
                                    var currentdate = new Date(); 
                                    var datetime =currentdate.getDate()
                                                + (currentdate.getMonth()+1)
                                                + currentdate.getFullYear()
                                                + currentdate.getHours()
                                                + currentdate.getMinutes()
                                                + currentdate.getSeconds();
                                    file_name = 'image_'+datetime+'.jpg';
                                }else{
                                    file_name = file['name'];
                                }
                              
                                var ary_file = vm.ary_file;
                                vm.ary_file = {};
                                arr_files.push(file_name); 
                                  
                                ary_file[count] = {};
                                ary_file[count].name = file_name;
                                 
                                vm.ary_file = ary_file;
                              
                                count_file++;
                            
                                let _count = length+i;
                                let reader = new FileReader;
                                  // console.log(_count);
                                  // console.log(length);
                                  // console.log(i);
                                reader.onload = function (e) {
                                  // console.log(_i);
                                  // console.log(i);
                                    // if(_i <= _count){
                                  // console.log(e.target);
                                    //擷取副檔名
                                    var arr = e.target.result.split(';'); 
                                    var arr_extension = arr[0].split('/');
                                      
                                    vm.upload_file[_i] = {};
                                    vm.upload_file[_i].extension = arr_extension[1];
                                    vm.upload_file[_i].src = e.target.result;
                                    _i++
                                      
                                      // console.log(_i);
                                      // console.log(vm.upload_file);
                                    // }
                                };
                              
                                reader.readAsDataURL(file);
                                // console.log(vm.upload_file);
                            }
                        }
                      
                    }else{
                      Swal.fire({
                    		icon: 'error',
                  	    title: '上傳檔案數超過限制!',
                  	    confirmButtonColor: '#fb7500',
                			}).then(function () {
                				    
              			    return;
                    	});
                  	  $('.loader-wrap').hide();
                		  return;
                    }
                    
                    $(`#${idFile}`).val("");
                    // console.log(vm.ary_file);
                  }
                
                // reader.readAsDataURL(file);
            },
            changeLife: function(id,type){
                
                if(type == 1){
            		var _title = '啟用';
            		var _text = '是否要啟用細項?';
            	}else{
            		var _title = '停用';
            		var _text = '是否要停用細項?';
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
                    text: '是否要刪除細項',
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
            //編輯第三層啟用狀態
            changeInfoLife: function(id,type){
                
                if(type == 1){
            		var _title = '啟用';
            		var _text = '是否要啟用細項?';
            	}else{
            		var _title = '停用';
            		var _text = '是否要停用細項?';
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
                            axios.post(this.changeInfoUrl,{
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
            //刪除第三層
            deleteInfoData: function(id){
                
                Swal.fire({
                    title: '刪除',
                    text: '是否要刪除細項',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {
                
                        try{
                            axios.post(this.deleteInfoUrl,{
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
            //新增第二層
            create_detail: function(){
                
                vm.new_category_detail_create = {};
                
                var length = parseInt(Object.keys(vm.category_detail_create).length);
                
                var category_detail_create = vm.category_detail_create;
                
                vm.category_detail_create = {};
                
                category_detail_create = {};
                category_detail_create.name = '';  
                category_detail_create.error_null = '';
                category_detail_create.error_format = '';
                category_detail_create.error_repeat = '';
                
                vm.category_detail_lang = {};
                        
                for(var i=0; i< Object.keys(vm.ary_lang).length; i++){
                    vm.category_detail_lang[vm.ary_lang[i]['id']] = '';
                }
                vm.category_detail_create = category_detail_create;
            },
            //刪除第二層
            delete_detail: function(index){
                var ary_new_category_detail_create = vm.ary_new_category_detail_create;
                var category_detail_lang = vm.category_detail_create_new_lang;
                
                vm.ary_new_category_detail_create = {};
                vm.category_detail_create_new_lang = {};
                var a=0;
                
                for(var i=0; i<Object.keys(ary_new_category_detail_create).length;i++){
                    
                    if(i != index){
                    
                        vm.ary_new_category_detail_create[a] = ary_new_category_detail_create[i];
                        vm.category_detail_create_new_lang[a] = category_detail_lang[i];
                        
                        a++;
                    }
                }
                
            },
            //新增第三層
            create_detail_list: function(){
                
                
                var length = parseInt(Object.keys(vm.new_category_detail_create).length);
                
                var new_category_detail_create = vm.new_category_detail_create;
                
                // var length = 0;
                
                // var new_category_detail_create = {};
                
                vm.new_category_detail_create = {};
                
                new_category_detail_create[length] = {};
                new_category_detail_create[length].name = '';  
                new_category_detail_create[length].error_null = '';
                new_category_detail_create[length].error_format = '';
                new_category_detail_create[length].error_repeat = '';
                
                vm.category_detail_create_new_lang[length] = {};
                        
                for(var i=0; i< Object.keys(vm.ary_lang).length; i++){
                    vm.category_detail_create_new_lang[length][vm.ary_lang[i]['id']] = '';
                }
                vm.new_category_detail_create = new_category_detail_create;
                
            },
            //刪除第三層
            delete_detail_list: function(index){
                var new_category_detail_create = vm.new_category_detail_create;
                var category_detail_create_new_lang = vm.category_detail_create_new_lang;
                
                vm.new_category_detail_create = {};
                vm.category_detail_create_new_lang = {};
                var a=0;
                
                for(var i=0; i<Object.keys(new_category_detail_create).length;i++){
                    
                    if(i != index){
                    
                        vm.new_category_detail_create[a] = new_category_detail_create[i];
                        vm.category_detail_create_new_lang[a] = category_detail_create_new_lang[i];
                        
                        a++;
                    }
                }
            },
            //編輯第三層
            edit_detail: function(key){
                
                vm.lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                vm.main_lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                vm.lang_id = vm.ary_lang[0].id;
                vm.lang_key = 0;
                vm.edit_type = 'info';
                vm.category_detail_lang = {};
                vm.category_detail_create_new_lang = {};
                vm.category_detail_info_lang = {};
                vm.new_category_detail_create = {};
                
                //預計存入資料表的新增選單
                if(Object.keys(vm.ary_category_detail).length > 0){
                    
                    vm.edit_new_key = key;
                    
                    vm.category_detail_create.name = vm.ary_category_detail[key]['name'];
                    vm.category_detail_create.error_null = '';
                    vm.category_detail_create.error_format = '';
                    vm.category_detail_create.error_repeat = '';
                    
                    var category_detail_data = {};
                    var new_category_detail_create = vm.new_category_detail_create;
                    
                    vm.category_detail_data = {};
                    vm.new_category_detail_create = {};
                    
                    for (var k = 0; k < Object.keys(vm.ary_category_detail[key]['_name']).length; k++) {
                        for (var i = 0; i < Object.keys(vm.ary_lang).length; i++) {
                            let langId = vm.ary_lang[i]['id'];
                    
                            // 檢查 `langId` 是否存在於 `vm.ary_category_detail[key]['_name']` 中
                            if (!vm.ary_category_detail[key]['_name'].hasOwnProperty(langId)) {
                                // 如果不存在，就跳過
                                continue;
                            }
                    
                            // 如果存在，則進行操作
                            vm.category_detail_lang[langId] = vm.ary_category_detail[key]['_name'][langId];
                        }
                    }
                    console.log(vm.category_detail_lang);
                    console.log(vm.ary_category_detail[key]['detail']);
                    if(Object.keys(vm.ary_category_detail[key]['detail']).length > 0){
                    
                        for(var k=0;k<Object.keys(vm.ary_category_detail[key]['detail']).length;k++)
                        {
                            category_detail_data[k] = {};
                            category_detail_data[k].id = vm.ary_category_detail[key]['detail'][k]['id'];
                            category_detail_data[k].name = vm.ary_category_detail[key]['detail'][k]['value'][vm.ary_lang[0]['id']];
                            category_detail_data[k].is_life = vm.ary_category_detail[key]['detail'][k]['is_life'];
                            category_detail_data[k].is_delete = vm.ary_category_detail[key]['detail'][k]['is_delete'];
                            category_detail_data[k].error_null = '';
                            category_detail_data[k].error_format = '';
                            category_detail_data[k].error_repeat = '';
                            
                            vm.category_detail_info_lang[k] = {};
                            
                            for(var i=0; i< Object.keys(vm.ary_lang).length; i++){
                                let langId = vm.ary_lang[i]['id'];
                                // 檢查 `langId` 是否存在於 `vm.ary_new_category_detail_create[key]['detail'][k]` 中
                                if (!vm.ary_category_detail[key]['detail'][k]['value'].hasOwnProperty(langId)) {
                                    // 如果不存在，就跳過
                                    continue;
                                }
                                
                                vm.category_detail_info_lang[k][langId] = vm.ary_category_detail[key]['detail'][k]['value'][langId];
                                
                            }
                        }
                    }
                    
                    vm.category_detail_data = category_detail_data;
                    
                    if(Object.keys(vm.ary_category_detail[key]['detail_new']).length > 0){
                    
                        for(var k=0;k<Object.keys(vm.ary_category_detail[key]['detail_new']).length;k++)
                        {
                            new_category_detail_create[k] = {};
                            new_category_detail_create[k].name = vm.ary_category_detail[key]['detail_new'][k]['value'][vm.ary_lang[0]['id']];
                            new_category_detail_create[k].error_null = '';
                            new_category_detail_create[k].error_format = '';
                            new_category_detail_create[k].error_repeat = '';
                            
                            vm.category_detail_create_new_lang[k] = {};
                            
                            for(var i=0; i< Object.keys(vm.ary_lang).length; i++){
                                let langId = vm.ary_lang[i]['id'];
                                
                                if (!vm.ary_category_detail[key]['detail_new'][k]['value'].hasOwnProperty(langId)) {
                                    // 如果不存在，就跳過
                                    continue;
                                }
                                
                                vm.category_detail_create_new_lang[k][langId] = vm.ary_category_detail[key]['detail_new'][k]['value'][langId];
                            }
                        }
                    }
                    
                    vm.new_category_detail_create = new_category_detail_create;
                }
            },
            //儲存第三層
            add_new_detail: function(){
                
                if(vm.category_detail_lang[vm.ary_lang[0].id] != ''){
                    var key = Object.keys(vm.ary_new_category_detail_create).length;
                    
                    vm.ary_new_category_detail_create[key] = {};
                    
                    delete vm.category_detail_lang.name;
                    delete vm.category_detail_lang.error_null;
                    delete vm.category_detail_lang.error_format;
                    delete vm.category_detail_lang.error_repeat;
                    
                    var ary_detail = [];
                    
                    $.each(vm.category_detail_create_new_lang, function(key, value) {
                        ary_detail.push({ value });
                    });
                    
                    vm.ary_new_category_detail_create[key]['name'] = vm.category_detail_lang[vm.ary_lang[0].id];
                    vm.ary_new_category_detail_create[key]['_name'] = vm.category_detail_lang;
                    vm.ary_new_category_detail_create[key]['detail'] = ary_detail;
                    vm.ary_new_category_detail_create[key]['is_life'] = 1;
                    vm.ary_new_category_detail_create[key]['is_delete'] = 0;
                    
                    vm.category_detail_create = {};
                    vm.category_detail_lang = {};
                    vm.category_detail_create_new_lang = {};
                    vm.new_category_detail_create = {};
                    vm.lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                    vm.main_lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                    vm.lang_id = vm.ary_lang[0].id;
                    vm.lang_key = 0;
                    vm.info.is_update = true;
                }
    
                $('#info_create').modal('hide');
            },
            //編輯第三層
            edit_new_detail: function(key){
                
                vm.lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                vm.main_lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                vm.lang_id = vm.ary_lang[0].id;
                vm.lang_key = 0;
                vm.edit_type = 'new';
                
                vm.category_detail_data = {};
                vm.new_category_detail_create = {};
                
                //預計存入資料表的新增選單
                if(Object.keys(vm.ary_new_category_detail_create).length > 0){
                    
                    vm.edit_new_key = key;
                    
                    vm.category_detail_create.name = vm.ary_new_category_detail_create[key]['name'];
                    vm.category_detail_create.error_null = '';
                    vm.category_detail_create.error_format = '';
                    vm.category_detail_create.error_repeat = '';
                    
                    var new_category_detail_create = vm.new_category_detail_create;
                    
                    vm.new_category_detail_create = {};
                    
                    
                    for (var k = 0; k < Object.keys(vm.ary_new_category_detail_create[key]['_name']).length; k++) {
                        for (var i = 0; i < Object.keys(vm.ary_lang).length; i++) {
                            let langId = vm.ary_lang[i]['id'];
                    
                            // 檢查 `langId` 是否存在於 `vm.ary_new_category_detail_create[key]['_name']` 中
                            if (!vm.ary_new_category_detail_create[key]['_name'].hasOwnProperty(langId)) {
                                // 如果不存在，就跳過
                                continue;
                            }
                    
                            // 如果存在，則進行操作
                            vm.category_detail_lang[langId] = vm.ary_new_category_detail_create[key]['_name'][langId];
                        }
                    }
                    
                    for(var k=0;k<Object.keys(vm.ary_new_category_detail_create[key]['detail']).length;k++)
                    {
                        new_category_detail_create[k] = {};
                        new_category_detail_create[k].name = vm.ary_new_category_detail_create[key]['detail'][k]['value'][vm.ary_lang[0]['id']];
                        new_category_detail_create[k].error_null = '';
                        new_category_detail_create[k].error_format = '';
                        new_category_detail_create[k].error_repeat = '';
                        
                        vm.category_detail_create_new_lang[k] = {};
                        
                        for(var i=0; i< Object.keys(vm.ary_lang).length; i++){
                            let langId = vm.ary_lang[i]['id'];
                            vm.category_detail_create_new_lang[k][langId] = vm.ary_new_category_detail_create[key]['detail'][k]['value'][langId];
                        }
                    }
                    
                    vm.new_category_detail_create = new_category_detail_create;
                }
            },
            //更新
            update_detail: function(){
                
                var key = vm.edit_new_key;
                
                delete vm.category_detail_lang.name;
                delete vm.category_detail_lang.error_null;
                delete vm.category_detail_lang.error_format;
                delete vm.category_detail_lang.error_repeat;
                
                var detail = [];
                var ary_detail_new = [];
                var ary_detail = [];
                
                var k = 0; // detailinfo依序紀錄
                
                $.each(vm.category_detail_info_lang, function(keys, value) {
                    detail.push( value );
                });
                
                $.each(vm.category_detail_data, function(keys, value) { console.log(value);
                    ary_detail.push({
                        c_detail_info_id: value['id'],
                        value: detail[k]
                    });
                    k++;
                });
                
                
                $.each(vm.category_detail_create_new_lang, function(keys, value) {
                    ary_detail_new.push({ value });
                });
                
                vm.ary_category_detail[key]['name'] = vm.category_detail_lang[vm.ary_lang[0].id];
                vm.ary_category_detail[key]['_name'] = vm.category_detail_lang;
                vm.ary_category_detail[key]['detail'] = ary_detail;
                vm.ary_category_detail[key]['detail_new'] = ary_detail_new;
                vm.ary_category_detail[key]['is_life'] = 1;
                vm.ary_category_detail[key]['is_delete'] = 0;
                
                vm.category_detail_create = {};
                vm.category_detail_lang = {};
                vm.new_category_detail_create = {};
                // vm.category_detail_info_lang = {};
                vm.category_detail_create_new_lang = {};
                vm.lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                vm.main_lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                vm.lang_id = vm.ary_lang[0].id;
                vm.lang_key = 0;
                
                vm.info.is_update = true;
                $('#info_edit').modal('hide');
            },
            //更新第三層
            update_new_detail: function(){
                var key = vm.edit_new_key;
                
                vm.ary_new_category_detail_create[key] = {};
                
                delete vm.category_detail_lang.name;
                delete vm.category_detail_lang.error_null;
                delete vm.category_detail_lang.error_format;
                delete vm.category_detail_lang.error_repeat;
                
                var detail = [];
                var ary_detail = [];
                
                var k = 0; // detailinfo依序紀錄
                
                $.each(vm.category_detail_create_new_lang, function(keys, value) {
                    detail.push( value );
                });
                
                $.each(vm.category_detail_data, function(keys, value) { console.log(value);
                    ary_detail.push({
                        c_detail_info_id: value['id'],
                        value: detail[k]
                    });
                    k++;
                });
                
                vm.ary_new_category_detail_create[key]['name'] = vm.category_detail_lang[vm.ary_lang[0].id];
                vm.ary_new_category_detail_create[key]['_name'] = vm.category_detail_lang;
                vm.ary_new_category_detail_create[key]['detail'] = ary_detail;
                vm.ary_new_category_detail_create[key]['is_life'] = 1;
                vm.ary_new_category_detail_create[key]['is_delete'] = 0;
                
                vm.category_detail_create = {};
                vm.category_detail_lang = {};
                vm.new_category_detail_create = {};
                vm.category_detail_create_new_lang = {};
                vm.lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                vm.main_lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                vm.lang_id = vm.ary_lang[0].id;
                vm.lang_key = 0;
                
                vm.info.is_update = true;
                $('#info_edit').modal('hide');
            },
            saveData: function(){
                
                console.log(this.category_detail_lang);
                
                for(var i=0; i<Object.keys(this.ary_new_category_detail_create).length;i++){
                    this.ary_new_category_detail_create[i]['is_life'] = 1;
                    this.ary_new_category_detail_create[i]['is_delete'] = 0;
                }
                
                // console.log(this.ary_category_detail);return;
                console.log(this.ary_new_category_detail_create);
                try{
                    axios.post(this.saveUrl,{
                        info: this.info,
                        ary_name: this.ary_name,
                        ary_category_detail: this.ary_category_detail,
                        ary_new_category_detail: this.ary_new_category_detail_create
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'success',
			                    title: '修改成功!',
			                }).then(function () {
			                    window.location.href="{!! URL::route('Admin.view.category', [] ) !!}";
			                    return;
			                });
			          		return;
			          		
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                            
                            let error_data = response.data.core_msg.core_msg;
                            
                            vm.lang_format = '';
	        			  
				        	console.log(error_data);
			                        
			                error_data.forEach(function(item, index){
			                    vm.error[item] = true;
			                    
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
    			                }
    			                
    			                var ary_category_detail = vm.ary_category_detail;
			                    
			                    vm.ary_category_detail = {};
			                    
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
			                    
			                        for(var i=0; i< Object.keys(ary_category_detail).length; i++){
			                        
        			                    ary_category_detail[i].name = vm.category_detail_lang[vm.lang_id];
        			                    
        			                    //預設語系未輸入
        			                    if(item == i+'_attr_'+vm.ary_lang[0].id){
        			                        ary_category_detail[i].error_null = true;
    			                        }
    			                    
        			                    //各語系格式不符
        			                    if(item == i+'_attr_'+vm.ary_lang[k].id+'_length'){
        			                            
        			                        if(ary_category_detail[i].format !== ''){
        			                            ary_category_detail[i].format = ary_category_detail[i].format + vm.ary_lang[k].name + ' ';
        			                        }else{
        			                            ary_category_detail[i].format = vm.ary_lang[k].name + ' ';
        			                        }
        			                            
        			                        ary_category_detail[i].error_format = true;
        			                     }
        			                     
        			                    //各語系重複
        			                    if(item == i+'_repeat_'+vm.ary_lang[k].id){
        			                            
        			                        if(ary_category_detail[i].repeat !== ''){
        			                            ary_category_detail[i].repeat = ary_category_detail[i].repeat + vm.ary_lang[k].name + ' ';
        			                        }else{
        			                            ary_category_detail[i].repeat = vm.ary_lang[k].name + ' ';
        			                        }
        			                            
        			                        ary_category_detail[i].error_repeat = true;
        			                    }
    			                    }
    			                    
    			                }
    			                
    			                vm.ary_category_detail = ary_category_detail;
    			                
    			                //START 新增屬性處理
    			                var ary_new_category_detail_create = vm.ary_new_category_detail_create;
			                    
			                    vm.ary_new_category_detail_create = {};
			                    
			                    //各語系格式不符
    			                for(var k=0; k< Object.keys(vm.ary_lang).length; k++){
			                    
			                        for(var i=0; i< Object.keys(ary_new_category_detail_create).length; i++){
			                        
        			                    ary_new_category_detail_create[i].name = vm.category_detail_create_new_lang[i][vm.lang_id];
        			                    
        			                    //預設語系未輸入
        			                    if(item == i+'_new_attr_'+vm.ary_lang[0].id){
        			                        ary_new_category_detail_create[i].error_null = true;
    			                        }
    			                    
    			                    
        			                    //各語系格式不符
        			                    if(item == i+'_new_attr_'+vm.ary_lang[k].id+'_length'){
        			                            
        			                        if(ary_new_category_detail_create[i].format !== ''){
        			                            ary_new_category_detail_create[i].format = ary_new_category_detail_create[i].format + vm.ary_lang[k].name + ' ';
        			                        }else{
        			                            ary_new_category_detail_create[i].format = vm.ary_lang[k].name + ' ';
        			                        }
        			                            
        			                        ary_new_category_detail_create[i].error_format = true;
        			                    }
        			                    
        			                    //各語系重複
        			                    if(item == i+'_new_repeat_'+vm.ary_lang[k].id){
        			                            
        			                        if(ary_new_category_detail_create[i].repeat !== ''){
        			                            ary_new_category_detail_create[i].repeat = ary_new_category_detail_create[i].repeat + vm.ary_lang[k].name + ' ';
        			                        }else{
        			                            ary_new_category_detail_create[i].repeat = vm.ary_lang[k].name + ' ';
        			                        }
        			                            
        			                        ary_new_category_detail_create[i].error_repeat = true;
        			                    }
        			                     
    			                    }
    			                    
    			                }
    			                
    			                vm.ary_new_category_detail_create = ary_new_category_detail_create;
			                })
			                
                        }else{
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'warning',
			                    title: '修改失敗!',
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
                window.location.href="{!! URL::route('Admin.view.category', [] ) !!}";
            }
        }
    });
</script>
@stop