@extends('user.template')

@section('content.main')
    <div class="container">
        @include('user.layouts.membertab')
        
        <div class="p-5 mb-5 shadow-wrap">
            <div class="details_description_tab">
                <ul class="nav ul_li text-uppercase justify-content-center" role="tablist">
                    <li>
                        <a class="active" data-toggle="tab" href="#personal_tab">當月</a>
                    </li>
                    <li>
                        <a data-toggle="tab" href="#bank_tab">已完成</a>
                    </li>
                </ul>
    
                <!-- Tab panes -->
                <div class="tab-content">
        
                    <div id="personal_tab" class="tab-pane active">
                        繳費記錄
                    </div>
                    <div id="bank_tab" class="tab-pane fade">
                        123
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop