@extends('user.template')

@section('content.main')
    <div class="my-5 clearfix">
        <div class="container text-center">
            <h1 class="mb-5">常見問題</h1>
            <div class="compare_content_wrap text-left">
                <div class="accordion" id="accordionFaq">
                    <div class="card">
                        <div class="card-header" id="headingOne">
                            <div class="" type="button" data-toggle="collapse" data-target="#collapseOne">
                                問題一
                            </div>
                        </div>
                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionFaq">
                            <div class="card-body">
                                回答一
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header" id="headingTwo">
                            <div class=" collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo">
                                問題二
                            </div>
                        </div>
                        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionFaq">
                            <div class="card-body">
                                回答二
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop