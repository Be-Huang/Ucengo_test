@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">橫幅管理</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#"> 系統管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 橫幅管理 </li>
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
                                    <label for="name" class="col-sm-6 col-form-label">標題 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.title != ''">請輸入標題</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.title_format != ''">標題格式有誤，字數應於20字內</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.title_repeat != ''">標題不可重複</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="title" placeholder="請輸入標題" maxlength="20" v-model="info.title"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="link" class="col-sm-6 col-form-label">連結 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.link != ''">請輸入連結</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="link" placeholder="請輸入連結" maxlength="250" v-model="info.link"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="link" class="col-sm-6 col-form-label">是否啟用 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.is_life != ''">請選擇是否啟用</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" v-model="info.is_life">
                                            <option value="-99">請選擇</option>
                                            <option value="1">啟用</option>
                                            <option value="0">停用</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="image" class="col-sm-6 col-form-label">橫幅圖片 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.image != ''">請上傳橫幅圖片</label>
                                    <div class="col-sm-12">
                                        <input type="file" name="img[]" id="pic" class="file-upload-default" accept="image/*" style="width: 100%" @change="handleuploadId('pic',$event)"/>
                                        <!--預覽區塊-->
                                        <label for="pic" class="display-area pointer">
                                            <div class="upload-info upload-info-pic" style="display: none">
                                                <i class="fa fa-picture-o text-center d-block" aria-hidden="true"></i>
                                                請點此上傳橫幅圖片
                                            </div>
                                            <img class="pic" :src="info.image"/>
                                        </label>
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
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('Admin.banner.getInfo', [] ) !!}",
            saveUrl:"{!! URL::route('Admin.banner.updateData', [] ) !!}",
            id:"{{ $TPL['id'] }}",
            error:{
                'title': '',
                'title_format': '',
                'title_repeat': '',
                'link': '',
                'image': '',
                'is_life': '',
            },
            info:{}
        },
        created(){
            this.getData();
        },
        methods:{
            getData: function(){
                
                try{
                    axios.post(this.url,{
                        id: this.id
                    }).then(function(response){
                        console.log(response.data);
                        if(response.data.status){
                            vm.info = response.data.Info;
                            vm.info.has_upload = 0;
                        }
                        
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
            // 上傳照片
            handleuploadId: function(idFile,event) {
            
                if(idFile != 'document'){
                  
                    var file = $(`#${idFile}`)[0].files[0];
                    var size = (file.size/1024).toFixed(2);
                        
                    //上傳尺寸不得大於5MB
                    if(size >= 5120){
                        Swal.fire({
                            icon: 'error',
                            title: '上傳檔案不得大於5MB!',
                            confirmButtonColor: '#fb7500',
                    	}).then(function () {
                              				    
                            return;
                        });
                        return;
                    }
                  
                    var reader = new FileReader;
                  
                    reader.onload = function (e) {
                    
                        $(`.upload-info-${idFile}`).css('display', 'none');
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
                                    
                            $(`.${idFile}`).attr('src', canvas_url);
                            vm.info.image = canvas_url;
                            vm.error.image = '';
                            vm.info.has_upload = 1;
                        }
                    };
                    
                    reader.readAsDataURL(file);
                  
                }else{
                    // vm.ary_file = {};
                    var file_length = $(`#${idFile}`)[0].files.length;
                    var length = Object.keys(vm.ary_file).length; 
                    var file_total = parseInt(file_length) + parseInt(length);
                    let _i = length;
                    var arr_files = [];
                    var count_file = 0;
                    
                    if(length > 0){
                        for(var a=0; a<length; a++){
                            arr_files.push(vm.ary_file[a].name);
                        }
                    }
                    if(file_total < 11){
                      
                        for(var i=0; i<file_length; i++){
                        
                            var file = $(`#${idFile}`)[0].files[i];
                            
                            var size = (file.size/1024).toFixed(2);
                              
                            //上傳尺寸不得大於5MB
                            if(size >= 5120){
                                Swal.fire({
                                    icon: 'error',
                                    title: '上傳檔案不得大於5MB!',
                                    confirmButtonColor: '#fb7500',
                                }).then(function () {
                                        				    
                                    return;
                                });
                                return;
                            }
                        
                            if(jQuery.inArray(file['name'], arr_files) == -1){
                          
                                var count = length + count_file; 
                            
                                if(typeof(vm.ary_file) == 'undefined'){
                                    vm.ary_file = {};
                                }
                              
                                if(file['name'] == 'image.jpg'){
                                    var currentdate = new Date(); 
                                    var datetime =currentdate.getDate()
                                                + (currentdate.getMonth()+1)
                                                + currentdate.getFullYear()
                                                + currentdate.getHours()
                                                + currentdate.getMinutes()
                                                + currentdate.getSeconds();
                                    file_name = 'image_'+datetime+'.jpg';
                                }else{
                                    file_name = file['name'];
                                }
                              
                                var ary_file = vm.ary_file;
                                vm.ary_file = {};
                                arr_files.push(file_name); 
                                  
                                ary_file[count] = {};
                                ary_file[count].name = file_name;
                                 
                                vm.ary_file = ary_file;
                              
                                count_file++;
                            
                                let _count = length+i;
                                let reader = new FileReader;
                                  // console.log(_count);
                                  // console.log(length);
                                  // console.log(i);
                                reader.onload = function (e) {
                                  // console.log(_i);
                                  // console.log(i);
                                    // if(_i <= _count){
                                  // console.log(e.target);
                                    //擷取副檔名
                                    var arr = e.target.result.split(';'); 
                                    var arr_extension = arr[0].split('/');
                                      
                                    vm.upload_file[_i] = {};
                                    vm.upload_file[_i].extension = arr_extension[1];
                                    vm.upload_file[_i].src = e.target.result;
                                    _i++
                                      
                                      // console.log(_i);
                                      // console.log(vm.upload_file);
                                    // }
                                };
                              
                                reader.readAsDataURL(file);
                                // console.log(vm.upload_file);
                            }
                        }
                      
                    }else{
                      Swal.fire({
                    		icon: 'error',
                  	    title: '上傳檔案數超過限制!',
                  	    confirmButtonColor: '#fb7500',
                			}).then(function () {
                				    
              			    return;
                    	});
                  	  $('.loader-wrap').hide();
                		  return;
                    }
                    
                    $(`#${idFile}`).val("");
                    // console.log(vm.ary_file);
                  }
                
                // reader.readAsDataURL(file);
            },
            saveData: function(){
                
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
			                        vm.error['title_format'] = true;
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