@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">分期付款契約</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#"> 合約管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 分期付款契約 </li>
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
                                <h2 class="card-title">編輯｜Edit</h2>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <textarea id="contract"></textarea>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-primary mr-2" @click="saveData()"> 儲存 </button>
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
<script src="{{ asset('js/tinymce/tinymce.min.js') }}"></script>

<script>
	tinymce.init({
	  selector: 'textarea#contract',
	  height: 500,
	  menubar: false,
	  block_unsupported_drop: false,
	  plugins: [ "code", "table", "link", "codesample"],
      image_title: true,
      automatic_uploads: true,
      file_picker_types: 'image',
	  toolbar: "bold italic fontfamily fontsize forecolor h1 h2 h3 h4 h5 h6 hr indent backcolor | table | aligncenter alignjustify alignleft alignnone alignright | lineheight | redo | undo |  tableofcontents tableofcontentsupdate | template typography | insertfile | visualblocks visualchars | wordcount",
	  
	  content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }',
	  setup: function (editor) {
        editor.on('init', function () {
          const myEditor = editor; // 將編輯器實例保存在變數中
          if (vm.info.installment_contract != null) {
            myEditor.setContent(vm.info.installment_contract);
          }
        });
      }
	});
</script>
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('Admin.contract.getData', [] ) !!}",
            saveUrl:"{!! URL::route('Admin.contract.updateData', [] ) !!}",
            info:{}
        },
        created(){
            this.getData();
        },
        methods:{
            getData: function(){
                
                try{
                    axios.post(this.url,{
                        
                    }).then(function(response){
                        console.log(response.data);
                        if(response.data.status){
                            vm.info = response.data.Info;
                            
                            tinymce.activeEditor.setContent(vm.info.installment_contract);
                        }
                        
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
            
            saveData: function(){
                
                this.info.installment_contract = tinyMCE.activeEditor.getContent();
                
                try{
                    axios.post(this.saveUrl,{
                        info: this.info
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'success',
			                    title: '編輯成功!',
			                }).then(function () {
			                    window.location.reload();
			                    return;
			                });
			          		return;
			          		
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                            
                            let error_data = response.data.core_msg.core_msg;
	        			  
				        	console.log(error_data);
			                        
			                error_data.forEach(function(item, index){
			                    vm.error[item] = true;
			                    
			                    if(item == 'title' && vm.info.title.length > 0){
			                        vm.error['title'] = '';
			                        vm.error['title_format'] = '';
			                    }
			                })
			                
                        }else{
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'warning',
			                    title: '編輯失敗!',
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
                
            }
        }
    });
</script>
@stop