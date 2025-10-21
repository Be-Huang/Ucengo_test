@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">評論管理</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"> 評論管理 </li>
            </ol>
        </nav>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title">搜尋｜Search</h2>
                    <div class="form-group row d-flex flex-wrap align-items-center">
                        <label class="col-sm-1 col-form-label">訂單編號</label>
                        <div class="col-sm-2">
                            <input type="text" class="form-control" v-model="search.order_no">
                        </div>
                        
                        <label class="col-sm-1 col-form-label mb-0">商品名稱</label>
                        <div class="col-sm-2">
                            <select class="form-control" v-model="search.p_id">
                                <option value=-99>請選擇</option>
                                <option v-for="(row,index) in ary_product" :value="row.id"> @{{ row.name }}</option>
                            </select>
                        </div>
                        <label class="col-sm-1 col-form-label">星等評價</label>
                        <div class="col-sm-2">
                            <select class="form-control" v-model="search.star_rating">
                                <option value=-99>請選擇</option>
                                <option value=1>1星</option>
                                <option value=2>2星</option>
                                <option value=3>3星</option>
                                <option value=4>4星</option>
                                <option value=5>5星</option>
                            </select>
                        </div>
                        
                        <label class="col-sm-1 col-form-label">回覆狀態</label>
                        <div class="col-sm-2">
                            <select class="form-control" v-model="search.status">
                                <option value=-99>請選擇</option>
                                <option value=1>已回覆</option>
                                <option value=0>尚未回覆</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row d-flex flex-wrap align-items-center">
                        <label class="col-sm-1 col-form-label mb-0">評論起訖</label>
                        <div class="col-sm-5 d-flex align-items-center">
                            <input type="date" class="form-control" v-model="search.date_start">
                            <span class="mx-2">至</span>
                            <input type="date" class="form-control" v-model="search.date_end">
                        </div>
                        <label class="col-sm-1 col-form-label">開放狀態</label>
                        <div class="col-sm-2">
                            <select class="form-control" v-model="search.is_life">
                                <option value=-99>請選擇</option>
                                <option value=1>已開放</option>
                                <option value=0>未開放</option>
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
                                    <th>顧客姓名</th>
                                    <th>訂單編號</th>
                                    <th>商品名稱</th>
                                    <th>星等評價</th>
                                    <th>評論時間</th>
                                    <th>回覆時間</th>
                                    <th>開放狀態</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(row,index) in list" v-if="list.length > 0">
                                    <td>@{{ (page-1)*30+(index+1) }}</td>
                                    <td>@{{ row.member_name }}</td>
                                    <td>@{{ row.order_no }}</td>
                                    <td>@{{ row.product_name }}</td>
                                    <td>@{{ row.star_rating }}</td>
                                    <td>@{{ row.review_time }}</td>
                                    <td>@{{ row.reply_time }}</td>
                                    <td>
                                        <div class="onoffswitch">
                                            <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" :id="'myonoffswitch_'+index" :tabindex="index" v-model="row.is_life" @click="changeLife(row.id,row.is_life)">
                                            <label class="onoffswitch-label" :for="'myonoffswitch_'+index">
                                                <span class="onoffswitch-inner"></span>
                                                <span class="onoffswitch-switch"></span>
                                            </label>
                                        </div>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-info mr-2" @click="gotoInfo(row.id)">
                                            <i class="mdi mdi-lead-pencil"></i> <span>編輯 </span>
                                        </button>
                                        <button type="button" class="btn btn-warning mr-2" @click="deleteData(row.id)">
                                            <i class="fa fa-remove"></i> <span>刪除 </span>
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
            url:"{!! URL::route('Admin.review.getData', [] ) !!}",
            changeUrl:"{!! URL::route('Admin.review.changeLife', [] ) !!}",
            deleteUrl:"{!! URL::route('Admin.review.deleteData', [] ) !!}",
            search:{
                order_no: '',
            	date_start: '',
            	date_end: '',
            	star_rating: -99,
            	p_id: -99,
            	is_life: -99,
            	status: -99
            },
            list:{},
            ary_product:{},
            page:1,
            cur_page: 1,
            page_total: 1,
            page_size: 1,
        	td_str: '載入中'
        },
        watch:{
            "search.type": function(val)
            {
                console.log(typeof val);
                if(val == -99){
                    this.search.category_id = -99;
                }else if(val == 1){
                    this.search.category_id = 0;
                }else if(val == 2){
                    if(this.search.category_id == 0){
                        this.search.category_id = -99;
                    }
                }
            },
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
                            vm.ary_product = response.data.ary_product;
                            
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
                
                vm.search.order_no = '';
                vm.search.date_start = '';
                vm.search.date_end = '';
                vm.search.star_rating = -99;
                vm.search.p_id = -99;
                vm.search.is_life = -99;
                vm.search.status = -99;
                vm.cur_page = 1;
                
                vm.getData();
            },
            gotoInfo: function(id){
                window.location.href="{!! URL::route('Admin.view.review_info', [] ) !!}?id="+id;
            },
            changeLife: function(id,type){
            	
            	if(type){
            		var _title = '停用';
            		type = 1;
            	}else{
            		var _title = '啟用';
            		type = 0;
            	}
            	
            	$('.loading').show();
                try{
		            axios.post(this.changeUrl,{
		            	id: id,
		           		type: type
		       		}).then(function(response){
		            	console.log(response.data);
		            			
		           		if(response.data.status){
		            		$('.loading').hide();
					   		return;
					          		
		            	}else{
			                        	
			                Swal.fire({
					            icon: 'error',
					            title: _title+'失敗!',
					        }).then(function () {
					            vm.getData();
					            return;
				            });
				            $('.loading').hide();
					        return;
			            }
		            }).catch(function(e){
		            	console.log('ERROR');
		           		console.log(e);
		       		})
		       	}catch(e){
		            console.log('error');
		      		console.log(e);
		       	}
            },
            deleteData: function(id,type){
            	
            	var _title = '刪除';
            	var _text = '是否要刪除折扣?';
            	
            	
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
		            		axios.post(this.deleteUrl,{
		            			id: id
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
					            	    vm.getData();
					                    return;
				                	});
				                	$('.loading').hide();
					            	return;
			                    }
		            		}).catch(function(e){
		            			console.log('ERROR');
		            			console.log(e);
		            		})
		            	}catch(e){
		            		console.log('error');
		            		console.log(e);
		            	}
                    }else{
                        $('.loading').hide();
                    }
                })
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