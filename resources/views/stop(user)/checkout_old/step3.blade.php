@extends('user.template')

@section('content.main')
    <!-- breadcrumb_section - start
		================================================== -->
	<section class="breadcrumb_section text-white text-center text-uppercase d-flex align-items-end clearfix"
		data-background="{{ asset('assets/images/page-banner.jpg') }}">
		<div class="overlay" data-bg-color="#864802"></div>
		<div class="container">
			<h1 class="page_title text-white">Checkout</h1>
			<ul class="breadcrumb_nav ul_li_center clearfix">
				<li><a href="#!">Home</a></li>
				<li>Shop</li>
				<li>Checkout</li>
			</ul>
		</div>
	</section>
	<!-- breadcrumb_section - end
		================================================== -->
		
	<!-- checkout_section - start
		================================================== -->
	<section class="checkout_section sec_ptb_140 clearfix">
		<div class="container">
			<ul class="checkout_step ul_li clearfix">
				<li class="activated"><a href="#"><span>01.</span>個人資料</a></li>
				<li class="activated"><a href="#"><span>02.</span> 收件資訊</a></li>
				<li class="active"><a href="#"><span>03.</span> 證件上傳</a></li>
				<li><a href="#"><span>04.</span> 簽署合約</a></li>
			</ul>

			<div class="cart_table mb_50">
				<table class="table">
					<thead class="text-uppercase bg-white border-bottom">
						<tr>
							<th>商品</th>
							<th>分期/直購</th>
							<th>單價</th>
							<th>數量</th>
							<th>總價</th>
						</tr>
					</thead>
					<tbody>
						<tr v-for="(row,index) in detail">
							<td>
								<div class="cart_product">
									<div class="item_image">
										<img :src="row.image" alt="image_not_found">
									</div>
									<div class="item_content">
										<h4 class="item_title">@{{ row.p_name }}</h4>
										<span class="item_type mb-2">@{{ row.attr_name }}</span>
										<!--<span class="item_type mb-2">容量：256G</span>-->
									</div>
								</div>
							</td>
							<td>
							    <span v-if="row.period_type == 0">直購</span>
							    <span v-else>分期</span>
							</td>
							<td><span>$@{{ row.price_review | currency }}</span></td>
							<td>@{{ row.num | currency }}</td>
							<td><span class="total_price">$@{{ row.price_total | currency }}</span></td>
						</tr>
						<tr>
						    <td colspan=3><h4 class="item_title">總計</h4></td>
							<td><span>@{{ num | currency }}</span></td>
							<td><span class="total_price">$@{{ price_review | currency }}</span></td>
						</tr>
					</tbody>
				</table>
			</div>

			<div class="billing_form mb_50">
				<h3 class="form_title mb_30">上傳身分證</h3>
				<div id="error_alert" class="alert alert-danger" role="alert" style="display: none">
    				<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    		        @{{ str_error }}
    	        </div>
    	        <div id="error" class="alert alert-danger" role="alert" style="display: none">
    				<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    		        發生錯誤！
    	        </div>
				<div class="form_wrap">
					<div class="form_item">
						<span class="input_title">身分證發證日期<sup>*</sup></span>
						<div class="d-flex">
							<span>民國/</span>
							<select name="" class="w-100" v-model="Year_of_Issue">
                                <option value="-99">請選擇</option>
                                <option v-for="(row,index) in years" :value="row"> @{{ row }}</option>
							</select>
							<span>年/</span>
							<select name="" class="w-100 ml-2" v-model="Month_of_Issue">
								<option value="-99">請選擇</option>
                                <option v-for="(row,index) in months" :value="row"> @{{ row }}</option>
							</select>
							<span>月/</span>
							<select name="" class="w-100 ml-2" v-model="Day_of_Issue">
								<option value="-99">請選擇</option>
                                <option v-for="(row,index) in days" :value="row"> @{{ row }}</option>
							</select>
							<span>日</span>
						</div>
					</div>
					<div class="form_item">
						<span class="input_title">身分證發證地點<sup>*</sup></span>
						<div class="d-flex">
							<select name="" class="w-100" v-model="purchaser.TWID_county">
								<option value="-99">請選擇</option>
                                <option value="新北市">新北市</option>
                                <option value="北市">北市</option>
                                <option value="北縣">北縣</option>
                                <option value="基市">基市</option>
                                <option value="桃市">桃市</option>
                                <option value="桃縣">桃縣</option>
                                <option value="竹縣">竹縣</option>
                                <option value="竹市">竹市</option>
                                <option value="苗縣">苗縣</option>
                                <option value="中縣">中縣</option>
                                <option value="中市">中市</option>
                                <option value="彰縣">彰縣</option>
                                <option value="投縣">投縣</option>
                                <option value="雲縣">雲縣</option>
                                <option value="嘉縣">嘉縣</option>
                                <option value="嘉市">嘉市</option>
                                <option value="南縣">南縣</option>
                                <option value="南市">南市</option>
                                <option value="高縣">高縣</option>
                                <option value="高市">高市</option>
                      	        <option value="屏縣">屏縣</option>
                                <option value="東縣">東縣</option>
                                <option value="花縣">花縣</option>
                                <option value="澎縣">澎縣</option>
                                <option value="金門">金門</option>
                                <option value="連江">連江</option>
							</select>
						</div>
					</div>
					<div class="form_item">
						<span class="input_title">身分證發證類別<sup>*</sup></span>
						<div class="d-flex">
							<select name="" class="w-100" v-model="purchaser.TWID_type">
								<option value="-99">請選擇</option>
                                <option value="1">初發</option>
                                <option value="2">補發</option>
                                <option value="3">換發</option>
							</select>
						</div>
					</div>
					<div class="d-sm-flex">
						<div class="verify-inputbox w-100">
							<div class="">
								<label>身分證正面<sup style="color:#F88600">*</sup></label>
								<button class="upload-button" onclick="openFileInput('id-front')">選擇檔案</button>
								<input type="file" id="id-front" accept="image/*" onchange="displayImage(this, 'id-front-img')"><br>
							</div>
							<div class="p-2">
								<div class="verify-img__wrap">
									<img id="id-front-img">
									<img id="front">
								</div>
							</div>
						</div>

						<div class="verify-inputbox w-100">
							<div class="">
								<label>身分證背面<sup style="color:#F88600">*</sup></label>
								<button class="upload-button" onclick="openFileInput('id-back')">選擇檔案</button>
								<input type="file" id="id-back" accept="image/*" onchange="displayImage(this, 'id-back-img')"><br>
							</div>
							<div class="p-2">
								<div class="verify-img__wrap">
									<img id="id-back-img">
									<img id="back">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="billing_form" id="second">
				<h3 class="form_title mb_30">上傳第二證件</h3>
				<div class="form_wrap">
					<div class="d-sm-flex">
						<div class="verify-inputbox w-100">
							<div class="">
								<label>證件正面<sup style="color:#F88600">*</sup></label>
								<button class="upload-button" onclick="openFileInput('second-front')">選擇檔案</button>
								<input type="file" id="second-front" accept="image/*" onchange="displayImage(this, 'second-front-img')"><br>
							</div>
							<div class="p-2">
								<div class="verify-img__wrap">
									<img id="second-front-img">
									<img id="second_front">
								</div>
							</div>
						</div>
						
						<div class="verify-inputbox w-100">
							<div class="">
								<label>證件背面<sup style="color:#F88600">*</sup></label>
								<button class="upload-button" onclick="openFileInput('second-back')">選擇檔案</button>
								<input type="file" id="second-back" accept="image/*" onchange="displayImage(this, 'second-back-img')"><br>
							</div>
							<div class="p-2">
								<div class="verify-img__wrap">
									<img id="second-back-img">
									<img id="second_back">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<div class="billing_form">
				<h3 class="form_title mb_30">上傳附件</h3>
				<div class="form_wrap">
					<div class="d-sm-flex">
						<div class="verify-inputbox w-100">
							<div class="">
								<label>附件圖檔</label>
								<button class="upload-button" onclick="openFileInput('id-document')">選擇檔案</button>
								<input type="file" id="id-document" accept="image/*" onchange="displayImage(this, 'id-document-img')"><br>
							</div>
							<div class="p-2">
								<div class="verify-img__wrap">
									<img id="id-document-img">
									<img id="document">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="text-center mt-5">
				<a class="custom_btn bg_default_red mx-2" @click="returnPage()">上一步</a>
				<a class="custom_btn bg_default_red mx-2" @click="setOrder()">下一步</a>
			</div>
		</div>
	</section>
	<!-- checkout_section - end
		================================================== -->
