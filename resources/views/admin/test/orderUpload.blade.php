@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">訂單列表</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page">建立測試訂單</li>
                <li class="breadcrumb-item active" aria-current="page">訂單明細</li>
            </ol>
        </nav>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title">訂單明細｜Info</h2>
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <h4>上傳證件</h4>
                                <hr>
                            </div>
            				<div class="col-12">
                                <label for="order_no" class="col-form-label">請上傳申請人身分證正面及反面照片</label>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="apply-upload-wrap">
                                    <input type="file" class="form-control upload-img" accept="image/*" id="id-front" @change="handleuploadId('id-front',$event)"placeholder="">
                                    <!--預覽區塊-->
                                    <label for="id-front" class="display-area pointer">
                                        <div class="upload-info upload-info-id-front">
                                            身分證正面
                                        </div>
                                        <img class="id-front" />
                                    </label>
                                </div>
                            </div>
                            <!-- 身分證反面 -->
                            <div class="col-md-6 col-12 apply-upload-wrap">
                                <input type="file" class="form-control upload-img" accept="image/*" id="id-back" @change="handleuploadId('id-back',$event)"  placeholder="">
                                <!--預覽區塊-->
                                <label for="id-back" class="display-area pointer">
                                    <div class="upload-info upload-info-id-back">
                                        身分證反面
                                    </div>
                                    <img class="id-back" />
                                </label>
                            </div>
                            <div class="col-12" v-if="purchaser.type > 1">
                                <label for="order_no" class="col-form-label">請上傳申請人學生證/軍證正面及反面照片</label>
                            </div>
                            <div class="col-md-6 col-12" v-if="purchaser.type > 1">
                                <div class="apply-upload-wrap">
                                    <input type="file" class="form-control upload-img" accept="image/*" id="id-secondfront" @change="handleuploadId('id-secondfront',$event)"placeholder="">
                                    <!--預覽區塊-->
                                    <label for="id-secondfront" class="display-area pointer">
                                        <div class="upload-info upload-info-id-secondfront">
                                            學生證/軍證正面
                                        </div>
                                        <img class="id-secondfront" />
                                    </label>
                                </div>
                            </div>
                            <!-- 學生證/軍證反面 -->
                            <div class="col-md-6 col-12 apply-upload-wrap" v-if="purchaser.type > 1">
                                <input type="file" class="form-control upload-img" accept="image/*" id="id-secondback" @change="handleuploadId('id-secondback',$event)"  placeholder="">
                                <!--預覽區塊-->
                                <label for="id-secondback" class="display-area pointer">
                                    <div class="upload-info upload-info-id-secondback">
                                        學生證/軍證反面
                                    </div>
                                    <img class="id-secondback" />
                                </label>
                            </div>
                            <div class="col-12">
                                <label for="order_no" class="col-form-label">請上傳補件資料</label>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="apply-upload-wrap">
                                    <input type="file" class="form-control upload-img" accept="image/*" id="id-document" @change="handleuploadId('id-document',$event)"placeholder="">
                                    <!--預覽區塊-->
                                    <label for="id-document" class="display-area pointer">
                                        <div class="upload-info upload-info-id-document">
                                            補件資料
                                        </div>
                                        <img class="id-document" />
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
            				<div class="col-lg-8">
            				    <div class="template-demo mt-2">
                                    <button class="btn btn-outline-success btn-icon-text" @click="setOrder()">
                                        <span class="d-inline-block text-left">
                                        下一步 </span>
                                    </button>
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
            url:"{!! URL::route('User.order.getInfo', [] ) !!}",
            updateUrl:"{!! URL::route('User.order.updateData', [] ) !!}",
            error:{
                'reply': ''
            },
            info: {},
            purchaser: {
            },
            ProductData: {},
            upload: {},
            order_no: "{{ $TPL['order_no'] }}",
        },
        watch:{
        },
        created(){
            this.$nextTick( () => {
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
                        
                        if(response.data.type == 'success'){
                            vm.info = response.data.Info;
                            vm.purchaser = response.data.purchaser;
                            vm.ProductData = response.data.ProductData;
                            
                            $('#inputCity').hide();
                            $('#inputState').hide();
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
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
                }
              };
              
              reader.readAsDataURL(file);
              
            }
                // else{
            //     // vm.ary_file = {};
            //     var file_length = $(`#${idFile}`)[0].files.length;
            //     var length = Object.keys(vm.ary_file).length; 
            //     var file_total = parseInt(file_length) + parseInt(length);
            //     let _i = length;
            //     var arr_files = [];
            //     var count_file = 0;
                
            //     if(length > 0){
            //       for(var a=0; a<length; a++){
            //         arr_files.push(vm.ary_file[a].name);
            //       }
            //     }
            //     if(file_total < 11){
                  
            //       for(var i=0; i<file_length; i++){
                    
            //         var file = $(`#${idFile}`)[0].files[i];
                    
            //         var size = (file.size/1024).toFixed(2);
                      
            //         //上傳尺寸不得大於5MB
            //         if(size >= 5120){
            //           Swal.fire({
            //             icon: 'error',
            //             title: '上傳檔案不得大於5MB!',
            //             confirmButtonColor: '#fb7500',
            //       		}).then(function () {
                            				    
            //             return;
            //           });
            //           return;
            //         }
                    
            //         if(jQuery.inArray(file['name'], arr_files) == -1){
                      
            //           var count = length + count_file; 
                    
            //           if(typeof(vm.ary_file) == 'undefined'){
            //             vm.ary_file = {};
            //           }
                      
            //           if(file['name'] == 'image.jpg'){
            //             var currentdate = new Date(); 
            //             var datetime =currentdate.getDate()
            //                         + (currentdate.getMonth()+1)
            //                         + currentdate.getFullYear()
            //                         + currentdate.getHours()
            //                         + currentdate.getMinutes()
            //                         + currentdate.getSeconds();
            //             file_name = 'image_'+datetime+'.jpg';
            //           }else{
            //             file_name = file['name'];
            //           }
                      
            //           var ary_file = vm.ary_file;
            //           vm.ary_file = {};
            //           arr_files.push(file_name); 
                      
            //           ary_file[count] = {};
            //           ary_file[count].name = file_name;
                      
            //           vm.ary_file = ary_file;
                      
            //           count_file++;
                    
            //           let _count = length+i;
            //           let reader = new FileReader;
            //           // console.log(_count);
            //           // console.log(length);
            //           // console.log(i);
            //           reader.onload = function (e) {
            //           // console.log(_i);
            //           // console.log(i);
            //             // if(_i <= _count){
            //           // console.log(e.target);
            //             //擷取副檔名
            //               var arr = e.target.result.split(';'); 
            //               var arr_extension = arr[0].split('/');
                          
            //               vm.upload_file[_i] = {};
            //               vm.upload_file[_i].extension = arr_extension[1];
            //               vm.upload_file[_i].src = e.target.result;
            //               _i++
                          
            //               // console.log(_i);
            //               // console.log(vm.upload_file);
            //             // }
            //           };
                      
            //           reader.readAsDataURL(file);
            //           // console.log(vm.upload_file);
            //         }
            //       }
                  
            //     }else{
            //       Swal.fire({
            //     		icon: 'error',
            //   	    title: '上傳檔案數超過限制!',
            //   	    confirmButtonColor: '#fb7500',
            // 			}).then(function () {
            				    
          		// 	    return;
            //     	});
            //   	  $('.loader-wrap').hide();
            // 		  return;
            //     }
                
            //     $(`#${idFile}`).val("");
            //     // console.log(vm.ary_file);
            //   }
            
                // reader.readAsDataURL(file);
            },
            setOrder: function(){
                
                vm.upload['front'] = $('.id-front').attr('src');
        	    vm.upload['back'] = $('.id-back').attr('src');
        	    vm.upload['secondfront'] = $('.id-secondfront').attr('src');
        	    vm.upload['secondback'] = $('.id-secondback').attr('src');
                vm.upload['document'] = $('.id-document').attr('src');
                
                try{
                    axios.post(this.updateUrl,{
                        info: this.info,
                        purchaser: this.purchaser,
                        upload: this.upload,
                        type: 4
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.type == 'success'){
                            
                            var order_no = vm.info.order_no;
                            
                            window.location.href="{!! URL::route('Admin.view.TestOrderSign', [] ) !!}?order="+order_no;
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