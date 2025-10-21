@extends('user.template')

@section('content.main')
    <!-- breadcrumb_section - start
		================================================== -->
	<section class="breadcrumb_section text-white text-center text-uppercase d-flex align-items-end clearfix"
		data-background="{{ asset('assets/images/login-bg.png') }}">
		<div class="overlay" data-bg-color="#ffce97"></div>
		<div class="container">
			<h2 class="page_title text-white">註冊會員</h2>
		</div>
	</section>
	<!-- breadcrumb_section - end
		================================================== -->


	<!-- register_section - start
		================================================== -->
	<section class="register_section has_overlay parallaxie clearfix" style="transform: translateY(-100px);">
		<div class="overlay"></div>
		<div class="container">
			<div class="reg_form_wrap login_form">
				<h4 class=" text-uppercase text-center">請輸入以下資訊</h4>
				<div id="error" class="alert alert-danger" role="alert" style="display: none">
			    	<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
			        @{{ str_alert }}
			    </div>
			    <div id="success" class="alert alert-success" role="alert" style="display: none">
			    	<i class="fa fa-check-circle" aria-hidden="true"></i>
			        註冊成功！
			    </div>
			        
				<div class="form_item">
					<input id="username_input" type="text" name="username" placeholder="姓 名" v-model="info.name">
					<label for="username_input"><i class="fal fa-user"></i></label>
				</div>
				<div class="form_item">
					<input id="password_input" type="text" name="account" placeholder="帳 號" v-model="info.account">
					<label for="password_input"><i class="fal fa-user"></i></label>
				</div>
				<div class="form_item">
					<input id="password_input" type="password" name="" placeholder="密 碼" v-model="info.password">
					<label for="password_input"><i class="fal fa-unlock-alt"></i></label>
				</div>
				<div class="form_item">
					<input id="username_input" type="password" name="" placeholder="再次輸入密碼" v-model="info.password_again">
					<label for="username_input"><i class="fal fa-unlock-alt"></i></label>
				</div>
				<div class="form_item">
					<input id="password_input" type="text" name="" placeholder="身分證字號" v-model="info.TWID">
					<label for="password_input"><i class="fal fa-id-card"></i></label>
				</div>
				<div class="form_item">
					<input id="password_input" type="date" name="" placeholder="出生年月日" v-model="info.birth">
					<label for="password_input"><i class="fal fa-calendar-alt"></i></label>
				</div>
				<div class="form_item d-flex">
					<input id="phone" type="" name="" placeholder="手機號碼" v-model="info.phone">
					<label for="password_input"><i class="fal fa-mobile-alt"></i></label>

					<button id="getPhoneVerified" class="custom_btn bg_default_red text-uppercase text-nowrap p-2" @click="getPhoneVerified()">簡訊確認</button>
				</div>
				<div class="form_item form_item__select d-flex">
					<select name="" class="nice-select w-100" v-model="info.type">
						<option value="-99">請選擇身分類別</option>
						<option value="1">一般</option>
						<option value="2">學生</option>
						<option value="3">軍人</option>
					</select>
					<label for="password_input"><i class="fal fa-id-card-alt"></i></label>
				</div>
				<button type="submit" class="custom_btn bg_default_red text-uppercase mb_50" @click="saveData()">註冊</button>


				<div class="create_account text-center">
					<a class="create_account_btn text-uppercase" href="{!! URL::route('User.view.login', [] ) !!}">立即登入</a>
				</div>
			</div>
		</div>
	</section>
	<!-- register_section - end
		================================================== -->
		
	<!-- forget possword - start -->
	<div class="modal fade" id="phone_check" tabindex="-1" aria-labelledby="textCheckModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="textCheckModalLabel">簡訊確認</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="mb-3">
						<div class="mb-3">
							簡訊已寄出，
							請輸入您收到的驗證碼
						</div>
						<input type="" class="form-control" id="password" v-model="info.phone_code">
					</div>
					<hr>
					<div id="codealert" class="alert alert-danger" role="alert" style="display: none">
				    	<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
				        @{{ str_codealert }}
				    </div>
					<ul>
						<li>驗證碼存活時間為5分鐘</li>
						<li>逾期請重新點擊簡訊確認按鈕。</li>
					</ul>
				</div>
				<div class="modal-footer">
					<button class="custom_btn bg_secondary px-2 text-nowrap" data-dismiss="modal">取
						消</button>
					<button class="custom_btn bg_default_red px-2 text-nowrap" @click="checkPhoneVerified()">送 出</button>
				</div>
			</div>
		</div>
	</div>
	<!--  forget possword - end -->
