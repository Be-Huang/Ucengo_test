<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="{{ asset('assets/js/jquery-3.5.1.min.js') }}?t={{time()}}"></script>

<form id="sendForm" action="{!! URL::route('User.view.orderInfo', [] ) !!}" method="post">
    {{ csrf_field() }}
    <input type="hidden" name="period" id="period">
    <input type="hidden" name="o_id" id="o_id">
</form>
<script type="text/javascript" >
    $( document ).ready(function() {
        
        console.log("{{ $_Data['order_id'] }}");
        console.log("{{ $_Data['o_id'] }}");
        
        $('#order_id').val("{{ $_Data['order_id'] }}");
        $('#o_id').val("{{ $_Data['o_id'] }}");
        
        window.location.href="{!! URL::route('User.view.payInfo', [] ) !!}?order={{ $_Data['order_id'] }}";
    });
</script>