@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">訂單列表</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page">建立測試訂單</li>
                <li class="breadcrumb-item active" aria-current="page">商品明細</li>
            </ol>
        </nav>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title">商品明細｜Info</h2>
                        <div class="form-group row">
    				        <div class="col-lg-4">
    				            <div class="row">
                                    <div class="col-sm-12">
                                        <label for="pic" class="display-area pointer">
                                            <img :src="info.image"/>
                                        </label>
                                    </div>
                                
                                    <div class="col-sm-4" v-for="(row,index) in ary_image">
                                        <label for="pic" class="display-area pointer" style="height:50px">
                                            <img :src="row.image" @click="changeImage(index)"/>
                                        </label>
                                    </div>
                                </div>
    				        </div>
                            <div class="col-lg-8">
                                <div class="row">
                                    <div class="col-sm-8">
                                        <label for="order_no" class="col-form-label">商品名稱</label>
                                        <p>
            				                <b>@{{ info.product_name }}</b>
            				            </p>
            				        </div>
            				        <div class="col-sm-4">
                                        <label for="order_no" class="col-form-label">商品貨號</label>
                                        <p>
            				                <b>@{{ info.product_no }}</b>
            				            </p>
            				        </div>
            				    </div>
            				    <div class="row">
            				        <div class="col-sm-8">
                				        <label for="order_no" class="col-form-label">商品售價</label>
                                        <p>
            				                <h3 class="text-danger">@{{ info._price | currency }}</h3>
            				            </p>
            				        </div>
            				    </div>
            				    <div class="row">
            				        <div class="col-sm-6" v-for="(row,index) in ary_attribute">
                				        <label for="order_no" class="col-form-label">@{{ ary_attribute[index].name }}</label>
                                        <select class="form-control" v-model="row.attrd_id" :disabled="index > 0 && info.firstAttr == false" @change="changeAttr(row.attrd_id,index)">
                                            <option value=-99>請選擇</option>
                                            <option :value="_row.id" v-for="(_row,item) in ary_Detail[index]">@{{ _row.attrd_name }}</option>
                                        </select>
            				        </div>
            				    </div>
            				    <div class="row">
            				        <div class="col-lg-8">
            				            <label for="order_no" class="col-form-label">分期/直購</label>
            				            <br>
            				            <button type="button" class="btn btn-outline-secondary btn-rounded btn-icon mr-3" v-if="info.direct_purchase" @click="changePrice(-99)" :class="( period_key == -99 ) ? 'active' : ''">
                                            直購
                                        </button>
            				            <button type="button" class="btn btn-outline-secondary btn-rounded btn-icon mr-3" v-for="(row,index) in ary_period" @click="changePrice(index)" :class="( period_key == index ) ? 'active' : ''">
                                            @{{ row.period }}期
                                        </button>
            				        </div>
            				    </div>
            				    <div class="row">
            				        <div class="col-lg-8">
            				            <div class="template-demo mt-2">
                                            <button class="btn btn-outline-success btn-icon-text" v-if="info.stock > 0" @click="getOrder()">
                                                <i class="mdi mdi-cart btn-icon-prepend mdi-36px"></i>
                                                <span class="d-inline-block text-left">
                                                  <small class="font-weight-light d-block">尚有庫存</small> 我要訂購 </span>
                                            </button>
                                            <button class="btn btn-outline-secondary btn-icon-text" v-else-if="info.stock == 0">
                                                <i class="mdi mdi-cart-off btn-icon-prepend mdi-36px"></i>
                                                <span class="d-inline-block text-left">
                                                  <small class="font-weight-light d-block">庫存不足</small> 非常抱歉，目前無法訂購 </span>
                                            </button>
                                        </div>
            				        </div>
            				    </div>
    				        </div>
                        </div>
                        <div class="form-group row">
                            <div class="row">
                                <div class="col-sm-12" v-if="period_key != -99">
                                    <label for="order_no" class="col-form-label">分期明細</label>
                                    <table class="table table-hover">
                                        <tr>
                                            <th>期數</th>
                                            <th>頭期款</th>
                                            <th>月付款</th>
                                            <th>TOTAL</th>
                                        </tr>
                                        <tr>
                                            <td>@{{ periodData.period }}期</td>
                                            <td>@{{ periodData.down_payment | currency }}</td>
                                            <td>@{{ periodData.monthly_pay | currency }}</td>
                                            <td>@{{ periodData.total | currency }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-sm-12">
                                    <label for="order_no" class="col-form-label">商品說明</label>
                                    <p>
            				            <b id="contents"></b>
            				        </p>
                                </div>
                                <div class="col-sm-12">
                                    <label for="order_no" class="col-form-label">購物須知</label>
                                    <p>
            				            <b id="shoppingGuidelines"></b>
            				        </p>
                                </div>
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
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('User.product.getInfo', [] ) !!}",
            getAttrUrl:"{!! URL::route('Admin.attribute.getDataByAttrId', [] ) !!}",
            produceUrl:"{!! URL::route('User.order.produceOrder', [] ) !!}",
            interest_type_str: '固定',
            interest_type: 1,
            error:{
                'reply': ''
            },
            info: {},
            ary_image: {},
            ary_period: {},
            ary_attr: {},
            ary_attribute: {},
            ary_Detail: {},
            ary_attrDetail: {},
            ary_combination: {},
            periodData: {},
            product_attr: {},
            product: "{{ $TPL['product'] }}",
            period_key: -99,
        },
        watch:{
            
        },
        created(){
            this.getData();
        },
        methods:{
            getData: function(){
                
                try{
                    axios.post(this.url,{
                        product: this.product
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.type == 'success'){
                            vm.info = response.data.Info;
                            vm.ary_image = response.data.ary_image;
                            vm.ary_period = response.data.ary_period;
                            vm.ary_attr = response.data.ary_attr;
                            vm.ary_combination = response.data.combination;
                            vm.product_attr = response.data.product_attr;
                            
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
                            
                            $('#contents').html(vm.info.contents);
                            $('#shoppingGuidelines').html(vm.info.shoppingGuidelines);
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
            changeImage: function(index){
                this.info.image = this.ary_image[index].image;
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
            },
            changeAttr: function(attrd_id,index){
                var attr_length = Object.keys(this.ary_attribute).length;
                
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
                            this.ary_attribute[1].attrd_id = -99;
                            this.info.stock = -99;
                        }
                    }else{
                        this.info.firstAttr = false;
                        this.ary_attribute[1].attrd_id = -99;
                        this.info.stock = -99;
                    }
                    
                    this.changePrice(this.period_key);
                    
                }else{
                    
                    var ary_combination = this.ary_combination;
                    var pa_id1 = this.ary_attribute[0].attrd_id;
                    var pa_id2 = this.ary_attribute[1].attrd_id;
                    
                    for(var i=0; i<Object.keys(ary_combination).length; i++){
                        
                        if(pa_id1 == ary_combination[i].pa_id1 && pa_id2 == ary_combination[i].pa_id2){
                            
                            if(ary_combination[i].type == 1){
                                var difference = ary_combination[i].difference;
                            }else{
                                var difference = Math.round((parseFloat(this.info.price)/100) * parseInt(ary_combination[i].difference));
                            }
                            
                            this.info._price = parseInt(this.info.price) + parseInt(difference);
                        }
                    }
                    
                    this.changePrice(this.period_key);
                }
            },
            changePrice: function(index){ 
                
                var attr_length = Object.keys(this.ary_attribute).length;
                var period_length = Object.keys(this.ary_period).length;
                
                this.period_key = index;
                
                //直購
                if(index == -99){
                    
                    this.periodData.period = -99;
                    this.periodData.down_payment = 0;
                    this.periodData.monthly_pay = 0;
                    this.periodData.total = 0;
                    
                    if(attr_length == 0){
                        this.info._price = this.info.price;
                        
                    }else if(attr_length == 1){
                        
                    }else if(attr_length == 2){
                        
                        var pa_id1 = this.ary_attribute[0].attrd_id;
                        var pa_id2 = this.ary_attribute[1].attrd_id;
                        var ary_combination = this.ary_combination;
                        
                        if(pa_id1 != -99 && pa_id2 != -99){
                            
                            for(var i=0; i<Object.keys(ary_combination).length; i++){
                        
                                if(pa_id1 == ary_combination[i].pa_id1 && pa_id2 == ary_combination[i].pa_id2){
                                    
                                    if(ary_combination[i].type == 1){
                                        var difference = ary_combination[i].difference;
                                    }else{
                                        var difference = Math.round((parseFloat(this.info.price)/100) * parseInt(ary_combination[i].difference));
                                    }
                                    
                                    this.info._price = parseInt(this.info.price) + parseInt(difference);
                                    this.info.stock = ary_combination[i].stock;
                                    this.info.pc_id = ary_combination[i].id;
                                }
                            }
                        }
                    }
                    
                }else{ 
                    
                    if(attr_length == 0){
                        
                        for(var i=0; i<period_length; i++){
                        
                            if(i == index){ 
                                var period = this.ary_period[i].period;
                                var interest_type = this.ary_period[i].interest_type;
                                
                                var pa_id1 = this.ary_attribute[0].attrd_id;
                                var pa_id2 = this.ary_attribute[1].attrd_id;
                                var ary_combination = this.ary_combination;
                                
                                if(ary_combination[k].pa_id1 == pa_id1 && ary_combination[k].pa_id2 == -99){
                                            
                                    if(ary_combination[k].type == 1){
                                        var difference = ary_combination[k].difference;
                                    }else{
                                        var difference = Math.round((parseFloat(this.info.price)/100) * parseInt(ary_combination[k].difference));
                                    }
                                            
                                    if(interest_type == 1){
                                        var interest = this.ary_period[i].interest;
                                    }else{
                                        var interest = Math.round((parseFloat(this.info.price)/100) * parseInt(this.ary_period[i].interest));
                                    }
                                            
                                    this.info._price = parseInt(this.info.price) + parseInt(difference) + parseInt(interest);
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
                        }
                        
                    }else if(attr_length == 1){
                        
                        for(var i=0; i<period_length; i++){
                        
                            if(i == index){ 
                                var period = this.ary_period[i].period;
                                var interest_type = this.ary_period[i].interest_type;
                                
                                var pa_id1 = this.ary_attribute[0].attrd_id;
                                var pa_id2 = this.ary_attribute[1].attrd_id;
                                var ary_combination = this.ary_combination;
                                
                                if(pa_id1 != -99){
                                    
                                    for(var k=0; k<Object.keys(ary_combination).length; k++){
                                
                                        if(ary_combination[k].pa_id1 == pa_id1 && ary_combination[k].pa_id2 == -99){
                                            
                                            if(ary_combination[k].type == 1){
                                                var difference = ary_combination[k].difference;
                                            }else{
                                                var difference = Math.round((parseFloat(this.info.price)/100) * parseInt(ary_combination[k].difference));
                                            }
                                            
                                            if(interest_type == 1){
                                                var interest = this.ary_period[i].interest;
                                            }else{
                                                var interest = Math.round((parseFloat(this.info.price)/100) * parseInt(this.ary_period[i].interest));
                                            }
                                            
                                            this.info._price = parseInt(this.info.price) + parseInt(difference) + parseInt(interest);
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
                                    this.info._price = this.info.price;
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
                                
                                        if(ary_combination[k].pa_id1 == pa_id1 && ary_combination[k].pa_id2 == pa_id2){
                                            
                                            if(ary_combination[k].type == 1){
                                                var difference = ary_combination[k].difference;
                                            }else{
                                                var difference = Math.round((parseFloat(this.info.price)/100) * parseInt(ary_combination[k].difference));
                                            }
                                            
                                            if(interest_type == 1){
                                                var interest = this.ary_period[i].interest;
                                            }else{
                                                var interest = Math.round((parseFloat(this.info.price)/100) * parseInt(this.ary_period[i].interest));
                                            }
                                            
                                            this.info._price = parseInt(this.info.price) + parseInt(difference) + parseInt(interest);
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
                                    this.info._price = this.info.price;
                                    this.info.pc_id = -99;
                                    this.info.stock = -99;
                                }
                            }
                        }
                    }
                }
            },
            getOrder: function(){
                try{
                    axios.post(this.produceUrl,{
                        info: this.info,
                        ary_attribute: this.ary_attribute,
                        periodData: this.periodData
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.type == 'success'){
                            var order_no = response.data.order_no;
                            
                            window.location.href="{!! URL::route('Admin.view.TestOrderInfo', [] ) !!}?order="+order_no;
                        }else{
                            
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            }
        },
        filters:{
        	currency(price){
              var TWD = parseFloat(price);
              //return TWD.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
              return TWD.toLocaleString('en-US');  /* 寫法二：轉為千分號*/ 
            }
        }
    });
</script>
@stop