@stop

@section('jquery')
@stop

@section('vue')
<script type="text/javascript">
	var vm = new Vue({
		el:'.v_table',
        data:{
        	url: "{!! URL::route('User.member.saveData', [] ) !!}",
        	getverifyUrl: "{!! URL::route('User.member.getPhoneVerified', [] ) !!}",
        	checkverifyUrl: "{!! URL::route('User.member.checkPhoneVerified', [] ) !!}",
        	info:{
        		name: '',
        		account: '',
        		password: '',
        		password_again: '',
        		TWID: '',
        		birth: '',
        		phone: '',
        		phone_code: '',
        		phone_verified: 0,
        		type: -99
        	},
        	str_alert: '',
        	str_codealert: ''
        },
    	methods:{
    		getPhoneVerified: function(){
    			
    			$('#error').hide();
    			vm.str_alert = '';
    			
    			if(this.info.phone.length == 0){
    				this.str_alert = '電話號碼格式有誤！'
    				$('#error').show();
    				return;
    			}
    			
    			if(this.info.phone_verified == 1){
    				return;
    			}
    			
    			try{
    				axios.post(this.getverifyUrl,{
    					phone: this.info.phone
    				}).then(function(response){
    					console.log(response.data);
    					
    					if(response.data.type == 'success' || response.data.type == 'alive'){
    						$('#phone_check').modal('show');
    						$('#codealert').hide();
    						vm.info.phone_code = '';
    					}else if(response.data.type == 'Vali-bad'){
    						vm.str_alert = '電話號碼格式有誤！'
    						$('#error').show();
    					}else if(response.data.type == 'fail'){
    						vm.str_alert = '驗證碼傳送失敗！'
    						$('#error').show();
    					}else if(response.data.type == 'false'){
    						vm.str_alert = '此電話號碼已註冊！'
    						$('#error').show();
    					}
    					
    					
    				}).catch(function(e){
    					console.log(e);
    				})
    			}catch(e){
    				console.log(e);
    			}
    		},
    		checkPhoneVerified: function(){
    			
    			$('#codealert').hide();
    			
    			if(this.info.phone_code.length == 0){
    				this.str_codealert = '驗證碼不得為空！'
    				$('#codealert').show();
    				return;
    			}
    			
    			try{
    				axios.post(this.checkverifyUrl,{
    					phone: this.info.phone,
    					code: this.info.phone_code
    				}).then(function(response){
    					console.log(response.data);
    					
    					if(response.data.type == 'success'){
    						$('#phone_check').modal('hide');
    						$('#phone').prop('disabled',true);
    						$('#getPhoneVerified').html('完成驗證');
    						vm.info.phone_verified = 1;
    					}else if(response.data.type == 'Vali-bad'){
    						vm.str_codealert = '驗證碼格式有誤！'
    						$('#codealert').show();
    					}else if(response.data.type == 'fail'){
    						vm.str_codealert = '驗證失敗！'
    						$('#codealert').show();
    					}
    					
    				}).catch(function(e){
    					console.log(e);
    				})
    			}catch(e){
    				console.log(e);
    			}
    		},
    		saveData: function(){
    			
    			$('#error').hide();
    			
    			if(this.info.phone_verified == 0){
    				this.str_alert = '簡訊尚未驗證！'
    				$('#error').show();
    				return;
    			}
    			
    			try{
    				axios.post(this.url,{
    					info: this.info
    				}).then(function(response){
    					console.log(response.data);
    					
    					if(response.data.type == 'success'){
    						$('#success').show();
    						$('#error').hide();
    						setTimeout(function() {
    							window.location.href="{!! URL::route('User.view.login', [] ) !!}";
							}, 3000);
    						
    					}else if(response.data.type == 'Vali-bad'){
    						vm.str_alert = '';
    						let error_data = response.data.core_msg.core_msg;
    						let str_alert = '';
    						let str_format = '';
                        
                			error_data.forEach(function(item, index){
                				
                				if(item == 'name'){
                					if(str_alert == ''){
                						str_alert = '姓名';
                					}else{
                						if (!str_alert.includes("姓名")) {
                							str_alert = str_alert + '、姓名';
                						}
                					}
                				}else if(item == 'account'){
                					if(str_alert == ''){
                						str_alert = '帳號';
                					}else{
                						if (!str_alert.includes("帳號")) {
                							str_alert = str_alert + '、帳號';
                						}
                					}
                					
                					if(str_format == ''){
                						str_format = '帳號應為8~20位英數字';
                					}else{
                						if('帳號應為8~20位英數字'.indexOf(str_format) < 0 ) { 
                							str_format = str_format + '、帳號應為8~20位英數字';
                						}
                					}
                				}else if(item == 'password'){
                					if(str_alert == ''){
                						str_alert = '密碼';
                					}else{
                						if (!str_alert.includes("密碼")) {
                							str_alert = str_alert + '、密碼';
                						}
                					}
                					
                					if(str_format == ''){
                						str_format = '密碼應為6~16位英數字';
                					}else{
                						if('密碼應為6~16位英數字'.indexOf(str_format) < 0 ) { 
                							str_format = str_format + '、密碼應為6~16位英數字';
                						}
                					}
                				}else if(item == 'password_again'){
                					if(str_alert == ''){
                						str_alert = '再次輸入密碼';
                					}else{
                						if (!str_alert.includes("再次輸入密碼")) {
                							str_alert = str_alert + '、再次輸入密碼';
                						}
                						
                					}
                				}else if(item == 'TWID'){
                					if(str_alert == ''){
                						str_alert = '身分證字號';
                					}else{
                						if (!str_alert.includes("身分證字號")) {
                							str_alert = str_alert + '、身分證字號';
                						}
                					}
                				}else if(item == 'birth'){
                					if(str_alert == ''){
                						str_alert = '出生年月日';
                					}else{
                						if (!str_alert.includes("出生年月日")) {
                							str_alert = str_alert + '、出生年月日';
                						}
                					}
                				}else if(item == 'phone'){
                					if(str_alert == ''){
                						str_alert = '手機';
                					}else{
                						if (!str_alert.includes("手機")) {
                							str_alert = str_alert + '、手機';
                						}
                					}
                				}else if(item == 'phone_verified'){
                					if(str_alert == ''){
                						str_alert = '簡訊驗證';
                					}else{
                						if (!str_alert.includes("簡訊驗證")) {
                							str_alert = str_alert + '、簡訊驗證';
                						}
                					}
                				
                				}else if(item == 'type'){
                					if(str_alert == ''){
                						str_alert = '身分別';
                					}else{
                						if (!str_alert.includes("身分別")) {
                							str_alert = str_alert + '、身分別';
                						}
                					}
                				}
                				
                				if(str_alert != ''){
                					
                					vm.str_alert = str_alert + '欄位資料有誤！' + str_format;
                					
                				}
                				$('#error').show();
                			})
    						
    					}else if(response.data.type == 'false'){
    						vm.str_alert = '您輸入的帳號/手機/身分證字號已經被註冊，請重新輸入！'
    						$('#error').show();
    					}else{
    						vm.str_alert = '註冊失敗！'
    						$('#error').show();
    					}
    					
    				}).catch(function(e){
    					console.log(e);
    				})
    			}catch(e){
    				console.log(e);
    			}
    		}
    	}
	});
</script>
@stop