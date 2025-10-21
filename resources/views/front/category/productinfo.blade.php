@extends('front.template')

@section('content.main')

    @include('front.layouts.slider')
    
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="breadcrumb-wrap">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{!! URL::route('User.view.index', ['chain' => $TPL['chain'] ] ) !!}">首頁</a></li>
            <li class="breadcrumb-item" aria-current="page">@{{ info.category_name }}</li>
            <li class="breadcrumb-item active" aria-current="page">@{{ info.product_name }}</li>
        </ol>
    </nav>
    <div class="swiper productSwiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide" v-for="(row,index) in ary_image">
                <img :src="row.image" alt="" class="swiper-slide__img">
            </div>
        </div>
        <div class="swiper-pagination-wrap">
            <div class="swiper-pagination"></div>
        </div>
    </div>
    <div class="product-detail">
        <div class="product-info">
            <h3 class="product-info__title">@{{ info.product_name }}</h3>
            <h6 class="product-info__price" v-if="price_key != -99">
                月付 <p class="price-text">@{{ periodData.monthly_pay | currency }} *@{{ periodData.period }}期</p>
                <p>(總額 @{{ info._price | currency }})</p>
            </h6>
            <h6 class="product-info__price" v-else>
                <p class="price-text">@{{ info._price | currency }} @{{ info.symbol }}</p>
                <p class="price-txt" v-if="info.original_price != info._price">@{{ info.original_price | currency }} @{{ info.symbol }}</p>
            </h6>
            <div class="evaluate">
                <div class="evaluate-icon">
                    <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                </div>
                <span class="evaluate-text">@{{ average_rating | rating }}</span><span class="evaluate-text">(@{{ evaluate_count }})</span>
            </div>
        </div>
        <div class="product-function">
            <div class="product-function__spec" v-if="Object.keys(ary_period).length > 0">
                <p class="spec-title">付款選擇</p>
                <ul class="spec-list">
                    <li class="spec-list__item active" v-if="info.direct_purchase">
                        <span class="item-text">直購</span>
                    </li>
                    <li class="spec-list__item active" v-for="(option,index) in ary_period" :value="index">
                        <span class="item-text">@{{ option.period }}期</span>
                    </li>
                </ul>
            </div>
            <div class="product-function__spec" v-for="(row,index) in ary_attribute">
                <p class="spec-title">@{{ ary_attribute[index].name }}</p>
                <ul class="spec-list">
                    <li class="spec-list__item" :class="option.id == row.attrd_id? 'active':''" v-for="(option,indexs) in ary_Detail[index]" @click="changeAttr(option.id,index)">
                        <span class="item-text">@{{ option.attrd_name }}</span>
                    </li>
                </ul>
            </div>
            <div class="product-function__spec">
                <p class="spec-title">數量</p>
                <div class="spec-count">
                    <button class="spec-count__btn -minus" type="button" @click="checkQuantity('minus')">
                        <i class="fa-solid fa-minus"></i>
                    </button>
                    <div class="spec-count__count">
                        <span class="count-text">@{{ quantity }}</span>
                    </div>
                    <button class="spec-count__btn -plus" type="button" @click="checkQuantity('plus')">
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </div>
            </div>
            <div class="product-function__btn-group">
                <div id="nostock" class="alert alert-danger" role="alert" v-if="info.stock <= 0">
    			    <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    	            庫存不足！非常抱歉，目前無法訂購
    			</div>
    			<div id="alert" class="alert alert-danger" role="alert" style="display: none">
    			    <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    			    選擇不完全，無法下單！
    			</div>
    			<div id="error" class="alert alert-danger" role="alert" style="display: none">
    			    <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    			    發生錯誤，無法下單！
    			</div>
                <a class="btn btn-secondary" @click="addcart(1)" v-if="info.stock > 0">加入購物車</a>
                <a class="btn btn-primary" @click="addcart(2)" v-if="info.stock > 0">立即購買</a>
            </div>
        </div>
    </div>
    <div class="product-promo">
        <ul class="promo-list">
            <li class="promo-list__item" v-if="Object.keys(ary_delivery).length > 0 && parseFloat(ary_delivery.free_shipping) > 0">
                <span class="item-title">
                    累積滿 <b>@{{ ary_delivery.free_shipping | currency }}</b> <b>@{{ ary_delivery.symbol }}</b> 免運
                </span>
            </li>
            <li class="promo-list__item" v-if="Object.keys(ary_discount).length > 0">
                <span class="item-title" v-if="ary_discount.type == 1">
                    滿 <b>@{{ ary_discount.minimum_purchase | currency }}</b> <b>@{{ ary_discount.symbol }}</b> 可享折扣 <b>@{{ ary_discount.discount | currency }}</b> <b>@{{ ary_discount.symbol }}</b>
                </span>
                <span class="item-title" v-else-if="ary_discount.type == 2">
                    <b>@{{ info.category_name }}</b> 滿 <b>@{{ ary_discount.minimum_purchase | currency }}</b> <b>@{{ ary_discount.symbol }}</b> 可享折扣 <b>@{{ ary_discount.discount | currency }}</b> <b>@{{ ary_discount.symbol }}</b>
                </span>
            </li>
            <li class="promo-list__item" v-if="Object.keys(ary_coupon).length > 0 && ary_coupon.redeemable_times > ary_coupon.redeemed_times">
                <span class="item-title" v-if="ary_coupon.type == 1">
                    使用折扣碼 <b>@{{ ary_coupon.code }}</b> 可享折扣 <b>@{{ ary_coupon.amount | currency }}</b> <b>@{{ ary_coupon.symbol }}</b>
                </span>
                <span class="item-title" v-else-if="ary_coupon.type == 2">
                    <b>@{{ info.category_name }}</b> 使用折扣碼 <b>@{{ ary_coupon.code }}</b> 可享折扣 <b>@{{ ary_coupon.amount | currency }}</b> <b>@{{ ary_coupon.symbol }}</b>
                </span>
                <span class="item-title" v-else-if="ary_coupon.type == 3">
                    <b>@{{ info.product_name }}</b> 使用折扣碼 <b>@{{ ary_coupon.code }}</b> 可享折扣 <b>@{{ ary_coupon.amount | currency }}</b> <b>@{{ ary_coupon.symbol }}</b>
                </span>
            </li>
        </ul>
        <ul class="promo-tag">
            <li class="promo-tag__item" v-for="(row,index) in ary_tag">
                <a href="#" class="item-title" @click="search_tag(row)">＃@{{ row }}</a>
            </li>
        </ul>
    </div>
    <div class="product">
        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home"
                  type="button" role="tab" aria-controls="pills-home" aria-selected="true">商品介紹</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-info-tab" data-bs-toggle="pill" data-bs-target="#pills-info"
                  type="button" role="tab" aria-controls="pills-info" aria-selected="false">購物須知</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile"
                  type="button" role="tab" aria-controls="pills-profile" aria-selected="false">商品評價</button>
            </li>
        </ul>
        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                <div class="product-editor contents">
                  
                </div>
            </div>
            <div class="tab-pane fade" id="pills-info" role="tabpanel" aria-labelledby="pills-info-tab">
                <div class="product-editor shoppingGuidelines">
                  
                </div>
            </div>
            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                <div class="product-evaluate">
                    <div class="evaluate">
                        <div class="evaluate-icon" v-for="n in average_rating">
                            <img src="{{ asset('front/images/icon_star.png') }}" alt="" class="evaluate-icon__img">
                        </div>
                        <div class="evaluate-icon" v-for="n in 5 - average_rating">
                            <img src="{{ asset('front/images/icon_star_ghost.png') }}" alt="" class="evaluate-icon__img">
                        </div>
                        <span class="evaluate-text">@{{ average_rating | rating }}</span><span class="evaluate-text">(@{{ evaluate_count }}個評價)</span>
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
                        </div>
                    </div>
                    <a class="evaluate-more" @click="getEvaluate()" v-if="evaluate_count > 0">
                        <span class="evaluate-more__text">更多評價 ></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="product">
        <div class="product-title">
            <div class="product-title__icon">
                <img src="{{ asset('front/images/icon_union_red.png') }}" alt="" class="icon-img">
            </div>
            <h3 class="product-title__text">相關商品</h3>
        </div>
        <div class="product-card -scrollable">
            <div class="col me-3" v-for="(row,index) in relatedProducts" @click="gotoProducts(row.product_no)">
                <div class="card">
                    <div class="card-img">
                        <img :src=row.src class="card-img-top" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">@{{ row.products_name }}</h5>
                        <p class="card-text">@{{ row.price | currency }} @{{ row.symbol }}</p>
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
            url: "{!! URL::route('User.product.getInfo', ['chain' => $TPL['chain']] ) !!}",
            getAttrUrl: "{!! URL::route('User.product.getDataByAttrId', ['chain' => $TPL['chain']] ) !!}",
            addcartUrl: "{!! URL::route('User.cart.addCart', ['chain' => $TPL['chain']] ) !!}",
            product: "{{ $TPL['product'] }}",
            info: {},
            ary_image: {},
            ary_period: {},
            ary_attr: {},
            ary_attribute: {},
            ary_Detail: {},
            ary_attrDetail: {},
            ary_combination: {},
            ary_delivery: {},
            ary_discount: {},
            ary_coupon: {},
            ary_tag: {},
            CategoryList: @json($BASE_TPL['CategoryList']),
            periodList: {},
            periodData: {},
            product_attr: {},
            product_review: {},
            relatedProducts: {},
            price_key: -99,
            quantity: 1,
            evaluate_count: 0,
            average_rating: 0,
            total: 0,
            user: "{{ $BASE_TPL['user'] }}",
            second_tab: false,
            ary_secondTab: {},
            catogory: '',
            CategoryTitle: ''
        },
        watch:{
        },
        created() {
            
            this.$nextTick(() => {
                
                this.getData();
            });  
        },
        methods:{
            getData: function(){
                
                try{
                    axios.post(this.url,{
                        product: this.product,
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            vm.info = response.data.Info;
                            vm.ary_image = response.data.ary_image;
                            vm.ary_period = response.data.ary_period;
                            vm.ary_attr = response.data.ary_attr;
                            vm.ary_combination = response.data.combination;
                            vm.product_attr = response.data.product_attr;
                            vm.ary_tag = JSON.parse(response.data.Info.tag);
                            vm.ary_delivery = response.data.ary_delivery;
                            vm.ary_discount = response.data.ary_discount;
                            vm.ary_coupon = response.data.ary_coupon;
                            vm.product_review = response.data.product_review.data;
                            vm.evaluate_count = response.data.evaluate_count;
                            vm.average_rating = Math.round(response.data.average_rating);
                            vm.relatedProducts = response.data.relatedProducts;
                            vm.CategoryTitle = response.data.Info.category_Detailname;
                            
                            if(vm.CategoryTitle != ''){
                                vm.second_tab = true;
                                
                                for(var i=0;i<Object.keys(vm.CategoryList).length;i++){
                                    
                                    if(vm.CategoryList[i].id == vm.info.category_id){
                                        vm.gotoCategory(vm.CategoryList[i]);
                                    }
                                }
                            }
                            
                            for(var i=0;i<Object.keys(vm.product_review).length;i++){
                                vm.product_review[i].review_time = moment(vm.product_review[i].review_time).format('DD MMM YYYY');
                            }
                            
                            vm.info._price = 0;
                            vm.info.pc_id = 0;
                            
                            if(vm.price_key != -99){
                                vm.changePrice(0);
                            }else{
                                vm.changePrice(-99);
                            }
                            
                            vm.info.firstAttr = false;
                            
                            if(Object.keys(response.data.combination).length >0){
                            
                                vm.setAttributes(response.data.product_attr);
                            }
                            
                            vm.info.direct_purchase = false;
                            
                            var payment_type = JSON.parse(response.data.Info.payment_type);
                            
                            for(var i=0; i< Object.keys(payment_type).length; i++){
                				if(payment_type[i] == 2){
                				    vm.info.direct_purchase = true;
                				}
                			}
                			
                			if(vm.info.direct_purchase == false){
                			    vm.price_key = 0;
                			}
                			
                			$('.contents').html(vm.info.contents);
                			$('.shoppingGuidelines').html(vm.info.shoppingGuidelines);
                			
                        }else if(!response.data.status){
                            window.location.href="{!! URL::route('User.view.index', ['chain' => $TPL['chain']] ) !!}";
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            },
            setAttributes: function(product_attr){
                var key = 0;
                            
                var ary_attribute = vm.ary_attribute;
                vm.ary_attribute = {};
                
                for(var i= Object.keys(vm.ary_attr).length-1; i >=0;i--){
                    for(var a=0; a< Object.keys(product_attr).length; a++){
                                    
                        if(vm.ary_attr[i].id == product_attr[a].attr_id){
                            ary_attribute[key] = {};
                            ary_attribute[key].attr_id = product_attr[a].attr_id;
                            ary_attribute[key].name = product_attr[a].attr_name;
                            ary_attribute[key].attrd_id = -99;
                                        
                            key ++;
                            vm.ary_attr.splice(i,1);
                            break; // 如果找到符合條件的元素，就跳出內層迴圈
                        }
                            
                    }
                }
                
                //規格重新排序
                const dataArray = Object.keys(ary_attribute).map(key => ary_attribute[key]);
                const sortedDataArray = dataArray.sort((a, b) => a.attr_id - b.attr_id);
                const sortedData = sortedDataArray.reduce((result, item, index) => {
                  result[index] = item;
                  return result;
                }, {});
                
                ary_attribute = sortedData;
                
                key = 0;
                var requests = [];
                
                for(var i=0; i<Object.keys(ary_attribute).length; i++){
                    var attr_id = ary_attribute[i].attr_id;
                    console.log(attr_id);
                    var request = axios.post(vm.getAttrUrl, { attr_id: attr_id });
                    requests.push(request);
                }
                
                Promise.all(requests)
                .then(function (responses) { 
                    
                    for (var i = 0; i < responses.length; i++) {
                        var response = responses[i];
                        var ary_attrDetail = response.data.ary_attrDetail;  
                        
                        Vue.set(vm.ary_attrDetail, i, ary_attrDetail);
                    }
                    vm.ary_attribute = ary_attribute;
                    
                    vm.setAttrDetail(product_attr);
                })
                .catch(function (error) {
                    console.log(error);
                });  
                
            },
            setAttrDetail: function(product_attr){
                var key = 0;
                var k=0;
                var ary_Detail = vm.ary_Detail;
                vm.ary_Detail = {};
                
                const result = {};
                
                // 先按照 attr_id 由小到大排序
                product_attr.sort((a, b) => a.attr_id - b.attr_id);
                
                let currentKey = 0;
                let currentAttrId = product_attr[0].attr_id;
                
                // 將排序後的物件按照 attr_id 分組
                for (const item of product_attr) {
                    if (item.attr_id !== currentAttrId) {
                        currentKey++;
                        currentAttrId = item.attr_id;
                    }
                    
                    if (!result.hasOwnProperty(currentKey)) {
                        result[currentKey] = [];
                    }
                      
                    result[currentKey].push(item);
                }
                
                Object.keys(result).forEach((resultKey) => {
                    const resultArr = result[resultKey];  
                    Object.keys(vm.ary_attrDetail).forEach((dataKey) => { 
                        vm.ary_attrDetail[dataKey] = vm.ary_attrDetail[dataKey].filter(
                          (item) => !resultArr.some((resultItem) => resultItem.attrd_id === item.id)
                        );
                    });
                });
                
                vm.ary_Detail = result;
                
                for(var i=0; i< Object.keys(vm.ary_attribute).length; i++){
                    
                    vm.ary_attribute[i].attrd_id = vm.ary_Detail[i][0].id;
                    vm.changeAttr(vm.ary_attribute[i].attrd_id,i);
                }
                
            },
            changeAttr: function(option_id,index){ 
                console.log('option_id',option_id); console.log('index',index);
                this.ary_attribute[index].attrd_id = option_id;
                
                var attrd_id = option_id;
                
                this.periodList = {};
                
                $('#alert').hide();
                $('#error').hide();
                $('.btn').show();
                
                var attr_length = Object.keys(this.ary_attribute).length;
                
                var key = 0;
               
                if(index == 0){
                    
                    if(attrd_id != -99 ){
                        
                        this.info.firstAttr = true;
                        
                        if(attr_length > 1){
                            
                            var key = 0;
                            var k=0;
                            var ary_Detail = this.ary_Detail;
                            this.ary_Detail = {};
                            
                            var product_attr = this.product_attr;
                            
                            const result = {};
                            
                            // 先按照 attr_id 由小到大排序
                            product_attr.sort((a, b) => a.attr_id - b.attr_id);
                            
                            let currentKey = 0;
                            let currentAttrId = product_attr[0].attr_id;
                            
                            // 將排序後的物件按照 attr_id 分組
                            for (const item of product_attr) {
                                if (item.attr_id !== currentAttrId) {
                                    currentKey++;
                                    currentAttrId = item.attr_id;
                                }
                                
                                if (!result.hasOwnProperty(currentKey)) {
                                    result[currentKey] = [];
                                }
                                  
                                result[currentKey].push(item);
                            }
                
                            Object.keys(result).forEach((resultKey) => {
                                const resultArr = result[resultKey];
                                Object.keys(this.ary_attrDetail).forEach((dataKey) => {
                                    this.ary_attrDetail[dataKey] = this.ary_attrDetail[dataKey].filter(
                                      (item) => !resultArr.some((resultItem) => resultItem.attrd_id === item.id)
                                    );
                                });
                            });
                            
                            this.ary_Detail = result;
                            
                            var ary_combination = this.ary_combination;
                            var secondAttr = this.ary_Detail[1];
                            
                            for(var i=0; i<Object.keys(ary_combination).length; i++){
                                
                                if(ary_combination[i].pa_id1 == attrd_id && ary_combination[i].is_life == 0){ 
                                    
                                    for(var k=0; k<Object.keys(secondAttr).length; k++){
                                        if(ary_combination[i].pa_id2 == secondAttr[k].id){  
                                            this.ary_Detail[1].splice(k,1);
                                            break;
                                        }
                                    }
                                }
                            }
                            
                            if(this.ary_attribute[1].attrd_id == -99){
                                
                                this.info.stock = -99;
                                
                            }else{
                                
                                this.changePrice(this.period_key);
                            }
                            
                        }else{
                            
                            var ary_combination = this.ary_combination;
                            var pa_id1 = this.ary_attribute[0].attrd_id;
                            var pa_id2 = -99;
                            var period_length = Object.keys(this.ary_period).length;
                            
                            for(var i=0; i<Object.keys(ary_combination).length; i++){
                                
                                if((pa_id1 == ary_combination[i].pa_id1 && pa_id2 == ary_combination[i].pa_id2) || (pa_id1 == ary_combination[i].pa_id2 && pa_id2 == ary_combination[i].pa_id1)){
                                    
                                    if(ary_combination[i].type == 1){
                                        var difference = ary_combination[i].difference;
                                    }else{
                                        var difference = Math.round((parseFloat(this.info.discounted_price)/100) * parseFloat(ary_combination[i].difference));
                                    }
                                    
                                    this.info._price = parseFloat(this.info.discounted_price) + parseFloat(difference);
                                    this.info.original_price = parseFloat(this.info.price) + parseFloat(difference); //原始售價
                                    
                                    if(pa_id1 != -99 && pa_id2 == -99){ 
                                        
                                        for(var k=0; k<period_length; k++){
                                            
                                            var periodData = JSON.parse(this.ary_period[k].jsonData);
                                            
                                            for(var a=0; a<Object.keys(periodData).length; a++){
                                                        
                                                var json = JSON.parse(periodData[a]);
                                                        
                                                if(json['combination'] == ary_combination[i].id ){ 
                                                            
                                                    var list = [];
                                                    list.period = this.ary_period[k].period;
                                                    list.down_payment = json['down_payment'];
                                                    list.monthly_pay = json['monthly_pay'];
                                                    list.total = json['total'];
                                                    list.interest = this.ary_period[k].interest;
                                                    list.interest_type = this.ary_period[k].interest_type;
                                                            
                                                    Vue.set(this.periodList, key, list);
                                                    
                                                    key ++;
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                            
                            this.changePrice(this.period_key);
                        }
                    }else{
                        this.info.firstAttr = false;
                        // this.ary_attribute[1].attrd_id = -99;
                        this.info.stock = -99;
                    }
                    
                    this.quantity = 1;
                    this.changePrice(this.period_key);
                    
                }else{
                    
                    var ary_combination = this.ary_combination;
                    var pa_id1 = this.ary_attribute[0].attrd_id;
                    var pa_id2 = this.ary_attribute[1].attrd_id;
                    var period_length = Object.keys(this.ary_period).length;
                    
                    for(var i=0; i<Object.keys(ary_combination).length; i++){
                        
                        if((pa_id1 == ary_combination[i].pa_id1 && pa_id2 == ary_combination[i].pa_id2) || (pa_id1 == ary_combination[i].pa_id2 && pa_id2 == ary_combination[i].pa_id1)){
                            
                            if(ary_combination[i].type == 1){
                                var difference = ary_combination[i].difference;
                            }else{
                                var difference = Math.round((parseFloat(this.info.discounted_price)/100) * parseFloat(ary_combination[i].difference));
                            }
                            
                            this.info._price = parseFloat(this.info.discounted_price) + parseFloat(difference);
                            this.info.original_price = parseFloat(this.info.price) + parseFloat(difference); //原始售價
                            
                            if(pa_id1 != -99 && pa_id2 != -99){ 
                                
                                for(var k=0; k<period_length; k++){
                                    
                                    var periodData = JSON.parse(this.ary_period[k].jsonData);
                                    
                                    for(var a=0; a<Object.keys(periodData).length; a++){
                                                
                                        var json = JSON.parse(periodData[a]);
                                                
                                        if(json['combination'] == ary_combination[i].id ){ 
                                                    
                                            var list = [];
                                            list.period = this.ary_period[k].period;
                                            list.down_payment = json['down_payment'];
                                            list.monthly_pay = json['monthly_pay'];
                                            list.total = json['total'];
                                            list.interest = this.ary_period[k].interest;
                                            list.interest_type = this.ary_period[k].interest_type;
                                                    
                                            Vue.set(vm.periodList, key, list);
                                            
                                            key ++;
                                        }
                                    }
                                }
                            }
                        }
                    }
                    
                    this.quantity = 1;
                    
                    this.changePrice(this.period_key);
                }
            },
            changePrice: function(index){ 
                $('#alert').hide();
                var attr_length = Object.keys(this.ary_attribute).length;
                var period_length = Object.keys(this.ary_period).length;
                
                this.period_key = index; 
                
                var key = 0;
                
                if(attr_length == 0){
                    this.periodList = {};
                }
                
                //直購
                if(index == -99){
                    
                    this.periodData.period = -99;
                    this.periodData.down_payment = 0;
                    this.periodData.monthly_pay = 0;
                    this.periodData.total = 0;
                    
                    if(attr_length == 0){
                        this.info._price = this.info.discounted_price;
                        this.info.original_price = this.info.price; //原始售價
                        
                        for(var i=0; i<period_length; i++){
                                
                            var periodData = JSON.parse(this.ary_period[i].jsonData);
                            //顯示所有的期數     
                            for(var a=0; a<Object.keys(periodData).length; a++){
                                        
                                var json = JSON.parse(periodData[a]);
                                    
                                var list = [];
                                list.period = this.ary_period[i].period;
                                list.down_payment = json['down_payment'];
                                list.monthly_pay = json['monthly_pay'];
                                list.total = json['total'];
                                list.interest = this.ary_period[i].interest;
                                list.interest_type = this.ary_period[i].interest_type;
                                                        
                                Vue.set(this.periodList, key, list);
                                        
                                key ++;
                            }
                        }
                        
                    }else if(attr_length == 1){
                        
                        var pa_id1 = this.ary_attribute[0].attrd_id;
                        var pa_id2 = -99;
                        var ary_combination = this.ary_combination;
                        
                        if(pa_id1 != -99 && pa_id2 == -99){
                            
                            for(var i=0; i<Object.keys(ary_combination).length; i++){
                        
                                if((pa_id1 == ary_combination[i].pa_id1 && pa_id2 == ary_combination[i].pa_id2) || (pa_id1 == ary_combination[i].pa_id2 && pa_id2 == ary_combination[i].pa_id1)){
                                    
                                    if(ary_combination[i].type == 1){
                                        var difference = ary_combination[i].difference;
                                    }else{
                                        var difference = Math.round((parseFloat(this.info.discounted_price)/100) * parseFloat(ary_combination[i].difference));
                                    }
                                    
                                    this.info._price = parseFloat(this.info.discounted_price) + parseFloat(difference);
                                    this.info.original_price = parseFloat(this.info.price) + parseFloat(difference); //原始售價
                                    this.info.pc_id = ary_combination[i].id;
                                    this.info.stock = ary_combination[i].stock;
                                }
                            }
                        }
                        
                    }else if(attr_length == 2){
                        
                        var pa_id1 = this.ary_attribute[0].attrd_id;
                        var pa_id2 = this.ary_attribute[1].attrd_id;
                        var ary_combination = this.ary_combination;
                        
                        if(pa_id1 != -99 && pa_id2 != -99){
                            
                            for(var i=0; i<Object.keys(ary_combination).length; i++){
                        
                                if((pa_id1 == ary_combination[i].pa_id1 && pa_id2 == ary_combination[i].pa_id2) || (pa_id1 == ary_combination[i].pa_id2 && pa_id2 == ary_combination[i].pa_id1)){
                                    
                                    if(ary_combination[i].type == 1){
                                        var difference = ary_combination[i].difference;
                                    }else{
                                        var difference = Math.round((parseFloat(this.info.discounted_price)/100) * parseFloat(ary_combination[i].difference));
                                    }
                                    
                                    this.info._price = parseFloat(this.info.discounted_price) + parseFloat(difference);
                                    this.info.original_price = parseFloat(this.info.price) + parseFloat(difference); //原始售價
                                    this.info.pc_id = ary_combination[i].id;
                                    this.info.stock = ary_combination[i].stock;
                                }
                            }
                        }
                    }
                    
                }else{ 
                    
                    if(attr_length == 0){
                        
                        for(var i=0; i<period_length; i++){
                            
                            var periodData = JSON.parse(this.ary_period[i].jsonData);
                        
                            if(i == index){ 
                                var period = this.ary_period[i].period;
                                var interest_type = this.ary_period[i].interest_type;
                                
                                var pa_id1 = -99;
                                var pa_id2 = -99;
                                    
                                var difference = 0;
                                            
                                if(interest_type == 1){
                                    var interest = this.ary_period[i].interest;
                                }else{
                                    var interest = Math.round((parseFloat(this.info.discounted_price)/100) * parseFloat(this.ary_period[i].interest));
                                }
                                            
                                this.info._price = parseFloat(this.info.discounted_price) + parseFloat(difference) + parseFloat(interest);
                                this.info.original_price = parseFloat(this.info.price) + parseFloat(difference); //原始售價
                                
                                this.info.pc_id = 0;
                                    
                                for(var a=0; a<Object.keys(periodData).length; a++){
                                        
                                    var json = JSON.parse(periodData[a]);
                                            
                                    this.periodData.period = this.ary_period[i].period;
                                    this.periodData.down_payment = json['down_payment'];
                                    this.periodData.monthly_pay = json['monthly_pay'];
                                    this.periodData.total = json['total'];
                                    this.periodData.interest = this.ary_period[i].interest;
                                    this.periodData.interest_type = this.ary_period[i].interest_type;
                                }
                            }
                            
                            //顯示所有的期數     
                            for(var a=0; a<Object.keys(periodData).length; a++){
                                
                                var json = JSON.parse(periodData[a]);
                                
                                var list = [];
                                list.period = this.ary_period[i].period;
                                list.down_payment = json['down_payment'];
                                list.monthly_pay = json['monthly_pay'];
                                list.total = json['total'];
                                list.interest = this.ary_period[i].interest;
                                list.interest_type = this.ary_period[i].interest_type;
                                                
                                Vue.set(this.periodList, key, list);
                                    
                                key ++;
                            }
                        }
                        
                    }else if(attr_length == 1){
                        
                        for(var i=0; i<period_length; i++){
                        
                            if(i == index){ 
                                var period = this.ary_period[i].period;
                                var interest_type = this.ary_period[i].interest_type;
                                
                                var pa_id1 = this.ary_attribute[0].attrd_id;
                                var pa_id2 = -99;
                                var ary_combination = this.ary_combination;
                                
                                if(pa_id1 != -99){
                                    
                                    for(var k=0; k<Object.keys(ary_combination).length; k++){
                                
                                        if(ary_combination[k].pa_id1 == pa_id1 && ary_combination[k].pa_id2 == -99){
                                            
                                            if(ary_combination[k].type == 1){
                                                var difference = ary_combination[k].difference;
                                            }else{
                                                var difference = Math.round((parseFloat(this.info.discounted_price)/100) * parseFloat(ary_combination[k].difference));
                                            }
                                            
                                            this.info.original_price = parseFloat(this.info.discounted_price) + parseFloat(difference); //原始售價
                                            
                                            if(interest_type == 1){
                                                var interest = this.ary_period[i].interest;
                                            }else{
                                                var interest = Math.round((parseFloat(this.info.original_price)/100) * parseFloat(this.ary_period[i].interest));
                                            }
                                            
                                            this.info._price = parseFloat(this.info.discounted_price) + parseFloat(difference) + parseFloat(interest);
                                            this.info.pc_id = ary_combination[k].id;
                                            this.info.stock = ary_combination[k].stock;
                                            
                                            var periodData = JSON.parse(this.ary_period[i].jsonData);
                                    
                                            for(var a=0; a<Object.keys(periodData).length; a++){
                                                
                                                var json = JSON.parse(periodData[a]);
                                                
                                                if(json['combination'] == ary_combination[k].id ){
                                                    
                                                    this.periodData.period = this.ary_period[i].period;
                                                    this.periodData.down_payment = json['down_payment'];
                                                    this.periodData.monthly_pay = json['monthly_pay'];
                                                    this.periodData.total = json['total'];
                                                    this.periodData.interest = this.ary_period[i].interest;
                                                    this.periodData.interest_type = this.ary_period[i].interest_type;
                                                    
                                                }
                                            }
                                        }
                                    }
                                }else{
                                    this.info._price = this.info.discounted_price;
                                    this.info.original_price =this.info.price; //原始售價
                                    this.info.pc_id = -99;
                                    this.info.stock = -99;
                                }
                            }
                        }
                        
                    }else if(attr_length == 2){
                        
                        for(var i=0; i<period_length; i++){
                        
                            if(i == index){ 
                                var period = this.ary_period[i].period; 
                                var interest_type = this.ary_period[i].interest_type;
                                
                                var pa_id1 = this.ary_attribute[0].attrd_id;
                                var pa_id2 = this.ary_attribute[1].attrd_id;
                                var ary_combination = this.ary_combination;
                                
                                if(pa_id1 != -99 && pa_id2 != -99){ 
                                    
                                    for(var k=0; k<Object.keys(ary_combination).length; k++){
                                
                                        if((pa_id1 == ary_combination[k].pa_id1 && pa_id2 == ary_combination[k].pa_id2) || (pa_id1 == ary_combination[k].pa_id2 && pa_id2 == ary_combination[k].pa_id1)){
                                            
                                            if(ary_combination[k].type == 1){
                                                var difference = ary_combination[k].difference;
                                            }else{
                                                var difference = Math.round((parseFloat(this.info.discounted_price)/100) * parseFloat(ary_combination[k].difference));
                                            }
                                            
                                            this.info.original_price = parseFloat(this.info.discounted_price) + parseFloat(difference); //原始售價
                                            
                                            if(interest_type == 1){
                                                var interest = this.ary_period[i].interest;
                                            }else{
                                                var interest = Math.round((parseFloat(this.info.original_price)/100) * parseFloat(this.ary_period[i].interest));
                                            }
                                            
                                            this.info._price = parseFloat(this.info.discounted_price) + parseFloat(difference) + parseFloat(interest);
                                            this.info.pc_id = ary_combination[k].id;
                                            this.info.stock = ary_combination[k].stock;
                                            
                                            var periodData = JSON.parse(this.ary_period[i].jsonData);
                                    
                                            for(var a=0; a<Object.keys(periodData).length; a++){
                                                
                                                var json = JSON.parse(periodData[a]);
                                                
                                                if(json['combination'] == ary_combination[k].id ){
                                                    
                                                    this.periodData.period = this.ary_period[i].period;
                                                    this.periodData.down_payment = json['down_payment'];
                                                    this.periodData.monthly_pay = json['monthly_pay'];
                                                    this.periodData.total = json['total'];
                                                    this.periodData.interest = this.ary_period[i].interest;
                                                    this.periodData.interest_type = this.ary_period[i].interest_type;
                                                }
                                            }
                                        }
                                    }
                                    
                                }else{
                                    this.info._price = this.info.discounted_price;
                                    this.info.original_price = this.info.price; //原始售價
                                    this.info.pc_id = -99;
                                    this.info.stock = -99;
                                }
                            }
                        }
                    }
                    console.log(this.info._price);
                }
            },
            checkQuantity: function(type){
                
                $('#alert').hide();
                $('#error').hide();
                $('.btn').show();
                
                if(type == 'minus'){
                    
                    if(this.quantity > 1){
                        this.quantity = this.quantity - 1;
                    }else{
                        this.quantity = 1;
                    }
                    
                }else if(type == 'plus'){
                    
                    if(this.info.stock > this.quantity){
                        this.quantity = this.quantity + 1;
                    }
                }
                
            },
            addcart: function(type){
                
                if(this.info.stock <= 0){
                    $('#alert').show();
                    $('.btn').hide();
                    return;
                }
                
                if(this.user == ''){
                    // window.location.href="{!! URL::route('User.view.index', ['chain' => $TPL['chain']] ) !!}";
                }
                
                if(this.periodData.period == -99){
                    this.periodData.period = 0;
                    this.periodData.interest = 0;
                    this.periodData.interest_type = 1;
                }
                
                this.info.quantity = this.quantity;
                this.info.chain = "{{ $TPL['chain'] }}";
                this.info.symbol = 'USDT';
                
                try{
                    axios.post(this.addcartUrl,{
                        info: this.info,
                        ary_attribute: this.ary_attribute,
                        periodData: this.periodData
                    }).then(function(response){
                        console.log(response.data);
                        // alert(JSON.stringify(response.data));
                        if(response.data.status){
                            $('.badge').html(response.data.badge);
                            
                            if(type == 1)
                            {
                                Swal.fire({
    					    		title: '成功',
    						    	text: "商品已加入購物車。",
    								icon: 'success',
    								confirmButtonColor: '#F88600',
    							}).then(function () {
    							    window.location.reload();
    				                return;
    			               	});
                            }else if(type == 2)
                            {
                                window.location.href="{!! URL::route('User.view.cart', ['chain' => $TPL['chain'] ] ) !!}";
                            }
                            
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                            
                            let error_data = response.data.core_msg.core_msg;
                        
                			error_data.forEach(function(item, index){
                			    
                			    if(item == "insufficient_stock"){
                			        vm.info.stock = -99;
                			    }else if(item == "not_logged_in"){
                			        Swal.fire({
        					    		title: '錯誤',
        						    	text: "請登入會員。",
        								icon: 'info',
        								confirmButtonColor: '#F88600',
        							}).then(function () {
        				                return;
        			               	});
                			        
                			    }else{
                			        $('#error').show();
                			        $('.btn').hide();
                			    }
                			});
                            
                        }else{
                            $('#error').show();
                            $('.btn').hide();
                        }
                        
                    }).catch(function(e){
                        console.log(e);
                    });
                }catch(e){
                    console.log(e);
                }
            },
            search_tag: function(data){
                window.location.href="{!! URL::route('User.view.search', ['chain' => $TPL['chain'] ] ) !!}?tag="+data;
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
            },
            getEvaluate: function(){
                window.location.href = "{!! URL::route('User.view.evaluate', ['chain' => $TPL['chain'], 'product' => '__product_no__']) !!}".replace('__product_no__', this.product);
            }
        },
        filters:{
        	currency(price){
              var Coin = parseFloat(price);
              var formattedPrice = Coin.toFixed(2);
              return formattedPrice.toLocaleString('en-US');  /* 寫法二：轉為千分號*/ 
            },
            rating(star){
              var Star = parseFloat(star);
              var formattedStar = Star.toFixed(0);
              var formattedStars = parseFloat(formattedStar).toFixed(1);
              return formattedStars.toLocaleString('en-US');  /* 寫法二：轉為千分號*/ 
            }
        }
    })
</script>
@stop