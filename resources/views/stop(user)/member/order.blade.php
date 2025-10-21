@extends('user.template')

@section('content.main')
    <div class="container">
        @include('user.layouts.membertab')
        
        <div class="p-sm-5 p-3 mb-5 shadow-wrap">
            <div class="details_description_tab">
                <ul class="nav ul_li text-uppercase justify-content-center" role="tablist">
                    <li>
                        <a class="active" data-toggle="tab" href="#personal_tab" @click="changeStatus(1)">訂單處理中</a>
                    </li>
                    <li>
                        <a data-toggle="tab" href="#bank_tab" @click="changeStatus(2)">訂單完成</a>
                    </li>
                    <li>
                        <a data-toggle="tab" href="#id_tab" @click="changeStatus(3)">取消紀錄</a>
                    </li>
                </ul>
    
                <!-- Tab panes -->
                <div class="tab-content">
                    <div id="personal_tab" class="tab-pane active" v-if="orderStatus == 1">
                        <ul class="electronic_filter_bar ul_li justify-content-end mb-2">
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
                        <div class="mb-4 search">
                            <div class="row text-center search-table__th d-md-flex d-none p-2 m-0">
                                <div class="col-md-4">
                                    <div>訂單編號</div>
                                </div>
                                <div class="col-md-2">
                                    <div>訂單總額</div>
                                </div>
                                <div class="col-md-2">
                                    <div>訂單日期</div>
                                </div>
                                <div class="col-md-2">
                                    <div>核定狀態</div>
                                </div>
                                <div class="col-md-2">
                                    <div>訂單資訊</div>
                                </div>
                            </div>
                            <div class="row search-table__td text-center m-0" v-for="(row,index) in list">
                                <div class="col-md-4">
                                    <div class="table-info" data-tabletitle="訂單編號">@{{ row.order_no }}</div>
                                </div>
                                <div class="col-md-2">
                                    <div class="table-info" data-tabletitle="繳費總額/期數">
                                        <span v-if="row.payment_type == 1">
                                            @{{ (row._price_review + row.shipping_fee) | currency }} @{{ row.symbol }} / @{{ row.period_review }}
                                        </span>
                                        <span v-if="row.payment_type == 2">
                                            @{{ (row._price_review + row.shipping_fee) | currency }} @{{ row.symbol }} / 直購
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="table-info" data-tabletitle="訂單日期">@{{ row.created }}</div>
                                </div>
                                <div class="col-md-2">
                                    <div class="table-info text-success fw-bold" data-tabletitle="核定狀態" v-if="row.status == 1">
                                        審核成功
                                        <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                    </div>
                                    <div class="table-info text-danger fw-bold" data-tabletitle="核定狀態" v-else-if="row.status == -1">
                                        審核失敗
                                        <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                    </div>
                                    <div class="table-info text fw-bold" data-tabletitle="核定狀態" v-else-if="row.status == 0">
                                        處理中
                                        <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                    </div>
                                    <div class="table-info text-warning fw-bold" data-tabletitle="核定狀態" v-else-if="row.status == 2">
                                        備貨中
                                        <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <a data-tabletitle="功能" @click="gotoInfo(row.order_no,row.chain)">
                                        查看
                                        <i class="fas fa-file-alt fs-3 text-main"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="row search-table__td text-center m-0" v-if="Object.keys(list).length == 0">
                                <div class="col-md-12">
                                    <div class="table-info">@{{ table_str }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="bank_tab" class="tab-pane fade" v-if="orderStatus == 2">
                        <ul class="electronic_filter_bar ul_li justify-content-end mb-2">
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
                        <div class="mb-4 search">
                            <div class="row text-center search-table__th d-md-flex d-none p-2 m-0">
                                <div class="col-md-4">
                                    <div>訂單編號</div>
                                </div>
                                <div class="col-md-2">
                                    <div>訂單總額</div>
                                </div>
                                <div class="col-md-2">
                                    <div>訂單日期</div>
                                </div>
                                <div class="col-md-2">
                                    <div>核定狀態</div>
                                </div>
                                <div class="col-md-2">
                                    <div>訂單資訊</div>
                                </div>
                            </div>
                            <div class="row search-table__td text-center m-0" v-for="(row,index) in list">
                                <div class="col-md-4">
                                    <div class="table-info" data-tabletitle="訂單編號">@{{ row.order_no }}</div>
                                </div>
                                <div class="col-md-2">
                                    <div class="table-info" data-tabletitle="繳費總額/期數">
                                        <span v-if="row.payment_type == 1">@{{ (row._price_review + row.shipping_fee) | currency }} / @{{ row.period_review }}</span>
                                        <span v-if="row.payment_type == 2">@{{ (row._price_review + row.shipping_fee) | currency }} / 直購</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="table-info" data-tabletitle="訂單日期">@{{ row.created }}</div>
                                </div>
                                <div class="col-md-2">
                                    <div class="table-info text-warning fw-bold" data-tabletitle="核定狀態" v-if="row.status == 3">
                                        已出貨
                                        <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                    </div>
                                    <div class="table-info text-success fw-bold" data-tabletitle="核定狀態" v-else-if="row.status == 4">
                                        已送達
                                        <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <a data-tabletitle="功能" @click="gotoInfo(row.order_no,row.chain)">
                                        查看
                                        <i class="fas fa-file-alt fs-3 text-main"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="row search-table__td text-center m-0" v-if="Object.keys(list).length == 0">
                                <div class="col-md-12">
                                    <div class="table-info">@{{ table_str }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="id_tab" class="tab-pane fade" v-if="orderStatus == 3">
                        <ul class="electronic_filter_bar ul_li justify-content-end mb-2">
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
                        <div class="mb-4 search">
                            <div class="row text-center search-table__th d-md-flex d-none p-2 m-0">
                                <div class="col-md-4">
                                    <div>訂單編號</div>
                                </div>
                                <div class="col-md-2">
                                    <div>訂單總額</div>
                                </div>
                                <div class="col-md-2">
                                    <div>訂單日期</div>
                                </div>
                                <div class="col-md-2">
                                    <div>核定狀態</div>
                                </div>
                                <div class="col-md-2">
                                    <div>訂單資訊</div>
                                </div>
                            </div>
                            <div class="row search-table__td text-center m-0" v-for="(row,index) in list">
                                <div class="col-md-4">
                                    <div class="table-info" data-tabletitle="訂單編號">@{{ row.order_no }}</div>
                                </div>
                                <div class="col-md-2">
                                    <div class="table-info" data-tabletitle="繳費總額/期數">
                                        <span v-if="row.payment_type == 1">@{{ (row._price_review + row.shipping_fee) | currency }} / @{{ row.period_review }}</span>
                                        <span v-if="row.payment_type == 2">@{{ (row._price_review + row.shipping_fee) | currency }} / 直購</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="table-info" data-tabletitle="訂單日期">@{{ row.created }}</div>
                                </div>
                                <div class="col-md-2">
                                    
                                    <div class="table-info text-dark fw-bold" data-tabletitle="核定狀態" v-if="row.status == -1">
                                        審核失敗
                                        <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                    </div>
                                    <div class="table-info text-warning fw-bold" data-tabletitle="核定狀態" v-else-if="row.status == -2">
                                        已取消
                                        <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                    </div>
                                    <div class="table-info text-danger fw-bold" data-tabletitle="核定狀態" v-else-if="row.status == -3">
                                        已退貨
                                        <i class="far fa-info-circle" style="cursor:pointer" v-if="row.reply != null" @click="Showreply(row.reply)"></i>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <a data-tabletitle="功能" @click="gotoInfo(row.order_no,row.chain)">
                                        查看
                                        <i class="fas fa-file-alt fs-3 text-main"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="row search-table__td text-center m-0" v-if="Object.keys(list).length == 0">
                                <div class="col-md-12">
                                    <div class="table-info">@{{ table_str }}</div>
                                </div>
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
            url: "{!! URL::route('User.order.getData', ['chain' => $TPL['chain']] ) !!}",
            list: {},
            page_type: '{!! $TPL["page"] !!}',
            ary_page: [1],
            page:1,
            cur_page: 1,
            page_total: 1,
            page_size: 1,
            orderStatus: 1,
            table_str: '載入中',
            loaded: false,
        },
        created() {
            this.$nextTick(() => {
                this.getData();
            });  
        },
        // updated(){
        //     vm.$nextTick(() => {
                
        //         // $(vm.$refs.selectElem)
        //         //     .niceSelect()
        //         //     .on('change', function () {
                                    
        //         //         if($(this).val() != this.cur_page){
        //         //             this.cur_page = $(this).val();
        //         //             vm.getData();
        //         //         }
                                    
        //         // });
                            
        //         // $(vm.$refs.selectElem2)
        //         //     .niceSelect()
        //         //     .on('change', function () {
                                    
        //         //         if($(this).val() != this.cur_page){
        //         //             this.cur_page = $(this).val();
        //         //             vm.getData();
        //         //         }
                                    
        //         // });
                
        //         // $(vm.$refs.selectElem3)
        //         //     .niceSelect()
        //         //     .on('change', function () {
                                    
        //         //         if($(this).val() != this.cur_page){
        //         //             this.cur_page = $(this).val();
        //         //             vm.getData();
        //         //         }
                                    
        //         // });
        //     });
        // },
        methods:{
            getData: function(){
                
                try{
                    axios.post(this.url,{
                        orderStatus: this.orderStatus,
                        cur_page: this.cur_page
                    }).then(function(response){
                        console.log(response.data);
                        
                        vm.list = response.data.list.data;
                        vm.ary_page = response.data.ary_page;
                        
                        for(var i=0; i< Object.keys(vm.list).length; i++){
                            
                            if(vm.list[i].interest_type_review == 1){
                                vm.list[i]._interest = vm.list[i].interest;
                                
                            }else{
                                vm.list[i]._interest = Math.round(parseInt(vm.list[i].price_review) * (parseFloat(vm.list[i].interest_review)/100));
                            }
                            
                            vm.list[i]._price_review = parseFloat(vm.list[i].price_review) + parseFloat(vm.list[i]._interest);
                        }
                        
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
                                
                            $('.loading').hide();
                        }
                        
                    })
                }catch(e){
                    console.log(e);
                }
            },
            changeStatus: function(orderStatus){
                this.orderStatus = orderStatus;
                this.cur_page = 1;
                this.list = {};
                this.getData();
            },
            changePage: function(page){
                if(this.loaded == false){
                    this.loaded = true;
                    return;
                }
                var nowpage = this.cur_page + page;
                this.cur_page = nowpage;
                
                this.getData();
            },
            gotoInfo: function(order_no,chain=''){
                
                window.location.href="{!! URL::route('User.view.orderInfo', ['chain' => $TPL['chain']] ) !!}?order_no="+order_no;
                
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