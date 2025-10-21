@extends('front.template')

@section('content.main')
    
    @include('front.layouts.slider')
    
    <div class="scroll-content">
        <div class="return">
            <div class="return-info">
                <h3 class="return-info__title">免責聲明</h3>
                <ol id="info"></ol>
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
            CategoryList: @json($BASE_TPL['CategoryList']),
            second_tab: false,
            ary_secondTab: {},
            catogory: '',
            CategoryTitle: ''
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
                        
                        $('#info').html(vm.info.disclaimer_contract);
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