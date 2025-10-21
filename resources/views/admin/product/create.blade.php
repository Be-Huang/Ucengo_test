@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">新增商品</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#"> 商品設定</a> </li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{!! URL::route('Admin.view.product', [] ) !!}"> 商品管理</a> </li>
                <li class="breadcrumb-item active" aria-current="page"> 新增商品 </li>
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
                                <h2 class="card-title">新增｜Create</h2>
                                <br>
                                <div class="form-group row">
                                    <label class="col-sm-6 col-form-label">1. 設置基本資料</label>
                                    <div class="col-sm-12">
                                        <div class="progress">
                                            <div class="progress-bar bg-warning" role="progressbar" :style="{
                                                width: info.has_attr == 1 ? '33%' : '50%'}" aria-valuenow="33" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="form-group row">
                                    <label for="category" class="col-sm-6 col-form-label">商品類型 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.category_id != '' || error.category_detail_id != '' || error.category_detail_info_id != ''">請選擇商品類型</label>
                                    <div class="col-sm-12 row">
                                        <div :class="{
                                            'col-sm-12': Object.keys(ary_category).length > 0 && Object.keys(ary_category_detail).length == 0,
                                            'col-sm-6': Object.keys(ary_category).length > 0 && Object.keys(ary_category_detail).length > 0 && Object.keys(ary_category_detail_info).length == 0,
                                            'col-sm-4': Object.keys(ary_category).length > 0 && Object.keys(ary_category_detail).length > 0 && Object.keys(ary_category_detail_info).length > 0
                                          }"  v-if=" Object.keys(ary_category).length > 0">
                                            <label for="name" class="col-form-label">主商城：</label>
                                            <select class="form-control" v-model="info.category_id">
                                                <option value=-99>請選擇</option>
                                                <option :value=row.id v-for="(row,index) in ary_category">@{{ row.name }}</option>
                                            </select>
                                        </div>
                                        <div :class="{
                                            'col-sm-6': info.category_id != 99 && Object.keys(ary_category_detail).length > 0 && Object.keys(ary_category_detail_info).length == 0,
                                            'col-sm-4': info.category_id != 99 && Object.keys(ary_category_detail).length > 0 && Object.keys(ary_category_detail_info).length > 0
                                          }"  v-if="Object.keys(ary_category_detail).length > 0">
                                            <label for="name" class="col-form-label">商品類型：</label>
                                            <select class="form-control" v-model="info.category_detail_id">
                                                <option value=-99>請選擇</option>
                                                <option :value=row.id v-for="(row,index) in ary_category_detail">@{{ row.name }}</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-4"  v-if="Object.keys(ary_category_detail_info).length > 0">
                                            <label for="name" class="col-form-label">類型選單：</label>
                                            <select class="form-control" v-model="info.category_detail_info_id">
                                                <option value=-99>請選擇</option>
                                                <option :value=row.id v-for="(row,index) in ary_category_detail_info">@{{ row.name }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-3 col-form-label">商品名稱 <b class="text-danger">*</b></label>
                                    <label for="name" class="col-sm-6 text-primary col-form-label">＊ 預設語系為 @{{ main_lang }} ，其他語系未設置將依預設語系為主</label>
                                    <label class="text-warning col-sm-4 col-form-label" v-if="error.name != ''">請輸入商品名稱</label>
                                    <label class="text-warning col-sm-4 col-form-label" v-if="error.name_format != ''">@{{ lang_format }} 商品名稱格式有誤，字數應於20字內</label>
                                    <label class="text-warning col-sm-4 col-form-label" v-if="error.name_repeat != ''">商品名稱不可重複</label>
                                    <div class="col-sm-12">
                                        <div v-for="(rows,indexs) in ary_lang">
                                            <div v-if="rows.id == lang_id">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> @{{ lang }}</button>
                                                        <div class="dropdown-menu">
                                                            <a class="dropdown-item" href="#" v-for="(row,index) in ary_lang" @click="changeLang(index)">@{{ row.code }} @{{ row.name }}</a>
                                                        </div>
                                                    </div> 
                                                    <input type="text" class="form-control" placeholder="請輸入商品名稱" v-model="products[indexs].name" @keyup="keyname(indexs)"/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <label for="name" class="col-sm-3 col-form-label text-secondary" v-for="(row,index) in ary_lang">@{{ row.name }}: @{{ products[index].name }}</label>
                                </div>
                                <div class="form-group row">
                                    <label for="product_no" class="col-sm-6 col-form-label">商品貨號 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.product_no != ''">請輸入商品貨號</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.product_no_format != ''">商品貨號格式有誤，字數應於20字內</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.product_no_repeat != ''">商品貨號不可重複</label>
                                    <div class="col-sm-12">
                                        <input type="text" class="form-control" id="product_no" placeholder="請輸入商品貨號" v-model="info.product_no"/>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="product_img" class="col-sm-6 col-form-label">商品圖片 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.product_img != ''">請上傳商品圖片</label>
                                    <div class="col-sm-12">
                                        <input type="file" name="img[]" id="pic" class="form-control" accept="image/*" style="width: 100%" @change="handleuploadId('pic',$event)"/>
                                        <!--<input type="file" name="img[]" id="pic" class="file-upload-default" accept="image/*" style="width: 100%" @change="handleuploadId('pic',$event)"/>-->
                                        <!--預覽區塊-->
                                        <!--<label for="pic" class="display-area pointer">-->
                                        <!--    <div class="upload-info upload-info-pic">-->
                                        <!--        <i class="fa fa-picture-o text-center d-block" aria-hidden="true"></i>-->
                                        <!--        請點此上傳商品圖片-->
                                        <!--    </div>-->
                                        <!--</label>-->
                                    </div>
                                    <div class="col-sm-4" v-for="(row,index) in ary_image">
                                        <label for="pic" class="display-area pointer">
                                            <img class="pic" :src="row.image"/>
                                        </label>
                                        <button class="btn btn-danger" style="width: 50%" @click="deleteImage(index)">
                                            刪除
                                        </button>
                                        <button class="btn btn-light" style="width: 45%" v-if="row.main == 1">
                                            主圖片
                                        </button>
                                        <button class="btn btn-info" style="width: 45%" v-else-if="row.main == 0" @click="changeMainImage(index)">
                                            設成主圖片
                                        </button>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="price" class="col-sm-3 col-form-label">商品定價 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.price != ''">請輸入商品定價</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.price_format != ''">商品定價格式有誤</label>
                                    <div class="col-sm-2">
                                        <div class="form-check mx-sm-2">
                                            <label class="form-check-label">
                                            <input type="checkbox" class="form-check-input" value=1 v-model="info.has_discount"/> 是否有折扣價 </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <input type="number" class="form-control" id="price" step="0.001" placeholder="請輸入商品定價" v-model="info.price"/>
                                    </div>
                                </div>
                                <div class="form-group row" v-if="info.has_discount == 1">
                                    <label for="price" class="col-sm-3 col-form-label">商品折扣價 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.discounted_price != ''">請輸入商品折扣價</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.discounted_price_format != ''">商品折扣價格式有誤</label>
                                    <div class="col-sm-12">
                                        <input type="number" class="form-control" id="price" step="0.001" placeholder="請輸入商品折扣價" v-model="info.discounted_price"/>
                                    </div>
                                </div>
                                <!--<div class="form-group row">-->
                                <!--    <label for="shipping_fee" class="col-sm-3 col-form-label">運費 <b class="text-danger">*</b></label>-->
                                <!--    <label class="text-warning col-sm-3 col-form-label" v-if="error.shipping_fee != ''">請輸入運費</label>-->
                                <!--    <label class="text-warning col-sm-3 col-form-label" v-if="error.shipping_fee_format != ''">運費格式有誤</label>-->
                                <!--    <div class="col-sm-12">-->
                                <!--        <input type="number" class="form-control" id="shipping_fee" min="0" placeholder="請輸入運費" v-model="info.shipping_fee"/>-->
                                <!--    </div>-->
                                <!--</div>-->
                                <div class="form-group row">
                                    <label for="fee" class="col-sm-2 col-form-label">服務費 <!--<b class="text-danger">*</b>--></label>
                                    <label class="col-sm-3 text-primary col-form-label">＊ 固定/% 擇一設定即可</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.fee != ''">請輸入服務費</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.fee_format != ''">服務費格式有誤</label>
                                    <div class="col-sm-12">
                                        <div class="input-group">
                                                
                                            <input type="number" step="0.01" class="form-control" placeholder="請輸入服務費" v-model="info.fee"/>
                                            <div class="input-group-prepend">
                                                <button class="btn btn-sm btn-outline-warning dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> @{{ fee_type_str }} </button>
                                                <div class="dropdown-menu">
                                                    <a href="javascript:void(0);" class="dropdown-item" href="#" @click="fee_type(1,'固定')">固定</a>
                                                    <a href="javascript:void(0);" class="dropdown-item" href="#" @click="fee_type(2,'%')">%</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--<div class="form-group row">-->
                                <!--    <label for="insurance" class="col-sm-6 col-form-label">對保費 <b class="text-danger">*</b></label>-->
                                <!--    <label class="text-warning col-sm-3 col-form-label" v-if="error.insurance != ''">請輸入對保費</label>-->
                                <!--    <label class="text-warning col-sm-3 col-form-label" v-if="error.insurance_format != ''">對保費格式有誤</label>-->
                                <!--    <div class="col-sm-12">-->
                                <!--        <input type="number" class="form-control" id="price" min="0" placeholder="請輸入對保費" v-model="info.insurance"/>-->
                                <!--    </div>-->
                                <!--</div>-->
                                <div class="form-group row" v-if="info.has_attr < 1">
                                    <label for="stock" class="col-sm-6 col-form-label">庫存 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.stock != ''">請輸入庫存</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.stock_format != ''">庫存格式有誤</label>
                                    <div class="col-sm-12">
                                        <input type="number" class="form-control" id="price" min="0" placeholder="請輸入庫存" v-model="info.stock" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="has_attr" class="col-sm-6 col-form-label">本商品是否有規格 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.has_attr != ''">請選擇是否有規格</label>
                                    <div class="col-sm-12">
                                        <select class="form-control" v-model="info.has_attr">
                                            <option value=-99>請選擇</option>
                                            <option value=1>是</option>
                                            <option value=0>否</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row" v-if="info.has_attr == 1">
                                    <label for="attribute" class="col-sm-6 col-form-label">商品規格 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.attribute != ''">請選擇商品規格</label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.ary_Detail != ''">請選擇商品屬性</label>
                                    <div class="col-sm-12">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th colspan=2>規格類型</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <select class="form-control" v-model="info.attr_id">
                                                            <option value=-99>請選擇</option>
                                                            <option :value="rows.id" v-for="(rows,item) in ary_attr">@{{ rows.name }}</option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-success" @click="create_attr()" v-if="Object.keys(ary_Detail).length < 2">
                                                            <i class="fa fa-plus" style="margin-left:0px !important"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <hr v-if="Object.keys(ary_attribute).length > 0">
                                        <div class="col row">
                                            <table class="table table-dark col-sm-6" v-for="(row,index) in ary_attribute" >
                                                <thead>
                                                    <tr>
                                                        <th colspan=2>
                                                            <span>@{{ ary_attribute[index].name }}</span>
                                                        </th>
                                                        <th>
                                                            <button type="button" class="btn btn-danger" @click="delete_attr(index)">
                                                                <i class="fa fa-minus" style="margin-left:0px !important"></i>
                                                            </button>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>屬性</td>
                                                        <td>
                                                            <select class="form-control" v-model="row.attrd_id">
                                                                <option value=-99>請選擇</option>
                                                                <option :value="_row.id" v-for="(_row,item) in ary_attrDetail[index]">@{{ _row.name }}</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn btn-success" @click="create_attrd(index,row.attrd_id)">
                                                                <i class="fa fa-plus" style="margin-left:0px !important"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <hr v-if="Object.keys(ary_Detail).length > 0">
                                        <div class="col row">
                                            <table class="table table-bordered col-sm-6" v-for="(row,index) in ary_Detail" v-if="Object.keys(ary_Detail[index]).length > 0">
                                                <thead>
                                                    <tr>
                                                        <th colspan=3>
                                                            <span>@{{ ary_attribute[index].name }}</span>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(rows,indexs) in ary_Detail[index]">
                                                        <td colspan=2>@{{ ary_Detail[index][indexs].name }}</td>
                                                        <td>
                                                            <button type="button" class="btn btn-danger" @click="delete_attrd(indexs,index)">
                                                                <i class="fa fa-minus" style="margin-left:0px !important"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="payment_type" class="col-sm-6 col-form-label">付款類型 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.payment_type != ''">請選擇付款類型</label>
                                </div>
                                <div class="form-group row">
                                    <!--<div class="col-sm-2">-->
                                    <!--    <div class="form-check mx-sm-2">-->
                                    <!--        <label class="form-check-label">-->
                                    <!--        <input type="checkbox" class="form-check-input" value=1 v-model="payment_type"/> 分期付款 </label>-->
                                    <!--    </div>-->
                                    <!--</div>-->
                                    <div class="col-sm-2">
                                        <div class="form-check mx-sm-2">
                                            <label class="form-check-label">
                                            <input type="checkbox" class="form-check-input" value=2 v-model="payment_type"/> 全額付款 </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="shipping" class="col-sm-6 col-form-label">配送方式 <b class="text-danger">*</b></label>
                                    <label class="text-warning col-sm-3 col-form-label" v-if="error.shipping != ''">請選擇配送方式</label>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-2">
                                        <div class="form-check mx-sm-2">
                                            <label class="form-check-label">
                                            <input type="checkbox" class="form-check-input" value=1 v-model="shipping"/> 宅配到府 </label>
                                        </div>
                                    </div>
                                    <!--<div class="col-sm-2">-->
                                    <!--    <div class="form-check mx-sm-2">-->
                                    <!--        <label class="form-check-label">-->
                                    <!--        <input type="checkbox" class="form-check-input" value=2 v-model="shipping"/> 直接取貨 </label>-->
                                    <!--    </div>-->
                                    <!--</div>-->
                                </div>
                                <div class="form-group row">
                                    <label for="contract" class="col-sm-6 col-form-label">商品敘述</label>
                                    <div class="col-sm-12">
                                        <textarea id="contract"></textarea>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="shoppingGuidelines" class="col-sm-6 col-form-label">購物須知</label>
                                    <div class="col-sm-12">
                                        <textarea id="shoppingGuidelines"></textarea>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="name" class="col-sm-6 col-form-label">商品標籤</label>
                                    <div class="col-sm-12">
                                        <input type="text" class="form-control" id="product_tag" autofocus />
                                    </div>
                                </div>
                                <hr>
                                <button type="button" class="btn btn-primary mr-2" @click="saveData()"> 下一步 </button>
                                <button class="btn btn-light" @click="cancel()">取消</button>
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
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/4.7.6/tinymce.min.js"></script>-->
<script src="{{ asset('js/tinymce/tinymce.min.js') }}"></script>

<script>
	tinymce.init({
	  selector: 'textarea#contract',
	  height: 500,
	  menubar: false,
	  block_unsupported_drop: false,
	  plugins: [ "image", "code", "table", "link", "media", "codesample"],
      image_title: true,
      automatic_uploads: true,
      file_picker_types: 'image',
	  toolbar: "bold italic fontfamily fontsize forecolor h1 h2 h3 h4 h5 h6 hr indent backcolor image media | table | aligncenter alignjustify alignleft alignnone alignright | lineheight | redo | undo |  tableofcontents tableofcontentsupdate | template typography | insertfile | visualblocks visualchars | wordcount",
	  file_picker_callback: (cb, value, meta) => {
        const input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');
    
        input.addEventListener('change', async (e) => {
          const file = e.target.files[0];
    
          const formData = new FormData();
          formData.append('image', file);
    
          try {
            const response = await axios.post("{!! URL::route('Admin.product.tinymceImg', [] ) !!}", formData, {
              headers: { 'Content-Type': 'multipart/form-data' }
            });
    
            /* call the callback and populate the Title field with the file name */
            cb(response.data.url, { title: file.name });
          } catch (error) {
            console.error(error);
            Swal.fire({
                icon: 'error',
                title: '圖片上傳失敗!',
                confirmButtonColor: '#fb7500',
            }).then(function () {
                                        				    
                return;
            });
          }
        });
        
        input.click();
      },
	  content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }'
	});
	
	tinymce.init({
	  selector: 'textarea#shoppingGuidelines',
	  height: 500,
	  menubar: false,
	  block_unsupported_drop: false,
	  plugins: [ "code", "table", "link", "codesample"],
      image_title: true,
      automatic_uploads: true,
      file_picker_types: 'image',
	  toolbar: "bold italic fontfamily fontsize forecolor h1 h2 h3 h4 h5 h6 hr indent backcolor | table | aligncenter alignjustify alignleft alignnone alignright | lineheight | redo | undo |  tableofcontents tableofcontentsupdate | template typography | insertfile | visualblocks visualchars | wordcount",
	  file_picker_callback: (cb, value, meta) => {
        const input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');
    
        input.addEventListener('change', async (e) => {
          const file = e.target.files[0];
    
          const formData = new FormData();
          formData.append('image', file);
    
          try {
            const response = await axios.post("{!! URL::route('Admin.product.tinymceImg', [] ) !!}", formData, {
              headers: { 'Content-Type': 'multipart/form-data' }
            });
    
            /* call the callback and populate the Title field with the file name */
            cb(response.data.url, { title: file.name });
          } catch (error) {
            console.error(error);
            Swal.fire({
                icon: 'error',
                title: '圖片上傳失敗!',
                confirmButtonColor: '#fb7500',
            }).then(function () {
                                        				    
                return;
            });
          }
        });
        
        input.click();
      },
	  content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }'
	});
	
