@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">會員資料</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.member', [] ) !!}"> 會員管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 會員資料 </li>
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
                                <h2 class="card-title">會員資訊｜Info</h2>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">會員名稱</label>
                                    <div class="col-sm-9">
                                        <div class="dropdown">
                                            <button class="dropdown-toggle" :class="{'btn btn-sm btn-success':info.is_black == 0,'btn btn-sm btn-dark':info.is_black == 1}" type="button" id="dropdownMenuSizeButton3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <span v-if="info.is_black == 1">黑名單</span>
                                                <span v-else>正常</span>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuSizeButton3" x-placement="top-start" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, -198px, 0px);">
                                                <h6 class="dropdown-header">會員狀態</h6>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item" href="#" @click="blackStatus(0)">正常</a>
                                                <a class="dropdown-item" href="#" @click="blackStatus(1)">黑名單</a>
                                            </div>
                                            <span>@{{ info.name }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">電子信箱</label>
                                    <div class="col-sm-9">
                                        <span>@{{ info.email }}</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">手機號碼</label>
                                    <div class="col-sm-9">
                                        <span>@{{ info.phone }}</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">出生日期</label>
                                    <div class="col-sm-9">
                                        <span>@{{ info.birth }}</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">註冊時間</label>
                                    <div class="col-sm-9">
                                        <span>@{{ info.create_at }}</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">備註</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.remark != ''">備註不得超過50字</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control" v-model="info.remark" rows="5"></textarea>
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
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="card">
                            <div class="card-body">
                                <h2 class="card-title">錢包資訊｜Wallet</h2>
                                <div class="form-group row">
                                    <table class="table mt-3">
                        				<thead>
                                            <tr>
                                                <th>鏈別</th>
                                                <th>錢包地址</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(row,index) in ary_wallet" v-if="Object.keys(ary_wallet).length > 0">
                                                <td>@{{ row.chain }}</td>
                                                <td>@{{ row.wallet }}</td>
                                            </tr>
                                            <tr v-if="list.length == 0">
                                                <td colspan=2 style="text-align:center">查無資料</td>
                                            </tr>
                                        </tbody>
                    				</table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="card">
                            <div class="card-body">
                                <h2 class="card-title">訂單列表｜OrderList</h2>
                                <div class="form-group row">
                                    <table class="table mt-3">
                        				<thead>
                                            <tr>
                                                <th>#</th>
                                                <th>訂單編號</th>
                                                <th>姓名</th>
                                                <th>期數</th>
                                                <th>付款方式</th>
                                                <th>付款類型</th>
                                                <th>配送方式</th>
                                                <th>建立時間</th>
                                                <th>狀態</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(row,index) in list" v-if="list.length > 0">
                                                <td>@{{ (page-1)*30+(index+1) }}</td>
                                                <td>@{{ row.order_no }}</td>
                                                <td>@{{ row.member_name }}</td>
                                                <td>
                                                    <span v-if="row.payment_type == 1">@{{ row.period_review }} 期</span>
                                                    <span v-else-if="row.payment_type == 2">一次付清</span>
                                                </td>
                                                <td>
                                                    <span>錢包付款</span>
                                                </td>
                                                <td>
                                                    <span v-if="row.payment_type == 1">分期付款</span>
                                                    <span v-else-if="row.payment_type == 2">全額付款</span>
                                                </td>
                                                <td>
                                                    <span v-if="row.delivery == 1">宅配到府</span>
                                                    <span v-else-if="row.delivery == 2">全額付款</span>
                                                </td>
                                                <td>@{{ row.create_at }}</td>
                                                <td>
                                                    <span v-if="row.status == 0">審核中</span>
                                                    <span v-else-if="row.status == 1">審核通過</span>
                                                    <span v-else-if="row.status == 2">備貨中</span>
                                                    <span v-else-if="row.status == 3">已出貨</span>
                                                    <span v-else-if="row.status == 4">已送達</span>
                                                    <span v-else-if="row.status == -1">審核失敗</span>
                                                    <span v-else-if="row.status == -2">已取消</span>
                                                    <span v-else-if="row.status == -3">已退貨</span>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-info mr-2" @click="gotoInfo(row.order_no)">
                                                        <i class="mdi mdi-lead-pencil"></i> <span>編輯 </span>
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
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="card">
                            <div class="card-body">
                                <h2 class="card-title">退貨訂單｜ReturnOrderList</h2>
                                <div class="form-group row">
                                    <table class="table mt-3">
                        				<thead>
                                            <tr>
                                                <th>#</th>
                                                <th>退貨單號</th>
                                                <th>退貨原因</th>
                                                <th>退貨單狀態</th>
                                                <th>退貨申請時間</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(row,index) in returnData" v-if="Object.keys(returnData).length > 0">
                                                <td>@{{ (return_page-1)*30+(index+1) }}</td>
                                                <td>@{{ row.no }}</td>
                                                <td>
                                                    <span v-if="row.return_type == 1">商品缺件</span>
                                                    <span v-else-if="row.return_type == 2">賣家寄了不對的商品</span>
                                                    <span v-else-if="row.return_type == 3">商品外表瑕疵毀損</span>
                                                    <span v-else-if="row.return_type == 4">商品功能有問題</span>
                                                    <span v-else-if="row.return_type == 5">實品與賣場描述有落差</span>
                                                    <span v-else-if="row.return_type == 6">其他</span>
                                                </td>
                                                <td>
                                                    <span v-if="row.status == -99">審核中</span>
                                                    <span v-else-if="row.status == 0">不通過</span>
                                                    <span v-else-if="row.status == 1">通過 待退款</span>
                                                    <span v-else-if="row.status == 2">通過 已退款</span>
                                                </td>
                                                <td>@{{ row.create_at }}</td>
                                                <td>
                                                    <button type="button" class="btn btn-info mr-2" @click="gotoReturn(row.id)">
                                                        <i class="mdi mdi-lead-pencil"></i> <span>編輯 </span>
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr v-if="list.length == 0">
                                                <td colspan=5 style="text-align:center">查無資料</td>
                                            </tr>
                                        </tbody>
                    				</table>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-right">
            	            <paginate v-if="return_page_total != 1"
            	                      v-model="return_page"
            	                      :page-count="return_page_total" 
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
            	                      :click-handler="handleReturnChange">
            	            </paginate>
            	        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('jquery')
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('Admin.member.getInfo', [] ) !!}",
            saveUrl:"{!! URL::route('Admin.member.updateData', [] ) !!}",
            id:"{{ $TPL['id'] }}",
            info:{
            },
            list: {},
            ary_wallet: {},
            returnData: {},
            error:{
                'remark': '',
            },
            page:1,
            cur_page: 1,
            page_total: 1,
            page_size: 1,
            return_page:1,
            return_cur_page: 1,
            return_page_total: 1,
            return_page_size: 1,
            td_str: '載入中'
        },
        watch:{
            "info.remark": function(val){
        		if(val && val.length <= 50){
        			this.error.remark = "";
        		}
        	},
        },
        created(){
            this.getData();
        },
        methods:{
            handleCurrentChange: function (page) {
                // console.log(page);
                $('.loading').show();
                vm.cur_page = page;
                vm.getData();
            },
            handleReturnChange: function (page) {
                
                $('.loading').show();
                vm.return_cur_page = page;
                vm.getData();
            },
            getData: function(){
                
                try{
                    axios.post(this.url,{
                        id: this.id,
                        cur_page: this.cur_page,
                        return_cur_page: this.return_cur_page
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            vm.info = response.data.Info;
                            vm.ary_wallet = response.data.ary_wallet;
                            vm.list = response.data.list.data;
                            vm.returnData = response.data.returnData.data;
                            
                            if(!vm.list || vm.list.length <= 0){
                                vm.cur_page = 1;
                                vm.page_total = 1;
                                $('.loading').hide();
                            }else{
                                	
                                // 分頁
                                // 總頁數
                                vm.page_total = response.data.list.last_page;
                                // 一頁幾筆
                                vm.page_size = response.data.list.per_page;
                                    
                                $('.loading').hide();
                            }
                            
                            if(!vm.returnData || vm.returnData.length <= 0){
                                vm.return_cur_page = 1;
                                vm.return_page_total = 1;
                                $('.loading').hide();
                            }else{
                                	
                                // 分頁
                                // 總頁數
                                vm.return_page_total = response.data.returnData.last_page;
                                // 一頁幾筆
                                vm.return_page_size = response.data.returnData.per_page;
                                    
                                $('.loading').hide();
                            }
                            
                        }
                        
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
            blackStatus: function(is_black){
                this.info.is_black = is_black;
            },
            gotoInfo: function(order_no){
                window.location.href="{!! URL::route('Admin.view.order_info', [] ) !!}?id="+order_no;
            },
            gotoReturn: function(id){
                window.location.href="{!! URL::route('Admin.view.returns_info', [] ) !!}?id="+id;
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
			                    window.location.href="{!! URL::route('Admin.view.member', [] ) !!}";
			                    return;
			                });
			          		return;
			          		
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                            
                            let error_data = response.data.core_msg.core_msg;
	        			  
				        	console.log(error_data);
			                        
			                error_data.forEach(function(item, index){
			                    vm.error[item] = true;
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
        }
    });
</script>
@stop