<div class="my-5">
    <ul class="account-nav">
        <li>
            <a href="{!! URL::route('User.view.account', ['chain' => $TPL['chain'] ] ) !!}" class="d-flex align-items-center justify-content-center" :class="page_type == 'account'? 'active':''">
                <i class="far fa-user-circle pr-2 h3 mb-0"></i>
                帳號管理
            </a>
        </li>
        <li>
            <a href="{!! URL::route('User.view.order', ['chain' => $TPL['chain'] ] ) !!}" class="d-flex align-items-center justify-content-center" :class="page_type == 'order'? 'active':''">
                <i class="fas fa-clipboard-list pr-2 h3 mb-0"></i>
                訂單查詢
            </a>
        </li>
    </ul>
</div>