// 	document.addEventListener('DOMContentLoaded', function() {
// 	    console.log(vm.ary_lang);
//         var input = document.getElementById('product_tag');
//         var tagify = new Tagify(input, {
//             whitelist: ['TEST1','TEST2','TEST3'],
//             maxTags: 20,
//             dropdown: {
//                 enabled: 1, // 使下拉選單可見
//                 maxItems: 10 // 顯示最多 10 個選項
//             }
//         });
//     });

	function compareNumbers(a, b) {
		return a - b;
	}
</script>
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('Admin.product._getData', [] ) !!}",
            getAttrUrl:"{!! URL::route('Admin.attribute.getDataByAttrId', [] ) !!}",
            saveUrl:"{!! URL::route('Admin.product.saveData', [] ) !!}",
            error:{
                'category_id': '',
                'category_detail_id': '',
                'category_detail_info_id': '',
                'name': '',
                'name_format': '',
                'name_repeat': '',
                'product_no': '',
                'product_no_format': '',
                'product_no_repeat': '',
                'product_img': '',
                'price': '',
                'price_format': '',
                'discounted_price': '',
                'discounted_price_format': '',
                'shipping_fee': '',
                'shipping_fee_format': '',
                'fee': '',
                'fee_format': '',
                'insurance': '',
                'insurance_format': '',
                'attribute': '',
                'attribute_repeat': '',
                'ary_Detail': '',
                'payment_type': '',
                'shipping': '',
                'has_attr': '',
                'stock': '',
                'stock_format': ''
            },
            info: {
                
            },
            ary_category: {},
            ary_category_detail: {},
            ary_category_detail_info: {},
            category_detail: {},
            category_detail_info: {},
            ary_attr: {},
            ary_attribute:{},
            ary_attrDetail: {},
            ary_Detail: {},
            ary_lang: {},
            main_lang: '',
            lang: '',
            lang_id: 0,
            lang_format:'',
            products: {},
            ary_image: {},
            fee_type_str: '固定',
            payment_type: [],
            shipping: [],
            ary_shipping: {},
            ary_paymentType: {},
            whitelist: {},
            td_str: '未選擇期數',
            fee_type_str: '固定',
            remit: 0,
        },
        computed: {
    		_payment_type:function(){
    			return this.payment_type.sort(compareNumbers)//呼叫排序方法
    		},
    		_shipping:function(){
    			return this.shipping.sort(compareNumbers)//呼叫排序方法
    		}
        },
        watch:{
            "info.category_id": function(val){
                
        		console.log(val);
        		if(val > 0 || val != ''){
        			this.error.category_id = "";
        			this.error.category_detail_id = "";
        			this.error.category_detail_info_id = "";
        			
        			var detail_key = 0;
                    
                    this.ary_category_detail = {};

                    // 商品類型設定
                    for(var i=0; i< Object.keys(this.category_detail).length; i++)
                    {
                        if(val == this.category_detail[i]['c_id'])
                        {
                            this.ary_category_detail[detail_key] = this.category_detail[i];
                            detail_key ++ ;
                        }
                    }
                    
                    if(Object.keys(this.ary_category_detail).length == 0){
                        this.info.category_detail_id = -99;
                        this.info.category_detail_info_id = -99;
                    }
        			
        		}
        		
        		if(val == -99){
        		    this.ary_category_detail = {};
        		    this.ary_category_detail_info = {};
        		}
        		
        	},
        	"info.category_detail_id": function(val){
        	    
        		console.log(val);
        		
        		if(typeof val === 'undefined'){
        		    this.info.category_detail_id = -99;
        		}
        		if(val > 0 || val != ''){
        			this.error.category_id = "";
        			this.error.category_detail_id = "";
        			this.error.category_detail_info_id = "";
        			
        			var detailInfo_key = 0;
        			
        			this.ary_category_detail_info = {};
        		
        			// 商品類型設定
                    
                    for(var i=0; i< Object.keys(this.category_detail_info).length; i++)
                    {
                        if(val == this.category_detail_info[i]['c_detail_id'])
                        {
                            this.ary_category_detail_info[detailInfo_key] = this.category_detail_info[i];
                            detailInfo_key ++ ;
                        }
                    }
                    
        			if(Object.keys(this.ary_category_detail_info).length == 0){
                        this.info.category_detail_info_id = -99;
                    }
        		}
        		
        		if(val == -99){
        		    this.ary_category_detail_info = {};
        		}
        		
        	},
        	"info.category_detail_info_id": function(val){
        		console.log(val);
        		
        		if(typeof val === 'undefined'){
        		    this.info.category_detail_info_id = -99;
        		}
        		console.log(val);
        		
        		if(val > 0 || val != ''){
        			this.error.category_id = "";
        			this.error.category_detail_id = "";
        			this.error.category_detail_info_id = "";
        			
        		}
        		
        	},
        	"info.has_attr": function(val){
        	    
        	    if(val > 0 || val != ''){
        			this.error.has_attr = "";
        			
        			if(val != 1){
        			    this.ary_attribute = {};
        			}
        			
        			if(val == 1){
        			    this.info.stock = 0;
        			}
        			
        		}
        	},
            payment_type: {
                handler: function (val, oldVal) {
                    
                	if(val.length != 0){
	        			this.error.payment_type = "";
	        		}
                	var ary_paymentType = [];
                	
                	if(Object.keys(this._payment_type).length !=0){
                		ary_paymentType = this._payment_type;
                	}
                	
            		this.ary_paymentType = [];
            		this.ary_paymentType = ary_paymentType;
	        		
                },
                deep: true
            },
            shipping: {
                handler: function (val, oldVal) {
                    console.log(val);
                	if(val.length != 0){
	        			this.error.shipping = "";
	        		}
                	var ary_shipping = [];
                	
                	if(Object.keys(this._shipping).length !=0){
                		ary_shipping = this._shipping;
                	}
                	
            		this.ary_shipping = [];
            		this.ary_shipping = ary_shipping;
	        		
                },
                deep: true
            },
            "info.price": function(val){
                
        		// 使用正则表达式验证用户输入，不允许小数点
                // if (parseInt(val) < 0 || parseInt(val) != parseFloat(val) || val == '-') {
                //   // 如果输入不是有效的浮点数，您可以执行适当的处理，例如清除输入
                //   this.info.price = 0;
                //   return;
                // }
        		
        		if(val > 0 || val != ''){
        			this.error.price = "";
        			
        			if(val.length <=7){
    	  				this.error.price_format = '';
        			}
        			
            		if(this.info.fee_type == 1){
            			var fee = parseInt(this.info.fee);
            		}else{
          				var fee = Math.round((parseFloat(this.info.fee)/100) * parseInt(this.info.price));
          			}
    				
    				if(parseInt(val) > 0){
    				    var strVal = val.toString();
                        // 移除前導零（但僅在整數部分不是零）
                        if (!strVal.match(/^0\./)) {
                          this.info.price = strVal.replace(/^0+/, '');
                        }
    				}
        		}else{
        		    val = 0;
        		}
        	},
        	"info.discounted_price": function(val){
                
        		// 使用正则表达式验证用户输入，不允许小数点
                // if (parseInt(val) < 0 || parseInt(val) != parseFloat(val) || val == '-') {
                //   // 如果输入不是有效的浮点数，您可以执行适当的处理，例如清除输入
                //   this.info.discounted_price = 0;
                //   return;
                // }
        		
        		if(val > 0 || val != ''){
        			this.error.price = "";
        			
        			if(val.length <=7){
    	  				this.error.discounted_price_format = '';
        			}
        			
            		if(this.info.fee_type == 1){
            			var fee = parseInt(this.info.fee);
            		}else{
          				var fee = Math.round((parseFloat(this.info.fee)/100) * parseInt(this.info.price));
          			}
    				
    				if(parseInt(val) > 0){
    				    var strVal = val.toString();
                        // 移除前導零（但僅在整數部分不是零）
                        if (!strVal.match(/^0\./)) {
                          this.info.discounted_price = strVal.replace(/^0+/, '');
                        }
    				}
        		}else{
        		    val = 0;
        		}
        	},
        	"info.has_discount" :function(val){
        	    if(val){
        	        this.info.has_discount = 1;
        	    }else if(!val){
        	        this.info.has_discount = 0;
        	    }
        	},
        	"info.fee": function(val){
        	    
        	    if(parseInt(val) > 0){
                    var strVal = val.toString();
                    // 移除前導零（但僅在整數部分不是零）
                    if (!strVal.match(/^0\./)) {
                      this.info.fee = strVal.replace(/^0+/, '');
                    }
                }
        		
        		if(this.info.fee_type == 1){
        			var fee = parseInt(this.info.fee);
        		}else{
       				var fee = Math.round((parseFloat(this.info.fee)/100) * parseInt(this.info.price));
       			}
        		
        		if(fee >=0){
       				this.error.fee = '';
       				if(val.length <=7){
    	  				this.error.fee_format = '';
        			}
        			
       			}
				
        	},
        	"info.insurance": function(val){
        			
                // 使用正則表達式驗證用戶輸入，不允許小數點
                if (parseInt(val) < 0 || parseInt(val) != parseFloat(val) || val == '-') {
                  // 如果輸入不是有效的浮點數，您可以執行適當的處理，例如清除輸入
                  this.info.insurance = 0;
                  return;
                }
                    
        		if(val > 0 || val != ''){
        			this.error.insurance = "";
        			
        			if(val.length <=7){
    	  				this.error.insurance_format = '';
        			}
                    
                    if(parseInt(val) > 0){
                        var strVal = val.toString();
                        // 移除前導零（但僅在整數部分不是零）
                        if (!strVal.match(/^0\./)) {
                          this.info.insurance = strVal.replace(/^0+/, '');
                        }
                    }
        		}
        		
        	},
        	"info.shipping_fee": function(val){
        		
                // 使用正則表達式驗證用戶輸入，不允許小數點
                if (parseInt(val) < 0 || parseInt(val) != parseFloat(val) || val == '-') {
                  // 如果輸入不是有效的浮點數，您可以執行適當的處理，例如清除輸入
                  this.info.shipping_fee = 0;
                  return;
                }
        		
        		if(val > 0 || val != ''){
        			this.error.shipping_fee = "";
        			
        			if(val.length <=7){
    	  				this.error.shipping_fee_format = '';
        			}
        			
                    if(parseInt(val) > 0){
                        var strVal = val.toString();
                        // 移除前導零（但僅在整數部分不是零）
                        if (!strVal.match(/^0\./)) {
                          this.info.shipping_fee = strVal.replace(/^0+/, '');
                        }
                    }
        		}
        		
        	},
        	"info.product_no": function(val){
        		if(val > 0 || val != ''){
        			this.error.product_no = "";
        			this.error.product_no_repeat = '';
        			
        			if(val.length <=20){
    	  				this.error.product_no_format = '';
        			}
        			
        		}
        		
        	},
        	"info.stock": function(val){
        	    // 使用正則表達式驗證用戶輸入，不允許小數點
                if (parseInt(val) < 0 || parseInt(val) != parseFloat(val) || val == '-') {
                  // 如果輸入不是有效的浮點數，您可以執行適當的處理，例如清除輸入
                  this.info.stock = 0;
                  return;
                }
                
                if(parseInt(val) > 0){
                    var strVal = val.toString();
                    // 移除前導零（但僅在整數部分不是零）
                    if (!strVal.match(/^0\./)) {
                      this.info.stock = strVal.replace(/^0+/, '');
                    }
                }
        	},
        },
        created(){
            this.getData();
        },
        methods:{
            getData: function(){
                try{
                    axios.post(this.url,{
                        
                    }).then(function(response){
                        console.log(response.data);
                        if(response.data.status){
                            vm.info = response.data.Info;
                            vm.ary_category = response.data.ary_category;
                            vm.category_detail = response.data.ary_categorydetail;
                            vm.category_detail_info = response.data.ary_categorydetailinfo;
                            vm.ary_attr = response.data.ary_attr;
                            vm.ary_lang = response.data.ary_lang;
                            vm.lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                            vm.main_lang = vm.ary_lang[0].code + ' ' +vm.ary_lang[0].name;
                            vm.lang_id = vm.ary_lang[0].id;
                            vm.lang_key = 0;
                            vm.whitelist = [];
                            
                            for(var i=0; i< Object.keys(vm.ary_lang).length; i++){
                                vm.products[i] = {};
                                vm.products[i]['lang'] = vm.ary_lang[i]['id'];
                                vm.products[i]['name'] = '';
                            }
                            
                            var detail_key = 0;
                            var detailInfo_key = 0;
                            
                            // 商品類型設定
                            for(var i=0; i< Object.keys(vm.category_detail).length; i++)
                            {
                                if(vm.info.category_id == vm.category_detail[i]['c_id'])
                                {
                                    vm.ary_category_detail[detail_key] = vm.category_detail[i];
                                    detail_key ++ ;
                                }
                            }
                            
                            for(var i=0; i< Object.keys(vm.category_detail_info).length; i++)
                            {
                                if(vm.info.category_detail_id == vm.category_detail_info[i]['c_detail_id'])
                                {
                                    vm.ary_category_detail_info[detailInfo_key] = vm.category_detail_info[i];
                                    detailInfo_key ++ ;
                                }
                            }
                            
                            vm.initializeTagify();
                        }
                        
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            },
            //商品標籤初始化
            initializeTagify() {
                
                // 在資料載入後再初始化 Tagify
                const input = document.getElementById('product_tag');
                this.tagify = new Tagify(input, {
                    whitelist: this.whitelist,  // 使用從後端獲取的資料
                    maxTags: 20,
                    dropdown: {
                        enabled: 1, // 使下拉選單可見
                        maxItems: 10 // 顯示最多 10 個選項
                    }
                });
            },
            changeLang: function(index){
                vm.lang = vm.ary_lang[index].code + ' ' +vm.ary_lang[index].name;
                vm.lang_id = vm.ary_lang[index].id;
                vm.lang_key = index;
            },
            keyname: function(key){
                
                var ary_lang = vm.ary_lang;
                vm.ary_lang = {};
                vm.ary_lang = ary_lang;
                
                this.error.name = '';
                this.error.name_repeat = '';
                var name = vm.products[key].name;
                
                if(vm.products[key].name.length <= 20){
                    console.log(vm.error.name_format);
                    if(vm.lang_format == ''){
                        vm.error.name_format = '';
                    }else{
                        //如果有顯示格式不符則進入
                        if(typeof(vm.lang_format) != "undefined" && vm.lang_format !== null){
                                
                            var split = vm.lang_format.split(" ");
                            var lang_name = vm.ary_lang[vm.lang_key].name;
                            var new_format = '';
                            
                            if(split[1] == ''){
                                vm.error.name_format = '';
                            }
                                
                            //當前語系若輸入則取消顯示該語系格式錯誤
                            for(var i=0; i< Object.keys(split).length; i++){
                                if(split[i] != lang_name){
                                    new_format = new_format + split[i] + ' ';
                                }
                            }
                            vm.lang_format = new_format;
                        }
                        
                    }
                }

            },
            // 上傳照片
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
                    
                        // $(`.upload-info-${idFile}`).css('display', 'none');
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
                                    
                            // $(`.${idFile}`).attr('src', canvas_url);
                            
                            var key = Object.keys(vm.ary_image).length;
                            
                            if(key > 4){
                                
                                Swal.fire({
                                    icon: 'error',
                                    title: '上傳檔案數不可大於5張!',
                                    confirmButtonColor: '#fb7500',
                            	}).then(function () {
                                      				    
                                    return;
                                });
                                return;
                            }
                            
                            var ary = {};
                            var main = 0;
                            
                            ary.image = canvas_url;
                            
                            for(var i=0;i<key;i++){
                                if(vm.ary_image[i].main == 1){
                                    ary.main = 0;
                                    main = 0;
                                }
                            }
                            
                            if(key == 0 && main == 0){
                                ary.main = 1;
                            }
                            
                            Vue.set(vm.ary_image, key, ary);
                            
                            vm.error.product_img = '';
                        }
                    };
                    
                    reader.readAsDataURL(file);
                  
                }else{
                    // vm.ary_file = {};
                    var file_length = $(`#${idFile}`)[0].files.length;
                    var length = Object.keys(vm.ary_file).length; 
                    var file_total = parseInt(file_length) + parseInt(length);
                    let _i = length;
                    var arr_files = [];
                    var count_file = 0;
                    
                    if(length > 0){
                        for(var a=0; a<length; a++){
                            arr_files.push(vm.ary_file[a].name);
                        }
                    }
                    if(file_total < 11){
                      
                        for(var i=0; i<file_length; i++){
                        
                            var file = $(`#${idFile}`)[0].files[i];
                            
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
                        
                            if(jQuery.inArray(file['name'], arr_files) == -1){
                          
                                var count = length + count_file; 
                            
                                if(typeof(vm.ary_file) == 'undefined'){
                                    vm.ary_file = {};
                                }
                              
                                if(file['name'] == 'image.jpg'){
                                    var currentdate = new Date(); 
                                    var datetime =currentdate.getDate()
                                                + (currentdate.getMonth()+1)
                                                + currentdate.getFullYear()
                                                + currentdate.getHours()
                                                + currentdate.getMinutes()
                                                + currentdate.getSeconds();
                                    file_name = 'image_'+datetime+'.jpg';
                                }else{
                                    file_name = file['name'];
                                }
                              
                                var ary_file = vm.ary_file;
                                vm.ary_file = {};
                                arr_files.push(file_name); 
                                  
                                ary_file[count] = {};
                                ary_file[count].name = file_name;
                                 
                                vm.ary_file = ary_file;
                              
                                count_file++;
                            
                                let _count = length+i;
                                let reader = new FileReader;
                                  // console.log(_count);
                                  // console.log(length);
                                  // console.log(i);
                                reader.onload = function (e) {
                                  // console.log(_i);
                                  // console.log(i);
                                    // if(_i <= _count){
                                  // console.log(e.target);
                                    //擷取副檔名
                                    var arr = e.target.result.split(';'); 
                                    var arr_extension = arr[0].split('/');
                                      
                                    vm.upload_file[_i] = {};
                                    vm.upload_file[_i].extension = arr_extension[1];
                                    vm.upload_file[_i].src = e.target.result;
                                    _i++
                                      
                                      // console.log(_i);
                                      // console.log(vm.upload_file);
                                    // }
                                };
                              
                                reader.readAsDataURL(file);
                                // console.log(vm.upload_file);
                            }
                        }
                      
                    }else{
                      Swal.fire({
                    		icon: 'error',
                  	    title: '上傳檔案數超過限制!',
                  	    confirmButtonColor: '#fb7500',
                			}).then(function () {
                				    
              			    return;
                    	});
                  	  $('.loader-wrap').hide();
                		  return;
                    }
                    
                    $(`#${idFile}`).val("");
                    // console.log(vm.ary_file);
                  }
                
                // reader.readAsDataURL(file);
            },
            deleteImage: function(index){
                console.log(index);
                var ary_image = vm.ary_image;
                
                vm.ary_image = {};
                var a=0;
                var main = 0;
                
                for(var i=0; i<Object.keys(ary_image).length;i++){
                    
                    if(i != index){
                        
                        vm.ary_image[a] = ary_image[i];
                        
                        a++;
                    }
                }
                
                if(Object.keys(vm.ary_image).length > 0){
                    
                    for(var i=0; i<Object.keys(vm.ary_image).length;i++){
                    
                        if(vm.ary_image[i].main == 1){
                            main = 1;
                        }
                    }
                    
                    if(main == 0){
                        vm.ary_image[0].main = 1;
                    }
                }
            },
            changeMainImage: function(index){
                
                var ary_image = vm.ary_image;
                vm.ary_image = {};
                
                for(var i=0; i<Object.keys(ary_image).length;i++){
                    
                    if(i == index){
                        
                        ary_image[i].main = 1;
                        
                    }else{
                        ary_image[i].main = 0;
                    }
                }
                
                vm.ary_image = ary_image;
            },
            fee_type: function(type,str){
        		this.info.fee_type = type;
        		this.fee_type_str = str;
        		this.info.fee = 0;
        		
        		if(this.info.fee_type == 1){
        			var fee = parseInt(this.info.fee);
        		}else{
       				var fee = Math.round((parseFloat(this.info.fee)/100) * parseInt(this.info.price));
       			}
        		
        	},
            create_attr: function(){
                
                if(this.info.attr_id != -99){
                    
                    this.error.attribute = '';
                    
                    var length = parseInt(Object.keys(this.ary_attribute).length);
                    
                    if(length >= 2){
                        
                        Swal.fire({
        			        icon: 'error',
        		            title: '無法再新增規格!',
        			    }).then(function () {
        			        return;
        			    })
        			    return;
                    }
                
                    var ary_attribute = vm.ary_attribute;
                    
                    this.ary_attribute = {};
                    
                    ary_attribute[length] = {};
                    ary_attribute[length].attr_id = this.info.attr_id;
                    
                    try{
                        axios.post(this.getAttrUrl,{
                            attr_id: this.info.attr_id
                        }).then(function(response){
                            console.log(response.data);
                            
                            if(response.data.status){
                                Vue.set(vm.ary_attrDetail, length, response.data.data);
                                console.log(length);
                                console.log(vm.ary_attrDetail);
                            }
                        }).catch(function(e){
                            console.log(e);
                        })
                        
                    }catch(e){
                        console.log(e);
                    }
                    
                    console.log(vm.ary_attrDetail); 
                    
                    
                    for(var i=0; i<Object.keys(this.ary_attr).length; i++){
                        if(this.ary_attr[i].id == this.info.attr_id){
                            
                            ary_attribute[length].name = this.ary_attr[i].name;
                            
                            this.ary_attr.splice(i,1);
                            this.info.attr_id = -99;
                        }
                    }
                    
                    this.ary_attribute = ary_attribute;
                    this.ary_attribute[length].attrd_id = -99;
                    
                    console.log(this.ary_attribute);
                    console.log(this.ary_attr);
                }
            },
            delete_attr: function(index){
                
                // if(Object.keys(vm.ary_attribute).length == 1){
                //     return;
                // }
                
                var length = Object.keys(vm.ary_attr).length;
                
                var ary_attribute = vm.ary_attribute;
                
                vm.ary_attribute = {};
                var a=0;
                for(var i=0; i<Object.keys(ary_attribute).length;i++){
                    
                    if(i == index){
                                
                        console.log(ary_attribute);
                        console.log(this.ary_attr[length]);
                        this.ary_attr[length] = {};
                        this.ary_attr[length].id = ary_attribute[i].attr_id;
                        this.ary_attr[length].name = ary_attribute[i].name;
                                
                    }
                    
                }
                
                for(var i=0; i<Object.keys(ary_attribute).length;i++){
                    
                    if(i != index){
                    
                        vm.ary_attribute[a] = ary_attribute[i];
                        
                        a++;
                    }
                }
                vm.ary_Detail[index] = {};
                
                // console.log(vm.ary_attribute);
            },
            create_attrd: function(index,attrd_id){
                
                if(attrd_id != -99){
                    
                    this.error.ary_Detail = '';
                    
                    var ary_Detail;
                    
                    if(typeof(vm.ary_Detail[index]) != "undefined" && vm.ary_Detail[index] !== null) {
                        var length = Object.keys(vm.ary_Detail[index]).length;
                    }else{
                        var length = 0;
                        vm.ary_Detail[index] = {};
                    }
                    
                    ary_Detail = {};
                    ary_Detail.attr_id = vm.ary_attribute[index].attr_id;
                    ary_Detail.attrd_id = attrd_id;
                    
                    for(var i=0;i<Object.keys(vm.ary_attrDetail[index]).length;i++){
                        
                        if(vm.ary_attrDetail[index][i].id == attrd_id){
                            ary_Detail.name = vm.ary_attrDetail[index][i].name;
                            vm.ary_attrDetail[index].splice(i,1);
                        }
                    }
                    
                    Vue.set(vm.ary_Detail[index], length, ary_Detail);
                    var array = vm.ary_Detail;
                    vm.ary_Detail = {};
                    
                    vm.ary_Detail = array;
                    
                    vm.ary_attribute[index].attrd_id = -99;
                }
            },
            delete_attrd: function(indexs,index){
                
                var length = Object.keys(vm.ary_attrDetail[index]).length;
                
                var ary_Detail = vm.ary_Detail[index];
                
                var array = vm.ary_attrDetail[index];
                vm.ary_attrDetail[index] = {};
                
                vm.ary_Detail[index] = {};
                var a=0;
                for(var i=0; i<Object.keys(ary_Detail).length;i++){
                    
                    if(i == indexs){
                                
                        array[length] = {};
                        array[length].attr_id = ary_Detail[i].attr_id;
                        array[length].name = ary_Detail[i].name;
                        array[length].id = ary_Detail[i].attrd_id;
                    }
                    
                }
                
                
                for(var i=0; i<Object.keys(ary_Detail).length;i++){
                    
                    if(i != indexs){
                    
                        vm.ary_Detail[index][a] = ary_Detail[i];
                        
                        a++;
                    }
                }
                
                vm.ary_attrDetail[index] = array;
                
                console.log(vm.ary_Detail[index]);
                
                // console.log(vm.ary_attribute);
            },
            changeAttr: function(index,attr_id){
                console.log(index);
                console.log(attr_id);
                try{
                    axios.post(this.getAttrUrl,{
                        attr_id: attr_id
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            Vue.set(vm.ary_attrDetail, index, response.data.ary_attrDetail);
                            
                            console.log(vm.ary_attrDetail);
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            },
            saveData: function(){
                
                this.info.product_name = this.products;
                this.info.product_img = this.ary_image;
                this.info.shipping = this.ary_shipping;
                this.info.payment_type = this.ary_paymentType;
                this.info.ary_attribute = this.ary_attribute;
                this.info.ary_Detail = this.ary_Detail;
                this.info.is_life = 0;
                
                this.info.contents = tinymce.get('contract').getContent();
                this.info.shoppingGuidelines = tinymce.get('shoppingGuidelines').getContent();
                
                console.log($('#product_tag').val());
                
                var product_tag = [];
                
                if($('#product_tag').val() != ''){
                    product_tag = JSON.parse($('#product_tag').val());
                }
                
                this.info.tag = [];
                
                for(var i=0;i<Object.keys(product_tag).length;i++){
                    var tag = product_tag[i].value;
                    
                    this.info.tag.push(tag);
                }
                
                console.log(this.info.tag);
                
                try{
                    axios.post(this.saveUrl,{
                        info: this.info
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            $('.loading').hide();
                            
                            if(response.data.status && response.data.page_status == 'not'){
                                window.location.href="{!! URL::route('Admin.view.product_calculation', [] ) !!}?product="+vm.info.product_no;
                            }else if(response.data.status){
                                Swal.fire({
    			                	icon: 'success',
    			                    title: '新增成功!',
    			                }).then(function () {
    			                    window.location.href="{!! URL::route('Admin.view.product', [] ) !!}";
    			                    return;
    			                });
    			          		return;
			          		
                            }
	                    
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                            
                            vm.lang_format = '';
                            
                            let error_data = response.data.core_msg.core_msg;
	        			  
				        	console.log(error_data);
			                        
			                error_data.forEach(function(item, index){
			                    vm.error[item] = true;
			                    
			                    if(item == 'price' && vm.info.price.length > 0){
			                        vm.error['price'] = '';
			                        vm.error['price_format'] = true;
			                    }else if(item == 'price' && vm.info.price.length == 0){
			                        vm.error['price'] = true;
			                        vm.error['price_format'] = '';
			                    }
			                    
			                    if(item == 'discounted_price' && vm.info.discounted_price.length > 0){
			                        vm.error['discounted_price'] = '';
			                        vm.error['discounted_price_format'] = true;
			                    }else if(item == 'discounted_price' && vm.info.discounted_price.length == 0){
			                        vm.error['discounted_price'] = true;
			                        vm.error['discounted_price_format'] = '';
			                    }
			                    
			                    if(item == 'fee' && vm.info.fee.length > 0){
			                        vm.error['fee'] = '';
			                        vm.error['fee_format'] = true;
			                    }else if(item == 'fee' && vm.info.fee.length == 0){
			                        vm.error['fee'] = true;
			                        vm.error['fee_format'] = '';
			                    }
			                    
			                    if(item == 'shipping_fee' && vm.info.shipping_fee.length > 0){
			                        vm.error['shipping_fee'] = '';
			                        vm.error['shipping_fee_format'] = true;
			                    }else if(item == 'shipping_fee' && vm.info.shipping_fee.length == 0){
			                        vm.error['shipping_fee'] = true;
			                        vm.error['shipping_fee_format'] = '';
			                    }
			                    
			                    if(item == 'insurance' && vm.info.insurance.length > 0){
			                        vm.error['insurance'] = '';
			                        vm.error['insurance_format'] = true;
			                    }else if(item == 'insurance' && vm.info.insurance.length == 0){
			                        vm.error['insurance'] = true;
			                        vm.error['insurance_format'] = '';
			                    }
			                    if(item == 'product_no' && vm.info.product_no.length > 0){
			                        vm.error['product_no'] = '';
			                        vm.error['product_no_format'] = true;
			                    }else if(item == 'product_no' && vm.info.product_no.length == 0){
			                        vm.error['product_no'] = true;
			                        vm.error['product_no_format'] = '';
			                    }
			                    console.log(vm.error);
			                    
			                    //各語系格式不符
    			                for(var k=0; k< Object.keys(vm.ary_lang).length; k++){
    			                    
    			                    //預設語系未輸入
        			                if(item == 'name_'+vm.ary_lang[0].id){
        			                    vm.error.name = true;
    			                    }
    			                    
    			                    if(item == 'name_'+vm.ary_lang[k].id+'_length'){
    			                        
    			                        if(vm.lang_format !== ''){
        			                        vm.lang_format = vm.lang_format + vm.ary_lang[k].name + ' ';
        			                    }else{
        			                        vm.lang_format = vm.ary_lang[k].name + ' ';
        			                    }
        			                            
        			                    vm.error.name_format = true;
    			                    }
    			                    
    			                }
			                })
			                
                        }else{
                            
                            $('.loading').hide();
	                    	Swal.fire({
			                	icon: 'warning',
			                    title: '新增失敗!',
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
                window.location.href="{!! URL::route('Admin.view.product', [] ) !!}";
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