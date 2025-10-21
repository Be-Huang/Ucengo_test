@extends('user.template')

@section('content.main')
    <!-- slider_section - start
        ================================================== -->
    @include('user.layouts.slider')
    <!-- slider_section - end
        ================================================== -->
        
    <!-- product_section - start
		================================================== -->
    <section class="product_section mb_50 clearfix">
        <div class="container maxw_1600">
            <div class="electronic_section_title clearfix">
                <div class="row align-items-center justify-content-lg-between">
                    <div class="col-lg-3 col-12">
                        <h2 class="title_text mb-0" data-bg-color="#ffc67b">
                            <span data-bg-color="#F88600"><i class="fal fa-plug"></i></span>
                            <div class="text-nowrap">@{{ CategoryTitle }}</div>
                        </h2>
                    </div>
                    <div class="col-lg-9 col-12">
                        <ul class="electronic_filter_bar ul_li justify-content-end">
                            <li v-if="cur_page != 1" >
                                <a class="next_btn" href="javascript:void(0);" @click="changePage(-1)"><i class="fal fa-long-arrow-left"></i></a>
                            </li>
                            <li>
                                <div class="shortby_select option_select">
                                    <select v-model="cur_page" @change="changePage(0)">
                                        <option v-for="(item, index) in ary_page" :value="item" :data-value="item" :key="index" >
                                            @{{ item }}
                                        </option>
                                    </select>
                                </div>
                            </li>
                            <li>
                                <p class="result_text mb-0 d-flex align-items-center">of @{{ page_total }} 
                                <a class="next_btn" href="javascript:void(0);" v-if="page_total != cur_page" @click="changePage(1)"><i class="fal fa-long-arrow-right"></i></a></p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="electronic_content_container">
                <div id="tvvideo_tab" class="tab-pane sort-products">
                    <ul class="electronic_product_columns ul_li has_5columns mb_50 clearfix">
                        <li v-for="(row,index) in CategoryInfo">
                            <div class="electronic_product_item">
                                <ul class="product_label ul_li clearfix" v-if="row.period != -99">
                                    <li>@{{ row.period }}期</li>
                                </ul>
                                <div class="item_image">
                                    <img :src="row.src" alt="image_not_found" />
                                </div>
                                <div class="item_content">
                                    <div class="item_title">
                                        @{{ row.product_name }}
                                    </div>
                                    <div class="d-flex align-items-center" v-if="row.period != -99">
                                        <span class="item_price d-block">月付</span>
                                        <h4 class="mb-0 px-2">@{{ row.period_price | currency }} @{{ row.symbol }}</h4>
                                    </div>
                                    <div class="d-flex align-items-center" v-else>
                                        <span class="item_price d-block">直購</span>
                                        <h4 class="mb-0 px-2">@{{ row.discounted_price | currency }} @{{ row.symbol }}</h4>
                                    </div>
                                </div>
                            </div>
            
                            <div class="abtn_wrap text-center clearfix mt-2">
                                <a @click="gotoProducts(row.product_no)" class="custom_btn btn_border border_electronic">立即購買</a>
                            </div>
                        </li>
                    </ul>
                     <!--no product available START -->
                    <div class="no-product"  v-if="Object.keys(CategoryInfo).length == 0">
                        <img class="w-100" src="{{ asset('assets/images/no-product.svg') }}" alt="">
                        <div class="font-weight-bold pt-2">沒有商品</div>
                    </div>
                     <!--no product available END -->
                </div>
            </div>
            
    </section>
    <!-- product_section - end
		================================================== -->

    <!-- electronic_newsletter - start
		================================================== -->
    <!--@include('user.layouts.newsletter')-->
    <!-- electronic_newsletter - end
		================================================== -->
@stop

@section('jquery')
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url: "{!! URL::route('User.category.getData', ['chain' => $TPL['chain']] ) !!}",
            pageId:"{{ $TPL['page'] }}",
            CategoryList: {},
            CategoryInfo: {},
            CategoryTitle: '',
            CarouselList: {},
            page:1,
            cur_page: 1,
            page_total: 1,
            page_size: 1,
            ary_page: [1]
        },
        created() {
            // console.log(this.CategoryList);
            this.$nextTick(() => {
                this.getData();
                // $("select").niceSelect();
            });
            
        },
        updated(){
            vm.$nextTick(() => {
                
            });
        },
        methods:{
            getData: function(){
                
                try{
                    axios.post(this.url,{
                        pageId: this.pageId,
                        cur_page: this.cur_page
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            vm.CategoryList = response.data.CategoryList;
                            vm.CategoryInfo = response.data.CategoryInfo.data;
                            vm.CategoryTitle = response.data.CategoryTitle;
                            vm.CarouselList = response.data.CarouselList;
                            vm.ary_page = response.data.ary_page;
                            
                            if(!vm.CategoryInfo || vm.CategoryInfo.length <= 0){
                                vm.oops_show = true;
                                vm.cur_page = 1;
                                vm.page_total = 1;
                                $('.loading').hide();
                            }else{
                            	
                                vm.oops_show = false;
                                // 分頁
                                // 總頁數
                                vm.page_total = response.data.CategoryInfo.last_page;
                                // 一頁幾筆
                                vm.page_size = response.data.CategoryInfo.per_page;
                                
                                console.log(vm.cur_page);
                                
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
            changePage: function(page){
                var nowpage = this.cur_page + page;
                this.cur_page = nowpage;
                console.log(this.ary_page);
                this.getData();
                
            },
            gotoCategory: function(customize_id){
                window.location.href="{!! URL::route('User.view.category', ['chain' => $TPL['chain']] ) !!}?page="+customize_id;
            },
            gotoProducts: function(product_no){
                window.location.href="{!! URL::route('User.view.product', ['chain' => $TPL['chain']] ) !!}?product="+product_no;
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