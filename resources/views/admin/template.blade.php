<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Ucengo 後台管理系統</title>
        <link rel="shortcut icon" href="{{ asset('admin/assets/images/logo_icon.png') }}" />
        <!-- plugins:css -->
        <link rel="stylesheet" href="{{ asset('admin/assets/vendors/mdi/css/materialdesignicons.min.css') }}?t={{time()}}">
        <link rel="stylesheet" href="{{ asset('admin/assets/vendors/flag-icon-css/css/flag-icon.min.css') }}?t={{time()}}">
        <link rel="stylesheet" href="{{ asset('admin/assets/vendors/css/vendor.bundle.base.css') }}?t={{time()}}">
        <!-- endinject -->
        <!-- Plugin css for this page -->
        <link rel="stylesheet" href="{{ asset('admin/assets/vendors/jquery-bar-rating/css-stars.css') }}?t={{time()}}" />
        <link rel="stylesheet" href="{{ asset('admin/assets/vendors/font-awesome/css/font-awesome.min.css') }}?t={{time()}}" />
        <!-- End plugin css for this page -->
        <!-- inject:css -->
        <!-- endinject -->
        <!-- Layout styles -->
        <link rel="stylesheet" href="{{ asset('admin/assets/css/demo_1/style.css') }}?t={{time()}}" />
        <!-- End layout styles -->
        
        <script src="https://cdnjs.cloudflare.com/ajax/libs/vue/1.0.18/vue.min.js"></script>
        <!--<script src="https://cdn.jsdelivr.net/npm/vue@2.6.14"></script>-->
        <script src="{{ asset('Core/js/core/vue2.4.2.js') }}"></script>
        <script src="{{ asset('js/plugin/vuejs-paginate/vuejs-paginate-2.0.1.js') }}?t={{time()}}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.0.0-alpha.1/axios.min.js"></script>
        
        <link rel="stylesheet" href="{{ asset('admin/assets/css/demo_1/flipswitch.css') }}?t={{time()}}">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">
        <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>

    </head>
    <body>
        <div class="container-scroller">
            @include('admin.layouts.sidebar')
            <!-- partial -->
            <div class="container-fluid page-body-wrapper">
                @include('admin.layouts.navbar')
                <div class="main-panel">
                    @include('admin.layouts.content')
                    
                </div>
                
            <!-- main-panel ends -->
            </div>
            <!-- page-body-wrapper ends -->
        </div>
        <!-- container-scroller -->
        
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- plugins:js -->
        <script src="{{ asset('admin/assets/vendors/js/vendor.bundle.base.js') }}?t={{time()}}"></script>
        <!-- endinject -->
        <!-- Plugin js for this page -->
        <script src="{{ asset('admin/assets/vendors/jquery-bar-rating/jquery.barrating.min.js') }}?t={{time()}}"></script>
        <script src="{{ asset('admin/assets/vendors/chart.js/Chart.min.js') }}?t={{time()}}"></script>
        <script src="{{ asset('admin/assets/vendors/flot/jquery.flot.js') }}?t={{time()}}"></script>
        <script src="{{ asset('admin/assets/vendors/flot/jquery.flot.resize.js') }}?t={{time()}}"></script>
        <script src="{{ asset('admin/assets/vendors/flot/jquery.flot.categories.js') }}?t={{time()}}"></script>
        <script src="{{ asset('admin/assets/vendors/flot/jquery.flot.fillbetween.js') }}?t={{time()}}"></script>
        <script src="{{ asset('admin/assets/vendors/flot/jquery.flot.stack.js') }}?t={{time()}}"></script>
        
        <!-- End plugin js for this page -->
        <!-- inject:js -->
        <script src="{{ asset('admin/assets/js/off-canvas.js') }}?t={{time()}}"></script>
        <script src="{{ asset('admin/assets/js/hoverable-collapse.js') }}?t={{time()}}"></script>
        <script src="{{ asset('admin/assets/js/misc.js') }}?t={{time()}}"></script>
        <script src="{{ asset('admin/assets/js/settings.js') }}?t={{time()}}"></script>
        <script src="{{ asset('admin/assets/js/todolist.js') }}?t={{time()}}"></script>
        <script src="{{ asset('admin/assets/js/file-upload.js') }}?t={{time()}}"></script>
        <!--<script src="{{ asset('admin/assets/js/typeahead.js') }}"></script>-->
        <script src="{{ asset('admin/assets/js/select2.js') }}?t={{time()}}"></script>
        <!-- endinject -->
        <!-- Custom js for this page -->
        <script src="{{ asset('admin/assets/js/dashboard.js') }}?t={{time()}}"></script>
        
        <!-- End custom js for this page -->
    </body>
    
    <script>
		
    	// vue 分頁
    	Vue.component('paginate', VuejsPaginate);
    	
        $(function(){
        	$('.btn_close').bind('click',function(){
        		$('.modal').modal('hide');
        	});
        })
        
    </script>
    
    @yield('jquery')
    @yield('vue')
</html>