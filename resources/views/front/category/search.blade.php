@extends('front.template')

@section('content.main')

    @include('front.layouts.slider')
    <div class="sort-result">
        <p class="sort-result__text">搜尋 ”
            <span>@{{ SearchTitle }}</span> ” 找到<span class="text-red"> @{{ SearchCount }} </span>件商品
        </p>
    </div>
    <div class="product">
        <div class="product-card row row-cols-2 row-cols-md-2 g-3">
            <div class="col" v-for="(row,index) in CategoryInfo">
                <div class="card" @click="gotoProducts(row.product_no)">
                    <div class="card-img">
                        <img :src="row.src" class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">@{{ row.product_name }}</h5>
                        <p class="card-text" v-if="row.period != -99">
                            @{{ row.period_price | currency }} @{{ row.symbol }}
                        </p>
                        <p class="card-text" v-else>
                            @{{ row.discounted_price | currency }} @{{ row.symbol }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <a href="#" class="product-more" v-if="total == 0 || total == Object.keys(CategoryInfo).length">
            <span class="product-more__text">沒有更多商品</span>
        </a>
        <a class="evaluate-more" @click="getData(cur_page)" v-if="total != Object.keys(CategoryInfo).length && total > 0">
            <span class="evaluate-more__text">更多商品 ></span>
        </a>
    </div>
@stop

@section('jquery')
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url: "{!! URL::route('User.category.searchData', ['chain' => $TPL['chain']] ) !!}",
            tag:"{{ $TPL['tag'] }}",
            data:"{{ $TPL['data'] }}",
            CategoryList: @json($BASE_TPL['CategoryList']),
            CategoryInfo: {},
            SearchTitle: '',
            CarouselList: {},
            SearchCount: 0,
            page:1,
            cur_page: 1,
            page_total: 1,
            page_size: 1,
            total: 0,
            ary_page: [1],
            second_tab: false,
            ary_secondTab: {},
            catogory:''
        },
        created() {
            // console.log(this.CategoryList);
            this.$nextTick(() => {
                
                if(this.tag != ''){
                    this.SearchTitle = this.tag;
                }else if(this.data != ''){
                    this.SearchTitle = this.data;
                }              
                this.getData(0);
                // $("select").niceSelect();
            });
            
        },
        updated(){
            vm.$nextTick(() => {
                
            });
        },
        methods:{
            getData: function(page){
                
                this.cur_page = page + 1;
                
                try{
                    axios.post(this.url,{
                        cur_page: this.cur_page,
                        data: this.data,
                        tag: this.tag
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            // vm.CategoryList = response.data.CategoryList;
                            vm.CarouselList = response.data.CarouselList;
                            vm.SearchCount = response.data.SearchCount;
                            vm.ary_page = response.data.ary_page;
                            
                            vm.total = response.data.CategoryInfo.total;
                            
                            for(var i = 0;i<Object.keys(response.data.CategoryInfo.data).length;i++){
                                
                                let keys = Object.keys(vm.CategoryInfo);
                                let maxKey = keys.length > 0 ? Math.max(...keys) : -1;
                                
                                // 生成新的鍵並將新資料加入物件
                                let newKey = (maxKey + 1).toString(); // 新的鍵值
                                
                                vm.CategoryInfo[newKey] = response.data.CategoryInfo.data[i]; // 將新資料加到物件中
                            }
                            
                            $('.loading').hide();
                            
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            },
            changePage: function(page){
                var nowpage = this.cur_page + page;
                this.cur_page = nowpage;
                console.log(this.ary_page);
                this.getData();
                
            },
            gotoCategory: function(array){
                
                this.second_tab = false;
                
                if(Object.keys(array.detail).length > 0){
                    this.second_tab = true;
                    this.ary_secondTab = array.detail;
                    this.catogory = array.customize_id;
                    
                }else{
                    
                    window.location.href = "{!! URL::route('User.view.category', ['chain' => $TPL['chain'], 'customize' => '__customize_id__']) !!}".replace('__customize_id__', array.customize_id);
                }
            },
            gotoCategoryDetail: function(id){
                
                var customize_id = this.catogory + id;
                
                window.location.href = "{!! URL::route('User.view.category', ['chain' => $TPL['chain'], 'customize' => '__customize_id__']) !!}".replace('__customize_id__', customize_id);
            },
            gotoProducts: function(product_no){
                window.location.href = "{!! URL::route('User.view.product', ['chain' => $TPL['chain'], 'product' => '__product_no__']) !!}".replace('__product_no__', product_no);
            }
        },
        filters:{
        	currency(price){
              var Coin = parseFloat(price);
              var formattedPrice = Coin.toFixed(2);
              return formattedPrice.toLocaleString('en-US');  /* 寫法二：轉為千分號*/ 
            }
        }
    })
</script>
@stop