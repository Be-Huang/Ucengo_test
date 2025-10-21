<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Ucengo 後台管理系統</title>
        <link rel="shortcut icon" href="{{ asset('admin/assets/images/logo_icon.png') }}" />
        <!-- plugins:css -->
        <link rel="stylesheet" href="{{ asset('login/assets/vendors/mdi/css/materialdesignicons.min.css') }}">
        <link rel="stylesheet" href="{{ asset('login/assets/vendors/flag-icon-css/css/flag-icon.min.css') }}">
        <link rel="stylesheet" href="{{ asset('login/assets/vendors/css/vendor.bundle.base.css') }}">
        <!-- endinject -->
        <!-- Plugin css for this page -->
        <!-- End plugin css for this page -->
        <!-- inject:css -->
        <!-- endinject -->
        <!-- Layout styles -->
        <link rel="stylesheet" href="{{ asset('login/assets/css/style.css') }}">
        <!-- End layout styles -->
    </head>
    <body>
        <div class="container-scroller">
            <div class="container-fluid page-body-wrapper full-page-wrapper">
                <div class="content-wrapper d-flex align-items-center auth" style="background:#fe9e39">
                    <div class="row flex-grow">
                        <div class="col-lg-4 mx-auto">
                            <div class="auth-form-dark text-left p-5">
                                <div class="brand-logo">
                                    <img class="sidebar-brand-logomini" src="{{ asset('admin/assets/images/footer-logo.png') }}" alt="" />
                                </div>
                                <h4>Ucengo 後台管理系統</h4>
                                <h6 class="font-weight-light">Hello! 歡迎回來!!</h6>
                                @if($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                                    {{$errors->first()}}
                                </div>
                                @endif
                                <form class="pt-3" id="loginform" method="POST" action="{!! URL::route('Admin.auth.check', [] ) !!}">
                                    {{ csrf_field() }}
                                    <div class="form-group">
                                        <input type="text" class="form-control form-control-lg" id="account" name="account" placeholder="帳號">
                                    </div>
                                    <div class="form-group">
                                        <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="密碼">
                                    </div>
                                    <div class="mt-3">
                                        <button type="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn" href="#">登入</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content-wrapper ends -->
            </div>
            <!-- page-body-wrapper ends -->
        </div>
        <!-- container-scroller -->
        <!-- plugins:js -->
        <script src="{{ asset('login/assets/vendors/js/vendor.bundle.base.js') }}"></script>
        <!-- endinject -->
        <!-- Plugin js for this page -->
        <!-- End plugin js for this page -->
        <!-- inject:js -->
        <script src="{{ asset('login/assets/js/off-canvas.js') }}"></script>
        <script src="{{ asset('login/assets/js/hoverable-collapse.js') }}"></script>
        <script src="{{ asset('login/assets/js/misc.js') }}"></script>
        <!-- endinject -->
    </body>
</html>