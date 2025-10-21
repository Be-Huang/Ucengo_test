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
            <div class="electronic_product_group clearfix">
                <ul class="electronic_tabs_nav nav">
                    <li v-for="(row,index) in FeatruedList">
                        <a :class="index ==0? 'active':''" data-toggle="tab" :href="'#featured_tab_'+index">@{{ row.name }}</a>
                    </li>
                </ul>
                <div class="tab-content" v-if="Object.keys(FeatruedList).length > 0">
                    <div v-for="(row,index) in FeatruedList" :id="'featured_tab_'+index" class="tab-pane fade" :class="index ==0? 'active':''">
                        <ul class="electronic_product_columns ul_li has_4columns clearfix" v-if="Object.keys(FeatruedInfo[index]).length > 0">
                            <li v-for="(rows,item) in FeatruedInfo[index]">
                                <div class="electronic_product_item">
                                    <ul class="product_label ul_li clearfix" v-if="rows.period != -99">
                                        <li>@{{ rows.period }}期</li>
                                    </ul>
                                    <div class="item_image">
                                        <img :src="rows.src" alt="image_not_found" />
                                    </div>
                                    <div class="item_content">
                                        <div class="item_title">
                                            @{{ rows.name }}
                                        </div>
                                        <div class="d-flex align-items-center" v-if="rows.period != -99">
                                            <span class="item_price d-block">月付</span>
                                            <h4 class="mb-0 px-2">@{{ rows.period_price | currency }} @{{ rows.symbol }}</h4>
                                        </div>
                                        <div class="d-flex align-items-center" v-else>
                                            <span class="item_price d-block">直購</span>
                                            <h4 class="mb-0 px-2">@{{ rows.discounted_price | currency }} @{{ rows.symbol }}</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="abtn_wrap text-center clearfix mt-2">
                                    <a @click="gotoProducts(rows.product_no)" class="custom_btn btn_border border_electronic">立即購買</a>
                                </div>
                            </li>
                        </ul>
                        <!-- no product available START -->
                        <div class="no-product" v-if="Object.keys(FeatruedInfo[index]).length == 0">
                            <img class="w-100" src="{{ asset('assets/images/no-product.svg') }}" alt="">
                            <div class="font-weight-bold pt-2">沒有商品</div>
                        </div>
                        <!-- no product available END -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- product_section - end
        ================================================== -->
        
    <!-- product_section - start
        ================================================== -->
    <section class="product_section mb_50 clearfix" v-if="Object.keys(CategoryTitle).length > 0">
        <div class="container maxw_1600">
            <div class="electronic_section_title clearfix">
                <div class="row align-items-center justify-content-lg-between">
                    <div class="col-lg-3">
                        <h2 class="title_text mb-0" data-bg-color="#ffc67b">
                            <span data-bg-color="#F88600"><i class="fal fa-plug"></i></span>
                            <div class="text-nowrap">@{{ CategoryTitle[0] }}</div>
                        </h2>
                    </div>
                </div>
            </div>
        
            <div class="electronic_content_container">
                <div id="tvvideo_tab" class="tab-pane active">
                    <ul class="electronic_product_columns ul_li has_5columns mb_50 clearfix">
                        <li v-for="(rows,item) in CategoryInfo[0]">
                            <div class="electronic_product_item">
                                <ul class="product_label ul_li clearfix" v-if="rows.period != -99">
                                    <li>@{{ rows.period }}期</li>
                                </ul>
                                <div class="item_image">
                                    <img :src="rows.src" alt="image_not_found" />
                                </div>
                                <div class="item_content">
                                    <div class="item_title">
                                        @{{ rows.products_name }}
                                    </div>
                                    <div class="d-flex align-items-center" v-if="rows.period != -99">
                                        <span class="item_price d-block">月付</span>
                                        <h4 class="mb-0 px-2">@{{ rows.period_price | currency }} @{{ rows.symbol }}</h4>
                                    </div>
                                    <div class="d-flex align-items-center" v-else>
                                        <span class="item_price d-block">直購</span>
                                        <h4 class="mb-0 px-2">@{{ rows.discounted_price | currency }} @{{ rows.symbol }}</h4>
                                    </div>
                                </div>
                            </div>
            
                            <div class="abtn_wrap text-center clearfix mt-2">
                                <a @click="gotoProducts(rows.product_no)" class="custom_btn btn_border border_electronic">立即購買</a>
                            </div>
                        </li>
                    </ul>
                    <!-- no product available START -->
                    <div class="no-product" v-if="Object.keys(CategoryInfo[0]).length == 0">
                        <img class="w-100" src="{{ asset('assets/images/no-product.svg') }}" alt="">
                        <div class="font-weight-bold pt-2">沒有商品</div>
                    </div>
                    <!-- no product available END -->
                </div>
            </div>
        </div>
    </section>
    <!-- product_section - end
        ================================================== -->
    
    <!-- advertisement_section - start
        ================================================== -->
    <div class="advertisement_section mb_50 clearfix">
        <div class="container maxw_1600">
            <img :src="BannerInfo.src" />
        </div>
    </div>
    <!-- advertisement_section - end
        ================================================== -->
        
    <!-- product_section - start
        ================================================== -->
    <section class="product_section mb_50 clearfix" v-if="Object.keys(CategoryTitle).length > 1 && index > 0" v-for="(row,index) in CategoryTitle">
        <div class="container maxw_1600">
            <div class="electronic_section_title clearfix">
                <div class="row align-items-center justify-content-lg-between">
                    <div class="col-lg-3">
                        <h2 class="title_text mb-0" data-bg-color="#ffc67b">
                            <span data-bg-color="#F88600"><i class="fal fa-plug"></i></span>
                            <div class="text-nowrap">@{{ row }}</div>
                        </h2>
                    </div>
                </div>
            </div>
        
            <div class="electronic_content_container" v-if="Object.keys(CategoryInfo[index]).length > 0">
                <div id="tvvideo_tab" class="tab-pane active">
                    <ul class="electronic_product_columns ul_li has_5columns mb_50 clearfix">
                        <li v-for="(rows,item) in CategoryInfo[index]">
                            <div class="electronic_product_item">
                                <ul class="product_label ul_li clearfix" v-if="rows.period != -99">
                                    <li>@{{ rows.period }}期</li>
                                </ul>
                                <div class="item_image">
                                    <img :src="rows.src" alt="image_not_found" />
                                </div>
                                <div class="item_content">
                                    <div class="item_title">
                                        @{{ rows.products_name }}
                                    </div>
                                    <div class="d-flex align-items-center" v-if="rows.period != -99">
                                        <span class="item_price d-block">月付</span>
                                        <h4 class="mb-0 px-2">@{{ rows.period_price | currency }} @{{ rows.symbol }}</h4>
                                    </div>
                                    <div class="d-flex align-items-center" v-else>
                                        <span class="item_price d-block">直購</span>
                                        <h4 class="mb-0 px-2">@{{ rows.discounted_price | currency }} @{{ rows.symbol }}</h4>
                                    </div>
                                </div>
                            </div>
            
                            <div class="abtn_wrap text-center clearfix mt-2">
                                <a @click="gotoProducts(rows.product_no)" class="custom_btn btn_border border_electronic">立即購買</a>
                            </div>
                        </li>
                    </ul>
                    <!-- no product available START -->
                    <div class="no-product"  v-if="Object.keys(CategoryInfo[index]).length == 0">
                        <img class="w-100" src="{{ asset('assets/images/no-product.svg') }}" alt="">
                        <div class="font-weight-bold pt-2">沒有商品</div>
                    </div>
                    <!-- no product available END -->
                </div>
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
            url: "{!! URL::route('User.index.getData', ['chain' => $TPL['chain'] ] ) !!}",
            CategoryList: {},
            CategoryInfo: {},
            CategoryTitle: {},
            CarouselList: {},
            FeatruedList: {},
            FeatruedInfo: {},
            BannerInfo: {},
        },
        created() {
            // console.log(this.CategoryList);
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
                            vm.CategoryList = response.data.CategoryList;
                            vm.CategoryInfo = response.data.CategoryInfo;
                            vm.CategoryTitle = response.data.CategoryTitle;
                            vm.CarouselList = response.data.CarouselList;
                            vm.FeatruedList = response.data.FeatruedList;
                            vm.FeatruedInfo = response.data.FeatruedInfo;
                            vm.BannerInfo = response.data.BannerInfo;
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            },
            gotoCategory: function(customize_id){
                window.location.href="{!! URL::route('User.view.category', ['chain' => $TPL['chain'] ] ) !!}?page="+customize_id;
            },
            gotoProducts: function(product_no){console.log(product_no);
                window.location.href="{!! URL::route('User.view.product', ['chain' => $TPL['chain'] ] ) !!}?product="+product_no;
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