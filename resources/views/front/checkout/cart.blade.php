@extends('front.template')

@section('content.main')

    <div class="breadcrumb-wrap -back">
        <a class="breadcrumb-lf" href="javascript:history.go(-1)">
            <i class="fa-solid fa-arrow-left"></i>
            <h3 class="breadcrumb-title">購物車</h3>
        </a>
        <div class="breadcrumb-rt">
            <p class="breadcrumb-text">目前使用:{!! ucfirst($TPL['chain']) !!}鏈</p>
        </div>
    </div>
    <div class="cart">
        <div class="cart-all">
            <div class="cart-all__lf">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" :checked="checked" @change="chooseItem()">
                    <label class="form-check-label" for="flexCheckDefault">
                        選擇全部
                    </label>
                </div>
            </div>
            <div class="cart-all__rt" @click="deleteCart()">
                <a href="#" class="delete-btn">刪除</a>
            </div>
        </div>
        <div class="cart-list">
            <div class="cart-list__item" v-for="(row,index) in info" v-if="Object.keys(info).length > 0">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" :checked="row.checked" @change="chooseItem(index)" :disabled="row.stock == 0 || (row.Combination && row.Combination.stock == 0)">
                </div>
                <div class="item-img" @click="gotoPage(row.productData.product_no)">
                    <img :src="row.image" alt="" class="item-img__img">
                </div>
                <div class="item-info">
                    <h5 class="item-info__title" @click="gotoPage(row.productData.product_no)">@{{ row.p_name }}</h5>
                    <p class="item-info__text" v-if="row.Combination && row.Combination.attr1_name != null" @click="gotoPage(row.productData.product_no)">
                        @{{ row.Combination.attr1_name }}: <span>@{{ row.Combination.attrd1_name }}</span>
                    </p>
                    <p class="item-info__text" v-if="row.Combination && row.Combination.attr2_name != null" @click="gotoPage(row.productData.product_no)">
                        @{{ row.Combination.attr2_name }}: <span>@{{ row.Combination.attrd2_name }}</span>
                    </p>
                    <h6 class="item-info__price">
                        <p class="price-text" @click="gotoPage(row.productData.product_no)">@{{ row.price_review | currency }} @{{ symbol }}</p>
                        <p class="price-txt" v-if="row.original_price != row.price_review">@{{ row.original_price | currency }} @{{ symbol }}</p>
                    </h6>
                    <div class="spec-count" v-if="(row.Combination && row.Combination.stock > 0) || row.stock > 0">
                        <button class="spec-count__btn -minus" type="button" @click="checkStock(index,row.quantity,'minus')">
                            <i class="fa-solid fa-minus"></i>
                        </button>
                        <div class="spec-count__count">
                            <span class="count-text">@{{ row.quantity }}</span>
                        </div>
                        <button class="spec-count__btn -plus" type="button" @click="checkStock(index,row.quantity,'plus')">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                    <div class="spec-count" v-if="row.stock == 0 || (row.Combination && row.Combination.stock <= 0)">
                        <div class="spec-count__count">
                            <span class="count-text" style="color:red">庫存不足</span>
                        </div>
                    </div>
                    
                </div>
                <div class="cart-all__rt" @click="deleteItem(index)">
                    <i class="fa fa-trash" aria-hidden="true" style="color:red"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="product-promo">
        <p class="product-promo__title">已套用優惠 :</p>
        <ul class="promo-list">
            <li class="promo-list__item" v-if="parseFloat(price_total) > 0 && Object.keys(ary_delivery).length > 0 && parseFloat(ary_delivery.free_shipping) > 0">
                <span class="item-title">
                    累積滿 @{{ ary_delivery.free_shipping | currency }} @{{ ary_delivery.symbol }} 免運
                </span>
            </li>
            <li class="promo-list__item" v-if="Object.keys(ary_discount).length > 0 && parseFloat(price_total) >= parseFloat(row.minimum_purchase)" v-for="(row,index) in ary_discount">
                <span class="item-title" v-if="row.type == 1">
                    滿 @{{ row.minimum_purchase | currency }} @{{ row.symbol }} 可享折扣 @{{ row.discount | currency }} @{{ row.symbol }}
                </span>
                <span class="item-title" v-else-if="row.type == 2 && row.used == 1">
                    @{{ row.category_name }} 滿 @{{ row.minimum_purchase | currency }} @{{ row.symbol }} 可享折扣 @{{ row.discount | currency }} @{{ row.symbol }}
                </span>
            </li>
        </ul>
        <p class="product-promo__title">已用優惠碼 :</p>
        <ul class="promo-list">
            <li class="promo-list__item" v-if="check_coupon == 1">
                <span class="item-title">優惠碼 @{{ coupon }} （折抵@{{ coupon_total | currency }} @{{ symbol }})</span>
                <a href="#" class="item-btn" @click="deleteCoupon()">移除</a>
            </li>
            <li class="promo-list__item -form" v-if="check_coupon == 0">
                <div class="item-form">
                    <div class="item-form__input">
                        <input type="text" class="form-control" placeholder="" aria-label="" v-model="coupon">
                    </div>
                    <div class="item-form__btn">
                        <button type="submit" class="btn btn-gray" @click="checkCoupon()">套用</button>
                    </div>
                </div>
            </li>
        </ul>
        <div class="cart-detail">
            <p class="cart-detail__title">消費明細 :</p>
            <div class="cart-detail__item">
                <p class="item-title">商品總金額</p>
                <p class="item-text text-red">@{{ choose_total | currency }} @{{ symbol }}</p>
            </div>
            <div class="cart-detail__item">
                <p class="item-title">運費</p>
                <p class="item-text text-red">@{{ shipping_fee | currency }} @{{ symbol }}</p>
            </div>
            <div class="cart-detail__item">
                <p class="item-title">活動折抵</p>
                <p class="item-text text-red">-@{{ discounted | currency }} @{{ symbol }}</p>
            </div>
        </div>
      </div>
    <div class="cart-total">
        <div class="cart-total__lf">
            <p class="total-title">總金額 :</p>
            <p class="total-price">@{{ price_total | currency }} @{{ symbol }}</p>
        </div>
        <div class="cart-total__rt" v-if="Object.keys(info).length > 0">
            <a class="btn total-btn" href="#" @click="produceOrder()">去結帳</a>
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
            url:"{!! URL::route('User.cart.getInfo', ['chain' => $TPL['chain']] ) !!}",
            couponUrl:"{!! URL::route('User.produce.checkCoupon', ['chain' => $TPL['chain']] ) !!}",
            produceUrl:"{!! URL::route('User.produce.produceCartOrder', ['chain' => $TPL['chain']] ) !!}",
            checkStockurl:"{!! URL::route('User.produce.checkProductStock', ['chain' => $TPL['chain']] ) !!}",
            updateUrl:"{!! URL::route('User.cart.updateData', ['chain' => $TPL['chain']] ) !!}",
            deleteUrl:"{!! URL::route('User.cart.deleteCart', ['chain' => $TPL['chain']] ) !!}",
            error:{},
            info: {},
            CategoryList: @json($BASE_TPL['CategoryList']),
            delivery: {},
            ary_discount: {},
            ary_coupon: {},
            ary_delivery: {},
            checked: false,
            coupon: '',
            coupon_id: null,
            check_coupon: 0,
            choose_total: 0,
            shipping_fee: 0,
            discount_total: 0,
            coupon_total: 0,
            price_total: 0,
            discounted: 0,
            quantity: 0,
            symbol: 'USDT',
            second_tab: false,
            ary_secondTab: {},
            catogory:'',
        },
        watch:{
        },
        created(){
            this.$nextTick( () => {
                this.getData();
            })
        },
        methods:{
            getData: function(){
                var infoData = this.info;
                
                try{
                    axios.post(this.url,{
                        
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            vm.info = response.data.Info;
                            vm.delivery = response.data.Delivery;
                            vm.ary_discount = response.data.ary_discount;
                            vm.ary_delivery = response.data.Delivery;
                            
                            for(var i=0;i< Object.keys(vm.info).length;i++){
                                
                                var ary_period = vm.info[i].ary_period;
                                
                                if(ary_period.interest_type == 1){
                                    vm.info[i]._interest = ary_period.interest;
                                    
                                }else{
                                    vm.info[i]._interest = Math.round(parseFloat(vm.info[i].discounted_price) * (parseFloat(ary_period.interest)/100));
                                }
                                
                                vm.info[i].price_review = parseFloat(vm.info[i].discounted_price) + parseFloat(vm.info[i]._interest);
                                vm.info[i].price_total = vm.info[i].quantity * vm.info[i].price_review;
                                vm.info[i].choose = 1; // 可勾選/不可勾選(預設為可勾選)
                                
                                if(Object.keys(infoData).length == 0){
                                    vm.info[i].checked = true; // 預設尚未勾選
                                }else{
                                    for(var k=0;k<Object.keys(infoData).length;k++){
                                        if(infoData[k].id == vm.info[i].id){
                                            vm.info[i].checked = infoData[k].checked;
                                        }
                                    }
                                }
                                
                                if(vm.info[i].stock == 0 || (vm.info[i].Combination && vm.info[i].Combination.stock == 0)){
                                    vm.info[i].checked = false;
                                }
                            }
                            
                            let checked = 0;
                            
                            if(Object.keys(vm.info).length > 0)
                            {
                                for(var i=0; i<Object.keys(vm.info).length; i++){
                                    
                                    if(vm.info[i].checked == true){
                                        checked++;
                                    }
                                }
                                
                                if(checked == Object.keys(vm.info).length){
                                    vm.checked = true;
                                }
                                
                            }else{
                                vm.checked = false;
                            }
                            vm.calculate();
                            
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
            checkStock: function(key,quantity,type){
                
                try{
                    axios.post(this.checkStockurl,{
                        ary_product: this.info[key]
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(!response.data.status){
                            
                            if(response.data.message == '已下架' || response.data.message == '無庫存'){
                                
                                if(vm.info[key].Combination){
                                    vm.info[key].Combination.stock = 0;
                                }else{
                                    vm.info[key].stock = 0;
                                }
                                
                                vm.info[key].checked = false;
                                vm.calculate();
                            }
                        }else{
                            vm.checkQuantity(key,quantity,type);
                        }
                    }).catch(function(e){
                        console.log(e);
                    });
                }catch(e){
                    console.log(e);
                }
            },
            checkQuantity: function(key,quantity,type){
                
                if (this.info[key].isUpdating) {
                    return; // 如果正在處理更新，就不允許再點擊
                }
                
                this.info[key].isUpdating = true; // 開始更新，鎖定按鈕
                
                if(type == 'minus'){
                    
                    if(quantity > 1){
                        
                        this.info[key].quantity = quantity - 1;
                        
                        this.info[key].price_total = this.info[key].quantity * this.info[key].price_review;
                        this.calculate(key);
                        
                    }else{
                        
                        Swal.fire({
                            title: "要刪除"+this.info[key].p_name+"嗎?",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#F88600",
                            cancelButtonColor: "#d33",
                            confirmButtonText: "確認",
                            cancelButtonText: "取消"
                        }).then((result) => {
                            if (result.isConfirmed) {
                                this.info[key].quantity = 0;
                                this.info[key].is_delete = 1;
                                this.calculate(key);
                            }else{
                                this.info[key].quantity = 1;
                                this.info[key].isUpdating = false; // 如果達到上下限，允許再次點擊
                            }
                        });
                    }
                    
                }else if(type == 'plus'){
                    
                    var stock = this.info[key].stock;
                    
                    if (this.info[key].Combination && Object.keys(this.info[key].Combination).length > 0)
                    {
                        stock = this.info[key].Combination.stock;
                    }
                    
                    if(stock > quantity){
                        this.info[key].quantity = quantity + 1;
                    }
                    
                    this.info[key].price_total = this.info[key].quantity * this.info[key].price_review;
                
                    this.calculate(key);
                }
                
            },
            chooseItem: function(key=null){
                
                if(key == null){
                    
                    if(this.checked){
                        for(var i=0;i<Object.keys(this.info).length; i++){
                            this.info[i].checked = false;
                            this.checked = false;
                        }
                    }else{
                        for(var i=0;i<Object.keys(this.info).length; i++){
                            
                            if(this.info[i].stock == 0 || (this.info[i].Combination && this.info[i].Combination.stock == 0)){
                                continue;
                            }
                            this.info[i].checked = true;
                            this.checked = true;
                        }
                    }
                    
                }else{
                    
                    var period_type = this.info[key].period_type;
                    var has_checked = 0;
                    
                    if(!this.info[key].checked){
                        
                        //如果勾選直購/分期的某項，則另一類型的商品均不得勾選
                        for(var i=0;i<Object.keys(this.info).length; i++){
                            if(this.info[i].period_type != period_type){
                                this.info[i].choose = 0;
                            }
                        }
                        
                        this.info[key].checked = true;
                        
                    }else{
                        
                        //檢查是否有還有勾選的選項
                        for(var i=0;i<Object.keys(this.info).length; i++){
                            if(this.info[i].checked){
                                has_checked ++ ;
                            }
                        }
                        
                        //若無選擇則開起全部的選項
                        if(has_checked == 0){
                            
                            for(var i=0;i<Object.keys(this.info).length; i++){
                                this.info[i].choose = 1;
                            }
                        }
                        
                        this.info[key].checked = false;
                    }
                    
                    var checked = 0;
                    var disabled = 0;
                    for(var i=0;i<Object.keys(this.info).length; i++){
                        if(this.info[i].checked){
                            checked++;
                        }
                        
                        if(this.info[i].stock == 0 || (this.info[i].Combination && this.info[i].Combination.stock == 0)){
                            disabled++;
                        }
                    }
                    
                    if(checked == (Object.keys(this.info).length - disabled)){
                        this.checked = true;
                    }else{
                        this.checked = false;
                    }
                }
                
                for(var i=0;i<Object.keys(this.ary_discount).length; i++){
                    this.ary_discount[i].used = 0;
                }
                
                this.calculate();
            },
            deleteItem: function(key){
                Swal.fire({
                    title: "要刪除"+this.info[key].p_name+"嗎?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#F88600",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "確認",
                    cancelButtonText: "取消"
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.info[key].is_delete = 1;
                        this.calculate(key);
                    }
                });
            },
            checkCoupon: function(){
                
                var _info = [];
                var key = 0;
                
                if(this.coupon == '')
                {
                    return;
                }
                
                for(var i=0;i<Object.keys(this.info).length; i++){
                    
                    if(this.info[i].checked){
                        _info[key] = this.info[i];
                        key ++ ;
                    }
                }
                
                try{
                    axios.post(this.couponUrl,{
                        chain : "{{ $TPL['chain'] }}",
                        symbol : "USDT",
                        info: _info,
                        coupon: this.coupon
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(!response.data.status){
                            
                            if(response.data.message == '請求失敗，無法使用'){
                                
                                Swal.fire({
        					    	title: '錯誤',
        						   	text: "優惠碼無法使用。",
        							icon: 'info',
        							confirmButtonColor: '#F88600',
        						}).then(function () {
        			                return;
        		               	});
        			               	
                            }else{
                                $('#error').show(); 
                            }

                            return;
                            
                        }else if(response.data.status){
                            
                            vm.coupon_total = response.data.discount;
                            vm.coupon_id = response.data.coupon_id;
                            vm.discounted = parseFloat(vm.discount_total) + parseFloat(vm.coupon_total);
                            vm.check_coupon = 1;
                            
                            vm.calculate();
                        }
                        
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            },
            deleteCoupon: function(){
                
                this.check_coupon = 0;
                this.coupon_total = 0;
                this.coupon_id = null;
                this.discounted = 0;
                this.coupon = '';
                
                this.calculate();
                
            },
            calculate: function(key=null){
                
                this.quantity = 0;
                this.choose_total = 0;
                this.price_total = 0;
                this.discount_total = 0;
                
                //檢查勾起的選項並
                for(var i=0;i<Object.keys(this.info).length; i++){
                    
                    if(this.info[i].checked){
                        
                        this.quantity = parseInt(this.quantity) + parseInt(this.info[i].quantity);
                        this.choose_total = parseFloat(this.choose_total) + parseFloat(this.info[i].price_total);
                        
                        for(var k=0;k<Object.keys(this.ary_discount).length; k++){
                            
                            if(this.ary_discount[k].type == 1){
                                
                                if(parseFloat(this.choose_total) >= parseFloat(this.ary_discount[k].minimum_purchase) && this.ary_discount[k].used == 0){
                                    this.discount_total = parseFloat(this.discount_total) + parseFloat(this.ary_discount[k].discount);
                                    this.ary_discount[k].used = 1;
                                }
                            }else{
                                
                                if(this.ary_discount[k].category_id == this.info[i].productData.category_id){
                                    
                                    if(parseFloat(this.info[i].price_total) >= parseFloat(this.ary_discount[k].minimum_purchase) && this.ary_discount[k].used == 0){
                                        
                                        this.discount_total = parseFloat(this.discount_total) + parseFloat(this.ary_discount[k].discount);
                                        this.ary_discount[k].used = 1;
                                    }
                                }
                            }
                        }
                    }
                }
                
                if(this.choose_total >= this.delivery.free_shipping || this.choose_total == 0)
                {
                    this.shipping_fee = 0;
                }else{
                    this.shipping_fee = this.delivery.free_shipping;
                }
                
                this.discounted = parseFloat(this.discount_total) + parseFloat(this.coupon_total);
                
                this.price_total = parseFloat(this.choose_total) + parseFloat(this.shipping_fee) - parseFloat(this.discounted);
                
                if(key != null){
                    this.updateData(key);
                }
                
            },
            updateData: function(key){
                // alert(JSON.stringify(this.info[key]));
                try{
                    axios.post(this.updateUrl,{
                        chain : "{{ $TPL['chain'] }}",
                        symbol : "USDT",
                        info: this.info[key],
                    }).then(function(response){
                        console.log(response.data);
                        // alert(JSON.stringify(response.data));
                        if(!response.data.status && response.data.type == 'Vali-bad'){
                        	
                        	let error_data = response.data.core_msg.core_msg;
                        
                			error_data.forEach(function(item, index){
                			    
                			    if(item == "insufficient_stock"){
                			     //   $('#nostock').show();
                	                vm.getData();
                			        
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
                			        
                			    }
                			});
                        
                        }else if(!response.data.status){
                            
                            $('#error').show(); 
                            return;
                            
                        } 
                        vm.getData();
                        
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            },
            produceOrder: function(){
                
                var _info = [];
                var ary_attribute = [];
                var periodData = [];
                var key = 0;
                
                for(var i=0;i<Object.keys(this.info).length; i++){
                    
                    if(this.info[i].checked){
                        _info[key] = this.info[i];
                        _info[key].fee = this.info[i]['productData'].fee;
                        _info[key].fee_type = this.info[i]['productData'].fee_type;
                        _info[key].insurance = this.info[i]['productData'].insurance;
                        _info[key].shipping_fee = this.info[i]['productData'].shipping_fee;
                        
                        ary_attribute[key] = JSON.parse(this.info[i].attributeData);
                        periodData[key] = this.info[i].ary_period;
                        key ++ ;
                    }
                }
                
                if(Object.keys(_info).length == 0){
                	$('#error_alert').show();
                }
                
                try{
                    axios.post(this.produceUrl,{
                        chain : "{{ $TPL['chain'] }}",
                        symbol : "USDT",
                        shipping_fee: this.shipping_fee,
                        products_total: this.choose_total,
                        discount_total: this.discounted,
                        coupon_id: this.coupon_id,
                        info: _info,
                        ary_attribute: ary_attribute,
                        periodData: periodData,
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            var order_no = vm.info.order_no;
                            
                            window.location.href="{!! URL::route('User.view.checkout', ['chain' => $TPL['chain']] ) !!}";
                            
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                        	
                        	let error_data = response.data.core_msg.core_msg;
                        
                			error_data.forEach(function(item, index){
                			    
                			    if(item == "insufficient_stock"){
                			     //   $('#nostock').show();
                			        vm.getData();
                			        
                			    }else if(item == "not_logged_in"){
                			        Swal.fire({
        					    		title: '錯誤',
        						    	text: "請登入會員。",
        								icon: 'info',
        								confirmButtonColor: '#F88600',
        							}).then(function () {
        				                return;
        			               	});
                			        
                			    }else if(item == "is_black"){
                			        Swal.fire({
        					    		title: '錯誤',
        						    	text: "訂單異常，請聯絡客服。",
        								icon: 'warning',
        								confirmButtonColor: '#F88600',
        							}).then(function () {
        				                return;
        			               	});
                			        
                			    }else{
                			        $('#error').show();
                			    }
                			});
                        }else{
							$('#error').show();                        
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            },
            deleteCart: function(){
                
                try{
                    axios.post(this.deleteUrl,{
                        chain : "{{ $TPL['chain'] }}",
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            window.location.reload();
                            // $('.badge').html(response.data.badge);
                            // vm.shipping_fee = 0;
                            // vm.discounted = 0;
                            // vm.getData();
                            
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                        	
                        	let error_data = response.data.core_msg.core_msg;
                        
                			error_data.forEach(function(item, index){
                			    
                			    if(item == "insufficient_stock"){
                			     //   $('#nostock').show();
                	                vm.getData();
                			        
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
                			    }
                			});
                        	
                        }else{
							$('#error').show();                        
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            },
            gotoPage: function(product_no){
                window.location.href = "{!! URL::route('User.view.product', ['chain' => $TPL['chain'], 'product' => '__product_no__']) !!}".replace('__product_no__', product_no);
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
        	currency(price){
                var Coin = parseFloat(price);
                var formattedPrice = Coin.toFixed(2);
                return formattedPrice.toLocaleString('en-US');  /* 寫法二：轉為千分號*/ 
            }
        }
    });
</script>
@stop