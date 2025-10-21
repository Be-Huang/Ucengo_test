@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">分期系統</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"> 逾期紀錄總覽 </li>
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
                        <label class="col-sm-1 col-form-label">姓名</label>
                        <div class="col-sm-3">
                            <input type="text" class="form-control" v-model="search.name">
                        </div>
                        <label class="col-sm-1 col-form-label">繳費方式</label>
                        <div class="col-sm-3">
                            <select class="form-control" v-model="search.payment_status">
                                <option value=-99>請選擇</option>
                                <option value=1>超商繳費</option>
                                <option value=2>ATM繳費</option>
                                <!--<option value=3>銀行匯款</option>-->
                            </select>
                        </div>
                        <label class="col-sm-1 col-form-label" style="margin-top:25px">紀錄期間</label>
                        <div class="col-sm-5 d-flex align-items-center">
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
                                    <th>訂單編號</th>
                                    <th>姓名</th>
                                    <th>商品名稱</th>
                                    <th>付款類型</th>
                                    <th>付款方式</th>
                                    <th>逾期期數</th>
                                    <th>逾期期數金額</th>
                                    <th>逾期應繳款日</th>
                                    <th>逾期天數</th>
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
                                    <td>@{{ row._period }}</td>
						            <td style="color:red">@{{ row.month_pay | currency }}</td>
                                    <td style="color:red">@{{ row.deadline }}</td>
							        <td style="color:red">@{{ row.overdue }}</td>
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
            url:"{!! URL::route('Admin.installment.getOverdue', [] ) !!}",
            search:{
                order_no: '',
                payment_status: -99,
            	name: '',
            	date_start: '',
            	date_end: '',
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
                vm.search.name = '';
                vm.search.date_start = '';
                vm.search.date_end = '';
                vm.cur_page = 1;
                
                vm.getData();
            },
            gotoInfo: function(order_no){
                window.location.href="{!! URL::route('Admin.view.installment_info', [] ) !!}?id="+order_no;
            },
        },
        filters:{
        	currency(price){
              var Coin = parseFloat(price);
              var formattedPrice = Coin.toFixed(2);
              return formattedPrice.toLocaleString('en-US');  /* 寫法二：轉為千分號*/ 
            }
        }
    });
</script>
@stop