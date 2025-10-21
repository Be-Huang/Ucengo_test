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
                                <h4>簽名</h4>
                                <hr>
                            </div>
            				<div class="col-12">
                                <label for="order_no" class="col-form-label">請簽名</label>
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
<script src="{{ asset('admin/assets/js/new-signature.js') }}?t={{time()}}"></script>
<script src="{{ asset('admin/assets/js/new-signature_2.js') }}?t={{time()}}"></script>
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
            
            setOrder: function(){
                
                try{
                    axios.post(this.updateUrl,{
                        info: this.info,
                        purchaser: this.purchaser,
                        type: 5
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.type == 'success'){
                            
                            var order_no = vm.info.order_no;
                            
                            window.location.href="{!! URL::route('Admin.view.TestOrderCheck', [] ) !!}?order="+order_no;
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