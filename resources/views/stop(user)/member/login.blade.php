@extends('user.template')

@section('content.main')
    <!-- breadcrumb_section - start
			================================================== -->
		<section class="breadcrumb_section text-white text-center d-flex align-items-end clearfix"
			data-background="{{ asset('assets/images/login-bg.png') }}">
			<div class="overlay" data-bg-color="#ffce97"></div>
			<div class="container">
				<h2 class="page_title text-white">FlyPay 登入</h2>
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
					<h4 class=" text-uppercase text-center">歡迎登入</h4>
					
					<div id="alert" class="alert alert-danger" role="alert" style="display: none">
			            <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
			            帳號或密碼輸入錯誤
			        </div>
			        
					<div class="form_item">
						<input id="username_input" type="text" name="username" placeholder="帳 號" v-model="info.account">
						<label for="username_input"><i class="fal fa-user"></i></label>
					</div>
					<div class="form_item">
						<input id="password_input" type="password" name="password" placeholder="密 碼" v-model="info.password">
						<label for="password_input"><i class="fal fa-unlock-alt"></i></label>
					</div>
			        
					<button class="forget_pass mb_30" data-toggle="modal" data-target="#forget_password_modal">忘記密碼</button>
					<button type="submit" class="custom_btn bg_default_red mb_50" @click="login()">登入</button>
					
					<div class="create_account text-center">
						<a class="create_account_btn" href="{!! URL::route('User.view.register', [] ) !!}">立即註冊</a>
					</div>
				</div>
			</div>
			
		</section>
		<!-- register_section - end
			================================================== -->
		
		<!-- forget possword - start -->
		<div class="modal fade" id="forget_password_modal" tabindex="-1" aria-labelledby="passwordModalLabel"
			aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="passwordModalLabel">忘記密碼</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<div class="mb-3">
							<label for="password" class="form-label">手機號碼</label>
							<input type="" class="form-control" id="password" v-model="ary_forget.phone">
						</div>
						<div class="mb-3">
							<label for="password" class="form-label">身分字號</label>
							<input type="" class="form-control" id="password" v-model="ary_forget.TWID">
						</div>
						<hr>
						<div id="error" class="alert alert-danger" role="alert" style="display: none">
				            <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
				            @{{ str_error }}
				        </div>
				        <div id="success" class="alert alert-success" role="alert" style="display: none">
					    	<i class="fa fa-check-circle" aria-hidden="true"></i>
					        新密碼已寄送至您的手機，請重新登入！
					    </div>
			        
					</div>
					<div class="modal-footer">
						<button type="submit" class="custom_btn bg_secondary px-2 text-nowrap" data-dismiss="modal" @click="cancelForget()">取
							消</button>
	
						<button type="submit" class="custom_btn bg_default_red px-2 text-nowrap" @click="getForget()">送 出</button>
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
        	url: "{!! URL::route('User.auth.check', [] ) !!}",
        	forgetUrl: "{!! URL::route('User.member.setForget', [] ) !!}",
        	error:{
        		account: "",
        		password: ""
        	},
        	info:{
        		account: "",
        		password: ""
        	},
        	ary_forget:{
        		phone: "",
        		TWID: ""
        	},
        	str_error: ''
        },
        methods:{
        	login: function(){
        		try{
        			axios.post(this.url,{
        				account: this.info.account,
        				password: this.info.password
        			}).then(function(response){
        				console.log(response.data);
        				
        				if(response.data.core_type == 'success'){
        					window.location.href="{!! URL::route('User.view.index', [] ) !!}";
        				}else{
        					$('#alert').show();
        				}
        				
        			}).catch(function(e){
        				console.log(e);
        			})
        		}catch(e){
        			console.log(e);
        		}
        	},
        	cancelForget: function(){
        		this.ary_forget.phone = '';
        		this.ary_forget.TWID = '';
        	},
        	getForget: function(){
        		
        		$('#error').hide();
        		
        		try{
        			axios.post(this.forgetUrl,{
        				info: this.ary_forget
        			}).then(function(response){
        				console.log(response.data);
        				
        				if(response.data.type == 'success'){
        					
        					$('#success').show();
    						$('#error').hide();
    						setTimeout(function() {
    							window.location.href="{!! URL::route('User.view.login', [] ) !!}";
							}, 3000);
        				}else if(response.data.type == 'Vali-bad'){
    						vm.str_error = '';
    						let error_data = response.data.core_msg.core_msg;
    						let str_error = '';
                        
                			error_data.forEach(function(item, index){
                				
                				if(item == 'phone'){
                					if(str_error == ''){
                						str_error = '手機號碼';
                					}else{
                						if (!str_error.includes("手機號碼")) {
                							str_error = str_error + '、手機號碼';
                						}
                					}
                				}else if(item == 'TWID'){
                					if(str_error == ''){
                						str_error = '身分字號';
                					}else{
                						if (!str_error.includes("身分字號")) {
                							str_error = str_error + '、身分字號';
                						}
                					}
                				}
                				
                				if(str_error != ''){
                					vm.str_error = str_error + '格式有誤！';
                				}
                				$('#error').show();
                			})
        				}else if(response.data.type == 'false'){
        					vm.str_error = '';
        					vm.str_error = '查無帳號！';
        					$('#error').show();
        				}else{
        					vm.str_error = '';
        					vm.str_error = '發生錯誤！';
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