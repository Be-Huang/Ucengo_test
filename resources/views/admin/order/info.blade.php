@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">訂單列表</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.order', [] ) !!}"> 訂單管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 訂單資料 </li>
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
                                <h2 class="card-title">狀態｜Status</h2>
                                <div class="form-group row">
                                    <div class="col-lg-11">
                                        <label for="order_no" class="col-form-label">訂單編號</label>
                                        <p>
    						                <b>@{{ info.order_no }}</b>
    						            </p>
    						        </div>
    						        <div class="col-lg-1">
    					                <button type="button" class="btn btn-primary mr-2" @click="saveData()"> 儲存 </button>
    				                </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-12">
                						<label>歷史回覆紀錄</label>
                						<textarea class="form-control" v-model="info._reply" rows="8" disabled></textarea>
                					</div>
                				</div>
                				<div class="form-group row">
                					<div class="col-lg-12">
                						<label>請輸入回覆用戶的內容</label> <span class="text-warning" v-if="error.reply != ''">回覆內容不得超過50字</span>
                						<textarea class="form-control" v-model="info.reply" rows="8" :disabled="(info.status != 0 && info.type == 6) || ((info.status == 2 || info.status == -2) && info.type >= 6)"></textarea>
                					</div>
                                </div>
                            </div>
                            
                        </div>
                        <br>
                        <div class="card">
                            <div class="card-body">
                                <h2 class="card-title">訂單狀態｜OrderStatus</h2>
                                <br>
                                <button type="button" class="btn mr-2" :class="( status == 0 ) ? 'btn-primary' : 'btn-light'" @click="changeStatus(0)" :disabled="info.status != 0">
                                    審核中 
                                </button>
                                <button type="button" class="btn mr-2" :class="( status == 1 ) ? 'btn-info' : 'btn-light'" @click="changeStatus(1)" :disabled="info.status != 0 && info.status != 1"> 
                                    審核通過 
                                </button>
                                <button type="button" class="btn mr-2" :class="( status == 2 ) ? 'btn-secondary' : 'btn-light'" @click="changeStatus(2)" :disabled="(info.status != 1 && info.status != 2) || (info.payment_type == 2 && DirectData.status != 'Success') || (info.payment_type == 2 && DirectData.status != 'Success' && info.status != 1 && info.status != 2)">
                                    備貨中
                                </button>
                                <button type="button" class="btn mr-2" :class="( status == 3 ) ? 'btn-info' : 'btn-light'" @click="changeStatus(3)" :disabled="(info.status != 2 && info.status != 3) || (info.payment_type == 2 && DirectData.status != 'Success')  || (info.payment_type == 2 && DirectData.status != 'Success' && info.status != 2 && info.status != 3)">
                                    已出貨 
                                </button>
                                <button type="button" class="btn mr-2" :class="( status == 4 ) ? 'btn-success' : 'btn-light'" @click="changeStatus(4)" :disabled="(info.status != 3 && info.status != 4) || (info.payment_type == 2 && DirectData.status != 'Success') || (info.payment_type == 2 && DirectData.status != 'Success' && info.status != 3 && info.status != 4)">
                                    已送達 
                                </button>
                                <hr>
                                <button type="button" class="btn mt-2 mr-2" :class="( status == -1 ) ? 'btn-dark' : 'btn-light'" @click="changeStatus(-1)" :disabled="info.status != 0 && info.status != -1">
                                    審核不過 
                                </button>
                                <button type="button" class="btn mt-2 mr-2" :class="( status == -2 ) ? 'btn-warning' : 'btn-light'" @click="changeStatus(-2)" :disabled="(info.status != 1 && info.status != 2 && info.status != -2) || (info.payment_type == 2 && DirectData.status != 'Success') || (info.payment_type == 2 && DirectData.status != 'Success' && info.status != 1 && info.status != 2 && info.status != -2)"> 
                                    已取消 
                                </button>
                                <!--<button type="button" class="btn mt-2 mr-2" :class="( status == -3 ) ? 'btn-danger' : 'btn-light'" @click="changeStatus(-3)" :disabled="(info.status != 3 && info.status != 4 && info.status != -3) ||  (info.payment_type == 2 && DirectData.status != 'Success') || (info.payment_type == 2 && DirectData.status != 'Success' && info.status != 3 && info.status != 4 && info.status != -3) && (Object.keys(ReturnData).length == 0 || (Object.keys(ReturnData).length != 0 && ReturnData.status != -99)) ">-->
                                <!--    已退貨-->
                                <!--</button>-->
                                <button type="button" class="btn mt-2 mr-2" :class="( status == -3 ) ? 'btn-danger' : 'btn-light'" @click="changeStatus(-3)" disabled>
                                    已退貨
                                </button>
                            </div>
                        </div>
                        <br v-if="status >= 3">
                        <div class="card" v-if="status >= 3">
                            <div class="card-body">
                                <h2 class="card-title">配送資訊｜Delivery</h2>
                                <div class="form-group row">
                                    <div class="col-sm-4">
                                        <label class="col-form-label">選擇貨運商 <b class="text-danger">*</b></label>
                                        <span class="text-warning" v-if="error.delivery_freight != ''">請選擇貨運商</span>
                                        <select class="form-control" v-model="info.delivery_freight" :disabled="info.status >= 3">
                                            <option value=-99>請選擇</option>
                                            <option v-for="(row,index) in DeliveryData" :value="row.id">@{{ row.freight_carrier }}</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-8">
                                        <label class="col-form-label">填寫貨運單號 <b class="text-danger">*</b></label>
                                        <span class="text-warning" v-if="error.freight_no != ''">請填寫貨運單號</span>
                                        <span class="text-warning" v-if="error.freight_no_format != ''">貨運單號格式有誤</span>
                                        <input type="text" class="form-control" placeholder="填寫貨運單號" v-model="info.freight_no" :disabled="info.status >= 3">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br v-if="Object.keys(ReturnData).length != 0">
                        <div class="card" v-if="Object.keys(ReturnData).length != 0">
                            <div class="card-body">
                                <h2 class="card-title">退貨資訊｜ReturnInfo</h2>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label>退貨單編號</label>
                                        <p>
                                            <b>@{{ ReturnData.no }}</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>退貨貨運商</label>
                                        <p>
                                            <b v-for="(row,index) in DeliveryData" v-if="row.id==ReturnData.delivery_freight">
                                                @{{ row.freight_carrier }}
                                            </b>
                                        </p>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>退貨貨運單號</label>
                                        <p>
                                            <b>@{{ ReturnData.shipping_no }}</b>
                                        </p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label>退貨時間</label>
                                        <p>
                                            <b>@{{ ReturnData.apply_time }}</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>退貨分類</label>
                                        <p>
                                            <b v-if="ReturnData.return_type == 1">商品缺件</b>
                                            <b v-else-if="ReturnData.return_type == 2">賣家寄了不對的商品</b>
                                            <b v-else-if="ReturnData.return_type == 3">商品外表瑕疵毀損</b>
                                            <b v-else-if="ReturnData.return_type == 4">商品功能有問題</b>
                                            <b v-else-if="ReturnData.return_type == 5">實品與賣場描述有落差</b>
                                            <b v-else-if="ReturnData.return_type == 6">其它	</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>退貨原因</label>
                                        <p>
                                            <b>@{{ ReturnData.reason }}</b>
                                        </p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label>退貨狀態</label>
                                        <p>
                                            <b v-if="ReturnData.status == -99">審核中</b>
                                            <b v-else-if="ReturnData.status == 0">不通過</b>
                                            <b v-else-if="ReturnData.status == 1">通過 待退款</b>
                                            <b v-else-if="ReturnData.status == 2">通過 已退款</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>退貨回覆</label>
                                        <p>
                                            <b>@{{ ReturnData.reply }}</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>回覆時間</label>
                                        <p>
                                            <b>@{{ ReturnData.reply_time }}</b>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="card" v-if="info.status == 0 && info.price_type == 1">
                            <div class="card-body">
                                <h2 class="card-title">訂單審核｜OrderReview</h2>
                                <div class="form-group row">
                                    <div class="col-sm-4">
                                        <label class="col-form-label">商品總額 <b class="text-danger">*</b></label>
                                        <input type="text" class="form-control" id="product_no" placeholder="商品總額" v-model="price_review" @keyup="reviewPrice"/>
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="col-form-label">放款期數 <b class="text-danger">*</b></label>
                                        <select class="form-control" v-model="info.period_review"/>
                                            <option value=0 v-if="info.payment_type == 2">直購</option>
                    						<option value=3 v-if="info.payment_type == 1">3期</option>
                    						<option value=6 v-if="info.payment_type == 1">6期</option>
                    						<option value=9 v-if="info.payment_type == 1">9期</option>
                    						<option value=12 v-if="info.payment_type == 1">12期</option>
                							<option value=15 v-if="info.payment_type == 1">15期</option>
                							<option value=18 v-if="info.payment_type == 1">18期</option>
                							<option value=21 v-if="info.payment_type == 1">21期</option>
                							<option value=24 v-if="info.payment_type == 1">24期</option>
                						</select>
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="col-form-label">利息設定 <b class="text-danger">*</b></label>
                                        <div class="input-group">
                                            <input type="number" step="0.01" class="form-control" placeholder="利息設定" v-model="info.interest_review" @keyup="interest_calculate()"/>
                                            <div class="input-group-prepend">
                                                <button class="btn btn-sm btn-outline-warning dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> @{{ interest_type_str }} </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="javascript:void(0);" @click="interestType(1,'固定')">固定</a>
                                                    <a class="dropdown-item" href="javascript:void(0);" @click="interestType(2,'%')">%</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <h5 class="text-danger">※ 審核試算</h5>
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="col-form-label">審核後利息/平台服務費</label>
                                        <p>@{{ interest | currency }} / @{{ fee | currency }} @{{ info.symbol }}</p>
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="col-form-label">審核後頭期款/月付款</label>
                                        <p>@{{ down_payment | currency }} / @{{ monthly_pay | currency }} @{{ info.symbol }}</p>
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="col-form-label">審核後訂單總金額</label>
                                        <p>@{{ total | currency }} @{{ info.symbol }}</p>
                                    </div>
                                </div>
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
                                <h2 class="card-title">商品明細｜ProductDetails</h2>
                                <br>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>商品貨號</th>
                                                    <th>商品名稱</th>
                                                    <th>商品規格</th>
                                                    <th>商品數量</th>
                                                    <th>商品金額</th>
                                                    <th>商品總額</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(row,index) in detail">
                                                    <td><p>@{{ row.product_no }}</p></td>
                                                    <td><p>@{{ row.product_name }}</p></td>
                                                    <td><p>@{{ row.attribute }}</p></td>
                                                    <td><p>@{{ row.num | currency }}</p></td>
                                                    <td><p>@{{ row.price_review | currency }} @{{ row.symbol }}</p></td>
                                                    <td><p>@{{ row.num * row.price_review | currency }} @{{ row.symbol }}</p></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="card">
                            <div class="card-body">
                                <h2 class="card-title">訂單明細｜OrderDetails</h2>
                                <br>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label>付款方式</label>
                                        <p>
                                            <b>錢包付款</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>付款類型</label>
                                        <p>
                                            <b v-if="info.payment_type == 1">分期付款</b>
                                            <b v-else-if="info.payment_type == 2">全額付款</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>配送方式</label>
                                        <p>
                                            <b v-if="info.delivery == 1">宅配到府</b>
                                            <b v-else-if="info.delivery == 2">直接取貨</b>
                                        </p>
                                    </div>
                                </div>
                                <hr v-if="info.price_type == 1">
                                <div class="row" v-if="info.price_type == 1">
                                        
                                    <div class="col-sm-3">
                                        <label>期數</label>
                                        <p>
                                            <b v-if="info.payment_type == 1">@{{ info.period | currency }} 期</b>
                                            <b v-if="info.payment_type == 2">直購</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-3">
                                        <label>頭期款/月付款</label>
                                        <p>
                                            <b>@{{ info.down_payment | currency }} @{{ info.symbol }} / @{{ info.monthly_payment | currency }} @{{ info.symbol }}</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-3">
                                        <label>利息費用</label>
                                        <p>
                                            <b>@{{ info._interest | currency }} @{{ info.symbol }}</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-3">
                                        <label>對保費/平台服務費</label>
                                        <p>
                                            <b>@{{ info.insurance | currency }} @{{ info.symbol }} / @{{ info._fee | currency }} @{{ info.symbol }}</b>
                                        </p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-4">
                                        <label>運費</label>
                                        <p>
                                            <b>@{{ info.shipping_fee | currency }} @{{ info.symbol }}</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>總費用(不含運費)</label>
                                        <p>
                                            <b>@{{ info.total | currency }} @{{ info.symbol }}</b>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br v-if="info.price_type == 2">
                        <div class="card" v-if="info.price_type == 2">
                            <div class="card-body">
                                <h2 class="card-title">直購繳費明細｜DirectPayDetails</h2>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <label>繳費哈希</label>
                                        <p>
                                            <b>@{{ DirectData.txID }}</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>交易狀態</label>
                                        <p>
                                            <b>@{{ DirectData.status }}</b>
                                        </p>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>總繳費額</label>
                                        <p>
                                            <b>@{{ DirectData.amount | currency }} @{{ DirectData.symbol }}</b>
                                        </p>
                                    </div>
                                </div>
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
                                <h2 class="card-title">詳情｜Info</h2>
                                <div class="p-5 bg-white rounded ">
                                    <!-- Lined tabs-->
                                    <ul id="myTab2" role="tablist" class="nav nav-tabs nav-pills with-arrow lined flex-column flex-sm-row text-center">
                                        <li class="nav-item flex-sm-fill">
                                            <a id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="true" class="nav-link text-uppercase font-weight-bold mr-sm-3 rounded-0 active">個人資料</a>
                                        </li>
                                        <li class="nav-item flex-sm-fill">
                                            <a id="receiver-tab" data-toggle="tab" href="#receiver" role="tab" aria-controls="receiver" aria-selected="false" class="nav-link text-uppercase font-weight-bold mr-sm-3 rounded-0">收貨人資料</a>
                                        </li>
                                        <li class="nav-item flex-sm-fill">
                                            <a id="image-tab" data-toggle="tab" href="#image" role="tab" aria-controls="image" aria-selected="false" class="nav-link text-uppercase font-weight-bold mr-sm-3 rounded-0">證件照片</a>
                                        </li>
                                    </ul>
                                    <div id="myTab2Content" class="tab-content">
                                        <div id="profile" role="tabpanel" aria-labelledby="profile-tab" class="tab-pane fade px-4 py-5 show active">
                                            <div class="row">
                                                <div class="col-sm-9">
                                                    <label>申請人姓名 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.member_name }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>出生日期 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.birth }}</b>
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
                                                    <label>現住縣市地址 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.current_addr }}</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>現住市話 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.current_tel }}</b>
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
                                                        <b v-if="info.delivery == 1">@{{ info.receiver_addr }}</b>
                                                        <b v-if="info.delivery == 2">-</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9">
                                                    <label>是否需要載具 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b v-if="info.receiver_need_carrier == 1">是</b>
                                                        <b v-else-if="info.receiver_need_carrier == 0">否</b>
                                                        <b v-else>-</b>
                                                    </p>
                                                </div>
                                                <div class="col-sm-9" v-if="info.receiver_need_carrier == 1">
                                                    <label>載具編號 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                                                    <p>
                                                        <b>@{{ info.receiver_carrier }}</b>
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
                                        <div id="image" role="tabpanel" aria-labelledby="image-tab" class="tab-pane fade px-4 py-5">
                        					<div class="row">
                        						<div class="col-lg-12">
                        							<label>簽名 <i class="fa fa-caret-right" aria-hidden="true"></i> </label>
                        							<label for="account" class="display-area">
                    				                    <img data-toggle="modal" :src="info.img_signature" style="cursor: pointer;" @click="show_img(info.img_signature)">
                        				            </label>
                        						</div>
                        					</div>
                                        </div>
                                    </div>
                                    <!-- End lined tabs -->
                                </div>
                            </div>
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
            url:"{!! URL::route('Admin.order.getInfo', [] ) !!}",
            saveUrl:"{!! URL::route('Admin.order.updateData', [] ) !!}",
            id:"{{ $TPL['id'] }}",
            interest_type_str: '固定',
            interest_type: 1,
            error:{
                'reply': '',
                'delivery_freight': '',
                'freight_no': '',
                'freight_no_format': ''
            },
            info:{},
            detail:{},
            DirectData: {},
            DeliveryData: {},
            ReturnData: {},
            periods:[3,6,9,12,15,18,21,24],
            interest: 0,
            fee: 0,
            monthly_pay: 0,
            down_payment: 0,
            total: 0,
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
            status: -99
        },
        watch:{
            "info.reply": function(val){
                
                if(val != null){
                    if(val.length <= 50){
        			    this.error.reply = "";
        		    }
                }
        
        	},
        	"info.delivery_freight": function(val){
                
                if(val != -99){
        		    this.error.delivery_freight = "";
                }
        
        	},
        	"info.freight_no": function(val){
                
                if(val != null){
                    if(val.length <= 50){
        			    this.error.freight_no = "";
        			    this.error.freight_format = "";
        		    }
                }
        
        	},
        // 	"price_review": function(val){
        	    
        // 		if(val < 0 || val.length == 0){
        // 			val = 0;
        // 			this.price_review = 0;
        // 		}else{
        // 			this.price_review = parseInt(val);
        // 		}
        		
        // 		// 利息審核計算
        // 		if(this.info.interest_type_review == 2){
        // 			this.interest = Math.round(parseInt(val) * (parseFloat(this.info.interest_review)/100));
        // 		}else{
        // 			this.interest = this.info.interest_review;
        // 		}
        		
        // 		if(this.info.fee_type == 2){
        // 			this.fee = Math.round(parseInt(val) * (parseFloat(this.info.fee)/100));
        // 		}
        		
        // 		this.total = parseInt(val) + parseInt(this.interest);
        		
        // 		this.monthly_pay = Math.floor(this.total / this.info.period_review);
        // 		this.down_payment = this.total - (this.monthly_pay * (this.info.period_review -1));
        		
        // 	},
        	"info.period_review": function(val){
        		
        		for(var i=0; i<Object.keys(this.periods).length; i++){
        			
        			if(val == this.periods[i].period){
        					
        				//如果設定值與原方案設定利息ㄧ致
		       			if(parseFloat(this.info.interest_review) == parseFloat(this.periods[i].interest) && this.info.interest_type_review == this.periods[i].interest_type){ 
		       					
		       				this.interest_review = this.periods[i].interest; 
		       					
		       				if(this.periods[i].interest_type_review == 1){
			       				this.interest_type_review = 1;
			       				this.interest_type_str = '固定';
			       			}else{
			       				this.interest_type_review = 2;
			       				this.interest_type_str = '%';
			 				}
			 				
		   				}else{
		       					
		       				//如果期數設定值與原先設定ㄧ致
		       				if(this.period_review == this.info.period_review){
		       					
		       					this.interest_review = this.info.interest_review;
			       					
			       				if(this.info.interest_type_review == 1){
				      				this.interest_type_str = '固定';
				      			}else{
			     					this.interest_type_str = '%';
		         				}
		       				}else{
		       						
			       				this.interest_review = this.periods[i].interest;  
			       					
			       				if(this.periods[i].interest_type_review == 1){
				      				this.interest_type_review = 1;
				      				this.interest_type_str = '固定';
				 				}else{
			     					this.interest_type_review = 2;
			      					this.interest_type_str = '%';
				      			}
		       				}
		       			}
	       			}
        			
	        	}
        		
        		if(this.info.interest_type_review == 2){
        			this.interest = Math.round(parseFloat(this.price_review) * (parseFloat(this.interest_review)/100));
        		}else{
        			this.interest = this.interest_review;
        		}
        		
        		if(this.info.fee_type == 2){
        			this.fee = Math.round(parseFloat(this.price_review) * (parseFloat(this.info.fee)/100));
        		}
        		
        		this.total = parseFloat(this.price_review) + parseFloat(this.interest);
        		
        		if(val > 0){
        		    this.monthly_pay = Math.floor(this.total / val);
        		    this.down_payment = this.total - (this.monthly_pay * (val -1));
        		}
        		
        		
        	} 
        },
        created(){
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
                            vm.DirectData = response.data.DirectData;
                            vm.DeliveryData = response.data.DeliveryData;
                            vm.ReturnData = response.data.ReturnData;
                            vm.status = vm.info.status;
                            
                            var reg=new RegExp("<br/>","g");
        			
                			if(vm.info._reply != null){
                				vm.info._reply = vm.info._reply.replace(reg,"\r\n");
                			}
                            
                            if(vm.info.interest_type_review == 1){
                                vm.info._interest = vm.info.interest_review;
	        		            vm.interest_type_str = '固定';
                                
                            }else{
                                vm.info._interest = Math.round(parseFloat(vm.info.price_review) * (parseFloat(vm.info.interest_review)/100));
                                vm.interest_type_str = '%';
                            }
                            
                            if(vm.info.fee_type == 1){
                                vm.info._fee = vm.info.fee;
                            }else{
                                vm.info._fee = Math.round(parseFloat(vm.info.price_review) * (parseFloat(vm.info.fee)/100));
                            }
                            
                            vm.price_review = parseFloat(vm.info.price_review);
                            
                            vm.info.total = parseFloat(vm.price_review) + parseFloat(vm.info._interest);
                            
                            vm.interest = vm.info._interest;
        				    vm.fee = vm.info._fee;
        				    vm.monthly_pay = vm.info.monthly_payment;
        				    vm.down_payment = vm.info.down_payment;
        				    vm.total = vm.info.total;
        				    
        				    vm.interest_review = vm.info.interest_review;
        				    
                            vm.info.bankName = '';
        			
                			for(var i=0; i< vm.bankList.length; i++){
                				
        				        if(vm.info.bankCode == vm.bankList[i]['code']){
        				            
        				            vm.info.bankName = vm.bankList[i]['name'];
        				        }
        				    }
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
            changeStatus: function(status){
                
                if(status == this.status){
                    return;
                }
                
                switch(status){
                    case 0:
                        var str_status = "審核中";
                        break;
                    case 1:
                        var str_status = "審核通過";
                        break;
                    case 2:
                        var str_status = "備貨中";
                        break;
                    case 3:
                        var str_status = "已出貨";
                        break;
                    case 4:
                        var str_status = "已送達";
                        break;
                    case -1:
                        var str_status = "審核不過";
                        break;
                    case -2:
                        var str_status = "已取消";
                        break;
                    case -3:
                        var str_status = "已退貨";
                        break;
                }
                
                Swal.fire({
                    title: "訂單狀態變更",
                    text: "是否將訂單狀態變更為【"+str_status+"】？",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.status = status;
                        
                        Swal.fire({
    				       	icon: 'info',
    				        title: '注意！按下儲存鍵後才完成訂單狀態變更',
    			        }).then(function () {
    				        return;
    			       	});
                    }
                })
            },
            reviewPrice: function(){
                
                var val = this.price_review;
                
                if(val < 0 || val.length == 0){
        			val = 0;
        			this.price_review = 0;
        		}else{
        			this.price_review = parseFloat(val);
        		}
        		
        		// 利息審核計算
        		if(this.info.interest_type_review == 2){
        			this.interest = Math.round(parseFloat(val) * (parseFloat(this.info.interest_review)/100));
        		}else{
        			this.interest = this.info.interest_review;
        		}
        		
        		if(this.info.fee_type == 2){
        			this.fee = Math.round(parseFloat(val) * (parseFloat(this.info.fee)/100));
        		}
        		
        		this.total = parseFloat(val) + parseFloat(this.interest);
        		
        		if(this.info.period_review > 0){
        		    this.monthly_pay = Math.floor(this.total / this.info.period_review);
        		    this.down_payment = this.total - (this.monthly_pay * (this.info.period_review -1));
        		}
        		
            },
            interest_calculate: function(){
            	
            	//若為空則預設為0
            	if(this.info.interest_review.length == 0){
            		this.info.interest_review = 0;
            	}else{
            		this.info.interest_review = parseFloat(this.info.interest_review);
            	}
            	
        		if(this.info.fee_type == 2){
        			this.fee = Math.round(parseFloat(this.price_review) * (parseFloat(this.info.fee)/100));
        		}
        		
        		//設定值若為百分比
        		if(this.info.interest_type_review == 2){
        			
        			var split = this.info.interest_review.toString().split(".");  
					
					if(split.length == 2){
						var interest_decimal = this.info.interest_review.toString().split(".")[1].length; //判斷小數點位數
					
						if(interest_decimal > 2){ //小數點位數大於2，則需要做四捨五入至小數點後2位
							this.interest = parseFloat(this.price_review).toFixed(2);
						}
					}
					
        			this.interest = Math.round(parseFloat(this.price_review) * (parseFloat(this.info.interest_review)/100));
        		}else{
        			this.interest = this.info.interest_review;
        		}
        		
        		this.total = parseFloat(this.price_review) + parseFloat(this.interest);
        		
        		if(this.info.period_review > 0){
        		    this.monthly_pay = Math.floor(this.total / this.info.period_review);
        		    this.down_payment = this.total - (this.monthly_pay * (this.info.period_review -1));
        		}
        		
            },
            interestType: function(type,str){ 
                //如果設定類型不等於原先設定的類型
            	if(this.info.interest_type_review != type){
            		this.info.interest_type_review = type;
	        		this.interest_type_str = str;
	        		this.info.interest_review = 0;
            	}
        		
        		if(this.info.fee_type == 2){
        			this.fee = Math.round(parseFloat(this.price_review) * (parseFloat(this.info.fee)/100));
        		}
        		
        		if(type == 2){
        			this.interest = Math.round(parseFloat(this.price_review) * (parseFloat(this.info.interest_review)/100));
        		}else{
        			this.interest = this.interest_review;
        		}
        		
        		this.total = parseFloat(this.price_review) + parseFloat(this.interest);
        		
        		if(this.info.period_review > 0){
            		this.monthly_pay = Math.floor(this.total / this.info.period_review);
            		this.down_payment = this.total - (this.monthly_pay * (this.info.period_review -1));
        		}
            },
            show_img: function(img){
            	var tempwindow=window.open('_blank');
				tempwindow.location=img ;
            },
            saveData: function(){
                
                this.info.price_review = parseFloat(this.price_review);
                this.info.total = parseFloat(this.price_review) + parseFloat(this.interest);
                this.info.monthly_payment = parseFloat(this.monthly_pay);
                this.info.down_payment = parseFloat(this.down_payment);
                this.detail.price_review = parseFloat(this.price_review) + parseFloat(this.interest);
                
                if(parseFloat(this.info.price_review) != parseFloat(this.info.price_review)){
            		Swal.fire({
			        	icon: 'error',
			            title: '訂單金額請設定整數!',
		        	}).then(function () {
			            return;
		           	});
		           	$('#save').prop('disabled',false);
            		$('.loading').hide();
			      	return;
            	}
            	
            	if(this.info.interest_type_review == 1 && parseFloat(this.info.interest_review) != parseFloat(this.info.interest_review)){
	            	Swal.fire({
				       	icon: 'error',
				        title: '利息請設定整數!',
			        }).then(function () {
				        return;
			       	});
			       	$('#save').prop('disabled',false);
			       	$('.loading').hide();
			      	return;
	            }
	            
                this.info.status = this.status;
                
                try{
                    axios.post(this.saveUrl,{
                        info: this.info,
                        detail: this.detail
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'success',
			                    title: '儲存成功!',
			                }).then(function () {
			                    window.location.href="{!! URL::route('Admin.view.order', [] ) !!}";
			                    return;
			                });
			          		return;
			          		
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                            
                            let error_data = response.data.core_msg.core_msg;
	        			  
				        	console.log(error_data);
			                        
			                error_data.forEach(function(item, index){
			                    vm.error[item] = true;
			                    
			                })
			                console.log(vm.error);
                        }else{
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'warning',
			                    title: '儲存失敗!',
			                }).then(function () {
			                    
			                    return;
			                });
			          		return;
                        }
                        
                    }).catch(function(e){
                        console.log('error');
                        console.log(e);
                    })
                }catch(e){
                    console.log('ERROR');
                    console.log(e);
                }
                
            },
            cancel: function(){
                window.location.href="{!! URL::route('Admin.view.order', [] ) !!}";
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