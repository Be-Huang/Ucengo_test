@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">@{{ page }}</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#"> 商品設定</a> </li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.product', [] ) !!}"> 商品管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> @{{ page }} </li>
            </ol>
        </nav>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="card">
                            <div class="card-body">
                                <h2 class="card-title">@{{ page_type }}</h2>
                                <br>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">2. 設置價格與分期</label>
                                    <div class="col-sm-12">
                                        <div class="progress">
                                            <div class="progress-bar bg-warning" role="progressbar" style="width: 66%;" aria-valuenow="66" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">商品售價</label>
                                    <div class="col-sm-12">
                                        <input type="text" class="form-control" id="price" placeholder="請輸入商品售價" v-model="info.price" disabled/>
                                    </div>
                                </div>
                                <div class="form-group row" v-if="info.price != info.discounted_price">
                                    <label for="name" class="col-sm-6 col-form-label">商品折扣價</label>
                                    <div class="col-sm-12">
                                        <input type="text" class="form-control" id="price" placeholder="請輸入商品折扣價" v-model="info.discounted_price" disabled/>
                                    </div>
                                </div>
                                <div class="form-group row" v-if="Object.keys(ary_combination).length > 0">
                                    <label for="name" class="col-sm-6 col-form-label">商品規格組合 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.combination != ''">直購價差額設定有誤</label>
                                    <div class="col-sm-12">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th colspan=2>商品規格組合</th>
                                                    <th>與售價相差</th>
                                                    <th>差額試算結果</th>
                                                    <th>試算後總額</th>
                                                    <th>是否顯示</th>
                                                    <th>庫存量</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(row,index) in ary_combination">
                                                    <td colspan=2>
                                                        <span>@{{ row.name1 }} </span> <span v-if="row.pa_id2 != -99"> + @{{ row.name2 }}</span>
                                                    </td>
                                                    <td>
                                                        <div class="input-group">
                                                
                                                            <input type="number" step="0.01" class="form-control" placeholder="與直購價相差" v-model="row.difference" @keyup="keyin(index)">
                                                            <div class="input-group-prepend">
                                                                <button class="btn btn-sm btn-outline-warning dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> @{{ row.combination_type_str }} </button>
                                                                <div class="dropdown-menu">
                                                                    <a href="javascript:void(0);" class="dropdown-item" href="#" @click="difference_type(index,1,'固定')">固定</a>
                                                                    <a href="javascript:void(0);" class="dropdown-item" href="#" @click="difference_type(index,2,'%')">%</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>@{{ row.calculation | currency }}</td>
                                                    <td>@{{ row.trial_calculation | currency }}</td>
                                                    <td>
                                                        <div class="onoffswitch">
                                                            <input type="checkbox" name="onoffswitch" class="onoffswitch-checkbox" :id="'myonoffswitch_'+index" :tabindex="index" v-model="row.is_life">
                                                            <label class="onoffswitch-label" :for="'myonoffswitch_'+index">
                                                                <span class="onoffswitch-inner"></span>
                                                                <span class="onoffswitch-switch"></span>
                                                            </label>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control" id="price" placeholder="庫存量" v-model="row.stock" min="0" @keyup="keystock(index)"/>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <hr>
                                <div class="form-group row" v-if="info.has_period == 1">
                                    <label for="name" class="col-sm-3 col-form-label">期數設定 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.period != ''">請選擇期數</label>
                                </div>
                                <div class="form-group row" v-if="info.has_period == 1">
                                    <div class="col-sm-1" style="max-width: inherit !important;">
                                        <div class="form-check mx-sm-2">
                                            <label class="form-check-label">
                                            <input type="checkbox" class="form-check-input" value=3 v-model="period"/> 3 </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-1" style="max-width: inherit !important;">
                                        <div class="form-check mx-sm-2">
                                            <label class="form-check-label">
                                            <input type="checkbox" class="form-check-input" value=6 v-model="period"/> 6 </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-1" style="max-width: inherit !important;">
                                        <div class="form-check mx-sm-2">
                                            <label class="form-check-label">
                                            <input type="checkbox" class="form-check-input" value=9 v-model="period"/> 9 </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-1" style="max-width: inherit !important;">
                                        <div class="form-check mx-sm-2">
                                            <label class="form-check-label">
                                            <input type="checkbox" class="form-check-input" value=12 v-model="period"/> 12 </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-1" style="max-width: inherit !important;">
                                        <div class="form-check mx-sm-2">
                                            <label class="form-check-label">
                                            <input type="checkbox" class="form-check-input" value=15 v-model="period"/> 15 </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-1" style="max-width: inherit !important;">
                                        <div class="form-check mx-sm-2">
                                            <label class="form-check-label">
                                            <input type="checkbox" class="form-check-input" value=18 v-model="period"/> 18 </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-1" style="max-width: inherit !important;">
                                        <div class="form-check mx-sm-2">
                                            <label class="form-check-label">
                                            <input type="checkbox" class="form-check-input" value=21 v-model="period"/> 21 </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-1" style="max-width: inherit !important;">
                                        <div class="form-check mx-sm-2">
                                            <label class="form-check-label">
                                            <input type="checkbox" class="form-check-input" value=24 v-model="period"/> 24 </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row" v-if="info.has_period == 1">
                                    <label for="name" class="col-sm-6 col-form-label">期數列表 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.interest != ''">請輸入利率</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.interest_format != ''">利率格式有誤</label>
                                    <div class="col-sm-12">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>期數</th>
                                                    <th>分期利息</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(row,index) in ary_period" v-if="ary_period.length > 0">
                                                    <td>@{{ row.period }}期</td>
                                                    <td>
                                                        <div class="input-group">
                                                
                                                            <input type="text" class="form-control" placeholder="請輸入分期利息" v-model="row.interest" @keyup="keyInerest(index)">
                                                            <div class="input-group-prepend">
                                                                <button class="btn btn-sm btn-outline-warning dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> @{{ row.interest_type_str }} </button>
                                                                <div class="dropdown-menu">
                                                                    <a href="javascript:void(0);" class="dropdown-item" @click="period_type(index,1,'固定')">固定</a>
                                                                    <a href="javascript:void(0);" class="dropdown-item" @click="period_type(index,2,'%')">%</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr v-if="Object.keys(ary_period).length == 0">
                                                    <td colspan=2 style="text-align:center">無分期資訊</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <hr v-if="info.has_period == 1">
                                <div class="form-group row" style="overflow: auto;" v-if="info.has_period == 1">
                                    <label for="name" class="col-sm-6 col-form-label">分期試算結果</label>
                                    <table class="table table-hover" v-if="Object.keys(ary_combination).length > 0">
                                        <thead>
                                            <tr>
                                                <th rowspan=2></th>
                                                <th v-for="(row,index) in ary_combination" :colspan="Object.keys(ary_period).length">
                                                    <span>@{{ row.name1 }} </span> <span v-if="row.pa_id2 != -99"> + @{{ row.name2 }}</span>
                                                </th>
                                            </tr>
                                            <tr>
                                                <template v-for="(row,index) in ary_combination">
                                                    <th v-for="(rows,item) in ary_period">@{{ rows.period }}期</th>
                                                </template>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>頭期款</td>
                                                <td v-for="(rows,item) in ary_downpayment">@{{ rows | currency }}</td>
                                            </tr>
                                            <tr>
                                                <td>各期應繳</td>
                                                <td v-for="(rows,item) in ary_monthly">@{{ rows | currency }}</td>
                                            </tr>
                                            <tr>
                                                <td>總額</td>
                                                <td v-for="(rows,item) in ary_total">@{{ rows | currency }}</td>
                                            </tr>
                                        </tbody> 
                                    </table>
                                    <table class="table table-hover" v-if="Object.keys(ary_combination).length == 0">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th v-for="(row,index) in ary_period">
                                                    <span>@{{ row.period }}期</span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>頭期款</td>
                                                <td v-for="(rows,item) in ary_downpayment">@{{ rows | currency }}</td>
                                            </tr>
                                            <tr>
                                                <td>各期應繳</td>
                                                <td v-for="(rows,item) in ary_monthly">@{{ rows | currency }}</td>
                                            </tr>
                                            <tr>
                                                <td>總額</td>
                                                <td v-for="(rows,item) in ary_total">@{{ rows | currency }}</td>
                                            </tr>
                                        </tbody> 
                                    </table>
                                </div>
                                <button type="button" class="btn btn-primary mr-2" @click="updateData()"> 儲存 </button>
                                <button class="btn btn-dark mr-2" @click="backto()">上一步</button>
                                <button class="btn btn-light" @click="cancel()">取消</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- content-wrapper ends -->
