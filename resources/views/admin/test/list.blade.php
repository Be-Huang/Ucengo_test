@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">選擇商品</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page">建立測試訂單</li>
                <li class="breadcrumb-item active" aria-current="page">選擇商品</li>
            </ol>
        </nav>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title">搜尋｜Search</h2>
                    <div class="form-group row">
                        <label class="col-sm-1 col-form-label">商品名稱</label>
                        <div class="col-sm-3">
                            <input type="text" class="form-control" v-model="search.name">
                        </div>
                        <label class="col-sm-1 col-form-label">所屬商城</label>
                        <div class="col-sm-3">
                            <select class="form-control" v-model="search.category_id">
                                <option value=-99>請選擇</option>
                                <option :value=row.id v-for="(row,index) in ary_category">@{{ row.name }}</option>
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
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="card">
                            <div class="card-body">
                                <h2 class="card-title">選擇商品｜List</h2>
                                <div class="form-group row">
                                    <div class="col-lg-12">
                                        <label for="order_no" class="col-form-label">訂單編號</label>
    						            <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>商品圖片</th>
                                                        <th>商品名稱</th>
                                                        <th>商品直購價</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(row,index) in list">
                                                        <td>@{{ (page-1)*30+(index+1) }}</td>
                                                        <td><img class="pic" :src="row.img"/></td>
                                                        <td>@{{ row.products_name }}</td>
                                                        <td>
                                                            @{{ row.price | currency }}
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn btn-info mr-2" @click="gotoInfo(row.product_no)">
                                                                <i class="mdi mdi-information-variant"></i> <span>內容 </span>
                                                            </button>
                                                        </td>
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
            url:"{!! URL::route('User.category.getData', [] ) !!}",
            search:{
                'name': '',
                'category_id': -99
            },
            list:{},
            ary_category: {},
            page:1,
            cur_page: 1,
            page_total: 1,
            page_size: 1,
        },
        watch:{
        },
        created(){
            this.getData();
        },
        methods:{
            getData: function(){
                
                try{
                    axios.post(this.url,{
                        search: this.search
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.type == 'success'){
                            
                            vm.list = response.data.list.data;   
                            vm.ary_category = response.data.ary_category;
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
            clearSearch: function(){
                
                vm.search.name = '';
                vm.search.category_id = -99;
                
                vm.cur_page = 1;
                
                vm.getData();
            },
            gotoInfo: function(product_no){
                window.location.href="{!! URL::route('Admin.view.TestProductInfo', [] ) !!}?product="+product_no;
            },
        },
        filters:{
        	currency(price){
              var TWD = parseFloat(price);
              //return TWD.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
              return TWD.toLocaleString('en-US');  /* 寫法二：轉為千分號*/ 
            }
        }
    });
</script>
@stop