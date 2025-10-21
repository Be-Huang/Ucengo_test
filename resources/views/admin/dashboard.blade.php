@extends('admin.template')

@section('content.main')

<div class="content-wrapper pb-0">
    <div class="row">
        <div class="col-xl-4 grid-margin">
            <div class="card card-stat stretch-card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="text-white">
                            <h3 class="font-weight-bold mb-0">@{{ dateData.orders | int }}</h3>
                            <h6>當日訂單數</h6>
                        </div>
                        <div class="text-white">
                            <span class="mdi mdi-clipboard-text" style="font-size: 70px"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card card-stat stretch-card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="text-white">
                            <h3 class="font-weight-bold mb-0">@{{ monthData.orders | int }}</h3>
                            <h6>當月訂單數</h6>
                        </div>
                        <div class="text-white">
                            <span class="mdi mdi-clipboard-pulse" style="font-size: 70px"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 grid-margin">
            <div class="card card-stat stretch-card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="text-white">
                            <h3 class="font-weight-bold mb-0">@{{ dateData.revenue | currency }} USDT</h3>
                            <h6>當日營業額</h6>
                        </div>
                        <div class="text-white">
                            <span class="mdi mdi-cash" style="font-size: 70px"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card card-stat stretch-card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="text-white">
                            <h3 class="font-weight-bold mb-0">@{{ monthData.revenue | currency }} USDT</h3>
                            <h6>當月營業額</h6>
                        </div>
                        <div class="text-white">
                            <span class="mdi mdi-cash-multiple" style="font-size: 70px"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 grid-margin">
            <div class="card card-stat stretch-card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="text-white">
                            <h3 class="font-weight-bold mb-0">@{{ Object.keys(memberData).length | int }}</h3>
                            <h6>會員註冊人數</h6>
                        </div>
                        <div class="text-white">
                            <span class="mdi mdi-account-plus" style="font-size: 70px"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card card-stat stretch-card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="text-white">
                            <h3 class="font-weight-bold mb-0">@{{ Object.keys(productData).length | int }}</h3>
                            <h6>商品總數</h6>
                        </div>
                        <div class="text-white">
                            <span class="mdi mdi-archive" style="font-size: 70px"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- first row starts here -->
    <div class="row">
        <div class="col-xl-6 stretch-card grid-margin">
            <div class="card">
                <div class="card-body">
                    <canvas id="daysRevenueChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-sm-6 stretch-card grid-margin">
            <div class="card">
                <div class="card-body">
                    <canvas id="monthlyRevenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <!-- chart row starts here -->
    <div class="row">
        <div class="col-xl-12 stretch-card grid-margin">
            <div class="card">
                <div class="card-body pb-0">
                    <h4 class="card-title" style="padding-bottom: 10px;">
                        <span class="mdi mdi-crown"></span>
                        當月熱銷商品TOP3 
                        <span class="mdi mdi-chevron-right-circle"></span>
                    </h4>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-4 stretch-card grid-margin" v-for="(row,index) in top3_month">
            <div class="card">
                <div class="card-body p-0">
                    <img class="img-fluid" :src="row.image" alt="" />
                </div>
                <div class="card-body px-3 text-dark">
                    <div class="d-flex justify-content-between">
                        <p class="text-muted font-13 mb-0">@{{ row.name1 }} @{{ row.name2 }}</p>
                    </div>
                    <h5 class="font-weight-semibold">@{{ row.p_name }}</h5>
                    <div class="d-flex justify-content-between font-weight-semibold">
                        <p class="mb-0">
                            <i class="mdi mdi-star star-color pr-1"></i>@{{ row.rating | rating }} (@{{ row.total_rating | int }})
                        </p>
                        <p class="mb-0">售出 @{{ row.total_quantity | int }}/月銷售</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12 stretch-card grid-margin">
            <div class="card">
                <div class="card-body pb-0">
                    <h4 class="card-title" style="padding-bottom: 10px;">
                        <span class="mdi mdi-crown"></span>
                        累積熱銷商品TOP3 
                        <span class="mdi mdi-chevron-right-circle"></span>
                    </h4>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-4 stretch-card grid-margin" v-for="(row,index) in top3_total">
            <div class="card">
                <div class="card-body p-0">
                    <img class="img-fluid" :src="row.image" alt="" />
                </div>
                <div class="card-body px-3 text-dark">
                    <div class="d-flex justify-content-between">
                        <p class="text-muted font-13 mb-0">@{{ row.name1 }} @{{ row.name2 }}</p>
                    </div>
                    <h5 class="font-weight-semibold">@{{ row.p_name }}</h5>
                    <div class="d-flex justify-content-between font-weight-semibold">
                        <p class="mb-0">
                            <i class="mdi mdi-star star-color pr-1"></i>@{{ row.rating | rating }} (@{{ row.total_rating | int }})
                        </p>
                        <p class="mb-0">售出 @{{ row.total_quantity | int }}/總銷售</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('jquery')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('Admin.dashboard.getData', [] ) !!}",
            memberData:{},
            productData:{},
            dateData: {},
            monthData: {},
            top3_month: {},
            top3_total: {},
            revenue_31days: {},
            revenue_12months: {}
        },
        created(){
            this.getData();
        },
        methods:{
            handleCurrentChange: function (page) {
            //   console.log(page);
              $('.loading').show();
              vm.cur_page = page;
              vm.getData();
            },
            getData: function(){
                
                try{
                    axios.post(this.url,{
                        search: this.search,
            			cur_page: this.cur_page
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            vm.memberData = response.data.memberData;
                            vm.productData = response.data.productData;
                            vm.dateData = response.data.dateData;
                            vm.monthData = response.data.monthData;
                            vm.top3_month = response.data.month_DetailTop3;
                            vm.top3_total = response.data.total_DetailTop3;
                            vm.revenue_31days = response.data.revenue_last31days;
                            vm.revenue_12months = response.data.revenue_last12months;
                            
                            vm.setChart();
                        }
                    }).catch(function(e){
                        console.log('error');
                        console.log(e);
                    })
                }catch(e){
                    console.log('ERROR');
                    console.log(e);
                }
                
            },
            setChart: function(){
                
                const daysData = vm.revenue_31days;
                const monthsData = vm.revenue_12months;
                
                // 拆出 labels 和 data
                const d_labels = daysData.map(item => item.date);
                const d_data = daysData.map(item => item.revenue);
                
                const m_labels = monthsData.map(item => item.month);
                const m_data = monthsData.map(item => item.revenue);
    
                const d_ctx = document.getElementById('daysRevenueChart').getContext('2d');
                const m_ctx = document.getElementById('monthlyRevenueChart').getContext('2d');
                
                const d_chart = new Chart(d_ctx, {
                    type: 'line',
                    data: {
                        labels: d_labels,
                        datasets: [{
                            label: '每日營業額',
                            data: d_data,
                            fill: false,
                            borderColor: 'rgb(75, 192, 192)',
                            tension: 0.1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            title: {
                                display: true,
                                text: '近1月營業額折線圖'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function (value) {
                                        return value.toLocaleString() + ' USDT'; // 美化金額
                                    }
                                }
                            }
                        }
                    }
                });
                
                const m_chart = new Chart(m_ctx, {
                    type: 'line',
                    data: {
                        labels: m_labels,
                        datasets: [{
                            label: '每月營業額',
                            data: m_data,
                            fill: false,
                            borderColor: 'rgb(75, 192, 192)',
                            tension: 0.1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            title: {
                                display: true,
                                text: '近1年營業額折線圖'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function (value) {
                                        return value.toLocaleString() + ' USDT'; // 美化金額
                                    }
                                }
                            }
                        }
                    }
                });
            }
        },
        filters:{
        	currency(price){
                var Coin = parseFloat(price);
                var formattedPrice = Coin.toFixed(2);
                return formattedPrice.toLocaleString('en-US');  /* 寫法二：轉為千分號*/ 
            },
            int(num){
                var integer = parseFloat(num);
                var formattedPrice = integer.toFixed(0);
                return formattedPrice.toLocaleString('en-US');  /* 寫法二：轉為千分號*/ 
            },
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