@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">退貨管理</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#"> 退貨管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 退貨列表 </li>
            </ol>
        </nav>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title">搜尋｜Search</h2>
                    <div class="form-group row">
                        <label class="col-sm-1 col-form-label">退貨單號</label>
                        <div class="col-sm-3">
                            <input type="text" class="form-control" v-model="search.no">
                        </div>
                        <label class="col-sm-1 col-form-label">訂單編號</label>
                        <div class="col-sm-3">
                            <input type="text" class="form-control" v-model="search.order_no">
                        </div>
                        <label class="col-sm-1 col-form-label">退貨物流單號</label>
                        <div class="col-sm-3">
                            <input type="text" class="form-control" v-model="search.shipping_no">
                        </div>
                        <label class="col-sm-1 col-form-label">退貨單狀態</label>
                        <div class="col-sm-3">
                            <select class="form-control" v-model="search.status">
                                <option value=-99>請選擇</option>
                                <option value=-1>審核中</option>
                                <option value=1>通過 待退款</option>
                                <option value=2>通過 已退款</option>
                                <option value=0>否決</option>
                            </select>
                        </div>
                        <label class="col-sm-1 col-form-label">退貨選項</label>
                        <div class="col-sm-3">
                            <select class="form-control" v-model="search.return_type">
                                <option value=-99>請選擇</option>
                                <option value="1">商品缺件</span>
                                <option value="2">賣家寄了不對的商品</span>
                                <option value="3">商品外表瑕疵毀損</span>
                                <option value="4">商品功能有問題</span>
                                <option value="5">實品與賣場描述有落差</span>
                                <option value="6">其他</span>
                            </select>
                        </div>
                        <label class="col-sm-1 col-form-label"> 申請期間</label>
                        <div class="col-sm-3 d-flex align-items-center">
                            <input type="date" class="form-control" v-model="search.date_start">
                            <span class="mx-2">至</span>
                            <input type="date" class="form-control" v-model="search.date_end">
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <button type="button" class="btn btn-primary mr-2" @click="getData()">
                                <i class="fa fa-search"></i> <span>搜尋 </span>
                            </button>
                            <button type="button" class="btn btn-dark mr-2" @click="clearSearch()">
                                <i class="fa fa-times"></i> <span>清除搜尋 </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title">列表｜List</h2>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>退貨單號</th>
                                    <th>訂單編號</th>
                                    <th>退貨物流單號</th>
                                    <th>退貨單狀態</th>
                                    <th>退貨選項</th>
                                    <th>退貨申請期間</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(row,index) in list" v-if="list.length > 0">
                                    <td>@{{ (page-1)*30+(index+1) }}</td>
                                    <td>@{{ row.no }}</td>
                                    <td>@{{ row.order_no }}</td>
                                    <td>@{{ row.shipping_no }}</td>
                                    <td>
                                        <span v-if="row.status == 1">通過 待退款</span>
                                        <span v-else-if="row.status == 2">通過 已退款</span>
                                        <span v-else-if="row.status == 0">否決</span>
                                        <span v-else-if="row.status == -1">審核中</span>
                                    </td>
                                    <td>
                                        <span v-if="row.return_type == 1">商品缺件</span>
                                        <span v-else-if="row.return_type == 2">賣家寄了不對的商品</span>
                                        <span v-else-if="row.return_type == 3">商品外表瑕疵毀損</span>
                                        <span v-else-if="row.return_type == 4">商品功能有問題</span>
                                        <span v-else-if="row.return_type == 5">實品與賣場描述有落差</span>
                                        <span v-else-if="row.return_type == 6">其他</span>
                                    </td>
                                    <td>@{{ row.apply_time }}</td>
                                    <td>
                                        <button type="button" class="btn btn-info mr-2" @click="gotoInfo(row.id)">
                                            <i class="mdi mdi-lead-pencil"></i> <span>內容 </span>
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="list.length == 0">
                                    <td colspan=8 style="text-align:center">查無資料</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-right">
	                <paginate v-if="page_total != 1"
	                          v-model="page"
	                          :page-count="page_total" 
	                          :page-range=2
	                          :margin-pages=2
	                          :page-class="'pagination-items page-item'" 
	                          :page-link-class="'page-link'"
	                          :container-class="'pagination'" 
	                          :prev-class="'pagination-items page-item'" 
	                          :prev-link-class="'page-link'"
	                          :prev-text="'<'"
	                          :next-class="'pagination-items page-item'"
	                          :next-link-class="'page-link'" 
	                          :next-text="'>'"
	                          :click-handler="handleCurrentChange">
	                </paginate>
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
            url:"{!! URL::route('Admin.return.getData', [] ) !!}",
            search:{
            	no: '',
            	order_no: '',
            	shipping_no: '',
            	date_start: '',
            	date_end: '',
            	status: -99,
            	return_type: -99
            },
            list:{},
            page:1,
            cur_page: 1,
            page_total: 1,
            page_size: 1,
        	td_str: '載入中'
        },
        created(){
            this.getData();
        },
        methods:{
            handleCurrentChange: function (page) {
            //   console.log(page);
              $('.loading').show();
              vm.cur_page = page;
              vm.getData();
            },
            getData: function(){
                
                try{
                    axios.post(this.url,{
                        search: this.search,
            			cur_page: this.cur_page
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            vm.list = response.data.list.data;
                            
                            if(!vm.list || vm.list.length <= 0){
                                vm.oops_show = true;
                                vm.cur_page = 1;
                                vm.page_total = 1;
                                $('.loading').hide();
                            }else{
                                	
                                vm.oops_show = false;
                                // 分頁
                                // 總頁數
                                vm.page_total = response.data.list.last_page;
                                // 一頁幾筆
                                vm.page_size = response.data.list.per_page;
                                    
                                $('.loading').hide();
                            }
                        }else{
                            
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
            clearSearch: function(){
                
                vm.search.no = '';
                vm.search.shipping_no = '';
                vm.search.order_no = '';
                vm.search.date_start = '';
                vm.search.date_end = '';
                vm.search.status = -99;
                vm.search.return_type = -99;
                vm.cur_page = 1;
                
                vm.getData();
            },
            gotoInfo: function(id){
                window.location.href="{!! URL::route('Admin.view.returns_info', [] ) !!}?id="+id;
            },
        }
    });
</script>
@stop