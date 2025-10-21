@extends('front.template')

@section('content.main')
    
    <div class="main-content">
        <div class="message">
            <div class="message-content">
                <img src="{{ asset('front/images/icon_succces_order.png') }}" alt="" class="message-img">
                <div class="message-title">
                    <h3 class="message-title__text">訂單提交成功</h3>
                </div>
                <div class="message-desc">
                    <p class="message-desc__text">感謝您的支持，我們會盡快為您處理並寄出。
                        您可隨時於「我的訂單」中查看最新狀態，或使用訂單編號查詢進度。若有任何疑問，請聯繫客服。</p>
                </div>
                <a class="btn btn-full btn-secondary mt-5" href="{!! URL::route('User.view.index', ['chain' => $TPL['chain'] ] ) !!}">回到首頁</a>
            </div>
        </div>
    </div>
@stop

@section('jquery')
@stop

@section('vue')
@stop