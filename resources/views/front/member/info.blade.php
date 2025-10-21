@extends('front.template')

@section('content.main')

    @include('front.layouts.slider')
    
    <div class="scroll-content">
        <div class="breadcrumb-wrap -message">
            <a class="breadcrumb-lf" href="#">
                <h3 class="breadcrumb-title">Welcome, {!! $BASE_TPL['user'] !!}!</h3>
            </a>
        </div>
        <nav class="member-nav">
            <div class="nav nav-tabs btn-group btn-tab" id="nav-tab" role="tablist">
                <button class="btn btn-light-primary" :class="{ active: '{!! $TPL['page'] !!}' === 'info' }" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home"
                    type="button" role="tab" aria-controls="nav-home" :aria-selected="'{!! $TPL['page'] !!}' === 'info'" @click="getData('info')">會員中心</button>
                <button class="btn btn-light-primary" :class="{ active: '{!! $TPL['page'] !!}' === 'order' }" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile"
                    type="button" role="tab" aria-controls="nav-profile" :aria-selected="'{!! $TPL['page'] !!}' === 'order'" @click="getData('order')">訂單管理</button>
            </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade" :class="{ 'show active': '{!! $TPL['page'] !!}' === 'info' }" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="form-group">
                    <div id="div_error">
                        <div id="error_alert" class="alert alert-danger" role="alert" style="display: none">
                    		<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                    	    @{{ str_alert }}
                    	</div>
                    	<div id="success" class="alert alert-success" role="alert" style="display: none">
            		    	<i class="fa fa-check-circle" aria-hidden="true"></i>
            		        變更成功！
        			    </div>
                	</div>
                    <div class="form-title">
                        <div class="form-title__lf">
                            <p class="form-text">訂購人</p>
                        </div>
                    </div>
                    <div class="form">
                        <div class="mb-3">
                            <label for="" class="form-label">姓名</label>
                            <input class="form-control" type="text" aria-label="default input example" v-model="info.name" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">生日</label>
                            <datepicker 
                                v-model="info.birth" 
                                :format="formatDate"
                                input-class="form-control"
                                placeholder="請選擇生日"
                            ></datepicker>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">電子信箱</label>
                            <input class="form-control" type="email" aria-label="default input example" v-model="info.email" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">手機號碼</label>
                            <input class="form-control" type="tel" aria-label="default input example" v-model="info.phone" disabled>
                        </div>
                        <hr>
                        <div class="mb-3">
                            <label for="" class="form-label">個人地址<span class="text-red">*</span></label>
                            <div class="row city">
                                <div class="col">
                                    <select type="text" class="form-control county" id="current_county" v-model="current_county"></select>
                                </div>
                                <div class="col">
                                    <select type="text" class="form-control district" id="current_district" v-model="current_district"></select>
                                </div>
                            </div>
                            <input class="form-control mt-2" type="text" placeholder="詳細地址" aria-label="default input example" v-model="current_addr">
                        </div>
                    </div>
                </div>
                <div class="btn-group" @click="saveData()">
                    <a class="btn btn-secondary btn-full" href="#">保存變更</a>
                </div>
            </div>
            <div class="tab-pane fade" :class="{ 'show active': '{!! $TPL['page'] !!}' === 'order' }" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                <ul class="nav nav-pills fill mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true" @click="changeStatus(1)">處理中</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false" @click="changeStatus(2)">已完成</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false" @click="changeStatus(3)">已取消</button>
                    </li>
                </ul>
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                        <div class="order">
                            <div class="row date-filter">
                                <div class="col">
                                    <input type="date" class="form-control" id="date_start_1" placeholder="" aria-label="default input example" @input="selectDate(1)">
                                </div>
                                <span class="col">~</span>
                                <div class="col">
                                    <input type="date" class="form-control" id="date_end_1" placeholder="" aria-label="default input example" @input="selectDate(1)">
                                </div>
                            </div>
                            <ul class="order-list">
                                <li class="order-list__item" v-for="(row,index) in list">
                                    <div class="item-info">
                                        <div class="item-info__title">
                                            <span class="ttile-text">訂單編號</span>
                                        </div>
                                        <div class="item-info__result">
                                            <a href="#" class="result-text" @click="gotoInfo(row.order_no,row.chain)">@{{ row.order_no }}</a>
                                        </div>
                                    </div>
                                    <div class="item-info">
                                        <div class="item-info__title">
                                            <span class="ttile-text">繳費總額</span>
                                        </div>
                                        <div class="item-info__result">
                                            <span class="result-text" v-if="row.payment_type == 1">
                                                @{{ parseFloat(row._price_review) + parseFloat(row.shipping_fee) | currency }} @{{ row.symbol }} / @{{ row.period_review }}
                                            </span>
                                            <span class="result-text" v-if="row.payment_type == 2">
                                                @{{ parseFloat(row._price_review) + parseFloat(row.shipping_fee) | currency }} @{{ row.symbol }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="item-info">
                                        <div class="item-info__title">
                                            <span class="ttile-text">訂單日期</span>
                                        </div>
                                        <div class="item-info__result">
                                            <span class="result-text">@{{ row.created }}</span>
                                        </div>
                                    </div>
                                    <div class="item-info">
                                        <div class="item-info__title">
                                            <span class="ttile-text">狀態</span>
                                        </div>
                                        <div class="item-info__result">
                                            <span class="result-text" v-if="row.status == 1">
                                                審核成功
                                                <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                            </span>
                                            <span class="result-text" v-if="row.status == -1">
                                                審核失敗
                                                <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                            </span>
                                            <span class="result-text" v-if="row.status == 0">
                                                審核中
                                                <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                            </span>
                                            <span class="result-text" v-if="row.status == 2">
                                                備貨中
                                                <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                            </span>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="order-more">
                            <span class="order-more__text" v-if="Object.keys(list).length < data_total && Object.keys(list).length > 0">載入中...</span>
                            <span class="order-more__text" v-else>沒有更多資料</span>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                        <div class="order">
                            <div class="row date-filter">
                                <div class="col">
                                    <input type="date" class="form-control" id="date_start_2" placeholder="" aria-label="default input example" @input="selectDate(2)">
                                </div>
                                <span class="col">~</span>
                                <div class="col">
                                    <input type="date" class="form-control" id="date_end_2" placeholder="" aria-label="default input example" @input="selectDate(2)">
                                </div>
                            </div>
                            <ul class="order-list">
                                <li class="order-list__item" v-for="(row,index) in list">
                                    <div class="item-info">
                                        <div class="item-info__title">
                                            <span class="ttile-text">訂單編號</span>
                                        </div>
                                        <div class="item-info__result">
                                            <a class="result-text" @click="gotoInfo(row.order_no,row.chain)">@{{ row.order_no }}</a>
                                        </div>
                                    </div>
                                    <div class="item-info">
                                        <div class="item-info__title">
                                            <span class="ttile-text">繳費總額</span>
                                        </div>
                                        <div class="item-info__result">
                                            <span class="result-text" v-if="row.payment_type == 1">
                                                @{{ parseFloat(row._price_review) + parseFloat(row.shipping_fee) | currency }} @{{ row.symbol }} / @{{ row.period_review }}
                                            </span>
                                            <span class="result-text" v-if="row.payment_type == 2">
                                                @{{ parseFloat(row._price_review) + parseFloat(row.shipping_fee) | currency }} @{{ row.symbol }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="item-info">
                                        <div class="item-info__title">
                                            <span class="ttile-text">訂單日期</span>
                                        </div>
                                        <div class="item-info__result">
                                            <span class="result-text">@{{ row.created }}</span>
                                        </div>
                                    </div>
                                    <div class="item-info">
                                        <div class="item-info__title">
                                            <span class="ttile-text">狀態</span>
                                        </div>
                                        <div class="item-info__result">
                                            <span class="result-text" v-if="row.status == 3">
                                                <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                                已出貨
                                            </span>
                                            <span class="result-text" v-if="row.status == 4">
                                                <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                                已送達
                                            </span>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="order-more">
                            <span class="order-more__text" v-if="cur_page < page_total && Object.keys(list).length > 0">載入中...</span>
                            <span class="order-more__text" v-else>沒有更多資料</span>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                        <div class="order">
                            <div class="row date-filter">
                                <div class="col">
                                    <input type="date" class="form-control" id="date_start_3" placeholder="" aria-label="default input example" @input="selectDate(3)">
                                </div>
                                <span class="col">~</span>
                                <div class="col">
                                    <input type="date" class="form-control" id="date_end_3" placeholder="" aria-label="default input example" @input="selectDate(3)">
                                </div>
                            </div>
                            <ul class="order-list">
                                <li class="order-list__item" v-for="(row,index) in list">
                                    <div class="item-info">
                                        <div class="item-info__title">
                                            <span class="ttile-text">訂單編號</span>
                                        </div>
                                        <div class="item-info__result">
                                            <a class="result-text" @click="gotoInfo(row.order_no,row.chain)">@{{ row.order_no }}</a>
                                        </div>
                                    </div>
                                    <div class="item-info">
                                        <div class="item-info__title">
                                            <span class="ttile-text">繳費總額</span>
                                        </div>
                                        <div class="item-info__result">
                                            <span class="result-text" v-if="row.payment_type == 1">
                                                @{{ parseFloat(row._price_review) + parseFloat(row.shipping_fee) | currency }} @{{ row.symbol }} / @{{ row.period_review }}
                                            </span>
                                            <span class="result-text" v-if="row.payment_type == 2">
                                                @{{ parseFloat(row._price_review) + parseFloat(row.shipping_fee) | currency }} @{{ row.symbol }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="item-info">
                                        <div class="item-info__title">
                                            <span class="ttile-text">訂單日期</span>
                                        </div>
                                        <div class="item-info__result">
                                            <span class="result-text">@{{ row.created }}</span>
                                        </div>
                                    </div>
                                    <div class="item-info">
                                        <div class="item-info__title">
                                            <span class="ttile-text">狀態</span>
                                        </div>
                                        <div class="item-info__result">
                                            <span class="result-text" v-if="row.status == -1">
                                                <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                                審核失敗
                                            </span>
                                            <span class="result-text" v-if="row.status == -2">
                                                <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                                已取消
                                            </span>
                                            <span class="result-text" v-if="row.status == -3">
                                                <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                                已退貨
                                            </span>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="order-more">
                            <span class="order-more__text" v-if="cur_page < page_total && Object.keys(list).length > 0">載入中...</span>
                            <span class="order-more__text" v-else>沒有更多資料</span>
                        </div>
                    </div>
                    
                    <div ref="loadTrigger" class="load-trigger"></div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('jquery')
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/tw-city-selector@2.1.1/dist/tw-city-selector.min.js"></script>

@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        components: {
        Datepicker: vuejsDatepicker
      },
        data:{
            url: "{!! URL::route('User.member.getData', ['chain' => $TPL['chain']] ) !!}",
            changeUrl: "{!! URL::route('User.member.changePw', ['chain' => $TPL['chain']] ) !!}",
        	getverifyUrl: "{!! URL::route('User.member.getPhoneVerified', ['chain' => $TPL['chain']] ) !!}",
        	checkverifyUrl: "{!! URL::route('User.member.checkPhoneVerified', ['chain' => $TPL['chain']] ) !!}",
        	Saveurl: "{!! URL::route('User.member.updateData', ['chain' => $TPL['chain']] ) !!}",
        	Orderurl: "{!! URL::route('User.order.getData', ['chain' => $TPL['chain']] ) !!}",
        	CategoryList: @json($BASE_TPL['CategoryList']),
            info: {},
            list: {},
            page_type: '{!! $TPL["page"] !!}',
            current_county: '台北市',
            current_district: '中正區',
            current_addr: '',
            orderStatus: 1,
            cur_page: 0,
            page_total: 1,
            page_size: 1,
            data_total: 0,
            str_alert: '',
            date_start: '',
            date_end: '',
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
                this.getData(this.page_type);
            });  
        },
        mounted() {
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
                        
                        this.getOrder();
                        this.loading = true;
                    }
                });
            
                if (this.$refs.loadTrigger) {
                    this.observer.observe(this.$refs.loadTrigger);
                }
            },
            getData: function(type){
                
                this.page_type = type;
                
                if(type == 'info'){
                    this.getMember();
                }else if(type == 'order'){
                    this.$nextTick(() => {
                        this.setupObserver(); // 確保 DOM 已經渲染出 loadTrigger 才綁定
                    });
                }
                
            },
            getMember: function(){
                
                this.orderStatus = 1;
                
                try{
                    axios.post(this.url,{
                        
                    }).then(function(response){
                        console.log(response.data);
                        
                        vm.info = response.data.Info;
                        
                        let str = vm.info.addr;
                        
                        str = str.replace(/臺/g, '台');
                        
                        const county = str.split('縣');
                        const city = str.split('市');
                              
                        if(typeof(county[1]) != 'undefined'){
                                    
                            vm.current_county = county[0]+'縣';
                                    
                            const city = county[1].split('市');
                            const township = county[1].split('鎮');
                            const country = county[1].split('鄉');
                            
                            if(typeof(city[1]) != 'undefined'){
                                vm.current_district = city[0]+'市';
                                vm.current_addr = city[1];
                                      
                            }else if(typeof(township[1]) != 'undefined'){
                                vm.current_district = township[0]+'鎮';
                                vm.current_addr = township[1];
                                      
                            }else if(typeof(country[1]) != 'undefined'){
                                vm.current_district = country[0]+'鄉';
                                vm.current_addr = country[1];
                                      
                            }
                                    
                        }else{
                            const district = city[1].split('區');
                            
                            vm.current_county = city[0]+'市';
                            vm.current_district = district[0]+'區';
                            vm.current_addr = district[1];
                                    
                        }
                        
                        const twzipcode = new TwCitySelector({
                            el: '.city',
                          	elCounty: '.county',
                          	elDistrict: '.district',
                          	elZipcode: '.zipcode',
                          	countyValue: vm.current_county,
                          	districtValue: vm.current_district
                        });
                        
                    })
                }catch(e){
                    console.log(e);
                }
            },
            getOrder: function(){
                if (this.loading || this.rendering) return;
                this.cur_page = this.cur_page + 1;
                
                
                try{
                    axios.post(this.Orderurl,{
                        orderStatus: this.orderStatus,
                        date_start: this.date_start,
                        date_end: this.date_end,
                        cur_page: this.cur_page
                    }).then(function(response){
                        console.log(response.data);
                        
                        vm.ary_page = response.data.ary_page;
                        
                        if(vm.cur_page > 1){
                            
                            for(var i = 0;i<Object.keys(response.data.list.data).length;i++){
                                
                                let list = vm.list;
                                vm.list = {};
                                    
                                let keys = Object.keys(list);
                                let maxKey = keys.length > 0 ? Math.max(...keys) : -1;
                                
                                // 生成新的鍵並將新資料加入物件
                                let newKey = (maxKey + 1).toString(); // 新的鍵值
                                    
                                list[newKey] = response.data.list.data[i]; // 將新資料加到物件中
                                vm.list = list;
                            }
                        }else{
                            vm.list = response.data.list.data;
                        }
                        
                        for(var i=0; i< Object.keys(vm.list).length; i++){
                            
                            if(vm.list[i].interest_type_review == 1){
                                vm.list[i]._interest = vm.list[i].interest;
                                
                            }else{
                                vm.list[i]._interest = Math.round(parseInt(vm.list[i].price_review) * (parseFloat(vm.list[i].interest_review)/100));
                            }
                            
                            vm.list[i]._price_review = parseFloat(vm.list[i].price_review) + parseFloat(vm.list[i]._interest);
                        }
                        
                        vm.loading = false;
                        vm.rendering = false;
                        
                        if(!vm.list || vm.list.length <= 0){
                            vm.oops_show = true;
                            vm.cur_page = 1;
                            vm.page_total = 1;
                            vm.table_str = '查無資料';
                            $('.loading').hide();
                        }else{
                            	
                            vm.oops_show = false;
                            // 分頁
                            // 總頁數
                            vm.page_total = response.data.list.last_page;
                            // 一頁幾筆
                            vm.page_size = response.data.list.per_page;
                            vm.data_total = response.data.list.total;
                                
                            $('.loading').hide();
                        }
                        
                    })
                }catch(e){
                    
                    vm.loading = false;
                    vm.rendering = false;
                    console.log(e);
                }
            },
            formatDate(date) {
                if (!date) return ''
                if (typeof date === 'string') {
                    date = new Date(date)
                }
                if (!(date instanceof Date) || isNaN(date)) return ''
                const y = date.getFullYear()
                const m = String(date.getMonth() + 1).padStart(2, '0')
                const d = String(date.getDate()).padStart(2, '0')
                return `${y}-${m}-${d}`
            },
    		selectDate: function(status){
    		    if(status == 1){
    		        
    		        this.date_start = $('#date_start_1').val();
    		        this.date_end = $('#date_end_1').val();
    		        
    		    }else if(status == 2){
    		        
    		        this.date_start = $('#date_start_2').val();
    		        this.date_end = $('#date_end_2').val();
    		        
    		    }else if(status == 3){
    		        
    		        this.date_start = $('#date_start_3').val();
    		        this.date_end = $('#date_end_3').val();
    		        
    		    }
    		    this.cur_page = 0;
    		    this.getOrder();
    		},
    		changeStatus: function(orderStatus){
                this.orderStatus = orderStatus;
                this.cur_page = 0;
                this.list = {};
                
                if(orderStatus == 1){
                    $('#date_start_2').val('');
                    $('#date_end_2').val('');
                    $('#date_start_3').val('');
                    $('#date_end_3').val('');
                }else if(orderStatus == 2){
                    $('#date_start_1').val('');
                    $('#date_end_1').val('');
                    $('#date_start_3').val('');
                    $('#date_end_3').val('');
                }else if(orderStatus == 3){
                    $('#date_start_1').val('');
                    $('#date_end_1').val('');
                    $('#date_start_2').val('');
                    $('#date_end_2').val('');
                }
                
                this.date_start = '';
    		    this.date_end = '';
                
                this.getData('order');
            },
    		saveData: function(){
    		    
    		    $('#error_alert').hide();
    		    
    		    this.info.addr = this.current_county + this.current_district + this.current_addr;
    		    this.info.current_county = this.current_county;
    		    this.info.current_district = this.current_district;
    		    this.info.current_addr = this.current_addr;
    		    this.info.birth = this.formatDate(this.info.birth);
    			
    			try{
    				axios.post(this.Saveurl,{
    					info: this.info
    				}).then(function(response){
    					console.log(response.data);
    					
    					if(response.data.status){
    						$('#success').show();
    						$('#error_alert').hide();
    						
    						var headerHeight = $('.main-content').outerHeight(); // 獲取header的高度
						    var targetOffset = $('#success').offset().top; // 獲取目標 div 的位置
						    var scrollTo = targetOffset - headerHeight; // 調整滾動位置，減去 header 高度
						        
						    window.location.hash = 'success';
						        
    						setTimeout(function() {
    							window.location.reload();
							}, 3000);
    						
    					}else if(!response.data.status && response.data.type == 'Vali-bad'){
    						vm.str_alert = '';
    						let error_data = response.data.core_msg.core_msg;
    						let str_alert = '';
                        
                			error_data.forEach(function(item, index){
                				
                				if(item == 'name'){
                					if(str_alert == ''){
                						str_alert = '姓名';
                					}else{
                					    if (!str_alert.includes("姓名")) {
                						    str_alert = str_alert + '、姓名';
                					    }
                					}
                				}else if(item == 'birth'){
                					if(str_alert == ''){
                						str_alert = '生日';
                					}else{
                					    if (!str_alert.includes("生日")) {
                						    str_alert = str_alert + '、生日';
                					    }
                					}
                				}else if(item == 'phone'){
                					if(str_alert == ''){
                						str_alert = '手機號碼';
                					}else{
                					    if (!str_alert.includes("手機號碼")) {
                						    str_alert = str_alert + '、手機號碼';
                					    }
                					}
                				
                				}else if(item == 'email'){
                					if(str_alert == ''){
                						str_alert = '電子信箱';
                					}else{
                					    if (!str_alert.includes("電子信箱")) {
                						    str_alert = str_alert + '、電子信箱';
                					    }
                					}
                				}else if(item == 'addr' || item == 'current_county' || item == 'current_district' || item == 'current_addr'){
                					if(str_alert == ''){
                						str_alert = '個人地址';
                					}else{
                					    if (!str_alert.includes("個人地址")) {
                						    str_alert = str_alert + '、個人地址';
                					    }
                					}
                				}
                				
                				if(str_alert != ''){
                					vm.str_alert = '以下欄位有誤 : ' + str_alert + '!';
                				}
                				
                				Vue.nextTick(function() {
                    				$('#error_alert').show();
                    				
                    				var headerHeight = $('.main-content').outerHeight(); // 獲取header的高度
    						        var targetOffset = $('#error_alert').offset().top; // 獲取目標 div 的位置
    						        var scrollTo = targetOffset - headerHeight; // 調整滾動位置，減去 header 高度
    						        
    						        window.location.hash = 'error_alert';
    						    });
                			})
    						
    					}else{
    						vm.str_alert = '變更失敗！'
    						
    						Vue.nextTick(function() {
        						$('#error_alert').show();
        						
        						var headerHeight = $('.main-content').outerHeight(); // 獲取header的高度
    						    var targetOffset = $('#error_alert').offset().top; // 獲取目標 div 的位置
    						    var scrollTo = targetOffset - headerHeight; // 調整滾動位置，減去 header 高度
    						        
    						    window.location.hash = 'error_alert';
    						});
    					}
    					
    				}).catch(function(e){
    					console.log(e);
    				})
    			}catch(e){
    				console.log(e);
    			}
    		},
    		gotoInfo: function(order_no){
                
                window.location.href = "{!! URL::route('User.view.orderInfo', ['chain' => $TPL['chain'], 'order' => '__order_no__']) !!}".replace('__order_no__', order_no);
                
            },
            Showreply: function(reply){
                
                if(reply != null){
		            var reg=new RegExp("<br/>","g");
                    if(reply != null){
                        reply = reply.replace(reg,"\r\n");console.log(reply);
                        var array = reply.split("\r\n");console.log(array);
                        
                    }
                    
                    var _reply = {};
                    
                    for(var i=0; i<array.length; i++){
                        var _array = array[i].split("|");
                        _reply[i] = {};
                        _reply[i]['time'] = _array[0];
                        _reply[i]['content'] = _array[1];
                        
                    }
                    
                    vm_reply.arr_reply = _reply;
                    console.log(_reply);
                    $('#replyMessage').modal('show');
		        }else{
		            $('#replyMessage').modal('hide');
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
        	currency(price){
              var Coin = parseFloat(price);
              var formattedPrice = Coin.toFixed(2);
              return formattedPrice.toLocaleString('en-US');  /* 寫法二：轉為千分號*/ 
            }
        }
    })
</script>
@stop