@extends('user.template')

@section('content.main')
    <div class="compare_section sec_ptb_140 clearfix">
        <div class="container">
            <div class="compare_content_wrap">
                <h1>分期契約</h1>
                <hr>
                <div class="info"></div>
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
            url: "{!! URL::route('User.contract.getData', ['chain' => $TPL['chain']] ) !!}",
            info: {
            },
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
                        
                        $('.info').html(vm.info.installment_contract);
                    })
                }catch(e){
                    console.log(e);
                }
            }
        },
    })
</script>
    
@stop