@extends('front.template')

@section('content.main')
    <div class="marquee" v-show="Object.keys(Announcement).length > 0">
        <div class="marquee-container">
            <div class="marquee-content" ref="marqueeContent">
                <span v-for="(row, index) in Announcement" :key="index" style="padding-right: 100px; cursor:pointer" @click="gotoAnnouncement(row)">
                    @{{ row.title }}  
                </span>
            </div>
        </div>
    </div>

    @include('front.layouts.slider')
    <div class="row container-fluid mx-auto flex-column-reverse p-0 pt-2">
        <!-- CAROUSEL START -->
        <div class="swiper banner-swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide" v-for="(row,index) in CarouselList">
                    <a :href="row.link">
                        <img :src="row.src" alt="" class="swiper-slide__img">
                    </a>
                </div>
            </div>
            <!-- FEATURED START -->
            <div class="product">
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation" v-for="(row,index) in FeatruedList">
                        <button class="nav-link" :class="index ==0? 'active':''" id="pills-home-tab" data-bs-toggle="pill" :data-bs-target="'#featured_tab_'+index"
                            type="button" v-if="Object.keys(FeatruedInfo[index]).length > 0" role="tab" aria-controls="pills-home" aria-selected="true">
                            @{{ row.name }}
                        </button>
                    </li>
                </ul>
                <div class="tab-content" id="pills-tabContent" v-if="Object.keys(FeatruedList).length > 0">
                    <div class="tab-pane fade" v-for="(row,index) in FeatruedList" :class="index ==0? 'show active':''" :id="'featured_tab_'+index" role="tabpanel" :aria-labelledby="'featured_tab_'+index">
                        <div class="product-card d-flex overflow-auto -scrollable" v-if="Object.keys(FeatruedInfo[index]).length > 0">
                            <div class="col me-3" v-for="(rows,item) in FeatruedInfo[index]">
                                <a class="card" @click="gotoProducts(rows.product_no)">
                                    <ul class="product_label ul_li clearfix" v-if="rows.period != -99">
                                        <li>@{{ rows.period }}期</li>
                                    </ul>
                                    <div class="card-img">
                                        <img :src="rows.src" class="card-img-top" alt="...">
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title">@{{ rows.name }}</h5>
                                        <p class="card-text" v-if="rows.period != -99">
                                            @{{ rows.period_price | currency }} @{{ rows.symbol }}
                                        </p>
                                        <p class="card-text" v-else>
                                            @{{ rows.discounted_price | currency }} @{{ rows.symbol }}
                                        </p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="product">
                <div class="product-title">
                    <div class="product-title__icon">
                        <img src="{{ asset('front/images/icon_union.png') }}"  alt="" class="icon-img">
                    </div>
                    <h3 class="product-title__text">@{{ CategoryTitle[0] }}</h3>
                </div>
                <div class="product-card -scrollable">
                    <div class="col me-3" v-for="(rows,item) in CategoryInfo[0]">
                        <div class="card" @click="gotoProducts(rows.product_no)">
                            <div class="card-img">
                                <img :src="rows.src" class="card-img-top" alt="...">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">@{{ rows.products_name }}</h5>
                                <p class="card-text" v-if="rows.period != -99">
                                    @{{ rows.period_price | currency }} @{{ rows.symbol }}
                                </p>
                                <p class="card-text" v-else>
                                    @{{ rows.discounted_price | currency }} @{{ rows.symbol }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="banner" v-show="BannerInfo.is_life == 1">
                <img :src="BannerInfo.src" class="banner__img"/>
            </div>
            <div class="product" v-if="Object.keys(CategoryTitle).length > 1 && index > 0" v-for="(row,index) in CategoryTitle">
                <div class="product-title">
                    <div class="product-title__icon">
                        <img src="{{ asset('front/images/icon_union.png') }}" alt="" class="icon-img">
                    </div>
                    <h3 class="product-title__text">@{{ CategoryTitle[index] }}</h3>
                </div>
                <div class="product-card -scrollable">
                    <div class="col me-3" v-for="(rows,item) in CategoryInfo[index]">
                        <div class="card" @click="gotoProducts(rows.product_no)">
                            <div class="card-img">
                                <img :src="rows.src" class="card-img-top" alt="...">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">@{{ rows.products_name }}</h5>
                                <p class="card-text" v-if="rows.period != -99">
                                    @{{ rows.period_price | currency }} @{{ rows.symbol }}
                                </p>
                                <p class="card-text" v-else>
                                    @{{ rows.discounted_price | currency }} @{{ rows.symbol }}
                                </p>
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
            url: "{!! URL::route('User.index.getData', ['chain' => $TPL['chain'] ] ) !!}",
            CategoryList: @json($BASE_TPL['CategoryList']),
            CategoryInfo: {},
            CategoryTitle: {},
            CarouselList: {},
            FeatruedList: {},
            FeatruedInfo: {},
            BannerInfo: {},
            Announcement: {},
            second_tab: false,
            ary_secondTab: {},
            catogory:''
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
                            // vm.CategoryList = response.data.CategoryList;
                            vm.CategoryInfo = response.data.CategoryInfo;
                            vm.CategoryTitle = response.data.CategoryTitle;
                            vm.CarouselList = response.data.CarouselList;
                            vm.FeatruedList = response.data.FeatruedList;
                            vm.FeatruedInfo = response.data.FeatruedInfo;
                            vm.BannerInfo = response.data.BannerInfo;
                            vm.Announcement = response.data.Announcement;
                            
                            // 確保 Vue 完成 DOM 渲染後執行
                            vm.$nextTick(() => {
                                const marqueeContent = vm.$refs.marqueeContent;
                                // const iconImg = vm.$refs.iconImg;
                            
                                // 檢查 ref 是否正確引用 DOM 元素
                                if (!marqueeContent ) {
                                    console.error("marqueeContent 或 iconImg ref 沒有正確引用！");
                                    return;
                                }
                        
                                // 獲取容器寬度和圖片寬度
                                const containerWidth = marqueeContent.parentElement.offsetWidth;
                                const contentWidth = marqueeContent.offsetWidth;
                                const iconWidth = 0;
                            
                                // 讓跑馬燈從圖片的右側開始
                                let currentLeft = containerWidth + iconWidth;
                            
                                // 控制跑馬燈的移動速度
                                const speed = 1; // 每次移動的像素
                                const interval = 16; // 每16毫秒更新一次
                        
                                let isPaused = false;
                                let animationId = null;
                            
                                function animate() {
                                    if (!isPaused) {
                                        currentLeft -= speed;
                                        if (currentLeft + contentWidth < 0) {
                                            currentLeft = containerWidth;
                                        }
                                        marqueeContent.style.transform = `translateX(${currentLeft}px)`;
                                    }
                            
                                    animationId = requestAnimationFrame(animate);
                                }
                            
                                // 啟動動畫
                                animationId = requestAnimationFrame(animate);
                            
                                // 滑鼠進入：暫停動畫
                                marqueeContent.addEventListener('mouseenter', () => {
                                    isPaused = true;
                                });
                            
                                // 滑鼠離開：恢復動畫
                                marqueeContent.addEventListener('mouseleave', () => {
                                    isPaused = false;
                                });
                            });
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            },
            gotoAnnouncement: function(row){
                console.log(row);
                
                Swal.fire({
                    title: '公告內容',
                    html: `
                        <style>
                            .swal2-html-container {
                                overflow-x: hidden;
                                text-align: left;
                            }
                            .form-group {
                                margin-bottom: 12px;
                            }
                            .form-label {
                                display: inline-block;
                                width: 60px;
                                font-weight: bold;
                            }
                            .form-input {
                                width: calc(100% - 70px);
                                white-space: nowrap;
                                overflow-x: auto;
                                box-sizing: border-box;
                                font-size: 14px;
                                border: 1px solid #ccc;
                                border-radius: 4px;
                                vertical-align: middle;
                                border: none;
                                margin-top: 15px;
                            }
                            .form-textarea {
                                width: calc(100% - 70px);
                                overflow-x: auto;
                                box-sizing: border-box;
                                padding: 6px;
                                font-size: 14px;
                                border: 1px solid #ccc;
                                border-radius: 4px;
                                height: 100px;
                                vertical-align: middle;
                                resize: none;
                                border: none;
                            }
                        </style>
                        <div class="form-group">
                            <label class="form-label">標題</label>
                            <textarea class="form-input" disabled>${row.title}</textarea>
                        </div>
                
                        <div class="form-group">
                            <label class="form-label">內容</label>
                            <textarea class="form-textarea" disabled>${row.content}</textarea>
                        </div>
                    `,
                    confirmButtonText: '關閉',
                    width: 500
                });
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