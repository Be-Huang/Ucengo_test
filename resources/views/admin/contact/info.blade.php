@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">聯絡我們內容</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.contact', [] ) !!}"> 聯絡我們 </a></li>
                <li class="breadcrumb-item active" aria-current="page"> 聯絡我們內容 </li>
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
                                <h2 class="card-title">內容｜Info</h2>
                                <div class="form-group row">
                                    <label for="minimum_purchase" class="col-sm-6 col-form-label">姓名 <b class="text-danger">*</b></label>
                                    <div class="col-sm-9">
                                        <span>@{{ info.name }}</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="discount" class="col-sm-6 col-form-label">電子信箱 <b class="text-danger">*</b></label>
                                    <div class="col-sm-9">
                                        <span>@{{ info.email }}</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="discount" class="col-sm-6 col-form-label">手機</label>
                                    <div class="col-sm-9">
                                        <span>@{{ info.phone }}</span>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="symbol" class="col-sm-6 col-form-label">內容 <b class="text-danger">*</b></label>
                                    <div class="col-sm-9">
                                        <span>@{{ info.content }}</span>
                                    </div>
                                </div>
                                <button class="btn btn-light" @click="cancel()">退出</button>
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
            url:"{!! URL::route('Admin.contact.getInfo', [] ) !!}",
            info:{
            },
            id: "{{ $TPL['id'] }}",
        },
        watch:{
        },
        created(){
            this.$nextTick(() => {
                this.getData();
            });
        },
        methods:{
            getData: function(){
                try{
                    axios.post(this.url,{
                        id: this.id
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status)
                        {
                            vm.info = response.data.Info;
                        }
                    });
                }catch(e){
                    console.log('ERROR');
                    console.log(e);
                }
            },
            cancel: function(){
                window.location.href="{!! URL::route('Admin.view.contact', [] ) !!}";
            }
        }
    });
</script>
@stop