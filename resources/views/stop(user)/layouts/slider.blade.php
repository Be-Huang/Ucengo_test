<section class="slider_section sec_ptb_50 clearfix">
    <div class="container maxw_1600">
        <div class="row justify-content-lg-between">
            <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12">
                <div class="alldepartments_menu_wrap">
                    <button class="alldepartments_btn bg_electronic_blue text-uppercase" type="button" data-toggle="collapse"
                        data-target="#alldepartments_dropdown" aria-expanded="false" aria-controls="alldepartments_dropdown">
                        <i class="far fa-bars"></i>分類
                    </button>
                    <div class="alldepartments_dropdown show_lg collapse" id="alldepartments_dropdown">
                        <div class="card">
                            <ul class="alldepartments_menulist ul_li_block clearfix">
                                <li v-for="(row,index) in CategoryList"><a @click="gotoCategory(row.customize_id)">@{{ row.name }}</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        
            <div class="col-xl-10 col-lg-9 col-md-12 ">
                <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item" v-for="(row,index) in CarouselList" :class="index ==0? 'active':''">
                            <img class="w-100" :src="row.src" alt="">
                        </div>
                    </div>
                    <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            
            </div>
        </div>
    </div>
</section>