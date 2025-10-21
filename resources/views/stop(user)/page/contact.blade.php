@extends('user.template')

@section('content.main')
    <!-- breadcrumb_section - start
		================================================== -->
	<section class="breadcrumb_section text-white text-center text-uppercase d-flex align-items-end clearfix"
		data-background="{{ asset('assets/images/page-banner.jpg') }}">
		<div class="overlay" data-bg-color="#864802"></div>
		<div class="container">
			<h1 class="page_title text-white">Contact Us</h1>
			<ul class="breadcrumb_nav ul_li_center clearfix">
				<li><a href="#!">Home</a></li>
				<li>Contact Us</li>
			</ul>
		</div>
	</section>
	<!-- breadcrumb_section - end
		================================================== -->

	<!-- main_contact_section - start
		================================================== -->
	<section class="main_contact_section sec_ptb_100 clearfix">
		<div class="container">
			<h3 class="title_text mb_15">聯絡客服</h3>
			<p class="mb_50">
				有任何疑問，歡迎您先多加利用網站常見問題。
			</p>
			<ul class="main_contact_info ul_li_block d-flex justify-content-around">
				<li class="d-block text-center">
					<span class="icon m-2">
						<i class="fab fa-facebook-f"></i>
					</span>
					<p class="mb-0">
						@{{ info.facebook }}
					</p>
				</li>
				<li class="d-block text-center">
					<span class="icon m-2">
						<i class="fas fa-phone"></i>
					</span>
					<p class="mb-0">
						@{{ info.phone }}
					</p>
				</li>
				<li class="d-block text-center">
					<span class="icon m-2">
						<i class="fab fa-instagram"></i>
					</span>
					<p class="mb-0">
						@{{ info.instagram }}
					</p>
				</li>
			</ul>
		</div>
	</section>
	<!-- main_contact_section - end
		================================================== -->
@stop

@section('jquery')
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url: "{!! URL::route('User.contact.getData', ['chain' => $TPL['chain']] ) !!}",
            info: {},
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
                        
                        if(response.data.status){
                        	vm.info = response.data.Info;
                        }
                    })
                }catch(e){
                    console.log(e);
                }
            },
        }
    })
</script>
    
@stop