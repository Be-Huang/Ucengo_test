@extends('front.template')

@section('content.main')

    @include('front.layouts.slider')
    
    <div class="scroll-content">
        <div class="breadcrumb-wrap -back -gray">
            <a class="breadcrumb-lf" href="javascript:history.go(-1)">
                <i class="fa-solid fa-chevron-left"></i>
                <h3 class="breadcrumb-title">訂單編號 : @{{ order_no }}</h3>
            </a>
        </div>
        <div class="order-detail">
            <ul class="order-list">
                <li class="order-list__item">
                    <div class="item-info">
                        <div class="item-info__title">
                            <span class="ttile-text">訂單編號</span>
                        </div>
                        <div class="item-info__result">
                            <a href="#" class="result-text">@{{ order_no }}</a>
                        </div>
                    </div>
                    <div class="item-info">
                        <div class="item-info__title">
                            <span class="ttile-text">訂單日期</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text">@{{ info.created }}</span>
                        </div>
                    </div>
                    <div class="item-info">
                        <div class="item-info__title">
                            <span class="ttile-text">狀態</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text" v-if="info.status == 0">審核中</span>
                            <span class="result-text" v-if="info.status == 1">審核成功</span>
                            <span class="result-text" v-if="info.status == 2">備貨中</span>
                            <span class="result-text" v-if="info.status == 3">已出貨</span>
                            <span class="result-text" v-if="info.status == 4">已送達</span>
                            <span class="result-text" v-if="info.status == -1">審核失敗</span>
                            <span class="result-text" v-if="info.status == -2">已取消</span>
                            <span class="result-text" v-if="info.status == -3">已退貨</span>
                        </div>
                    </div>
                    <div class="item-info" v-if="Object.keys(returnData).length > 0">
                        <div class="item-info__title">
                            <span class="ttile-text">退貨狀態</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text" v-if="returnData.status == -1">審核中 (單號： @{{ returnData.no }})</span>
                            <span class="result-text" v-if="returnData.status == 1">通過 待退款 (單號： @{{ returnData.no }})</span>
                            <span class="result-text" v-if="returnData.status == 2">通過 已退款 (單號： @{{ returnData.no }})</span>
                            <span class="result-text" v-if="returnData.status == 0">否決 (單號： @{{ returnData.no }})</span>
                        </div>
                    </div>
                    <hr>
                    <div class="item-info">
                        <div class="item-info__title">
                            <span class="ttile-text">繳費總額</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text" v-if="info.payment_type == 1">
                                @{{ parseFloat(info.price_review) | currency }} @{{ info.symbol }} / @{{ info.period_review }} 期
                            </span>
                            <span class="result-text" v-if="info.payment_type == 2">
                                @{{ parseFloat(info.price_review) | currency }} @{{ info.symbol }}
                            </span>
                        </div>
                    </div>
                    <div class="item-info">
                        <div class="item-info__title">
                            <span class="ttile-text">運費</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text">@{{ info.shipping_fee | currency }} @{{ info.symbol }}</span>
                        </div>
                    </div>
                    <div class="item-info" v-if="info.payment_type == 1">
                        <div class="item-info__title">
                            <span class="ttile-text">總繳費期數</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text">@{{ direct.txID }}</span>
                        </div>
                    </div>
                    <div class="item-info" v-if="info.payment_type == 1 && info.status >= 3">
                        <div class="item-info__title">
                            <span class="ttile-text">已繳款期數</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text">@{{ direct.txID }}</span>
                        </div>
                    </div>
                    <div class="item-info" v-if="info.payment_type == 1 && info.status >= 3">
                        <div class="item-info__title">
                            <span class="ttile-text">已繳款額</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text">@{{ direct.txID }}</span>
                        </div>
                    </div>
                    <div class="item-info" v-if="info.payment_type == 1 && info.status >= 3">
                        <div class="item-info__title">
                            <span class="ttile-text">尚未繳款期數</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text">@{{ direct.txID }}</span>
                        </div>
                    </div>
                    <div class="item-info" v-if="info.payment_type == 1 && info.status >= 3">
                        <div class="item-info__title">
                            <span class="ttile-text">尚未繳款金額</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text">@{{ direct.txID }}</span>
                        </div>
                    </div>
                    <div class="item-info" v-if="info.payment_type == 2">
                        <div class="item-info__title">
                            <span class="ttile-text">繳費哈希</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text"><a @click="checkHash(direct.txID)">@{{ direct.txID | maskString }}</a></span>
                        </div>
                    </div>
                    <div class="item-info" v-if="info.payment_type == 2">
                        <div class="item-info__title">
                            <span class="ttile-text">交易狀態</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text">@{{ direct.status }}</span>
                        </div>
                    </div>
                    <div class="item-info">
                        <div class="item-info__title">
                            <span class="ttile-text">交易金額</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text">@{{ price_review | currency }} @{{ info.symbol }}</span>
                        </div>
                    </div>
                  </li>
                <li class="order-list__item">
                    <div class="item-info">
                        <div class="item-info__title">
                            <span class="ttile-text">收件人</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text">@{{ purchaser.name }}</span>
                        </div>
                    </div>
                    <div class="item-info">
                        <div class="item-info__title">
                            <span class="ttile-text">地址</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text">@{{ purchaser.current_addr }}</span>
                        </div>
                    </div>
                    <div class="item-info">
                        <div class="item-info__title">
                            <span class="ttile-text">出貨狀態</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text" v-if="info.status == 0">處理中</span>
                            <span class="result-text" v-if="info.status == 1">審核成功</span>
                            <span class="result-text" v-if="info.status == 2">備貨中</span>
                            <span class="result-text" v-if="info.status == 3">已出貨</span>
                            <span class="result-text" v-if="info.status == 4">已送達</span>
                            <span class="result-text" v-if="info.status == -1">審核失敗</span>
                            <span class="result-text" v-if="info.status == -2">已取消</span>
                            <span class="result-text" v-if="info.status == -3">已退貨</span>
                        </div>
                    </div>
                    <div class="item-info">
                        <div class="item-info__title">
                            <span class="ttile-text">物流公司</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text">@{{ purchaser.freight_carrier }}</span>
                        </div>
                    </div>
                    <div class="item-info">
                        <div class="item-info__title">
                            <span class="ttile-text">貨運單號</span>
                        </div>
                        <div class="item-info__result">
                            <span class="result-text">@{{ purchaser.delivery_no }}</span>
                        </div>
                    </div>
                </li>
            </ul>
            <div class="accordion" id="accordionPanelsStayOpenExample">
                <div class="accordion-item" v-if="info.status >= 3 && info.payment_type == 1">
                    <h2 class="accordion-header" id="panelsStayOpen-headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
                            分期表
                        </button>
                    </h2>
                    <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingOne">
                        <div class="accordion-body">
                            <ul class="hr-list">
                                <li class="hr-list__item">
                                    <p class="item-title">期數</p>
                                    <span class="item-result">金額</span>
                                    <span class="item-result">截止日</span>
                                    <span class="item-result">狀態</span>
                                    <span class="item-result">繳款日期</span>
                                    <span class="item-result">繳費</span>
                                </li>
                                <li class="hr-list__item" v-for="(row,index) in ary_installment">
                                    <p class="item-title">@{{ row.period }} 期</p>
                                    <span class="item-result">@{{ row.monthly_pay }} @{{ selectCoin }}</span>
                                    <span class="item-result">@{{ row.deadline }}</span>
                                    <span class="item-result">
                                        <label v-if="info.installment_status == 2 && row.payment == 0" style="color:gray">已提前結案</label>
                                        <label v-else-if="nowDate > row.deadline && row.payment == 0" style="color:red">已逾期</label>
                                        <label v-else-if="row.payment > (row.monthly_pay + row.late_fee) && row.payment_date > row.deadline && row.payment != 0" style="color:brown">逾期-溢繳</label>
                                        <label v-else-if="row.payment < (row.monthly_pay + row.late_fee) && row.payment_date > row.deadline && row.payment != 0" style="color:orange">逾期-金額不足</label>
                                        <label v-else-if="row.payment_date > row.deadline && row.payment != 0" style="color:gray">逾期繳費完成</label>
                                        <label v-else-if="row.payment == 0 && row.write_off_Info != null" style="color:orange">待審核</label>
                                        <label v-else-if="row.payment == 0" style="color:blue">尚未繳費</label>
                                        <label v-else-if="row.payment > (row.monthly_pay + row.late_fee)" style="color:green">溢繳</label>
                                        <label v-else-if="row.payment < (row.monthly_pay + row.late_fee)" style="color:brown">金額不足</label>
                                        <label v-else-if="row.payment == (row.monthly_pay + row.late_fee)">已繳費</label>
                                    </span>
                                    <span class="item-result">@{{ row.payment_date }}</span>
                                    <span class="item-result"><a @click="payToken(row.id,row.monthly_pay)">繳費</a></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="panelsStayOpen-headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="false" aria-controls="panelsStayOpen-collapseTwo">
                            商品內容
                        </button>
                    </h2>
                    <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingTwo">
                        <div class="accordion-body">
                            <div class="cart-list" v-for="(row,index) in detail">
                                <div class="cart-list__item" >
                                    <div class="item-img">
                                        <img :src="row.src" alt="" class="item-img__img">
                                    </div>
                                    <div class="item-info">
                                        <h5 class="item-info__title">@{{ row.p_name }}</h5>
                                        <p class="item-info__text" v-if="row.Combination.attr1_name != null">
                                            @{{ row.Combination.attr1_name }}: <span>@{{ row.Combination.attrd1_name }}</span>
                                        </p>
                                        <p class="item-info__text" v-if="row.Combination.attr2_name != null">
                                            @{{ row.Combination.attr2_name }}: <span>@{{ row.Combination.attrd2_name }}</span>
                                        </p>
                                        <h6 class="item-info__price">
                                            <p class="price-text">@{{ row.price_review | currency }} @{{ row.symbol }}</p>
                                            <p class="price-text" v-if="row.payment_type == 1">
                                                @{{ row.monthly_payment | currency }} @{{ row.symbol }} / @{{ row.period_review | currency }}期
                                            </p>
                                            <p class="price-txt" v-if="row.price_total != row.price_review && row.price_review > row.price_total">
                                                @{{ row.price_total | currency }} @{{ row.symbol }}
                                            </p>
                                        </h6>
                                        <p class="item-info__text">數量: <span>@{{ row.num }}</span></p>
                                    </div>
                                </div>
                                <a class="btn btn-ghost btn-full" @click="setReview(row.o_id,row.p_id)" v-if="Object.keys(row.reviewData).length == 0">評價</a>
                                <a class="btn btn-gray btn-full" @click="gotoReview(row.reviewData)" v-else>評價內容</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cancel-btn" v-if="info.status >= 3 && info.return_period < 10 && Object.keys(returnData).length == 0">
            <a class="btn btn-cancel btn-full" @click="gotoReturn()">退貨申請</a>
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
            url: "{!! URL::route('User.order.getInfo', ['chain' => $TPL['chain']] ) !!}",
            payurl: "{!! URL::route('User.installment.getPayCode', ['chain' => $TPL['chain']] ) !!}",
            payDirecturl: "{!! URL::route('User.order.getDirectCode', ['chain' => $TPL['chain']] ) !!}",
            infourl: "{!! URL::route('User.view.payInfo', ['chain' => $TPL['chain']] ) !!}",
            reviewurl: "{!! URL::route('User.review.saveData', ['chain' => $TPL['chain']] ) !!}",
            info: {},
            detail: {},
            direct: {},
            payData: {},
            purchaser: {},
            returnData: {},
            reviewData: {},
            list: {},
            ary_installment: {},
            CategoryList: @json($BASE_TPL['CategoryList']),
            page_type: '{!! $TPL["page"] !!}',
            order_no: '{!! $TPL["order_no"] !!}',
            price_review: 0,
            num: 0,
            nowDate: '',
            orderStatus: 1,
            selectCoin:'USDT',
            second_tab: false,
            ary_secondTab: {},
            CategoryTitle: ''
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
                        order_no: this.order_no
                    }).then(function(response){
                        console.log(response.data);
                        vm.info = response.data.Info;
                        vm.detail = response.data.Detail;
                        vm.direct = response.data.DirectData;
                        vm.ary_installment = response.data.installment.data;
                        vm.payData = response.data.DirectData;
                        vm.purchaser = response.data.PurchaseData;
                        vm.returnData = response.data.ReturnData;

                        if(vm.info.paymeny_type == 1){
                            
                            if(vm.info.interest_type_review == 1){
                                vm.info._interest = vm.info.interest_review;
                                    
                            }else{
                                vm.info._interest = Math.round(parseFloat(vm.info.price_review) * (parseFloat(vm.info.interest_review)/100));
                            }
                            
                            vm.price_review = parseFloat(vm.info.price_review) + parseFloat(vm.info._interest) + parseFloat(vm.info.shipping_fee);
                        }else{
                            
                            vm.info._interest = 0; //直購無利息
                            vm.price_review = parseFloat(vm.info.price_review) + parseFloat(vm.info.shipping_fee);
                        }
                        
                        for(var i=0;i< Object.keys(vm.detail).length;i++){
                                
                            vm.detail[i].price_review = parseFloat(vm.detail[i].price_review) + parseFloat(vm.info._interest);
                            vm.detail[i].price_total = vm.detail[i].num * vm.detail[i].price_review;
                            vm.num = parseInt(vm.num) + parseInt(vm.detail[i].num);
                        }
                        
                        
                        let day = new Date().getDate();
            			let month = new Date().getMonth();
            			let year = new Date().getFullYear();
            			let hour = new Date().getHours();
            			let min = new Date().getMinutes();
            			let second = new Date().getSeconds();
            			month = month + 1;
            					
            			if(month < 10){
            				month = '0' + month;
            			}
            			if(day < 10){
            				day = '0' + day;
            			}
                        
                        vm.nowDate = year + '-' + month + '-' + day;
                        
                        if(vm.info.status >= 3 && vm.info.payment_type == 1){
                            
                            for(var i=0;i<vm.ary_installment.length; i++){
                				vm.ary_installment[i]['datediff'] = ((new Date(vm.nowDate).getTime()-new Date(vm.ary_installment[i]['deadline']).getTime())/1000/60/60/24); //繳費到期與本日區間(相差10天內才顯示繳款按鈕)
                				
                				vm.ary_installment[i]['ecpay_endDate'] = vm.ary_installment[i]['ecpay_endDate'] + ' ' + vm.ary_installment[i]['ecpay_endTime'];
                				
                				vm.ary_installment[0]['has_payment'] = 0;
                				
                				if(vm.ary_installment[0]['payment'] == 0){
                				    vm.ary_installment[0]['has_payment'] = 1;  //顯示可繳款按鈕(頭期未繳) 1:可繳 0:不可繳(未到繳費||已繳費)
                				}
                				
                				if(i >=1 && vm.ary_installment[i-1]['payment'] != 0 && vm.ary_installment[i]['payment'] == 0 && vm.ary_installment[0]['payment'] != 0){
                				    vm.ary_installment[i]['has_payment'] = 1;  //顯示可繳款按鈕(上期已繳&&這期未繳&&頭期已繳)
                				}
                				
                				// vm.ary_installment[i]['monthly_total'] = parseInt(vm.ary_installment[i]['monthly_pay']) + parseInt(vm.ary_installment[i]['late_fee']);
                			}
                        }
                    })
                }catch(e){
                    console.log(e);
                }
            },
            pay: function(id){
                $('#sendForm_id').val(id);
            	$('#sendForm').submit();
            },
            gotoInfo: function(key){
                var period = (Array(3).join('0') + this.ary_installment[key].period).slice(-3); 
                $('#order').val(this.info.order_no + period);
            	$('#InfoForm').submit();
            },
            payDirect: function(id){
                $('#sendDirect_id').val(id);
            	$('#sendDirect').submit();
            },
            payToken: function(id,amount){
                console.log(id);
                $('#send_addr').val(this.send_toaddr);
                $('#send_amount').val(amount);
                
                // $('#eth_test').click();
                // sendTransaction();
            },
            gotoDirectInfo: function(){
                $('#order').val(this.info.order_no);
            	$('#InfoForm').submit();
            },
            checkHash: function(hash){
                
                if('{!! $TPL["chain"] !!}' == 'tron'){
                    window.location.href='{!! $BASE_TPL["tron_transaction_url"] !!}#/transaction/'+hash;
                }else if('{!! $TPL["chain"] !!}' == 'ethereum'){
                    window.location.href='{!! $BASE_TPL["ethereum_transaction_url"] !!}'+hash;
                }
                
            },
            setReview: function(o_id,p_id){
                Swal.fire({
                    title: '請留下您的評價',
                    width: 500,
                    html: `
                    <style>
                        .swal2-html-container {
                            overflow-x: hidden;
                        }
                        .star-rating {
                            display: flex;
                            justify-content: center;
                            gap: 8px;
                            font-size: 28px;
                            margin-bottom: 12px;
                        }
                        .fa-star {
                            color: #ccc;
                            cursor: pointer;
                        }
                        .fa-star.selected {
                            color: #ffdd14;
                        }
                        .custom-textarea {
                            width: 100%;
                            max-width: 100%;
                            height: 100px;
                            box-sizing: border-box;
                            resize: none;
                            padding: 8px;
                            font-size: 16px;
                            border: 1px solid #ccc;
                            border-radius: 4px;
                        }
                    </style>
                
                    <div class="star-rating" id="star-container">
                        <i class="fa-regular fa-star" data-value="1"></i>
                        <i class="fa-regular fa-star" data-value="2"></i>
                        <i class="fa-regular fa-star" data-value="3"></i>
                        <i class="fa-regular fa-star" data-value="4"></i>
                        <i class="fa-regular fa-star" data-value="5"></i>
                    </div>
                    <textarea id="input-review" class="custom-textarea" placeholder="寫下您的評論..."></textarea>
                    `,
                    confirmButtonText: '送出',
                    focusConfirm: false,
                    preConfirm: () => {
                        const stars = document.querySelectorAll('.star-rating .fa-star.selected').length;
                        const review = document.getElementById('input-review').value.trim();
                
                        if (stars === 0 || review === '') {
                            Swal.showValidationMessage('請選擇星等並填寫評論');
                            return false;
                        }
                
                        return {
                            star_rating: stars,
                            review: review
                        };
                    },
                    didOpen: () => {
                        const stars = document.querySelectorAll('#star-container i');
                        stars.forEach(star => {
                            star.addEventListener('click', () => {
                                const value = parseInt(star.getAttribute('data-value'));
                                stars.forEach(s => {
                                    const sVal = parseInt(s.getAttribute('data-value'));
                                    if (sVal <= value) {
                                        s.classList.add('selected', 'fa-solid');
                                        s.classList.remove('fa-regular');
                                    } else {
                                        s.classList.remove('selected', 'fa-solid');
                                        s.classList.add('fa-regular');
                                    }
                                });
                            });
                        });
                    }
                }).then(result => {
                    if (result.isConfirmed) {
                        this.reviewData = result.value;
                        
                        this.reviewData.o_id = o_id;
                        this.reviewData.p_id = p_id;
                        console.log(this.reviewData);
                        
                        try{
                            
                            axios.post(this.reviewurl,{
                                reviewData: this.reviewData
                            }).then(function(response){
                                console.log(response.data);
                                
                                if(response.data.status){
                                    Swal.fire({
            					    	title: '成功',
            						   	text: "感謝您的評價。",
            							icon: 'success',
            							confirmButtonColor: '#F88600',
            						}).then(function () {
            						    vm.getData();
            			                return;
            		               	});
                                }else{
                                    Swal.fire('送出失敗', '請稍後再試', 'error');
                                }
                            }).catch(function(e){
                                Swal.fire('送出失敗', '請稍後再試', 'error');
                                console.log(e);
                            });
                            
                        }catch(e){
                            Swal.fire('送出失敗', '請稍後再試', 'error');
                            console.log(e);
                        }
                    }
                });

            },
            gotoReview: function(reviewData){
                var ary_review = JSON.parse(JSON.stringify(reviewData));
                console.log(ary_review);
                
                const rating = ary_review.star_rating; // 1~5 顆星
                const review = ary_review.review;
                
                // 產生星星 HTML
                let starHtml = '';
                for (let i = 1; i <= 5; i++) {
                    if (i <= rating) {
                        starHtml += '<i class="fa-solid fa-star" style="color: gold; margin-right: 2px;"></i>';
                    } else {
                        starHtml += '<i class="fa-regular fa-star" style="color: lightgray; margin-right: 2px;"></i>';
                    }
                }
                
                Swal.fire({
                    title: '您的評價',
                    html: `
                        <style>
                            .swal2-html-container {
                                overflow-x: hidden;
                                text-align: left;
                            }
                            .star-rating {
                                display: flex;
                                justify-content: center;
                                gap: 8px;
                                font-size: 28px;
                                margin-bottom: 12px;
                            }
                            .fa-star {
                                color: #ccc;
                                cursor: pointer;
                            }
                            .fa-star.selected {
                                color: #ffdd14;
                            }
                            .form-group {
                                margin-bottom: 12px;
                            }
                            .form-label {
                                display: inline-block;
                                width: 60px;
                                font-weight: bold;
                            }
                            .form-input, .form-textarea {
                                width: calc(100% - 70px);
                                box-sizing: border-box;
                                padding: 6px;
                                font-size: 14px;
                                border: 1px solid #ccc;
                                border-radius: 4px;
                                vertical-align: middle;
                            }
                            .form-textarea {
                                height: 100px;
                                resize: none;
                                border: none;
                            }
                        </style>
                        <div class="form-group">
                            <label class="form-label">評價：</label>
                            ${starHtml}
                        </div>
                
                        <div class="form-group">
                            <label class="form-label">內容：</label>
                            <textarea class="form-textarea" disabled>${review}</textarea>
                        </div>
                    `,
                    confirmButtonText: '關閉',
                    width: 500
                });

            },
            gotoReturn: function(){
                var order_no = '{!! $TPL["order_no"] !!}';
                window.location.href = "{!! URL::route('User.view.orderReturn', ['chain' => $TPL['chain'], 'order' => '__order_no__']) !!}".replace('__order_no__', order_no);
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
            },
            maskString(value) {
                if (typeof value !== 'string') return value;
                return value.replace(/(\w{8})\w*(\w{8})/, '$1.....$2');
            }
        }
    })
</script>
@stop