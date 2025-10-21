@extends('user.template')

@section('content.main')
    <!-- breadcrumb_section - start
		================================================== -->
    <div class="container maxw_1600">
        <div class="f2_breadcrumb_nav_wrap my-3">
            <ul class="ce_breadcrumb_nav ul_li clearfix">
                <li><a href="#!">首頁</a></li>
                <li>@{{ info.category_name }}</li>
                <li>@{{ info.product_name }}</li>
            </ul>
        </div>
    </div>
    <!-- breadcrumb_section - end
		================================================== -->

    <!-- electronic_details - start
		================================================== -->
    <section class="electronic_details clearfix">
        <div class="container maxw_1600">
            <div class="row mb_50 justify-content-lg-between">
                <div class="col-lg-6 col-sm-6 col-12">
                    <div class="slider slider-products">
                        <div v-for="(row,index) in ary_image">
                            <img :src="row.image" alt="">
                        </div>
                        <!--<div>-->
                        <!--    <img src="{{ asset('assets/images/slider/electronic/banner_1.png') }}" alt="">-->
                        <!--</div>-->
                        <!--<div>-->
                        <!--    <img src="{{ asset('assets/images/product_1.png') }}" alt="">-->
                        <!--</div>-->
                        <!--<div>-->
                        <!--    <img src="{{ asset('assets/images/reg_bg_01.png') }}" alt="">-->
                        <!--</div>-->
                    </div>
                    <div class="slider slider-nav mt-3">
                        <div v-for="(row,index) in ary_image">
                            <img :src="row.image" alt="">
                        </div>
                        <!--<div>-->
                        <!--    <img src="{{ asset('assets/images/slider/electronic/banner_1.png') }}" alt="">-->
                        <!--</div>-->
                        <!--<div>-->
                        <!--    <img src="{{ asset('assets/images/product_1.png') }}" alt="">-->
                        <!--</div>-->
                        <!--<div>-->
                        <!--    <img src="{{ asset('assets/images/reg_bg_01.png') }}" alt="">-->
                        <!--</div>-->
                    </div>
                </div>
    
                <div class="col-lg-6 col-sm-6 col-12">
                    <div class="details_content">
                        <h2 class="item_title mb_15">@{{ info.product_name }}</h2>
                        <hr>
                        <ul class="product_info_list ul_li_block mb_15 clearfix shoppingGuidelines">
                            <!--<li>商品無退換貨服務，下單前請仔細確認尺寸、款式、顏色。</li>-->
                            <!--<li>一經領牌，恕無法辦理退貨，購買前請詳加確認您的需求。</li>-->
                            <!--<li>購買商品後需填寫分期付款買賣契約書。</li>-->
                            <!--<li>機車顏色需訂單核准後與客服人員確認。</li>-->
                        </ul>
                        <hr>
                        <div class="shop_details_content">
                           
                            <div class="shop_details_content">
                                <div class="option_select d-flex align-items-center product-select" v-for="(row,index) in ary_attribute">
                                    <h4 class="list_title text-uppercase mr-2">@{{ ary_attribute[index].name }}</h4>
                                    <select v-model="row.attrd_id" :ref="`selectElem_${index}`" :disabled="index > 0 && info.firstAttr == false" @change="changeAttr(row.attrd_id,index)">
                                        <option value="-99">請選擇</option>
                                        <option v-for="(option,indexs) in ary_Detail[index]" :value="option.id">
                                            @{{option.attrd_name}}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="option_select d-flex align-items-center">
                                <h4 class="list_title text-uppercase mr-2">數量</h4>
                                <input type="number" v-model="info.quantity" min=1 :max="info.stock" @keyup="checkQuantity()"/>
                            </div>
                            <div class="option_select d-flex align-items-center">
                                <h4 class="list_title text-uppercase mr-2">分期/直購</h4>
                                <select :key="0" ref="selectElem3" v-model="price_key" @change="changePrice(price_key)">
                                    <option value="-99" v-if="info.direct_purchase">直購</option>
                                    <!--<option v-for="(option,index) in ary_period" :value="index">-->
                                    <!--    @{{ option.period }}期-->
                                    <!--</option>-->
                                </select>
                            </div>
                        </div>
                        <span class="item_price mb_15 d-flex align-items-center" v-if="price_key != -99">
                            月付 <h3 class="m-0 mx-2">@{{ periodData.monthly_pay | currency }}</h3>*@{{ periodData.period }}期  
                            (總額 @{{ info._price | currency }})
                        </span>
                        <span class="item_price mb_15 d-flex align-items-center" v-else>
                            <h5 class="m-0 mx-2" v-if="info.original_price != info._price"><s>@{{ info.original_price | currency }} @{{ info.symbol }}</s></h5>
                            <h3 class="m-0 mx-2">@{{ info._price | currency }} @{{ info.symbol }}</h3>
                        </span>
                        <ul class="btns_group ul_li mb_15 clearfix" v-if="info.stock != 0">
                            <li>
                                <a class="custom_btn bg_electronic_blue" @click="addcart(1)">加入購物車</a>
                            </li>
                            <li>
                                <a class="custom_btn bg_electronic_blue" @click="addcart(2)">立即購買</a>
                            </li>
                        </ul>
                        <div id="nostock" class="alert alert-danger" role="alert" style="display: none">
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
    			        <hr>
    			        <div id="discount" class="alert alert-secondary" role="alert" v-if="Object.keys(ary_discount).length > 0">
    			            <i class="fa fa-info-circle" aria-hidden="true"></i>
    			            <span v-if="ary_discount.type == 1">全站滿 @{{ ary_discount.minimum_purchase | currency }} @{{ ary_discount.symbol }} 可享折扣 @{{ ary_discount.discount | currency }} @{{ ary_discount.symbol }} </span>
    			            <span v-else-if="ary_discount.type == 2">@{{ info.category_name }} 滿 @{{ ary_discount.minimum_purchase | currency }} @{{ ary_discount.symbol }} 可享折扣 @{{ ary_discount.discount | currency }} @{{ ary_discount.symbol }}</span>
    			        </div>
    			        <div id="coupon" class="alert alert-info" role="alert" v-if="Object.keys(ary_coupon).length > 0 && ary_coupon.redeemable_times > ary_coupon.redeemed_times">
    			            <i class="fa fa-info-circle" aria-hidden="true"></i>
    			            <span v-if="ary_coupon.type == 1">使用折扣碼 @{{ ary_coupon.code }} 可享折扣 @{{ ary_coupon.amount | currency }} @{{ ary_coupon.symbol }} </span>
    			            <span v-else-if="ary_coupon.type == 2">@{{ info.category_name }} 使用折扣碼 @{{ ary_coupon.code }} 可享折扣 @{{ ary_coupon.amount | currency }} @{{ ary_coupon.symbol }}</span>
    			            <span v-else-if="ary_coupon.type == 3">@{{ info.product_name }} 使用折扣碼 @{{ ary_coupon.code }} 可享折扣 @{{ ary_coupon.amount | currency }} @{{ ary_coupon.symbol }}</span>
    			        </div>
    			        <ul class="btns_group ul_li mb_15 clearfix">
    			            <div class="abtn_wrap clearfix mt-2 ml-2" v-for="(row,index) in ary_tag" @click="search_tag(row)">
    			                <a class="custom_btn btn_border border_electronic">#@{{ row }}</a>
    		                </div>
    			        </ul>
                    </div>
                </div>
            </div>
    
            <div class="electronic_details_description">
                <ul class="nav ul_li bg_electronic_blue" role="tablist">
                    <li>
                        <a class="active" data-toggle="tab" href="#accesories_tab">商品說明</a>
                    </li>
                    <li v-if="Object.keys(ary_period).length > 0">
                        <a data-toggle="tab" href="#description_tab">分期表</a>
                    </li>
                </ul>
    
                <!-- Tab panes -->
                <div class="tab-content">
                    <div id="accesories_tab" class="tab-pane active">
                        <h4 class="title_text mb_15 contents"></h4>
                    </div>
        
                    <div id="description_tab" class="tab-pane fade">
                        <div class="compare_content_wrap">
                            <div class="d-flex align-items-center">
                                <div class="option_select d-flex align-items-center product-select" :class="index > 0? 'ml-3': ''" v-for="(row,index) in ary_attribute">
                                    <h4 class="list_title text-uppercase mr-2">@{{ ary_attribute[index].name }}</h4>
                                    <select v-model="row.attrd_id" :ref="`selectElem_${index}`" :disabled="index > 0 && info.firstAttr == false" @change="changeAttr(row.attrd_id,index)">
                                        <option value="-99">請選擇</option>
                                        <option v-for="(option,indexs) in ary_Detail[index]" :value="option.id">
                                            @{{option.attrd_name}}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="compare_table">
                                <table class="table mb-0 text-center">
                                    <thead>
                                        <tr>
                                            <th class="text-left">
                                                <span class="title_text">期數</span>
                                            </th>
                                            <th>
                                                <div class="price_wrap bg_default_black">
                                                    <strong class="mb-0">頭期款</strong>
                                                </div>
                                            </th>
                                            <th>
                                                <div class="price_wrap bg_default_red">
                                                    <strong class="mb-0">月付款</strong>
                                                </div>
                                            </th>
                                            <th>
                                                <div class="price_wrap bg_default_black">
                                                    <strong class="mb-0">總額</strong>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(row,index) in periodList">
                                            <td class="text-left">
                                                <b>@{{ row.period }} 期</b>
                                            </td>
                                            <td><span class="icon">@{{ row.down_payment | currency }}</span></td>
                                            <td><span class="icon">@{{ row.monthly_pay | currency }}</span></td>
                                            <td><span class="icon">@{{ row.total | currency }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- electronic_details - end
		================================================== -->

    <!-- product_section - start
		================================================== -->
    <section class="product_section sec_ptb_100 clearfix">
        <div class="container maxw_1600">
            <div class="electronic_related_products position-relative">
                <h2 class="title_text mb_30">熱門商品</h2>
                <div class="slideshow5_slider row" data-slick='{"dots": false}'>
                    <!--<div class="item col">-->
                    <!--    <div class="electronic_product_item">-->
                    <!--        <ul class="product_label ul_li clearfix">-->
                    <!--            <li>12期</li>-->
                    <!--        </ul>-->
                    <!--        <div class="item_image">-->
                    <!--            <img src="{{ asset('assets/images/product_1.png') }}">-->
                    <!--        </div>-->
                    <!--        <div class="item_content">-->
                    <!--            <div class="item_title">-->
                    <!--                SYM 三陽 Fiddle DX 150 七期 CBS / ZRSG /-->
                    <!--                2022 全新車-->
                    <!--            </div>-->
                    <!--            <span class="item_price">月付 NT$ 18888</span>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                    <!--<div class="item col">-->
                    <!--    <div class="electronic_product_item">-->
                    <!--        <ul class="product_label ul_li clearfix">-->
                    <!--            <li>12期</li>-->
                    <!--        </ul>-->
                    <!--        <div class="item_image">-->
                    <!--            <img src="{{ asset('assets/images/product_1.png') }}">-->
                    <!--        </div>-->
                    <!--        <div class="item_content">-->
                    <!--            <div class="item_title">-->
                    <!--                SYM 三陽 Fiddle DX 150 七期 CBS / ZRSG /-->
                    <!--                2022 全新車-->
                    <!--            </div>-->
                    <!--            <span class="item_price">月付 NT$ 18888</span>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                    <!-- no product available START -->
                    <div class="no-product">
                        <img class="w-100" src="{{ asset('assets/images/no-product.svg') }}" alt="">
                        <div class="font-weight-bold pt-2">沒有商品</div>
                    </div>
                    <!-- no product available END -->
                </div>
                <div class="carousel_nav">
                    <button type="button" class="left_arrow5"><i class="fal fa-angle-left"></i></button>
                    <button type="button" class="right_arrow5"><i class="fal fa-angle-right"></i></button>
                </div>
            </div>
        </div>
    </section>
    <!-- product_section - end
		================================================== -->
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
            ary_discount: {},
            ary_coupon: {},
            ary_tag: {},
            periodList: {},
            periodData: {},
            product_attr: {},
            price_key: -99,
            user: "{{ $BASE_TPL['user'] }}"
        },
        watch:{
            "info.stock": function(val){
                if(val == 0){
                    $('#nostock').show();
                }else{
                    $('#nostock').hide();
                }
            },
            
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
                            vm.ary_discount = response.data.ary_discount;
                            vm.ary_coupon = response.data.ary_coupon;
                            
                            vm.info._price = 0;
                            vm.info.pc_id = 0;
                            vm.info.quantity = 1;
                            
                            if(vm.price_key != -99){
                                vm.changePrice(0);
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
                			
                			
                			vm.$nextTick(() => {
                                
                                $('.slider-products').slick({
                                    slidesToShow: 1,
                                    slidesToScroll: 1,
                                    arrows: false,
                                    fade: false,
                                    adaptiveHeight: true,
                                    infinite: false,
                                    useTransform: true,
                                    speed: 400,
                                    cssEase: 'cubic-bezier(0.77, 0, 0.18, 1)',
                                    dots: false,
                                                
                                });
                                $('.slider-nav').slick({
                                    slidesToShow: 5,
                                    slidesToScroll: 5,
                                    asNavFor: '.slider-products',
                                    focusOnSelect: true,
                                });
                            });
                            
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
                .then(function (responses) { console.log(responses);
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
                
                for(var i=0; i< Object.keys(vm.ary_attribute).length; i++){
                    
                    vm.changeAttr(vm.ary_attribute[i].attrd_id,i);
                }
                
                vm.ary_Detail = result;
            },
            changeAttr: function(attrd_id,index){ 
                this.periodList = {};
                
                $('#alert').hide();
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
                            
                            this.ary_attribute[1].attrd_id = -99;
                            this.info.stock = -99;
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
                        }
                    }else{
                        this.info.firstAttr = false;
                        // this.ary_attribute[1].attrd_id = -99;
                        this.info.stock = -99;
                    }
                    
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
                    console.log(vm.periodList);
                    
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
                                    this.info.stock = ary_combination[i].stock;
                                    this.info.pc_id = ary_combination[i].id;
                                    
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
                                    this.info.stock = ary_combination[i].stock;
                                    this.info.pc_id = ary_combination[i].id;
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
                                            this.info.stock = ary_combination[k].stock;
                                            this.info.pc_id = ary_combination[k].id;
                                            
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
                                            this.info.stock = ary_combination[k].stock;
                                            this.info.pc_id = ary_combination[k].id;
                                            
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
            checkQuantity: function(){
                
                if(this.info.stock >= this.info.quantity){
                    $('#nostock').hide();
                }
            },
            addcart: function(type){
                
                if(this.info.stock <= 0){
                    $('#alert').show();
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
                			        $('#nostock').show();
                			    }else{
                			        $('#error').show();
                			    }
                			});
                            
                        }else{
                            $('#error').show();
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