@extends('front.template')

@section('content.main')
<div class="scroll-content">
    <div class="breadcrumb-wrap -back">
        <a class="breadcrumb-lf" href="#">
            <h3 class="breadcrumb-title">聯絡我們</h3>
        </a>
    </div>
    <div class="form-content">
        <div class="form-group">
            <div class="form">
                <div id="div_error">
                    <div id="error_alert" class="alert alert-danger" role="alert" style="display: none">
                		<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                	    @{{ str_error }}
                	</div>
            	</div>
                <div class="mb-3">
                    <label for="" class="form-label">姓名<span class="text-red">*</span></label>
                    <input class="form-control" type="text" placeholder="" aria-label="default input example" v-model="info.name">
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">電子信箱<span class="text-red">*</span></label>
                    <input class="form-control" type="email" placeholder="xxxxx＠gmail.com" aria-label="default input example" v-model="info.email">
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">手機</label>
                    <input class="form-control" type="tel" placeholder="09xxxxxxxxx" aria-label="default input example" v-model="info.phone">
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">內容<span class="text-red">*</span></label>
                    <textarea class="form-control -textarea" placeholder="" id="floatingTextarea" v-model="info.content"></textarea>
                </div>
            </div>
        </div>
        <div class="btn-group">
            <a class="btn btn-secondary btn-full" @click="saveData()">送出</a>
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
            url: "{!! URL::route('User.contact.saveData', ['chain' => $TPL['chain']] ) !!}",
            info: {
                name: '',
                phone: '',
                email: '',
                content: ''
            },
            str_error: '',
            CategoryList: @json($BASE_TPL['CategoryList']),
            second_tab: false,
            ary_secondTab: {},
            catogory: '',
            CategoryTitle: ''
        },
        created() {
        },
        methods:{
            saveData: function(){
                
                try{
                    axios.post(this.url,{
                    	info: this.info
                    }).then(function(response){
                        console.log(response.data);
                        if(response.data.status){
                            
                            Swal.fire({
        					    title: '完成',
        				    	text: "表單已送出。",
        						icon: 'success',
        						confirmButtonColor: '#F88600',
        					}).then(function () {
        					    window.location.href="{!! URL::route('User.view.index', ['chain' => $TPL['chain'] ] ) !!}";
    			                return;
			               	});
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                        	
    						let error_data = response.data.core_msg.core_msg;
    						let str_error = '';
                        
                			error_data.forEach(function(item, index){
                				
                				if(item == 'name'){
	                				if(str_error == ''){
	                					str_error = '姓名';
	                				}else{
	               						if('姓名'.indexOf(str_error) < 0 ) { 
	               							str_error = str_error + '、姓名';
	               						}
	                				}
	                			}
	                			
	                			if(item == 'email'){
	                				if(str_error == ''){
	                					str_error = '電子信箱';
	                				}else{
	               						if('電子信箱'.indexOf(str_error) < 0 ) { 
	               							str_error = str_error + '、電子信箱';
	               						}
	                				}
	                			}
	                			
	                			if(item == 'phone'){
	                				if(str_error == ''){
	                					str_error = '手機';
	                				}else{
	               						if('手機'.indexOf(str_error) < 0 ) { 
	               							str_error = str_error + '、手機';
	               						}
	                				}
	                			}
	                			
	                			if(item == 'content'){
	                				if(str_error == ''){
	                					str_error = '內容';
	                				}else{
	               						if('內容'.indexOf(str_error) < 0 ) { 
	               							str_error = str_error + '、內容';
	               						}
	                				}
	                			}
	                			
                			});
               				
               				if(str_error != ''){
	                			vm.str_error = str_error + '有誤！';
	                			$('#error_alert').show();
	                				
	                			var headerHeight = $('.main-content').outerHeight(); // 獲取header的高度
    						    var targetOffset = $('#error_alert').offset().top; // 獲取目標 div 的位置
    						    var scrollTo = targetOffset - headerHeight; // 調整滾動位置，減去 header 高度
    						        
    						    window.location.hash = 'error_alert';
	               			}
                			
                        }else{
							$('#error').show();                        
                        }
                        
                    })
                }catch(e){
                    console.log(e);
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
    })
</script>
@stop