@stop

@section('jquery')
<script type="text/javascript">
    // 顯示照片
	function displayImage(input, imageId) {
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			
			var file = input.files[0];
              var size = (file.size/1024).toFixed(2);
                
              //上傳尺寸不得大於5MB
              if(size >= 5120){
                
                console.log('上傳檔案不得大於5MB');
                return;
              }

			reader.onload = function (e) {
				
                let img = new Image();
                img.src = e.target.result;
                let type = 'png';
                img.onload = function(){
                    let canvas = document.createElement('canvas');
                    let drawer = canvas.getContext('2d');
                    let imageWidth = this.width * 0.7;
                    let imageHeight = this.height * 0.7;
                    canvas.width = imageWidth;
                    canvas.height = imageHeight;
                            
                    drawer.drawImage(img,0,0,canvas.width,canvas.height);
                        
                    const quality = 0.2;
                    let canvas_url = canvas.toDataURL(type,0.8);
                    // $(`.${idFile}`).attr('src', canvas_url);
                    document.getElementById(imageId).src = canvas_url;
                    
                    if(imageId == 'id-front-img'){
                        $('#front').hide();
                        $('#id-front-img').show();
                    }
                    
                    if(imageId == 'id-back-img'){
                        $('#back').hide();
                        $('#id-back-img').show();
                    }
                    
                    if(imageId == 'second-front-img'){
                        $('#second_front').hide();
                        $('#second-front-img').show();
                    }
                    
                    if(imageId == 'second-back-img'){
                        $('#second_back').hide();
                        $('#second-back-img').show();
                    }
                    
                    if(imageId == 'id-document-img'){
                        $('#document').hide();
                        $('#id-document-img').show();
                    }
                }
                
				// document.getElementById(imageId).src = e.target.result;
			};

			reader.readAsDataURL(input.files[0]);
		}
	}

	function openFileInput(inputId) {
		document.getElementById(inputId).click();
	}
	
	$(function(){
		
		if (!!window.performance && window.performance.navigation.type === 2) {
            // console.log('backforward');
            $('.loader-wrap').show();
        }
	
        window.onpageshow = function(event) {
            if (event.persisted) {
                window.location.assign("{!! URL::route('User.view.step3', ['chain' => $TPL['chain']] ) !!}"); 
            }
        };
	})
