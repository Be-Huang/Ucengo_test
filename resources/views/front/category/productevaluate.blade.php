@extends('front.template')

@section('content.main')
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="breadcrumb-wrap -back">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:history.go(-1)">商品評價</a></li>
        </ol>
    </nav>
    <div class="product-evaluate">
        <div class="evaluate">
            <div class="evaluate-icon" v-for="n in Math.round(average_rating)">
                <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
            </div>
            <div class="evaluate-icon" v-for="n in 5 - Math.round(average_rating)">
                <img src="{{ asset('front/images/icon_star_ghost.png') }}" alt="" class="evaluate-icon__img">
            </div>
            <span class="evaluate-text">@{{ average_rating | rating }}</span><span class="evaluate-text">(@{{ evaluate_count }}個評價)</span>
        </div>
        <div class="evaluate-range">
            <div class="row row-cols-3 row-cols-lg-3 g-3 g-lg-3">
                <div class="col">
                    <div class="evaluate-range__item" :class="rating == -99? 'evaluate-range__item_bind':''" @click="getData(-99,0)">ALL</div>
                </div>
                <div class="col">
                    <div class="evaluate-range__item" :class="rating == 5? 'evaluate-range__item_bind':''" @click="getData(5,0)">
                        <div class="evaluate">
                            <div class="evaluate-icon">
                                <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                            </div>
                            <div class="evaluate-icon">
                                <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                            </div>
                            <div class="evaluate-icon">
                                <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                            </div>
                            <div class="evaluate-icon">
                                <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                            </div>
                            <div class="evaluate-icon">
                                <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="evaluate-range__item" :class="rating == 4? 'evaluate-range__item_bind':''" @click="getData(4,0)">
                        <div class="evaluate">
                            <div class="evaluate-icon">
                                <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                            </div>
                            <div class="evaluate-icon">
                                <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                            </div>
                            <div class="evaluate-icon">
                                <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                            </div>
                            <div class="evaluate-icon">
                                <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="evaluate-range__item" :class="rating == 3? 'evaluate-range__item_bind':''" @click="getData(3,0)">
                        <div class="evaluate">
                            <div class="evaluate-icon">
                                <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                            </div>
                            <div class="evaluate-icon">
                                <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                            </div>
                            <div class="evaluate-icon">
                                <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="evaluate-range__item" :class="rating == 2? 'evaluate-range__item_bind':''" @click="getData(2,0)">
                        <div class="evaluate">
                            <div class="evaluate-icon">
                                <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                            </div>
                            <div class="evaluate-icon">
                                <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="evaluate-range__item" :class="rating == 1? 'evaluate-range__item_bind':''" @click="getData(1,0)">
                        <div class="evaluate">
                            <div class="evaluate-icon">
                                <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="evaluate-list">
            <div class="evaluate-list__item" v-for="(row,index) in product_review">
                <div class="user-info">
                    <div class="user-info__user">
                        <div class="user-img">
                            <img src="" alt="" class="user-img__img">
                        </div>
                        <div class="user-detail">
                            <p class="user-detail__name">@{{ row.member_name }}</p>
                            <span class="user-detail__date">@{{ row.review_time }}</span>
                        </div>
                    </div>
                    <div class="evaluate">
                        <div class="evaluate-icon" v-for="n in row.star_rating">
                            <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                        </div>
                        <div class="evaluate-icon" v-for="n in 5 - row.star_rating">
                            <img src="{{ asset('front/images/icon_star_ghost.png') }}" alt="" class="evaluate-icon__img">
                        </div>
                    </div>
                </div>
                <div class="user-feedback">
                    @{{ row.review }}
                </div>
                <div class="vendor-feedback" v-if="row.reply != null">
                    <p class="vendor-feedback__title">賣家回覆：</p>
                    <p class="vendor-feedback__text">@{{ row.reply }}</p>
                </div>
            </div>
            <div ref="loadTrigger" class="load-trigger"></div>
            <a class="evaluate-more" @click="getData(rating,cur_page)" v-if="total != Object.keys(product_review).length && total > 0">
                <span class="evaluate-more__text">更多評價 ></span>
            </a>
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
            url:"{!! URL::route('User.review.getInfo', ['chain' => $TPL['chain']] ) !!}",
            product: "{{ $TPL['product'] }}",
            product_review: {},
            evaluate_count: 0,
            average_rating: 0,
            rating: -99,
            page:1,
            cur_page: 1,
            page_total: 1,
            page_size: 1,
            total: 0,
            user: "{{ $BASE_TPL['user'] }}",
            second_tab: false,
            ary_secondTab: {},
            catogory:'',
            loading: false,         // 資料是否在載入
            rendering: false,       // 資料載入後，畫面是否正在套入
        },
        watch:{
        },
        created() {
            this.$nextTick(() => {

                this.getData(this.rating,0);
            });  
        },
        mounted() {
            this.setupObserver();
        },
        methods:{
            setupObserver() {
                if (this.observer) {
                    this.observer.disconnect();
                }
                
                this.observer = new IntersectionObserver((entries) => {
                    const entry = entries[0];
                    if (
                        entry.isIntersecting &&
                        !this.loading &&
                        !this.rendering // 渲染尚未完成也不觸發
                    ) {
                        
                        this.getData(this.rating,this.cur_page);
                        this.loading = true;
                    }
                });
            
                if (this.$refs.loadTrigger) {
                    this.observer.observe(this.$refs.loadTrigger);
                }
            },
            getData: function(rating,page){
                
                if (this.loading || this.rendering) return;
                
                if(this.rating != rating){
                    this.product_review = {};
                    this.total = 0;
                }
                
                this.rating = rating;
                this.cur_page = page + 1;
                
                try{
                    axios.post(this.url,{
                        product: this.product,
                        star_rating: this.rating,
                        cur_page: this.cur_page
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            for(var i = 0;i<Object.keys(response.data.list.data).length;i++){
                                
                                let product_review = vm.product_review;
                                vm.product_review = {};
                                
                                let keys = Object.keys(product_review);
                                let maxKey = keys.length > 0 ? Math.max(...keys) : -1;
                                
                                // 生成新的鍵並將新資料加入物件
                                let newKey = (maxKey + 1).toString(); // 新的鍵值
                                
                                response.data.list.data[i].review_time = moment(response.data.list.data[i].review_time).format('DD MMM YYYY');
                                product_review[newKey] = response.data.list.data[i]; // 將新資料加到物件中
                                
                                vm.product_review = product_review;
                            }
                            
                            vm.evaluate_count = response.data.evaluate_count;
                            vm.average_rating = response.data.average_rating;
                            vm.total = response.data.list.total;
                        }
                        
                        vm.loading = false;
                        vm.rendering = false;
                        
                    }).catch(function(e){
                        vm.loading = false;
                        vm.rendering = false;
                        
                        console.log(e);
                    })
                }catch(e){
                    vm.loading = false;
                    vm.rendering = false;
                    console.log(e);
                }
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
        },
        filters:{
            rating(star){
              var Star = parseFloat(star);
              var formattedStar = Star.toFixed(0);
              var formattedStars = parseFloat(formattedStar).toFixed(1);
              return formattedStars.toLocaleString('en-US');  /* 寫法二：轉為千分號*/ 
            }
        }
    });
</script>
@stop