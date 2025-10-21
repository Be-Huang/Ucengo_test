@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">分期系統</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.installment', [] ) !!}"> 分期總覽</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 分期資料 </li>
            </ol>
        </nav>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="card">
                            <div class="card-body">
                                <h2 class="card-title">訂單資訊｜OrderInfo</h2>
                                <div class="p-5 bg-white rounded">
                                    <!-- Lined tabs-->
                                    <ul id="myTab2" role="tablist" class="nav nav-tabs nav-pills with-arrow lined flex-column flex-sm-row text-center">
                                        <li class="nav-item flex-sm-fill">
                                            <a id="profile-tab" data-toggle="tab" href="#order" role="tab" aria-controls="order" aria-selected="true" class="nav-link text-uppercase font-weight-bold mr-sm-3 rounded-0 active">訂單內容</a>
                                        </li>
                                        <li class="nav-item flex-sm-fill">
                                            <a id="profile-tab" data-toggle="tab" href="#products" role="tab" aria-controls="products" aria-selected="true" class="nav-link text-uppercase font-weight-bold mr-sm-3 rounded-0">商品明細</a>
                                        </li>
                                        <li class="nav-item flex-sm-fill">
                                            <a id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="true" class="nav-link text-uppercase font-weight-bold mr-sm-3 rounded-0">個人資料</a>
                                        </li>
                                        <li class="nav-item flex-sm-fill">
                                            <a id="job-tab" data-toggle="tab" href="#job" role="tab" aria-controls="job" aria-selected="false" class="nav-link text-uppercase font-weight-bold mr-sm-3 rounded-0">職業資料</a>
                                        </li>
                                        <li class="nav-item flex-sm-fill">
                                            <a id="bank-tab" data-toggle="tab" href="#bank" role="tab" aria-controls="bank" aria-selected="false" class="nav-link text-uppercase font-weight-bold mr-sm-3 rounded-0">銀行資料</a>
                                        </li>
                                        <li class="nav-item flex-sm-fill">
                                            <a id="receiver-tab" data-toggle="tab" href="#receiver" role="tab" aria-controls="receiver" aria-selected="false" class="nav-link text-uppercase font-weight-bold mr-sm-3 rounded-0">收貨人資料</a>
                                        </li>
                                        <li class="nav-item flex-sm-fill">
                                            <a id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false" class="nav-link text-uppercase font-weight-bold mr-sm-3 rounded-0">聯絡人資料</a>
                                        </li>
                                    </ul>
                                    <div id="myTab2Content" class="tab-content">
                                        <div id="order" role="tabpanel" aria-labelledby="order-tab" class="tab-pane fade px-4 py-5 show active">
                                            <div class="row">
                                                <div class="col-sm-9">
                                                    <label>訂單編號 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.order_no }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>付款方式 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b v-if="info.payment_status == 1">超商繳費</b>
                                                        <b v-else-if="info.payment_status == 2">ATM轉帳</b>
                                                        <b v-else-if="info.payment_status == 3">面交付款</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>付款類型 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b v-if="info.payment_type == 1">分期付款</b>
                                                        <b v-else-if="info.payment_type == 2">全額付款</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>配送方式 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b v-if="info.delivery == 1">宅配到府</b>
                                                        <b v-else-if="info.delivery == 2">直接取貨</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>分期期數 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.period | currency }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>運費 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.shipping_fee | currency }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>總費用(含運費) <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.price_total | currency }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>滯納金總額 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.late_fee | currency }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>已繳納金額/期數 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.paid | currency }} / @{{ info._period }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>未繳納金額/期數 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.unpaid | currency }} / @{{ info.remain }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>平台服務費 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info._fee | currency }}</b>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="products" role="tabpanel" aria-labelledby="products-tab" class="tab-pane fade px-4 py-5 show">
                                            <div class="row">
                                                <div class="col-sm-9">
                                                    <label>商品貨號 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ detail.product_no }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>商品名稱 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ detail.product_name }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>商品規格 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ detail.attribute }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>商品數量 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ detail.num }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>商品金額 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ detail.price_review }}</b>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="profile" role="tabpanel" aria-labelledby="profile-tab" class="tab-pane fade px-4 py-5 show">
                                            <div class="row">
                                                <div class="col-sm-9">
                                                    <label>申請人姓名 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.member_name }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>手機號碼 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.phone }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>電子郵件 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.email }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>身分證字號 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.TWID }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>身分證發證地點 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.TWID_county }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>身分證發證日期 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>(民國) @{{ info.TWID_date }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>身分證發證類型 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b v-if="info.TWID_type == 1">初發</b>
                                                        <b v-else-if="info.TWID_type == 2">補發</b>
                                                        <b v-else-if="info.TWID_type == 3">換發</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>戶籍縣市地址 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.resident_addr }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>現住縣市地址 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.current_addr }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>戶籍市話 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.resident_tel }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>現住市話 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.current_tel }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>身份別 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b v-if="info.purchaser_type == 1">一般</b>
                                                        <b v-else-if="info.purchaser_type == 2">學生</b>
                                                        <b v-else-if="info.purchaser_type == 3">軍警</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>住房所有權 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b v-if="info.house_type == 0">無</b>
                                                        <b v-else-if="info.house_type == 1">自有</b>
                                                        <b v-else-if="info.house_type == 2">配偶</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>可照會時段 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b v-if="info.can_apply == 1">早（08:00~12:00）</b>
                                                        <b v-else-if="info.can_apply == 2">中（12:00~18:00）</b>
                                                        <b v-else-if="info.can_apply == 3">晚（18:00~22:00）</b>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="job" role="tabpanel" aria-labelledby="job-tab" class="tab-pane fade px-4 py-5">
                                            <div class="row">
                                                <div class="col-sm-9">
                                                    <label>工作狀態 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b v-if="info.job_type == 1">無</b>
                                                        <b v-else-if="info.job_type == 2">家管</b>
                                                        <b v-else-if="info.job_type == 3">自由業</b>
                                                        <b v-else-if="info.job_type == 4">其他</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9" v-if="info.job_type == 4">
                                                    <label>公司名稱 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.company }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9" v-if="info.job_type == 4">
                                                    <label>公司電話 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.company_tel }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9" v-if="info.job_type == 4">
                                                    <label>公司分機 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.company_extension }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9" v-if="info.job_type == 4">
                                                    <label>年資 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.seniority_year }} 年 @{{ info.seniority_month }} 月</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9" v-if="info.job_type == 4">
                                                    <label>月薪 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.salary }} 萬</b>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="bank" role="tabpanel" aria-labelledby="bank-tab" class="tab-pane fade px-4 py-5">
                                            <div class="row">
                                                <div class="col-sm-9">
                                                    <label>信用卡狀態 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b v-if="info.bank_status == 1">沒辦過卡</b>
                                                        <b v-else-if="info.bank_status == 2">無卡自停</b>
                                                        <b v-else-if="info.bank_status == 3">協商繳款中</b>
                                                        <b v-else-if="info.bank_status == 4">曾有延遲繳款</b>
                                                        <b v-else-if="info.bank_status == 99">正常</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9" v-if="info.job_type > 2">
                                                    <label>信用卡號 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.bank_card }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9" v-if="info.job_type > 2">
                                                    <label>發卡銀行 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b v-if="info.bankCode != '-' && info.bankCode != '-99'"><label>(@{{ info.bankCode }})</label> @{{ info.bankName }}</b>
                                                        <b v-else>-</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9" v-if="info.job_type > 2">
                                                    <label>有效年月 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b v-if="info.bankMonth != NULL && info.bankYear != NULL">@{{ info.bankMonth }} / @{{ info.bankYear }} </b>
                                                        <b v-else>-</b>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="receiver" role="tabpanel" aria-labelledby="receiver-tab" class="tab-pane fade px-4 py-5">
                                            <div class="row">
                                                <div class="col-sm-9">
                                                    <label>收貨人姓名 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.receiver_name }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>收貨人手機 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.receiver_phone }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>收貨人市話 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.receiver_tel }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>收貨人縣市地址 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.receiver_addr }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>是否需要統編 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b v-if="info.receiver_has_taxID == 1">是</b>
                                                        <b v-else-if="info.receiver_has_taxID == 0">否</b>
                                                        <b v-else>-</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9" v-if="info.receiver_has_taxID == 1">
                                                    <label>收貨人統一編號 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.receiver_taxID }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9" v-if="info.receiver_has_taxID == 1">
                                                    <label>公司名稱 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.receiver_company }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>收貨備註 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.receiver_remark }}</b>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="contact" role="tabpanel" aria-labelledby="contact-tab" class="tab-pane fade px-4 py-5">
                                            <div class="row">
                                                <div class="col-sm-9">
                                                    <h4><i><i class="fa fa-paper-plane" aria-hidden="true"></i> 聯絡人1</i></h4>
                                                    <hr>
                                                </div>
                                                <br>
                                                <div class="col-sm-9">
                                                    <label>聯絡人1 姓名 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.contact1_name }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>聯絡人1 關係 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.contact1_relationship }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>聯絡人1 手機 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.contact1_phone }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>聯絡人1 市話 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>
                                                            @{{ info.contact1_tel }}  
                                                                <!--<label v-if="info.contact1_extension != '-'">#@{{ info.contact1_extension }}</label>-->
                                                        </b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <h4><i><i class="fa fa-paper-plane" aria-hidden="true"></i> 聯絡人2</i></h4>
                                                    <hr>
                                                </div>
                                                <br>
                                                <div class="col-sm-9">
                                                    <label>聯絡人2 姓名 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.contact2_name }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>聯絡人2 關係 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.contact2_relationship }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>聯絡人2 手機 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.contact2_phone }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>聯絡人2 市話 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>
                                                            @{{ info.contact2_tel }}  
                                                            <!--<label v-if="info.contact2_extension != '-'">#@{{ info.contact2_extension }}</label>-->
                                                        </b>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End lined tabs -->
                                </div>
                                <button type="button" class="btn btn-info pull-right" style="margin-left: 2px;" data-toggle="modal" data-target="#Write_off" v-if="info.status == 0">人工沖銷</button>
                                <button type="button" class="btn btn-danger mr-2 pull-right" v-if="info.status == 0" @click="closeout()"> 提前結案 </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="card">
                            <div class="card-body">
                                <h2 class="card-title">分期資訊｜InstallmentInfo</h2>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>期數</th>
                                                <th>繳款編號</th>
                                                <th>應繳金額</th>
                                                <th>繳費截止日</th>
                                                <th>繳費方式</th>
                                                <th>繳費金額</th>
                                                <th>滯納金</th>
                                                <th>繳費日期</th>
                                                <th>繳費狀態</th>
                                                <th>人工沖銷明細</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(row,index) in installmentList" v-if="installmentList.length >0">
                                                <td>@{{ row.period }}</td>
                    							<td>@{{ row.customize_id }}</td>
                    							<td>
                    								<span>@{{ row.monthly_pay | currency }}</span>
                    							</td>
                    							<td>@{{ row.deadline }}</td>
                								<td>
                									<span v-if="info.payment_status == 1">超商繳費</span>
                									<span v-else-if="info.payment_status == 2">ATM匯款</span>
                									<span v-else-if="info.payment_status == 3">銀行匯款</span>
                								</td>
                    							<td>
                    								<span>@{{ row.payment | currency }}</span>
                    							</td>
                    							<td>
                    								<span>@{{ row.late_fee | currency }}</span>
                    							</td>
                    							<td>@{{ row.payment_date }}</td>
                    							<td>
                									<span v-if="info.status == 2 && row.payment == 0" style="color:gray">已提前結案</span>
                									<span v-else-if="nowDate > row.deadline && row.payment == 0" style="color:red">已逾期</span>
                									<span v-else-if="row.payment > (row.monthly_pay + row.late_fee) && row.payment_date > row.deadline && row.payment != 0" style="color:brown">逾期-溢繳</span>
                    								<span v-else-if="row.payment < (row.monthly_pay + row.late_fee) && row.payment_date > row.deadline && row.payment != 0" style="color:orange">逾期-金額不足</span>
                    								<span v-else-if="row.payment_date > row.deadline && row.payment != 0" style="color:gray">逾期繳費完成</span>
                    								<span v-else-if="row.payment == 0 && row.write_off_Info != null" style="color:orange">待審核</span>
                    								<span v-else-if="row.payment == 0" style="color:blue">尚未繳費</span>
                    								<span v-else-if="row.payment > (row.monthly_pay + row.late_fee)" style="color:green">溢繳</span>
                    								<span v-else-if="row.payment < (row.monthly_pay + row.late_fee)" style="color:brown">金額不足</span>
                    								<span v-else-if="row.payment == (row.monthly_pay + row.late_fee)">已繳費</span>
                    							</td>
                    							<td>
                    								<button type="button" class="btn btn-info" data-toggle="modal" data-target="#Write_off_Info" @click="Info(index)" v-if="row.write_off_type > 1">
                    									<span class="btn-label">
                    										<i class="mdi mdi-information"></i>
                    									</span>
                    									明細
                    								</button>
                    							</td>
                								<td>
                									<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#late_fee" @click="LateFeeSetting(index)" v-if="nowDate > row.deadline && row.payment == 0 && row.write_off_type <= 1 && info.status == 0">
                    									<span class="btn-label">
                    										<i class="mdi mdi-settings-box"></i>
                    									</span>
                    									設定
                    								</button>
                    							</td>
                                            </tr>
                                            <tr v-if="installmentList.length == 0">
                    							<td colspan=11 style="text-align:center">@{{ td_str }}</td>
                    						</tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="Write_off" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
        	    <div class="popup-block">
        			<div class="card">
                        <div class="card_title_modal">
                            <h4 style="margin-top:0.5rem;margin-left:1rem">
                                人工沖銷 <i class="fa fa-remove btn_close fa-sm" style="position: absolute;right: 20px;"></i>
                            </h4>
                        </div>
                        <div class="card-body">
        					<div class="row">
        						<div class="col-md-12">
        					        <label>沖銷期數 <b class="text-danger">*</b></label> <span class="text-warning" v-if="error.period != ''">請選擇沖銷期數</span>
    								<select class="form-control input-border-bottom" v-model="write_off.period"/>
    						        	<option value=-99>請選擇</option>
    						        	<option v-for="(row,index) in ary_installment" :value="row.period">第@{{ row.period }}期  (應繳 @{{ row.monthly_pay | currency }} + 滯納金 @{{ row.late_fee | currency }})</option>
    						        </select>
        					    </div>
        					    <div class="col-md-12">
        					        <label>繳費日期 <b class="text-danger">*</b></label> <span class="text-warning" v-if="error.date != ''">請輸入繳費日期</span>
    								<input type="date" class="form-control input-border-bottom" v-model="write_off.date">
        					    </div>
        					    <div class="col-md-12">
        					        <label>繳費金額 <b class="text-danger">*</b></label> <span class="text-warning" v-if="error.payment != ''">請輸入繳費金額/繳費金額需為正整數</span>
    								<input type="number" class="form-control input-border-bottom" min=0 step=0 v-model="write_off.payment">
        					    </div>
        						<div class="col-md-12">
        					        <label>沖銷明細上傳 <b class="text-danger">*</b></label> <span class="text-warning" v-if="error.image != ''">請上傳沖銷明細</span>
    								<input type="file" class="form-control input-border-bottom" accept="image/*" @change="handleuploadId('image')" id="image">
        					    </div>
        		            </div>
        		            <div class="row">
        		            	<div class="col-md-12">
        		            		<label>沖銷明細預覽</label>
        		            		<div class="display-area-2">
    			                        <label for="account" class="display-area">
                            			    <img class="image" style="cursor: pointer;">
                            			</label>
    			                    </div>
        		            	</div>
        		            </div>
       			            <br>
        					<button class="btn btn-success pull-right btn_save" @click="upload()">
    							<span class="btn-label">
    								<i class="fa fa-upload"></i>
    							</span>
    							上傳
    						</button>
        				</div>
        			</div>
        		</div>
        	</div>
        </div>
    </div>
    <div class="modal fade" id="Write_off_Info" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
        	    <div class="popup-block">
        			<div class="card">
                        <div class="card_title_modal">
                            <h3 style="margin-top:0.5rem;margin-left:1rem">
                                人工沖銷明細 <i class="fa fa-remove btn_close" style="position: absolute;right: 20px;"></i>
                            </h3>
                        </div>
                        <div class="card-body">
        					<div class="row">
        						<div class="col-md-2">
        					        <b>沖銷期數</b>
        					        <div>
    									<span>第@{{ write_off_info.period }}期</span>
    								</div>
        					    </div>
        					    <div class="col-md-2">
        					        <b>繳費日期</b>
    								<div>
    									<span>@{{ write_off_info.date }}</span>
    								</div>
        					    </div>
        					    <div class="col-md-2">
        					        <b>本期應繳</b> 
        					        <div>
        					        	<span>@{{ write_off_info.payment | currency }}</span>
        					        </div>
        					    </div>
        					    <div class="col-md-2">
        					        <b>滯納金金額</b> 
        					        <div>
        					        	<span>@{{ write_off_info.late_fee | currency }}</span>
        					        </div>
        					    </div>
        					    <div class="col-md-2">
        					        <b>逾期天數</b> 
        					        <div>
        					        	<span>@{{ write_off_info.overdue | currency }} 天</span>
        					        </div>
        					    </div>
        					    <div class="col-md-2">
        					        <b>本期應繳總額</b> 
        					        <div>
        					        	<span>@{{ write_off_info.total | currency }}</span>
        					        </div>
        					    </div>
        					</div>
        					<br>
        					<div class="row">
        						<div class="col-md-12">
        					        <b>沖銷明細</b> 
        					        <div class="display-area-2">
    			                        <label for="account" class="display-area">
                            			    <img :src="write_off_info.image" style="cursor:pointer" @click="show_img(write_off_info.image)"/>
                            			</label>
        	                        </div>
        					    </div>
        		            </div>
        		            <br>
        		            <button class="btn btn-success pull-right btn_upload" style="margin-right: 5px;" @click="review(1)" v-if="write_off_info.type == 3 && write_off_info._payment == 0">
    							<span class="btn-label">
    								<i class="fa fa-check"></i>
    							</span>
    							審核通過
    						</button>
    						<button class="btn btn-danger pull-right btn_upload" style="margin-right: 15px;" @click="review(0)" v-if="write_off_info.type == 3 && write_off_info._payment == 0">
    							<span class="btn-label">
    								<i class="fa fa-remove"></i>
    							</span>
    							審核不通過
    						</button>
        				</div>
        			</div>
        		</div>
        	</div>
        </div>
    </div>
    <div class="modal fade" id="late_fee" aria-hidden="true">
    	<div class="modal-dialog modal-lg">
            <div class="modal-content">
        	    <div class="popup-block">
        			<div class="card">
                        <div class="card_title_modal">
                            <h3 style="margin-top:0.5rem;margin-left:1rem">
                                滯納金設定 <i class="fa fa-remove btn_close" style="position: absolute;right: 20px;"></i>
                            </h3>
                        </div>
                        <div class="card-body">
                        	<div class="row">
        						<div class="col-md-3">
        					        <b>本期期數</b>
        					        <div>
    									<span>第@{{ ary_latefee.period }}期</span>
    								</div>
        					    </div>
        					    <div class="col-md-3">
        					        <b>本期繳費日期</b>
    								<div>
    									<span>@{{ ary_latefee.deadline }}</span>
    								</div>
        					    </div>
        					    <div class="col-md-3">
        					        <b>逾期天數</b> 
        					        <div>
        					        	<span style="color:red">@{{ ary_latefee.overdue | currency }} 天</span>
        					        </div>
        					    </div>
        					    <div class="col-md-3">
        					        <b>本期應繳費金額</b> 
        					        <div>
        					        	<span>@{{ ary_latefee.monthly_pay | currency }}</span>
        					        </div>
        					    </div>
        					</div>
        					<br>
        					<div class="row">
        						<div class="col-md-12">
        					        <b>本期滯納金設定</b> <b class="text-danger">*</b> <span class="text-warning" v-if="error.late_fee != ''">本期滯納金應為正整數</span>
        					        <div>
        					        	<input type="number" class="form-control input-border-bottom" min=0 step=0 v-model="ary_latefee.late_fee">
        					        </div>
        					    </div>
        					</div>
        					<br>
        					<div class="row">
        						<div class="col-md-12">
        					        <b>滯納金修改紀錄</b> 
        					        <div>
        					        	<div style="height:250px; width:100%;word-break: normal; overflow-y:scroll;background:#e2e6eb;border-radius:8px">
    	                                    <div v-for="(row,index) in lateFeeLogs" style="border-style:solid 1px;width: 100%;border-bottom: 1px solid #DBDBDB;padding:10px">
    	            					        <div class="info_body">
    	                                            <h6 style="color:brown">修改時間</h6>
    	                                            <div>
    	                                                @{{ row.time }} 
    	                                            </div> 
    	                                        </div>
    	                                        <div class="info_body">
    	                                            <h6 style="color:brown">滯納金</h6>
    	                                            <div>
    	                                                @{{ row.late_fee }} 
    	                                            </div> 
    	                                        </div>
    	                                        <div class="info_body">
    	                                            <h6 style="color:brown">操作人員</h6>
    	                                            <div>
    	                                                @{{ row.user }} 
    	                                            </div> 
    	                                        </div>
    	                                    </div>
    	                                </div>
        					        </div>
        					    </div>
        					</div>
        					<br>
        					<button class="btn btn-success pull-right btn_save" @click="save_lateFee()">
    							<span class="btn-label">
    								<i class="fa fa-save"></i>
    							</span>
    							保存設定
    						</button>
                        </div>
                    </div>
                </div>
            </div> 
        </div>    
    </div>