</script>
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('User.produce.getInfo', ['chain' => $TPL['chain']] ) !!}",
            updateUrl:"{!! URL::route('User.produce.updateData', ['chain' => $TPL['chain']] ) !!}",
            error:{
                'reply': ''
            },
            info: {},
            detail: {},
            purchaser: {
            },
            ProductData: {},
            upload: {},
            order_no: "{{ $TPL['order_no'] }}",
            years:[],
            months:["1","2","3","4","5","6","7","8","9","10","11","12"],
            days:[],
            Year_of_Issue: -99,
            Month_of_Issue: -99,
            Day_of_Issue: -99,
            str_error: '',
            price_review: 0,
            num: 0
        },
        watch:{
        	"Year_of_Issue": function(val){ 
                vm.days = [];
                
                var year = parseInt(val) + parseInt(1911);
                
                if(this.Month_of_Issue != -99){
                    if( year%4 == 0 && this.Month_of_Issue == 2){
                        
                        for(var i=1; i<30; i++){
                            vm.days.push(i);
                        }
                    }else if( year%4 != 0 && this.Month_of_Issue == 2){
                        
                        for(var i=1; i<29; i++){
                            vm.days.push(i);
                        }
                    }else if(this.Month_of_Issue == 4 || this.Month_of_Issue == 6 || this.Month_of_Issue == 9 || this.Month_of_Issue == 11){
                        
                        for(var i=1; i<31; i++){
                            vm.days.push(i);
                            
                        }
                    }else{
                        
                        for(var i=1; i<32; i++){
                            vm.days.push(i);
                        }
                    }
                }
            },
            "Month_of_Issue": function(val){ 
                vm.days = [];
                
                var year = parseInt(this.Year_of_Issue) + parseInt(1911);
                
                if(this.Year_of_Issue != -99){
                    
                    if( year%4 == 0 && val == 2){
                        
                        for(var i=1; i<30; i++){
                            vm.days.push(i);
                        }
                    }else if( year%4 != 0 && val == 2){
                        
                        for(var i=1; i<29; i++){
                            vm.days.push(i);
                        }
                    }else if(val == 4 || val == 6 || val == 9 || val == 11){
                        
                        for(var i=1; i<31; i++){
                            vm.days.push(i);
                            
                        }
                    }else{
                        
                        for(var i=1; i<32; i++){
                            vm.days.push(i);
                        }
                    }
                }
                
            },
        },
        created(){
            this.$nextTick( () => {
                $('#second').hide();
                this.getData();
            })
        },
        methods:{
            getData: function(){
                
                try{
                    axios.post(this.url,{
                        order_no: this.order_no
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            vm.info = response.data.Info;
                            vm.detail = response.data.Detail;
                            vm.purchaser = response.data.purchaser;
                            vm.ProductData = response.data.ProductData;
                            
                            if(vm.info.interest_type_review == 1){
                                vm.info._interest = vm.info.interest;
                                
                            }else{
                                vm.info._interest = Math.round(parseFloat(vm.info.price_review) * (parseFloat(vm.info.interest_review)/100));
                            }
                            
                            vm.price_review = parseFloat(vm.info.price_review) + parseFloat(vm.info._interest);
                            
                            for(var i=0;i< Object.keys(vm.detail).length;i++){
                                
                                vm.detail[i].price_review = parseFloat(vm.detail[i].price_review) + parseFloat(vm.info._interest);
                                vm.detail[i].price_total = vm.detail[i].num * vm.detail[i].price_review;
                                vm.num = parseInt(vm.num) + parseInt(vm.detail[i].num);
                            }
                            
                            $('#front').hide();
                            $('#back').hide();
                            $('#second_front').hide();
                            $('#second_back').hide();
                            $('#document').hide();
                            
                            if(vm.purchaser.type > 1){
                                    
                                $('#second').show();
                                
                            }
                            
                            if(vm.info.type == 4){
                                
                                let date = vm.purchaser.TWID_date.split('/');
                                
                                vm.Year_of_Issue = date[0];
                                vm.Month_of_Issue = date[1];
                                vm.Day_of_Issue = date[2];
                                
                                $('#front').show();
                                $('#back').show();
                                $('#front').attr('src',vm.purchaser.front);
                                $('#back').attr('src',vm.purchaser.back);
                                $('#id-front-img').hide();
                                $('#id-back-img').hide();
                                
                                if(vm.purchaser.type > 1){
                                    
                                    $('#second').show();
                                    
                                    $('#second_front').show();
                                    $('#second_back').show();
                                    $('#second_front').attr('src',vm.purchaser.secondfront);
                                    $('#second_back').attr('src',vm.purchaser.secondback);
                                    $('#second-front-img').hide();
                                    $('#second-back-img').hide();
                                    
                                    console.log( vm.purchaser.secondback);
                                }
                                let vm_purchaser = vm.purchaser;
                                
                                for (const key in vm_purchaser) { 
                                    if (key == 'document') {
                                        
                                        $('#document').show();
                                        $('#document').attr('src',vm.purchaser.document);
                                        $('#id-document-img').hide();
                                    }
                                }
                            }else{
                                
                                vm.purchaser.TWID_county = -99;
                                vm.purchaser.TWID_type = -99;
                            }
                            
                            for(var i=30;i<= (new Date().getFullYear())-1911 ;i++){
                                vm.years.push(i);
                            }
                            
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
            returnPage: function(){
            	window.location.href="{!! URL::route('User.view.step2', ['chain' => $TPL['chain']] ) !!}";
            },
            setOrder: function(){
            	$('#error_alert').hide();
            	
            	this.purchaser.Year_of_Issue = this.Year_of_Issue;
                this.purchaser.Month_of_Issue = this.Month_of_Issue;
                this.purchaser.Day_of_Issue = this.Day_of_Issue;
                
                this.upload['front'] = $('#id-front-img').attr('src');
        	    this.upload['back'] = $('#id-back-img').attr('src');
        	    this.upload['secondfront'] = $('#second-front-img').attr('src');
        	    this.upload['secondback'] = $('#second-back-img').attr('src');
                this.upload['document'] = $('#id-document-img').attr('src');
                
                if(this.purchaser.front && typeof($('#id-front-img').attr('src')) == 'undefined'){
                    this.upload['front'] = this.purchaser.front;
                }
                
                if(this.purchaser.back && typeof($('#id-back-img').attr('src')) == 'undefined'){
                    this.upload['back'] = this.purchaser.back;
                }
                
                if(this.purchaser.secondfront && typeof($('#second-front-img').attr('src')) == 'undefined'){
                    this.upload['secondfront'] = this.purchaser.secondfront;
                }
                
                if(this.purchaser.secondback && typeof($('#second-back-img').attr('src')) == 'undefined'){
                    this.upload['secondback'] = this.purchaser.secondback;
                }
                
                if(this.purchaser.document && typeof($('#id-document-img').attr('src')) == 'undefined'){
                    this.upload['document'] = this.purchaser.document;
                }
                
                try{
                    axios.post(this.updateUrl,{
                        info: this.info,
                        purchaser: this.purchaser,
                        upload: this.upload,
                        type: 4
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            var order_no = vm.info.order_no;
                            
                            window.location.href="{!! URL::route('User.view.step4', ['chain' => $TPL['chain']] ) !!}";
                        
                        }else if(!response.data.status && response.data.type == 'error'){
                            
                            //訂單已產生 直接跳轉
                            window.location.href="{!! URL::route('User.view.index', ['chain' => $TPL['chain']] ) !!}";
                            
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                        	
                        	vm.str_error = '';
    						let error_data = response.data.core_msg.core_msg;
    						let str_error = '';
                        
                			error_data.forEach(function(item, index){
                				
                				if(item == 'Year_of_Issue' || item == 'Year_of_Issue' || item == 'Year_of_Issue'){
                					if(str_error == ''){
                						str_error = '身分證發證日期';
                					}else{
                						if (!str_error.includes("身分證發證日期")) {
                							str_error = str_error + '、身分證發證日期';
                						}
                					}
                				}else if(item == 'TWID_county'){
                					if(str_error == ''){
                						str_error = '身分證發證地點';
                					}else{
                						if (!str_error.includes("身分證發證地點")) {
                							str_error = str_error + '、身分證發證地點';
                						}
                					}
                				}else if(item == 'TWID_type'){
                					if(str_error == ''){
                						str_error = '身分證發證類別';
                					}else{
                						if (!str_error.includes("身分證發證類別")) {
                							str_error = str_error + '、身分證發證類別';
                						}
                					}
                				}else if(item == 'front'){
                					if(str_error == ''){
                						str_error = '身分證正面';
                					}else{
                						if (!str_error.includes("身分證正面")) {
                							str_error = str_error + '、身分證正面';
                						}
                					}
                				}else if(item == 'back'){
                					if(str_error == ''){
                						str_error = '身分證背面';
                					}else{
                						if (!str_error.includes("身分證背面")) {
                							str_error = str_error + '、身分證背面';
                						}
                					}
                				}else if(item == 'secondfront'){
                					if(str_error == ''){
                						str_error = '證件正面';
                					}else{
                						if (!str_error.includes("證件正面")) {
                							str_error = str_error + '、證件正面';
                						}
                					}
                				}else if(item == 'secondback'){
                					if(str_error == ''){
                						str_error = '證件背面';
                					}else{
                						if (!str_error.includes("證件背面")) {
                							str_error = str_error + '、證件背面';
                						}
                					}
                				}else if(item == 'document'){
                					if(str_error == ''){
                						str_error = '附件圖檔';
                					}else{
                						if (!str_error.includes("附件圖檔")) {
                							str_error = str_error + '、附件圖檔';
                						}
                					}
                				}
                				
                				if(str_error != ''){
                					vm.str_error = str_error + '有誤！';
                					$('#error_alert').show();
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