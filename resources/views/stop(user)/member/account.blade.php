@extends('user.template')

@section('content.main')
    <div class="container">
        @include('user.layouts.membertab')
        
        <div class="p-5 mb-5 shadow-wrap">
            <div class="details_description_tab">
                <div id="personal_tab" class="tab-pane active">
                    <div class="">
                        <div id="error" class="alert alert-danger" role="alert" style="display: none">
        			    	<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
        			        @{{ str_alert }}
        			    </div>
        			    <div id="success" class="alert alert-success" role="alert" style="display: none">
        			    	<i class="fa fa-check-circle" aria-hidden="true"></i>
        			        變更成功！
        			    </div>
                        <div class="mb-3 row">
                            <label for="account-no" class="col-sm-2 col-form-label">會員編號</label>
                            <div class="col-sm-10">
                                <input type="text" readonly class="form-control-plaintext" id="account-no" v-model="info.member_no">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="name" class="col-sm-2 col-form-label">姓名</label>
                            <div class="col-sm-10">
                                <input type="" class="form-control" id="name" v-model="info.name">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="" class="col-sm-2 col-form-label">生日</label>
                            <div class="col-sm-10">
                                <input type="date" class="form-control" id="" v-model="info.birth">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="" class="col-sm-2 col-form-label">手機號碼</label>
                            <div class="col-sm-10 d-flex">
                                <input type="" class="form-control mr-2" id="" v-model="info.phone">
					            <button class="custom_btn bg_default_red text-uppercase text-nowrap p-2" @click="getPhoneVerified()">簡訊確認</button>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label for="" class="col-sm-2 col-form-label">電子信箱</label>
                            <div class="col-sm-10 d-flex">
                                <input type="" class="form-control mr-2" id="" v-model="info.email">
					            <button class="custom_btn bg_default_red text-uppercase text-nowrap p-2" @click="getEmailVerified()">信箱確認</button>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-5">
                        <button class="custom_btn btn_border border_electronic" @click="saveData()">確認變更</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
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
            url: "{!! URL::route('User.member.getData', ['chain' => $TPL['chain']] ) !!}",
            changeUrl: "{!! URL::route('User.member.changePw', ['chain' => $TPL['chain']] ) !!}",
        	getverifyUrl: "{!! URL::route('User.member.getPhoneVerified', ['chain' => $TPL['chain']] ) !!}",
        	checkverifyUrl: "{!! URL::route('User.member.checkPhoneVerified', ['chain' => $TPL['chain']] ) !!}",
        	Saveurl: "{!! URL::route('User.member.updateData', ['chain' => $TPL['chain']] ) !!}",
            info: {},
            page_type: '{!! $TPL["page"] !!}',
            str_alert: '',
            str_codealert: '',
            str_passwd: ''
        },
        watch:{
            "info.phone": function(val){
                this.info.phone_verified = 0;
            }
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
                        
                    }).then(function(response){
                        console.log(response.data);
                        
                        vm.info = response.data.Info;
                        
                        
                    })
                }catch(e){
                    console.log(e);
                }
            },
            getPhoneVerified: function(){
    			
    			if(this.info.phone.length == 0){
    				this.str_alert = '電話號碼格式有誤！'
    				$('#error').show();
    				return;
    			}
    			
    			try{
    				axios.post(this.getverifyUrl,{
    					phone: this.info.phone
    				}).then(function(response){
    					console.log(response.data);
    					
    					if(response.data.type == 'success' || response.data.type == 'alive'){
    						$('#phone_check').modal('show');
    						
    					}else if(response.data.type == 'Vali-bad'){
    						vm.str_alert = '電話號碼格式有誤！'
    						$('#error').show();
    					}else if(response.data.type == 'fail'){
    						vm.str_alert = '驗證碼傳送失敗！'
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
    		    $('#pwalert').hide();
    		    $('#pwerror').hide();
    			
    			try{
    				axios.post(this.Saveurl,{
    					info: this.info
    				}).then(function(response){
    					console.log(response.data);
    					
    					if(response.data.status){
    						$('#success').show();
    						$('#error').hide();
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
                					    if (!str_alert.includes("簡訊尚未驗證")) {
                						    str_alert = str_alert + '、簡訊尚未驗證';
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
                				}else if(item == 'email_verified'){
                					if(str_alert == ''){
                						str_alert = '電子信箱驗證';
                					}else{
                					    if (!str_alert.includes("電子信箱尚未驗證")) {
                						    str_alert = str_alert + '、電子信箱尚未驗證';
                					    }
                					}
                				
                				}
                				
                				if(str_alert != ''){
                					vm.str_alert = '以下欄位有誤 : ' + str_alert + '!';
                				}
                				$('#error').show();
                			})
    						
    					}else{
    						vm.str_alert = '變更失敗！'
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
              var Coin = parseFloat(price);
              var formattedPrice = Coin.toFixed(2);
              return formattedPrice.toLocaleString('en-US');  /* 寫法二：轉為千分號*/ 
            }
        }
    })
</script>
    
@stop