@stop

@section('jquery')
<script>
	
	function compareNumbers(a, b) {
		return a - b;
	}
</script>
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('Admin.product.getInfo', [] ) !!}",
            updateUrl:"{!! URL::route('Admin.product.updateCalculation', [] ) !!}",
            product: "{{ $TPL['product'] }}",
            error:{
                'combination': '',
                'period': '',
                'interest': '',
                'interest_format': ''
            },
            info: {},
            ary_combination: {},
            ary_period: {},
            period: [],
            ary_downpayment: {},
            ary_monthly: {},
            ary_total: {},
            page: '',
            page_type: ''
        },
        watch:{
            "info.price": function(val){
        		
        		if(val > 0 || val != ''){
        			this.error.price = "";
        			
        			if(val.length <=7){
    	  				this.error.price_format = '';
        			}
        			
        		}
        	},
        	"info.discounted_price": function(val){
        		
        		if(val > 0 || val != ''){
        			this.error.discounted_price = "";
        			
        			if(val.length <=7){
    	  				this.error.discounted_price_format = '';
        			}
        			
        		}
        	},
        },
        created(){
            this.getData();
        },
        computed: {
        	_period:function(){
    			return this.period.sort(compareNumbers)//呼叫排序方法
    		},
    		_method:function(){
    			return this.methods.sort(compareNumbers)//呼叫排序方法
    		}
        },
        watch:{
            period: {
                handler: function (val, oldVal) {
                	
                	if(val.length != 0){
	        			this.error.period = "";
	        		}
                	var ary_period = this.ary_period;
            		this.ary_period = [];
                	
                	if(Object.keys(this.ary_period).length !=0){
                		ary_period = this.ary_period;
                	}
            		
	        		if(this.info.fee_type == 1){
	        			var fee = parseFloat(this.info.fee);
	        		}else{
	       				var fee = Math.round((parseFloat(this.info.fee)/100) * parseFloat(this.info.discounted_price));
	       			}
            		
                    for(var i=0; i<this._period.length; i++){
	        				
						this.ary_period[i] = {};
						this.ary_period[i].period = this._period[i];
							
						if(Object.keys(ary_period).length !=0){
								
							for(var k=0; k<Object.keys(ary_period).length; k++){
								
								if(ary_period[k].period == this._period[i]){
									
									this.ary_period[i].id = ary_period[k].id;
									this.ary_period[i].interest = ary_period[k].interest;
									this.ary_period[i].interest_type = ary_period[k].interest_type;
									
									if(ary_period[k].interest_type == 1){
									    this.ary_period[i].interest_type_str = '固定';
									}else{
									    this.ary_period[i].interest_type_str = '%';
									}
		        					
								}
							}
						}
							
						if(typeof(this.ary_period[i].interest_type) == "undefined"){
							this.ary_period[i].interest = 0;
	        				this.ary_period[i].interest_type = 1;
	        				this.ary_period[i].interest_type_str = '固定';
	        			}
		        	}
		        	
		        	this.renewCalculation('period');
                },
                deep: true
            },
        },
        methods:{
            getData: function(){
                try{
                    axios.post(this.url,{
                        product: this.product
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(!response.data.status){
                            window.location.href="{!! URL::route('Admin.view.product', [] ) !!}";
                            return;
                        }
                        
                        if(response.data.status){
                        
                            vm.info = response.data.Info;
                            vm.ary_combination = response.data.combination;
                            vm.ary_period = response.data.ary_period; 
                            
                            for(var i=0; i< Object.keys(vm.ary_combination).length; i++){
                                
                                if(vm.ary_combination[i].type == 1){
                                    vm.ary_combination[i].combination_type_str = '固定';
                                    vm.ary_combination[i].calculation = parseFloat(vm.ary_combination[i].difference); 
                                    vm.ary_combination[i].trial_calculation = parseFloat(vm.info.discounted_price) + parseFloat(vm.ary_combination[i].difference); 
                                }else{
                                    vm.ary_combination[i].combination_type_str = '%';
                                    vm.ary_combination[i].calculation = Math.round((parseFloat(vm.ary_combination[i].difference)/100) * parseFloat(vm.info.discounted_price));
                                    vm.ary_combination[i].trial_calculation = parseFloat(vm.info.discounted_price) + Math.round((parseFloat(vm.ary_combination[i].difference)/100) * parseFloat(vm.info.discounted_price));
                                }
                                
                            }
                            
                            var ary_period = response.data.ary_period; 
                            
                            //繳費方式設定
                			for(var i=0; i< Object.keys(ary_period).length; i++){
                				vm.period.push(ary_period[i].period);
                			}
            			
                			if(vm.info.created_at == vm.info.updated_at){
                			    vm.page = '新增商品';
                			    vm.page_type = '新增|Create';
                			}else{
                			    vm.page = '編輯商品';
                			    vm.page_type = '編輯|Edit';
                			}
                        }
                        
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            },
            keyin: function(index){
                
                var ary_combination = vm.ary_combination[index];
                var type = vm.ary_combination[index].type;
                
                // if(ary_combination.difference.length == 0){
                //     console.log(ary_combination.difference)
                    
                //     ary_combination.difference = 0;
                // }
                
                if(type == 1){
                    
                    if(parseFloat(this.info.discounted_price) + parseFloat(ary_combination.difference) < 0){
                        ary_combination.difference = 0;
                    }
                    
                    ary_combination.calculation = parseFloat(ary_combination.difference); 
                    ary_combination.trial_calculation = parseFloat(this.info.discounted_price) + parseFloat(ary_combination.difference); 
                }else{
                    
                    if(parseFloat(this.info.discounted_price) + Math.round((parseFloat(ary_combination.difference)/100) * parseFloat(this.info.discounted_price)) < 0){
                        ary_combination.difference = 0;
                    }
                    
                    ary_combination.calculation = Math.round((parseFloat(ary_combination.difference)/100) * parseFloat(this.info.discounted_price));
                    ary_combination.trial_calculation = parseFloat(this.info.discounted_price) + Math.round((parseFloat(ary_combination.difference)/100) * parseFloat(this.info.discounted_price));
                }
                
                Vue.set(vm.ary_combination, index, ary_combination);
                
                this.renewCalculation('keyin');
            },
            keyInerest: function(index){
                
                // if(this.ary_period[index].interest.length == 0){
                //     this.ary_period[index].interest = 0;
                // }
                
                this.renewCalculation('keyInerest');

            },
            keystock: function(index){
                if(this.ary_combination[index].stock.length == 0){
                    this.ary_combination[index].stock = 0;
                }
            },
            difference_type: function(index,type,type_str){
                var ary_combination = vm.ary_combination[index];
                
                ary_combination.combination_type_str = type_str;
                ary_combination.type = type;
                
                if(type == 1){
                    ary_combination.calculation = parseFloat(ary_combination.difference); 
                    ary_combination.trial_calculation = parseFloat(this.info.discounted_price) + parseFloat(ary_combination.difference); 
                }else{
                    ary_combination.calculation = Math.round((parseFloat(ary_combination.difference)/100) * parseFloat(this.info.discounted_price));
                    ary_combination.trial_calculation = parseFloat(this.info.discounted_price) + Math.round((parseFloat(ary_combination.difference)/100) * parseFloat(this.info.discounted_price));
                }
                
                Vue.set(vm.ary_combination, index, ary_combination);
                
                this.renewCalculation('difference_type');
            },
            period_type: function(index,type,type_str){
                var ary = vm.ary_period[index];
                
                ary.interest_type = type;
                ary.interest_type_str = type_str;
                
                if(type == 1){
                    ary.interest = vm.ary_period[index].interest;
                }else{
                    ary.interest = vm.ary_period[index].interest;
                }
                
                Vue.set(vm.ary_period, index, ary);
                
                this.renewCalculation('period_type');
            },
            renewCalculation:function(run){
                var ary_downpayment = [];
                var ary_monthly = [];
                var ary_total = [];
                
		        this.ary_downpayment = {};
		        this.ary_monthly = {};
		        this.ary_total = {};
		        
		        if(Object.keys(this.ary_combination).length > 0){
		            
		            for(var k=0; k<this.ary_combination.length; k++){
                    
    		            for(var i=0; i<this.ary_period.length; i++){
    		        	        
    		        	    var total = this.ary_combination[k].trial_calculation;
    		        	    var period = this.ary_period[i].period;
    		        	    
    		        	    if(this.ary_period[i].interest_type == 1){
    		        	        var interest = parseFloat(this.ary_period[i].interest);
        			       	}else{
        			       		var interest = Math.round((parseFloat(this.ary_period[i].interest)/100) * parseFloat(total));
        			       	} 
    		        	    
    		        	    total = parseFloat(total) + parseFloat(interest);
    		        	    
    		        	    var monthly_pay = Math.floor(total / period); 
        	        	    var down_payment = total - (monthly_pay * (period -1));
    		        	        
    		        	    ary_downpayment.push(down_payment);
    		        	    ary_monthly.push(monthly_pay);
    		        	    ary_total.push(total);
    		        	    
    		        	}
                    }
                    
                    //整理json
    		        for(var i=0; i<this.ary_period.length; i++){
                        
                        var jsonData = [];
    		        	
    		            for(var k=0; k<this.ary_combination.length; k++){
    		        	        
    		        	    var total = this.ary_combination[k].trial_calculation;
    		        	    var period = this.ary_period[i].period;
    		        	    
                            var period_data = {};
    		        	        
    		        	    if(this.ary_period[i].interest_type == 1){
    		        	        var interest = parseFloat(this.ary_period[i].interest);
        			       	}else{
        			       		var interest = Math.round((parseFloat(this.ary_period[i].interest)/100) * parseFloat(total));
        			       	} 
    		        	    
    		        	    total = parseFloat(total) + parseFloat(interest);
    		        	    
    		        	    var monthly_pay = Math.floor(total / period);
        	        	    var down_payment = total - (monthly_pay * (period -1));
        	        	    
    		        	    period_data.combination = this.ary_combination[k].id;
    		        	    period_data.down_payment = down_payment;
    		        	    period_data.monthly_pay = monthly_pay;
    		        	    period_data._interest = interest;
    		        	    period_data.total = total;
    		        	    
    		        	    jsonData.push(JSON.stringify(period_data));  
    		        	 //   console.log(jsonData);
    		        	    this.ary_period[i].jsonData = jsonData;
    		        	 //   console.log(this.ary_period[i]);
    		        	}
                    }
		        }else{
		            
		            for(var i=0; i<this.ary_period.length; i++){
		                
		                var jsonData = [];
		                var period_data = {};
    		        	        
    		            var total = this.info.discounted_price;
    		        	var period = this.ary_period[i].period;
    		        	    
    		        	if(this.ary_period[i].interest_type == 1){
    		        	    var interest = parseFloat(this.ary_period[i].interest);
        			    }else{
        			        var interest = Math.round((parseFloat(this.ary_period[i].interest)/100) * parseFloat(total));
        			    } 
    		        	    
    		        	total = parseFloat(total) + parseFloat(interest);
    		        	    
    		        	var monthly_pay = Math.floor(total / period);
        	        	var down_payment = total - (monthly_pay * (period -1));
        	        	
        	        	period_data.combination = -99;
    		        	period_data.down_payment = down_payment;
    		            period_data.monthly_pay = monthly_pay;
    		       	    period_data._interest = interest;
    		       	    period_data.total = total;
    		        	    
    		    	    jsonData.push(JSON.stringify(period_data));  
    		       	  //  console.log(jsonData);
    		       	    this.ary_period[i].jsonData = jsonData;
    	        	  //  console.log(this.ary_period[i]);
    		        	        
    		        	ary_downpayment.push(down_payment);
    		        	ary_monthly.push(monthly_pay);
    		        	ary_total.push(total);
    		        	    
    		        }
		        }
                
		        this.ary_downpayment = ary_downpayment;
		        this.ary_monthly = ary_monthly;
		        this.ary_total = ary_total;
		        
            },
            updateData: function(){
                
                for(var a=0; a < this.ary_combination.length; a++){
            		
            		if(this.ary_combination[a].type == 1 && parseFloat(this.ary_combination[a].difference) != parseFloat(this.ary_combination[a].difference)){
	            		Swal.fire({
				        	icon: 'error',
				            title: '差價請設定整數!',
			        	}).then(function () {
				            return;
			           	});
				      	return;
	            	}
            	}
            	
            	for(var a=0; a < this.ary_period.length; a++){
            		
            		if(this.ary_period[a].interest_type == 1 && parseFloat(this.ary_period[a].interest) != parseFloat(this.ary_period[a].interest)){
	            		Swal.fire({
				        	icon: 'error',
				            title: '利息請設定整數!',
			        	}).then(function () {
				            return;
			           	});
				      	return;
	            	}
            	}
            	console.log(this.ary_period);
                
                try{
                    axios.post(this.updateUrl,{
                        info: this.info,
                        ary_period: this.ary_period,
                        ary_combination: this.ary_combination
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'success',
			                    title: '設定成功!',
			                }).then(function () {
			                    window.location.href="{!! URL::route('Admin.view.product', [] ) !!}";
			                    return;
			                });
			          		return;
			          		
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                            
                            let error_data = response.data.core_msg.core_msg;
	        			  
				        	console.log(error_data);
			                        
			                error_data.forEach(function(item, index){
			                    vm.error[item] = true;
			                    
			                })
			                
                        }else{
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'warning',
			                    title: '儲存失敗!',
			                }).then(function () {
			                    
			                    return;
			                });
			          		return;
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
            backto: function(){
                window.location.href="{!! URL::route('Admin.view.product_info', [] ) !!}?product="+vm.info.product_no;
            },
            cancel: function(){
                window.location.href="{!! URL::route('Admin.view.product', [] ) !!}";
            }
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