</div>
<!-- content-wrapper ends -->
@stop

@section('jquery')
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('Admin.installment.getInfo', [] ) !!}",
            closeoutUrl:"{!! URL::route('Admin.installment.closeOut', [] ) !!}",
            writeoffUrl: "{!! URL::route('Admin.installment.updateData', [] ) !!}",
            ReviewUrl: "{!! URL::route('Admin.installment.reviewData', [] ) !!}",
            lateFeeUrl: "{!! URL::route('Admin.installment.lateFeeData', [] ) !!}",
            id:"{{ $TPL['id'] }}",
            error:{
            	period: '',
            	date: '',
            	payment: '',
            	image: '',
            	late_fee: ''
            },
            info:{},
            detail:{},
            installmentList:{},
            ary_installment: [],
            write_off: {
            	period: -99,
            	date: '',
            	payment: 0,
            	image: ''
            },
            write_off_info:{
            	period: '',
            	date: '',
            	payment: '',
            	image: '',
            	type: ''
            },
            ary_latefee:{
            	period: '',
            	deadline: '',
            	monthly_pay: '',
            	overdue: '',
            	late_fee: 0,
            },
            lateFeeLogs:{},
            interest: 0,
            fee: 0,
            monthly_pay: 0,
            down_payment: 0,
            total: 0,
            nowDate: '',
            page:1,
            cur_page: 1,
            page_total: 1,
            page_size: 1,
            td_str: '載入中',
            bankList: [
                {"code": "700", "name": "中華郵政"},
                {"code": "104", "name": "台北市第五信用合作社"},
                {"code": "114", "name": "基隆第一信用合作社"},
                {"code": "115", "name": "基隆市第二信用合作社"},
                {"code": "119", "name": "淡水第一信用合作社"},
                {"code": "120", "name": "新北市淡水信用合作社"},
                {"code": "124", "name": "宜蘭信用合作社"},
                {"code": "127", "name": "桃園信用合作社"},
                {"code": "130", "name": "新竹第一信用合作社"},
                {"code": "132", "name": "新竹第三信用合作社"},
                {"code": "146", "name": "台中市第二信用合作社"},
                {"code": "158", "name": "彰化第一信用合作社"},
                {"code": "161", "name": "彰化第五信用合作社"},
                {"code": "162", "name": "彰化第六信用合作社"},
                {"code": "163", "name": "彰化第十信用合作社"},
                {"code": "165", "name": "彰化縣鹿港信用合作社"},
                {"code": "178", "name": "嘉義市第三信用合作社"},
                {"code": "188", "name": "台南第三信用合作社"},
                {"code": "204", "name": "高雄市第三信用合作社"},
                {"code": "215", "name": "花蓮第一信用合作社"},
                {"code": "216", "name": "花蓮第二信用合作社"},
                {"code": "222", "name": "澎湖縣第一信用合作社"},
                {"code": "223", "name": "澎湖第二信用合作社"},
                {"code": "224", "name": "金門縣信用合作社"},
                {"code": "004", "name": "臺灣銀行"},
                {"code": "005", "name": "臺灣土地銀行"},
                {"code": "006", "name": "合作金庫商業銀行"},
                {"code": "007", "name": "第一商業銀行"},
                {"code": "008", "name": "華南商業銀行"},
                {"code": "009", "name": "彰化商業銀行"},
                {"code": "011", "name": "上海商業儲蓄銀行"},
                {"code": "012", "name": "台北富邦商業銀行"},
                {"code": "013", "name": "國泰世華商業銀行"},
                {"code": "016", "name": "高雄銀行"},
                {"code": "017", "name": "兆豐國際商業銀行"},
                {"code": "018", "name": "全國農業金庫"},
                {"code": "020", "name": "日商瑞穗銀行台北分行"},
                {"code": "021", "name": "花旗（台灣）商業銀行"},
                {"code": "022", "name": "美國銀行台北分行"},
                {"code": "023", "name": "泰國盤谷銀行台北分行"},
                {"code": "025", "name": "菲律賓首都銀行台北分行"},
                {"code": "029", "name": "新加坡商大華銀行台北分行"},
                {"code": "030", "name": "美商道富銀行台北分行"},
                {"code": "037", "name": "法商法國興業銀行台北分行"},
                {"code": "039", "name": "澳盛（台灣）商業銀行"},
                {"code": "048", "name": "王道商業銀行"},
                {"code": "050", "name": "臺灣中小企業銀行"},
                {"code": "052", "name": "渣打國際商業銀行"},
                {"code": "053", "name": "台中商業銀行"},
                {"code": "054", "name": "京城商業銀行"},
                {"code": "060", "name": "兆豐票券金融股份有限公司"},
                {"code": "061", "name": "中華票券"},
                {"code": "062", "name": "國際票券"},
                {"code": "066", "name": "萬通票券金融股份有限公司"},
                {"code": "072", "name": "德商德意志銀行台北分行"},
                {"code": "075", "name": "香港商東亞銀行台北分行"},
                {"code": "076", "name": "美商摩根大通銀行台北分行"},
                {"code": "081", "name": "匯豐（台灣）商業銀行"},
                {"code": "082", "name": "法國巴黎銀行台北分行"},
                {"code": "085", "name": "新加坡商新加坡華僑銀行台北分行"},
                {"code": "086", "name": "法商東方匯理銀行台北分行"},
                {"code": "092", "name": "瑞士商瑞士銀行台北分行"},
                {"code": "093", "name": "荷商安智銀行台北分行"},
                {"code": "098", "name": "日商三菱東京日聯銀行台北分行"},
                {"code": "101", "name": "瑞興商業銀行"},
                {"code": "102", "name": "華泰商業銀行"},
                {"code": "103", "name": "臺灣新光商業銀行"},
                {"code": "108", "name": "陽信商業銀行"},
                {"code": "118", "name": "板信商業銀行"},
                {"code": "147", "name": "三信商業銀行"},
                {"code": "321", "name": "日商三井住友銀行台北分行"},
                {"code": "372", "name": "大慶票券金融股份有限公司"},
                {"code": "380", "name": "大陸商中國銀行臺北分行"},
                {"code": "381", "name": "大陸商交通銀行臺北分行"},
                {"code": "382", "name": "大陸商中國建設銀行臺北分行"},
                {"code": "803", "name": "聯邦商業銀行"},
                {"code": "805", "name": "遠東國際商業銀行"},
                {"code": "806", "name": "元大商業銀行"},
                {"code": "807", "name": "永豐商業銀行"},
                {"code": "808", "name": "玉山商業銀行"},
                {"code": "809", "name": "凱基商業銀行"},
                {"code": "810", "name": "星展（台灣）商業銀行"},
                {"code": "812", "name": "台新國際商業銀行"},
                {"code": "814", "name": "大眾商業銀行"},
                {"code": "815", "name": "日盛國際商業銀行"},
                {"code": "816", "name": "安泰商業銀行"},
                {"code": "822", "name": "中國信託商業銀行"},
                {"code": "823", "name": "將來商業銀行"},
                {"code": "824", "name": "連線商業銀行"},
                {"code": "826", "name": "樂天國際商業銀行"},
                {"code": "503", "name": "北農中心所屬會員"},
                {"code": "504", "name": "北農中心所屬會員"},
                {"code": "505", "name": "北農中心所屬會員"},
                {"code": "506", "name": "聯資中心所屬會員"},
                {"code": "507", "name": "聯資中心所屬會員"},
                {"code": "512", "name": "南農中心所屬會員"},
                {"code": "515", "name": "南農中心所屬會員"},
                {"code": "517", "name": "南農中心所屬會員"},
                {"code": "518", "name": "南農中心所屬會員"},
                {"code": "520", "name": "南農中心所屬會員"},
                {"code": "521", "name": "南農中心所屬會員"},
                {"code": "523", "name": "南農中心所屬會員"},
                {"code": "524", "name": "南農中心所屬會員"},
                {"code": "525", "name": "南農中心所屬會員"},
                {"code": "526", "name": "南農中心所屬會員"},
                {"code": "603", "name": "北農中心所屬會員"},
                {"code": "605", "name": "高雄市高雄地區農會"},
                {"code": "606", "name": "北農中心所屬會員"},
                {"code": "607", "name": "北農中心所屬會員"},
                {"code": "608", "name": "聯資中心所屬會員"},
                {"code": "609", "name": "北農中心所屬會員"},
                {"code": "610", "name": "北農中心所屬會員"},
                {"code": "611", "name": "北農中心所屬會員"},
                {"code": "612", "name": "南農中心所屬會員"},
                {"code": "613", "name": "南農中心所屬會員"},
                {"code": "614", "name": "南農中心所屬會員"},
                {"code": "616", "name": "南農中心所屬會員"},
                {"code": "617", "name": "南農中心所屬會員"},
                {"code": "618", "name": "南農中心所屬會員"},
                {"code": "619", "name": "南農中心所屬會員"},
                {"code": "620", "name": "南農中心所屬會員"},
                {"code": "621", "name": "南農中心所屬會員"},
                {"code": "622", "name": "南農中心所屬會員"},
                {"code": "623", "name": "北農中心所屬會員"},
                {"code": "624", "name": "南農中心所屬會員"},
                {"code": "625", "name": "臺中市臺中地區農會"},
                {"code": "627", "name": "南農中心所屬會員"},
                {"code": "901", "name": "板農中心所屬會員"},
                {"code": "903", "name": "新北市汐止區農會"},
                {"code": "904", "name": "板農中心所屬會員"},
                {"code": "912", "name": "板農中心所屬會員"},
                {"code": "916", "name": "板農中心所屬會員"},
                {"code": "922", "name": "臺南市臺南地區農會"},
                {"code": "928", "name": "板農中心所屬會員"},
                {"code": "952", "name": "南農中心所屬會員"},
                {"code": "954", "name": "財團法人農漁會中區資訊中心"},
            ],
        },
        created(){
            
            var day = new Date().getDate();
        	var month = new Date().getMonth();
        	var year = new Date().getFullYear();
        	month = month + 1;
        					
        	if(month < 10){
        		month = '0' + month;
        	}
        					
        	if(day < 10){
        		day = '0' + day;
        	}
        					
        	this.nowDate = year + '-' + month + '-' + day;
        					
            this.getData();
        },
        methods:{
            getData: function(){
                
                try{
                    axios.post(this.url,{
                        id: this.id
                    }).then(function(response){
                        console.log(response.data);
                        if(response.data.status){
                            vm.info = response.data.Info;
                            vm.detail = response.data.Detail;
                            
                            if(vm.info.interest_type_review == 1){
                                vm.info._interest = vm.info.interest;
	        		            vm.interest_type_str = '固定';
                                
                            }else{
                                vm.info._interest = Math.round(parseInt(vm.info.price_total) * (parseFloat(vm.info.interest_review)/100));
                                vm.interest_type_str = '%';
                            }
                            
                            if(vm.info.fee_type == 1){
                                vm.info._fee = vm.info.fee;
                            }else{
                                vm.info._fee = Math.round(parseInt(vm.info.price_total) * (parseFloat(vm.info.fee)/100));
                            }
                            
                            vm.info.total = parseInt(vm.info.price_total) + parseInt(vm.info._interest);
                            
                            vm.info.bankName = '';
        			
                			for(var i=0; i< vm.bankList.length; i++){
                				
        				        if(vm.info.bankCode == vm.bankList[i]['code']){
        				            
        				            vm.info.bankName = vm.bankList[i]['name'];
        				        }
        				    }
                            
                            vm.interest = vm.info._interest;
        				    vm.fee = vm.info._fee;
        				    vm.monthly_pay = vm.info.monthly_payment;
        				    vm.down_payment = vm.info.down_payment;
        				    
        				    vm.installmentList = response.data.installment.data;
        			
                			for(var i=0; i< vm.installmentList.length; i++){
                				if(vm.installmentList[i].payment != vm.installmentList[i].monthly_pay){
                					vm.ary_installment.push({'period':vm.installmentList[i].period,'monthly_pay':vm.installmentList[i].monthly_pay,'late_fee':vm.installmentList[i].late_fee});
                				}
                			}
                			
                			var date_start = new Date(vm.installmentList[0].deadline).getTime(); 
                			date_start = date_start - 0*86400000; 
                			date_start = new Date(date_start); // Date 型別
                			date_start = (date_start.toISOString().substring(0, 10));  
                			
                			var end = vm.installmentList.length -1;
                			
                			vm.info.dateStart = vm.info.paydate_start;
                			vm.info.dateEnd = vm.installmentList[end].deadline;
                			
                			let day = new Date().getDate();
        					let month = new Date().getMonth();
        					let year = new Date().getFullYear();
        					month = month + 1;
        					
        					if(month < 10){
        						month = '0' + month;
        					}
        					
        					if(day < 10){
        						day = '0' + day;
        					}
        					
        					vm.nowDate = year + '-' + month + '-' + day;

                			if(!vm.installmentList || vm.installmentList.length <= 0){
                                vm.td_str = "查無資料";
                                vm.oops_show = true;
                                vm.cur_page = 1;
                                $('.loading').hide();
                            }else{
                            	
                                vm.oops_show = false;
                                    
                                // 分頁
                                // 總頁數
                                vm.page_total = response.data.installment.last_page;
                                // 一頁幾筆
                                vm.page_size = response.data.installment.per_page;
                                $('.loading').hide();
                            }
                        }else{
                            if(response.data.message == '已刪除'){
                                
                                vm.cancel();
                            }
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
            closeout: function(){
            	
            	Swal.fire({
                    title: "請問是否確定要提前結案？",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {
                    	$('.loading').show();
                    	try{
                    		axios.post(this.closeoutUrl,{
                    			order_no: this.info.order_no,
                    		}).then(function(response){
                    			console.log(response.data);
                    			
                    			if(response.data.status){
		            				
		            				Swal.fire({
					                	icon: 'success',
					                    title: '提前結案完成!',
					                }).then(function () {
					                    window.location.reload();
					                    
					                });
					                $('.loading').hide();
					          		return;
					          		
		            			}else{
		            				
		            				Swal.fire({
					                   	icon: 'error',
					                    title: '結案失敗!',
					            	}).then(function () {
					                    return;
				                	});
				                	$('.loading').hide();
					            	return;
		            			}
                    			
                    		}).catch(function(e){
                    			console.log(e);
                    			console.log('Error');
                    		})
                    	}catch(e){
                    		console.log('error');
                    		console.log(e);
                    	}
                    }
                });
            	
            },
            handleuploadId: function(idFile,event) {
            
                if(idFile != 'document'){
                  
                    var file = $(`#${idFile}`)[0].files[0];
                    var size = (file.size/1024).toFixed(2);
                        
                    //上傳尺寸不得大於5MB
                    if(size >= 5120){
                        Swal.fire({
                            icon: 'error',
                            title: '上傳檔案不得大於5MB!',
                            confirmButtonColor: '#fb7500',
                    	}).then(function () {
                              				    
                            return;
                        });
                        return;
                    }
                  
                    var reader = new FileReader;
                  
                    reader.onload = function (e) {
                    
                        $(`.upload-info-${idFile}`).css('display', 'none');
                        let img = new Image();
                        img.src = e.target.result;
                        let type = 'png';
                        img.onload = function(){
                            let canvas = document.createElement('canvas');
                            let drawer = canvas.getContext('2d');
                            let imageWidth = this.width * 0.7;
                            let imageHeight = this.height * 0.7;
                            canvas.width = imageWidth;
                            canvas.height = imageHeight;
                                    
                            drawer.drawImage(img,0,0,canvas.width,canvas.height);
                                
                            const quality = 0.2;
                            let canvas_url = canvas.toDataURL(type,0.8);
                                    
                            $(`.${idFile}`).attr('src', canvas_url);
                            vm.error.product_img = '';
                        }
                    };
                    
                    reader.readAsDataURL(file);
                  
                }
                
                // reader.readAsDataURL(file);
            },
            Info: function(key){
            	
            	this.write_off_info = {};
            	var Write_off_Info = JSON.parse(this.installmentList[key].write_off_Info); 
            	
            	this.write_off_info.period = Write_off_Info.period;
            	this.write_off_info.date = Write_off_Info.date;
            	this.write_off_info.payment = Write_off_Info.payment;
            	this.write_off_info.image = this.installmentList[key].write_off_image;
            	this.write_off_info.type = this.installmentList[key].write_off_type;
            	this.write_off_info._payment = this.installmentList[key].payment; 
            	this.write_off_info.late_fee = this.installmentList[key].late_fee; 
            	this.write_off_info.total = parseInt(this.write_off_info.payment)+parseInt(this.write_off_info.late_fee);
            	
            	let _time = new Date(this.write_off_info.date).getTime() - new Date(this.installmentList[key].deadline).getTime();
            	
            	this.write_off_info.overdue = parseInt(_time / (1000 * 3600 * 24));
            	
            	if(this.write_off_info.overdue <= 0){
            		this.write_off_info.overdue = 0;
            	}
            },
            review: function(type){
            	
            	try{
            		axios.post(this.ReviewUrl,{
            			id: this.id,
            			info: this.write_off_info,
            			type: type
            		}).then(function(response){
            			console.log(response.data);
            			
            			if(response.data.status){
		            				
		            		Swal.fire({
					           	icon: 'success',
					            title: '審核完成!',
				            }).then(function () {
				                 window.location.reload();
					                    
				            });
				            $('.loading').hide();
					      	return;
            			}else{
			                        	
			                Swal.fire({
					        	icon: 'error',
					            title: '審核失敗!',
				        	}).then(function () {
			                    return;
			             	});
			               	$('.loading').hide();
			            	return;
	                    }
            		}).catch(function(e){
            			console.log(e);
            		})
            	}catch(e){
            		console.log(e);
            	}
            },
            show_img: function(img){
            	var tempwindow=window.open('_blank');
				tempwindow.location=img ;
            },
            LateFeeSetting: function(index){
            	
            	this.ary_latefee.period = this.installmentList[index].period;
            	this.ary_latefee.deadline = this.installmentList[index].deadline;
            	this.ary_latefee.monthly_pay = this.installmentList[index].monthly_pay;
            	this.ary_latefee.late_fee = this.installmentList[index].late_fee;
            	
            	let milliseconds_Time = new Date().getTime() - new Date(this.ary_latefee.deadline).getTime();
            	
            	this.ary_latefee.overdue = parseInt(milliseconds_Time / (1000 * 3600 * 24));
            	
            	this.lateFeeLogs = JSON.parse(this.installmentList[index].lateFeeLogs);
            	
            	if(this.lateFeeLogs != null){
            		for(var i=0; i< Object.keys(this.lateFeeLogs).length; i++){
	            		var time = this.lateFeeLogs[i].time * 1000;
	                        
	                    this.lateFeeLogs[i].time = moment( time ).format("YYYY-MM-DD HH:mm");
	            	}
            	}
            	
            },
            save_lateFee: function(){
            	$('.loading').show();
            	$('.btn_save').hide();
            	try{
            		axios.post(this.lateFeeUrl,{
            			order_no: this.info.order_no,
            			period: this.ary_latefee.period,
            			late_fee: this.ary_latefee.late_fee
            		}).then(function(response){
            			console.log(response.data);
            			
            			if(response.data.status){
		            				
		            		Swal.fire({
					        	icon: 'success',
					            title: '保存設定成功!',
				            }).then(function () {
					            window.location.reload();
					                   
				            });
				            
					        $('.loading').hide();
					        return;
					          		
		            	}else if(!response.data.status && response.data.type == 'Vali-bad'){
	        			  
				        	let error_data = response.data.core_msg.core_msg;
				        			  
				        	console.log(error_data);
			                        
					        error_data.forEach(function(item, index){
					            vm.error[item] = true;
					        });
					                
					        console.log(vm.error);
					        $('.btn_save').show();
					        $('.loading').hide();
		            				
		            	}else{
			                        	
			                Swal.fire({
					        	icon: 'error',
					            title: '保存設定失敗!',
					        }).then(function () {
					            return;
				            });
				            $('.btn_save').show();   	
				            $('.loading').hide();
					      	return;
			            }
            		}).catch(function(e){
            			console.log(e);
            			console.log("Error");
            		})
            	}catch(e){
            		console.log(e);
            		console.log("error");
            	}
            },
            upload: function(){
            	
            	if($('.image').attr('src') != ''){
            		this.write_off.image = $('.image').attr('src');
            	}
            	
            	Swal.fire({
                    title: "請問是否上傳明細資料",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('.loading').show();
                        // $('.btn_save').hide();
                        try{
		            		axios.post(this.writeoffUrl,{
		            			id: this.id,
		            			info: this.write_off
		            		}).then(function(response){
		            			console.log(response.data);
		            			
		            			if(response.data.status){
		            				
		            				Swal.fire({
					                	icon: 'success',
					                    title: '上傳成功!',
					                }).then(function () {
					                    window.location.reload();
					                    
					                });
					                $('.btn_save').show();
					                $('.loading').hide();
					          		return;
					          		
		            			}else if(!response.data.status && response.data.type == 'Vali-bad'){
	        			  
				        			let error_data = response.data.core_msg.core_msg;
				        			  
				        			console.log(error_data);
			                        
					                error_data.forEach(function(item, index){
					                    vm.error[item] = true;
					                });
					                
					                console.log(vm.error);
					                  
					                $('.btn_save').show();
					                $('.loading').hide();
		            				
		            			}else{
			                        	
			                        Swal.fire({
					                   	icon: 'error',
					                    title: '上傳失敗!',
					            	}).then(function () {
					                    return;
				                	});
				                	$('.btn_save').show();
				                	$('.loading').hide();
					            	return;
			                    }
		            		}).catch(function(e){
		            			console.log('ERROR');
		            			console.log(e);
		            		})
		            	}catch(e){
		            		console.log('error');
		            		console.log(e);
		            	}
                    }else{
                        $('.loading').hide();
                    }
                })
            },
            cancel: function(){
                window.location.href="{!! URL::route('Admin.view.installment', [] ) !!}";
            }
        },
        filters:{
        	currency(price){
              var Coin = parseFloat(price);
              var formattedPrice = Coin.toFixed(2);
              return formattedPrice.toLocaleString('en-US');  /* 寫法二：轉為千分號*/ 
            }
        }
    });
</script>
@stop