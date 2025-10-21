@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">分期系統</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"> 分期總覽 </li>
            </ol>
        </nav>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title">搜尋｜Search</h2>
                    <div class="form-group row">
                        <label class="col-sm-1 col-form-label">訂單編號</label>
                        <div class="col-sm-3">
                            <input type="text" class="form-control" v-model="search.order_no">
                        </div>
                        <label class="col-sm-1 col-form-label">付款方式</label>
                        <div class="col-sm-3">
                            <select class="form-control" v-model="search.payment_status">
                                <option value=-99>請選擇</option>
                                <option value=1>超商繳費</option>
                                <option value=2>ATM轉帳</option>
                                <option value=3>面交付款</option>
                            </select>
                        </div>
                        <label class="col-sm-1 col-form-label">付款類型</label>
                        <div class="col-sm-3">
                            <select class="form-control" v-model="search.payment_type">
                                <option value=-99>請選擇</option>
                                <option value=1>分期付款</option>
                                <option value=2>全額付款</option>
                            </select>
                        </div>
                        <label class="col-sm-1 col-form-label">配送方式</label>
                        <div class="col-sm-3">
                            <select class="form-control" v-model="search.delivery">
                                <option value=-99>請選擇</option>
                                <option value=1>宅配到府</option>
                                <option value=2>直接取貨</option>
                            </select>
                        </div>
                        <label class="col-sm-1 col-form-label">狀態</label>
                        <div class="col-sm-3">
                            <select class="form-control" v-model="search.order_status">
                                <option value=-99>請選擇</option>
                                <option value=0>審核中</option>
                                <option value=1>審核通過</option>
                                <option value=2>備貨中</option>
                                <option value=3>已出貨</option>
                                <option value=4>已送達</option>
                                <option value=-1>審核失敗</option>
                                <option value=-2>已取消</option>
                                <option value=-3>已退貨</option>
                            </select>
                        </div>
                        <label class="col-sm-1 col-form-label">姓名</label>
                        <div class="col-sm-3">
                            <input type="text" class="form-control" v-model="search.name">
                        </div>
                        <label class="col-sm-1 col-form-label">身分證號</label>
                        <div class="col-sm-3">
                            <input type="text" class="form-control" v-model="search.TWID">
                        </div>
                        <label class="col-sm-1 col-form-label">手機號碼</label>
                        <div class="col-sm-3">
                            <input type="text" class="form-control" v-model="search.phone">
                        </div>
                        <label class="col-sm-1 col-form-label">電子信箱</label>
                        <div class="col-sm-3">
                            <input type="text" class="form-control" v-model="search.email">
                        </div>
                        <label class="col-sm-1 col-form-label">申貸狀態</label>
                        <div class="col-sm-3">
                            <select class="form-control" v-model="search.status">
                                <option value=-99>請選擇</option>
                                <option value="0">未結清</option>
					        	<option value="1">已結案</option>
    					        <option value="2">提前結案</option>
                            </select>
                        </div>
                        <label class="col-sm-1 col-form-label">排序方式</label>
                        <div class="col-sm-3">
                            <select class="form-control" v-model="search.sort">
                                <option value=-99>請選擇</option>
                                <option value="1A">申貸起始日由新至舊</option>
					        	<option value="1B">申貸起始日由舊至新</option>
    					        <!--<option value="2A">當期繳費截止日由新至舊</option>-->
    					       	<!--<option value="2B">當期繳費截止日由舊至新</option>-->
                           </select>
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
                                    <th>訂單編號</th>
                                    <th>會員姓名</th>
                                    <th>商品名稱</th>
                                    <th>付款方式</th>
                                    <th>付款類型</th>
                                    <th>配送方式</th>
                                    <th>建立時間</th>
                                    <th>申貸狀態</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(row,index) in list" v-if="list.length > 0">
                                    <td>@{{ (page-1)*30+(index+1) }}</td>
                                    <td>@{{ row.order_no }}</td>
                                    <td>@{{ row.member_name }}</td>
                                    <td>@{{ row.product_name }}</td>
                                    <td>
                                        <span v-if="row.payment_status == 1">超商繳費</span>
                                        <span v-else-if="row.payment_status == 2">ATM轉帳</span>
                                        <span v-else-if="row.payment_status == 3">面交付款</span>
                                    </td>
                                    <td>
                                        <span v-if="row.payment_type == 1">分期付款</span>
                                        <span v-else-if="row.payment_type == 2">全額付款</span>
                                    </td>
                                    <td>
                                        <span v-if="row.delivery == 1">宅配到府</span>
                                        <span v-else-if="row.delivery == 2">直接取貨</span>
                                    </td>
                                    <td>@{{ row.create_at }}</td>
                                    <td>
                                        <label class="badge badge-danger" v-if="row.status == 0">未結清</label>
                                        <label class="badge badge-success" v-else-if="row.status == 1">已結案</label>
                                        <label class="badge badge-dark" v-else>提前結案</label>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-info mr-2" @click="gotoInfo(row.order_no)">
                                            <i class="mdi mdi-clipboard-text"></i> <span>詳情 </span>
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="list.length == 0">
                                    <td colspan=11 style="text-align:center">查無資料</td>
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
            url:"{!! URL::route('Admin.installment.getData', [] ) !!}",
            search:{
                order_no: '',
                payment_status: -99,
                payment_type: -99,
                delivery: -99,
                order_status: -99,
                status: -99,
                sort: -99,
            	name: '',
            	phone: '',
            	TWID: '',
            	email: '',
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
                
                vm.search.order_no = '',
                vm.search.payment_status = -99,
                vm.search.payment_type = -99,
                vm.search.delivery = -99,
                vm.search.order_status = -99,
                vm.search.status = -99,
                vm.search.sort = -99,
                vm.search.name = '';
                vm.search.phone = '';
                vm.search.TWID = '';
                vm.search.email = '';
                
                vm.cur_page = 1;
                
                vm.getData();
            },
            gotoInfo: function(order_no){
                window.location.href="{!! URL::route('Admin.view.installment_info', [] ) !!}?id="+order_no;
            },
        }
    });
</script>
@stop