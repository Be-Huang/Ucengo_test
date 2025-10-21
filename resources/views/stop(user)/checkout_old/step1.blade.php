@extends('user.template')

@section('content.main')
    <!-- breadcrumb_section - start
		================================================== -->
	<section class="breadcrumb_section text-white text-center text-uppercase d-flex align-items-end clearfix"
		data-background="{{ asset('assets/images/page-banner.jpg') }}">
		<div class="overlay" data-bg-color="#864802"></div>
		<div class="container">
			<h1 class="page_title text-white">Checkout</h1>
			<ul class="breadcrumb_nav ul_li_center clearfix">
				<li><a href="#!">Home</a></li>
				<li>Shop</li>
				<li>Checkout</li>
			</ul>
		</div>
	</section>
	<!-- breadcrumb_section - end
		================================================== -->

	<!-- cart_section - start
		================================================== -->
	<section class="cart_section sec_ptb_140 clearfix">
		<div class="container">
			<ul class="checkout_step ul_li clearfix">
				<li class="active"><a href="#"><span>01.</span>個人資料</a></li>
				<li><a href="#"><span>02.</span> 收件資訊</a></li>
				<li><a href="#"><span>03.</span> 證件上傳</a></li>
				<li><a href="#"><span>04.</span> 簽署合約</a></li>
			</ul>

			<div class="cart_table mb_50">
				<table class="table">
					<thead class="text-uppercase bg-white border-bottom">
						<tr>
							<th>商品</th>
							<th>分期/直購</th>
							<th>單價</th>
							<th>數量</th>
							<th>總價</th>
						</tr>
					</thead>
					<tbody>
						<tr v-for="(row,index) in detail">
							<td>
								<div class="cart_product">
									<div class="item_image">
										<img :src="row.image" alt="image_not_found">
									</div>
									<div class="item_content">
										<h4 class="item_title">@{{ row.p_name }}</h4>
										<span class="item_type mb-2">@{{ row.attr_name }}</span>
										<!--<span class="item_type mb-2">容量：256G</span>-->
									</div>
								</div>
							</td>
							<td>
							    <span v-if="row.period_type == 0">直購</span>
							    <span v-else>分期</span>
							</td>
							<td><span>$@{{ row.price_review | currency }}</span></td>
							<td>@{{ row.num | currency }}</td>
							<td><span class="total_price">$@{{ row.price_total | currency }}</span></td>
						</tr>
						<tr>
						    <td colspan=3><h4 class="item_title">總計</h4></td>
							<td><span>@{{ num | currency }}</span></td>
							<td><span class="total_price">$@{{ price_review | currency }}</span></td>
						</tr>
					</tbody>
				</table>
			</div>


			<div class="billing_form mb_50">
				<h3 class="form_title mb_30">個人資料</h3>
				<div id="error_personal" class="alert alert-danger" role="alert" style="display: none">
    				<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    		        @{{ str_personal }}
    	        </div>
    	        <div id="error" class="alert alert-danger" role="alert" style="display: none">
    				<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    		        發生錯誤！
    	        </div>
				<div class="form_wrap">
					<div class="form_item">
						<span class="input_title">申請人姓名<sup>*</sup></span>
						<input type="text" name="" v-model="purchaser.name" disabled>
					</div>
					<div class="form_item">
						<span class="input_title">出生日期<sup>*</sup></span>
						<input type="date" name="" v-model="purchaser.birth" disabled>
					</div>
					<div class="form_item">
						<span class="input_title">身分字號<sup>*</sup></span>
						<input type="text" name="" v-model="purchaser.TWID" disabled>
					</div>
					<div class="form_item">
						<span class="input_title">電子信箱</span>
						<input type="mail" name="" v-model="purchaser.email">
					</div>
					<div class="form_item">
						<span class="input_title">手機號碼<sup>*</sup></span>
						<input type="text" name="" v-model="purchaser.phone" disabled>
					</div>
					<div class="form_item">
						<span class="input_title">戶籍市話</span>
						<input type="text" name="" v-model="purchaser.resident_tel">
					</div>
					<div class="form_item">
						<span class="input_title">現住市話</span>
						<input type="text" name="" v-model="purchaser.current_tel">
					</div>
					<div class="form_item">
						<span class="input_title">身分別<sup>*</sup></span>
                        <input type="text" name="" v-model="purchaser.str_type" disabled>
					</div>
					<div class="form_item">
						<span class="input_title">住房所有權</span>
						<select class="w-100" v-model="purchaser.house_type"/>
                            <option value="-99">請選擇</option>
                            <option value="0">無</option>
                            <option value="1">自有</option>
                            <option value="2">配偶</option>
                        </select>
					</div>
					<div class="form_item">
						<span class="input_title">可照會時段<sup>*</sup></span>
						<select class="w-100" v-model="purchaser.can_apply"/>
                            <option value="-99">請選擇</option>
                            <option value="1">早（08:00~12:00）</option>
                            <option value="2">中（12:00~18:00）</option>
                            <option value="3">晚（18:00~22:00）</option>
                        </select>
					</div>
					<div class="form_item">
						<span class="input_title">戶籍地址<sup>*</sup></span>
						<div class="d-flex city">
							<select name="" class="w-100 county" v-model="resident_county">
							</select>
							<select name="" class="w-100 ml-2 district" v-model="resident_district">
							</select>
							<!--<input type="text" class="ml-2 zipcode" placeholder="郵遞區號" id="resident_zip" disabled>-->
						</div>
						<input type="text" name="" placeholder="詳細地址" id="resident_addr" v-model="resident_addr">
					</div>
					<hr>
					<div class="checkbox_item mb_30">
						<label for="ship_address_checkbox">
						    <input id="same_addr" type="checkbox">同戶籍地址</label>
					</div>

					<div class="form_item mb-0">
						<span class="input_title">聯絡地址<sup>*</sup></span>
						<div class="d-flex city2">
							<select name="" class="w-100 county2" id="current_county" v-model="current_county">
							</select>
							<select name="" class="w-100 ml-2 district2" id="current_district" v-model="current_district">
							</select>
							<input type="text" placeholder="縣市" class="ml-2" id="inputCity" disabled>
							<input type="text" placeholder="鄉鎮" class="ml-2" id="inputState" disabled>
							<!--<input type="text" class="ml-2 zipcode2" placeholder="郵遞區號" id="current_zip" disabled>-->
						</div>
						<input type="text" name="" placeholder="詳細地址" id="current_addr" v-model="current_addr">
					</div>
					
				</div>
			
			</div>

			<div class="billing_form mb_50">
				<h3 class="form_title mb_30">職業資料</h3>
				<div id="error_job" class="alert alert-danger" role="alert" style="display: none">
    				<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    		        @{{ str_job }}
    	        </div>
				<div class="form_wrap">
					<div class="form_item pb-3">
						<span class="input_title">工作狀態<sup>*</sup></span>
						<select name="" class="w-100" v-model="jobData.jobtype">
							<option value="-99">請選擇</option>
                            <option value="1">無</option>
                            <option value="2">家管</option>
                            <option value="3">自由業</option>
                            <option value="4">其他</option>
						</select>
					</div>

					<div class="form_item">
						<span class="input_title">公司名稱<sup>*</sup></span>
						<input type="text" name="" v-model="jobData.company_name" :disabled="jobData.jobtype != 4">
					</div>
					<div class="form_item">
						<span class="input_title">公司電話<sup>*</sup></span>
						<input type="text" name="" v-model="jobData.company_tel" :disabled="jobData.jobtype != 4">
					</div>

					<div class="form_item">
						<span class="input_title">公司地址<sup>*</sup></span>
						<div class="d-flex city3">
							<select name="" class="w-100 county3" id="company_county" v-model="company_county">
							</select>
							<select name="" class="w-100 ml-2 district3" id="company_district" v-model="company_district">
							</select>
							<input type="text" name="" id="_company_county" disabled>
							<input type="text" name="" id="_company_district" disabled>
							<!--<input type="text" class="ml-2 zipcode3" placeholder="郵遞區號" disabled>-->
						</div>
						<input type="text" name="address" placeholder="詳細地址" v-model="company_addr" :disabled="jobData.jobtype != 4">
					</div>

					<!--<div class="form_item">-->
					<!--	<span class="input_title">任職職稱<sup>*</sup></span>-->
					<!--	<input type="text" name="id">-->
					<!--</div>-->
					
					<div class="form_item">
						<span class="input_title">年資<sup>*</sup></span>
						<div class="d-flex">
							<input type="text" class="w-100" placeholder="年" v-model="jobData.seniority_year" :disabled="jobData.jobtype != 4">
							</input>
							<input type="text" class="w-100 ml-2" placeholder="月" v-model="jobData.seniority_month" :disabled="jobData.jobtype != 4">
							</input>
						</div>
					</div>
					<div class="form_item">
						<span class="input_title">月薪<sup>*</sup></span>
						<input type="text" name="date" v-model="jobData.salary" :disabled="jobData.jobtype != 4">
					</div>
				</div>

			</div>
			<div class="billing_form mb_50">
				<h3 class="form_title mb_30">銀行資料</h3>
				<div id="error_bank" class="alert alert-danger" role="alert" style="display: none">
    				<i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
    		        @{{ str_bank }}
    	        </div>
				<div class="form_wrap">
					<div class="form_item pb-4">
						<span class="input_title">信用卡狀態<sup>*</sup></span>
						<select name="" class="w-100" v-model="bankData.status">
							<option value="-99">請選擇</option>
                            <option value="99">正常</option>
                            <option value="1">沒辦過卡</option>
                            <option value="2">無卡自停</option>
                            <option value="3">協商繳款中</option>
                            <option value="4">曾有延遲繳款</option>
						</select>
					</div>
						
					<div class="form_item">
						<span class="input_title">信用卡號<sup>*</sup></span>
						<input type="text" name="" v-model="bankData.card" :disabled="bankData.status < 3">
					</div>
					<div class="form_item">
						<span class="input_title">發卡銀行<sup>*</sup></span>
						<select class="w-100" v-model="bankData.bank" v-if="bankData.status >= 3">
							<option value=-99>請選擇</option>
          					<option v-for="(row,index) in bankList" :value="row.code">(@{{ row.code }}) @{{ row.name }}</option>
						</select>
						<input type="text" name="" v-model="bankData.card"  v-else disabled>
					</div>
					<div class="form_item">
						<span class="input_title">有效年月(月/年)<sup>*</sup></span>
						<div class="d-flex">
							<input type="text" class="w-100" name="" v-model="bankData.bankMonth" placeholder="月" :disabled="bankData.status < 3">
							<input type="text" class="w-100 ml-2" name="" v-model="bankData.bankYear" placeholder="年" :disabled="bankData.status < 3">
						</div>
					</div>
				</div>
			</div>
			
			<div class="text-center mt-5 ">
				<a class="custom_btn bg_default_red" @click="setOrder()">下一步</a>
			</div>

		</div>
	</section>
	<!-- cart_section - end
		================================================== -->
@stop

@section('jquery')
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/tw-city-selector@2.1.1/dist/tw-city-selector.min.js"></script>

<script type="text/javascript">
    $(function(){
	  
	    if (!!window.performance && window.performance.navigation.type === 2) {
            // console.log('backforward');
            $('.loader-wrap').show();
        }
	
        window.onpageshow = function(event) {
            if (event.persisted) {
                window.location.assign("{!! URL::route('User.view.step1', ['chain' => $TPL['chain']] ) !!}"); 
            }
        };
	
	    $("#same_addr").bind('click',function(){
	  	
			if($("#same_addr").prop('checked')){
				
				$('#inputCity').val(vm.resident_county);
				$('#inputState').val(vm.resident_district);
				$('#current_zip').val($('#resident_zip').val());
				$('#current_addr').val($('#resident_addr').val());
				
				$('#current_addr').attr('disabled',true);
				
				$('#current_county').hide();
                $('#current_district').hide();
                $('#inputCity').show();
                $('#inputState').show();
        
                if($('#current_addr').val() != ""){
  		            vm.error.current_addr = '';
  		        }
  		        
  		        vm.current_county = vm.resident_county;
  		        vm.current_district = vm.resident_district;
  		        vm.current_addr = $('#resident_addr').val();
				
			}else{
				
				$('#current_county').val('台北市');
				$('#current_district').val('大安區');
				$('#current_zip').val('106');
				$('#current_addr').val('');
				
				$('#current_county').show();
                $('#current_district').show();
                $('#inputCity').hide();
                $('#inputState').hide();
                
                $('#current_addr').attr('disabled',false);
        
                if($('#current_addr').val() != ""){
          		    vm.error.current_addr = '';
          		}
          		
          		vm.current_county = '台北市';
  		        vm.current_district = '大安區';
          		vm.current_addr = '';
			}
		});
		
// 		if(vm.CaseData.type >= 2){
// 		  $('#resident_addr').val(vm.form.resident_addr);
// 		}
		
		$('#resident_addr').bind('input',function(){
		  
		    if($('#resident_addr').val() != ""){
		        vm.error.resident_addr = '';
		    }
		  
		    if($("#same_addr").prop('checked')){
		        $('#inputCity').val(vm.resident_county);
				$('#inputState').val(vm.resident_district);
				$('#current_zip').val($('#resident_zip').val());
    		    $('#current_addr').val($('#resident_addr').val());
    		    
    		    vm.current_county = vm.resident_county;
  		        vm.current_district = vm.resident_district;
    		    vm.current_addr = $('#resident_addr').val();
    		    
    		    if($('#current_addr').val() != ""){
  		            vm.error.current_addr = '';
  		        }
		    }
		  
		    if($('#resident_addr').val().length <= 30){
                vm.error.resident_addr_format = "";
            }
		});
		
// 		if(vm.CaseData.type >= 2){
// 		  $('#current_addr').val(vm.form.current_addr);
// 		}
		
		$('#current_addr').bind('input',function(){
		  
		    if($('#current_addr').val() != ""){
		        vm.error.current_addr = '';
		    }
		  
		    if($('#current_addr').val().length <= 30){
                vm.error.current_addr_format = "";
            }

		});
		
// 		if(vm.CaseData.type >= 2 && vm.job.type == 4){
// 		  $('#company_addr').val(vm.job.company_address);
// 		}
		
		$('#company_addr').bind('input',function(){
		  
		    if($('#company_addr').val() != ""){
		        vm.error.company_address = '';
		    }
		  
		    if($('#company_addr').val().length <= 30){
                vm.error.company_address_format = "";
            }

		});
	})
	
	function updateZip(){
	    $('#current_zip').val($('#resident_zip').val());
		$('#current_addr').val($('#resident_addr').val());
	}
</script>
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('User.produce.getInfo', ['chain' => $TPL['chain']] ) !!}",
            updateUrl:"{!! URL::route('User.produce.updateData', ['chain' => $TPL['chain']] ) !!}",
            error:{
                'reply': ''
            },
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
            info: {},
            detail: {},
            purchaser: {
            },
            jobData: {
                'jobtype': -99,
                'company_name': '',
                'company_tel': '',
                'company_extension': '',
                'seniority_year': '',
                'seniority_month': '',
                'salary': '',
            },
            bankData: {
                'status': -99,
                'card': '',
                'bank': -99,
                'bankMonth': '',
                'bankYear': ''
            },
            years:[],
            months:["1","2","3","4","5","6","7","8","9","10","11","12"],
            days:[],
            resident_county: '台北市',
            resident_district: '大安區',
            resident_addr: '',
            current_county: '台北市',
            current_district: '大安區',
            current_addr: '',
            company_county: '台北市',
            company_district: '大安區',
            company_addr: '',
            order_no: "{{ $TPL['order_no'] }}",
            str_personal: '',
            str_job: '',
            str_bank: '',
            price_review: 0,
            num: 0
        },
        watch:{
            "resident_county": function(val){
                
                if($("#same_addr").prop('checked')){
                    
                    vm.current_county = val;
                    
                    $('#inputCity').val(vm.resident_county);
                }
            },
            "resident_district": function(val){
                
                if($("#same_addr").prop('checked')){
                    
                    vm.current_district = val;
                    
    				$('#inputState').val(vm.resident_district);
    				$('#current_zip').val($('#resident_zip').val());
                }
            },
            "jobData.jobtype": function(val){
            
                if(val != -99){
                  this.error.job_type = "";
                }
                
                if(val == 4){
                  $('#_company_county').hide();
                  $('#_company_district').hide();
                  $('#company_county').show();
                  $('#company_district').show();
                }else{
                  $('#_company_county').show();
                  $('#_company_district').show();
                  $('#company_county').hide();
                  $('#company_district').hide();
                }
                
                console.log(this.current_addr);
            },
        },
        created(){
            this.$nextTick( () => {
                this.getData();
            })
        },
        methods:{
            getData: function(){
                
                try{
                    axios.post(this.url,{
                        order_no: this.order_no
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            vm.info = response.data.Info;
                            vm.detail = response.data.Detail;
                            vm.purchaser = response.data.purchaser;
                            
                            if(vm.info.interest_type_review == 1){
                                vm.info._interest = vm.info.interest;
                                
                            }else{
                                vm.info._interest = Math.round(parseFloat(vm.info.price_review) * (parseFloat(vm.info.interest_review)/100));
                            }
                            
                            vm.price_review = parseFloat(vm.info.price_review) + parseFloat(vm.info._interest);
                            
                            for(var i=0;i< Object.keys(vm.detail).length;i++){
                                
                                vm.detail[i].price_review = parseFloat(vm.detail[i].price_review) + parseFloat(vm.info._interest);
                                vm.detail[i].price_total = vm.detail[i].num * vm.detail[i].price_review;
                                vm.num = parseInt(vm.num) + parseInt(vm.detail[i].num);
                            }
                            
                            if(vm.purchaser.type == 1){
                                vm.purchaser.str_type = '一般';
                            }else if(vm.purchaser.type == 2){
                                vm.purchaser.str_type = '學生';
                            }else if(vm.purchaser.type == 3){
                                vm.purchaser.str_type = '軍警';
                            }
                    
                            $('#inputCity').hide();
                            $('#inputState').hide();
                            $('#_company_county').show();
                            $('#_company_district').show();
                            $('#company_county').hide();
                            $('#company_district').hide();
                            
                            //已填資料導入
                            if(vm.info.type >= 2){
                                
                                //個人資料 START
                                const str = vm.purchaser.resident_addr;

                                const county = str.split('縣');
                                const city = str.split('市');
                              
                                if(typeof(county[1]) != 'undefined'){
                                    
                                    vm.resident_county = county[0]+'縣';
                                    
                                    const city = county[1].split('市');
                                    const township = county[1].split('鎮');
                                    const country = county[1].split('鄉');
                                    
                                    if(typeof(city[1]) != 'undefined'){
                                        vm.resident_district = city[0]+'市';
                                        vm.resident_addr = city[1];
                                      
                                    }else if(typeof(township[1]) != 'undefined'){
                                        vm.resident_district = township[0]+'鎮';
                                        vm.resident_addr = township[1];
                                      
                                    }else if(typeof(country[1]) != 'undefined'){
                                        vm.resident_district = country[0]+'鄉';
                                        vm.resident_addr = country[1];
                                      
                                    }
                                    
                                }else{
                                    const district = city[1].split('區');
                                    vm.resident_county = city[0]+'市';
                                    vm.resident_district = district[0]+'區';
                                    vm.resident_addr = district[1];
                                    
                                }
                            
                                const str2 = vm.purchaser.current_addr;
                    
                                const county2 = str2.split('縣');
                                const city2 = str2.split('市');
                              
                                if(typeof(county2[1]) != 'undefined'){
                                    
                                    vm.current_county = county2[0]+'縣';
                                    
                                    const city2 = county2[1].split('市');
                                    const township2 = county2[1].split('鎮');
                                    const country2 = county2[1].split('鄉');
                                    
                                    if(typeof(city2[1]) != 'undefined'){
                                        vm.current_district = city2[0]+'市';
                                        vm.current_addr = city2[1];
                                      
                                    }else if(typeof(township2[1]) != 'undefined'){
                                        vm.current_district = township2[0]+'鎮';
                                        vm.current_addr = township2[1];
                                      
                                    }else if(typeof(country2[1]) != 'undefined'){
                                        vm.current_district = country2[0]+'鄉';
                                        vm.current_addr = country2[1];
                                      
                                    }
                                    
                                }else{
                                    const district2 = city2[1].split('區');
                                    vm.current_county = city2[0]+'市';
                                    vm.current_district = district2[0]+'區';
                                    vm.current_addr = district2[1];
                                    
                                }
                                  
                                if(vm.purchaser.resident_addr == vm.purchaser.current_addr){
                                    $("#same_addr").attr('checked','checked');
                                    
                                    $('#inputCity').val(vm.resident_county);
                            		$('#inputState').val(vm.resident_district);
                            		$('#current_zip').val($('#resident_zip').val());
                            		$('#current_addr').val($('#resident_addr').val());
                            				
                        			$('#current_addr').attr('disabled',true);
                            				
                            		$('#current_county').hide();
                                    $('#current_district').hide();
                                    $('#inputCity').show();
                                    $('#inputState').show();
                                }
                                
                                //個人資料 END
                                
                                //職業資料 START
                                const _jobs = JSON.parse(vm.purchaser.companyData);
              
                                vm.jobData.jobtype = _jobs.jobtype;
              
                                if(vm.jobData.jobtype == 4){
                                    
                                    vm.jobData.company_name = _jobs.company_name;
                                    vm.jobData.company_tel = _jobs.company_tel;
                                    
                                    vm.jobData.seniority_year = _jobs.seniority_year;
                                    vm.jobData.seniority_month = _jobs.seniority_month;
                                    vm.jobData.salary = _jobs.salary;
                                    vm.company_addr = _jobs.company_addr;
                                    vm.company_county = _jobs.company_county;
                                    vm.company_district = _jobs.company_district;
                                }
                                  
                                //職業資料 END
                                
                                //銀行資料 START
              
                                const bankData = JSON.parse(vm.purchaser.bankData); 
                                
                                vm.bankData.status = bankData.status;
                                
                                if(bankData.status >= 3){ 
                                    
                                    vm.bankData.card = bankData.card;
                                    vm.bankData.bank = bankData.bank;
                                     
                                    if(bankData.bankYear != null){
                                        vm.bankData.bankYear = bankData.bankYear;
                                    }
                                    if(bankData.bankMonth != null){
                                        vm.bankData.bankMonth = bankData.bankMonth;
                                    }
                                    if(bankData.bankCard != null){
                                        vm.bankData.bankCard = bankData.bankCard;
                                    }
                                    
                                }
                                  
                                //銀行資料 END
                                
                            }
                            
                            const twzipcode = new TwCitySelector({
                          	    el: '.city',
                          	    elCounty: '.county',
                          	    elDistrict: '.district',
                          	    elZipcode: '.zipcode',
                          	    countyValue: vm.resident_county,
                          	    districtValue: vm.resident_district
                          	});
                          	
                          	const twzipcode2 = new TwCitySelector({
                          	    el: '.city2',
                          	    elCounty: '.county2',
                          	    elDistrict: '.district2',
                          	    elZipcode: '.zipcode2',
                          	    countyValue: vm.current_county,
                          	    districtValue: vm.current_district
                          	});
                          	
                          	const twzipcode3 = new TwCitySelector({
                          	    el: '.city3',
                          	    elCounty: '.county3',
                          	    elDistrict: '.district3',
                          	    elZipcode: '.zipcode3',
                          	    countyValue: vm.company_county,
                          	    districtValue: vm.company_district
                          	});
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
            setOrder: function(){
                
                $('#error').hide();
                $('#error_personal').hide();
                $('#error_job').hide();
                $('#error_bank').hide();
                
                this.purchaser.resident_county = this.resident_county;
                this.purchaser.resident_district = this.resident_district;
                this.purchaser.resident_addr = this.resident_addr;
                this.purchaser.current_county = this.current_county;
                this.purchaser.current_district = this.current_district;
                this.purchaser.current_addr = this.current_addr;
                
                this.jobData.company_county = this.company_county;
                this.jobData.company_district = this.company_district;
                this.jobData.company_addr = this.company_addr;
                
                try{
                    axios.post(this.updateUrl,{
                        info: this.info,
                        purchaser: this.purchaser,
                        jobData: this.jobData,
                        bankData: this.bankData,
                        type: 2
                    }).then(function(response){
                        console.log(response.data);
                        
                        if(response.data.status){
                            
                            var order_no = vm.info.order_no;
                            
                            window.location.href="{!! URL::route('User.view.step2', ['chain' => $TPL['chain']] ) !!}";
                            
                        }else if(!response.data.status && response.data.type == 'error'){
                            
                            //訂單已產生 直接跳轉
                            window.location.href="{!! URL::route('User.view.index', ['chain' => $TPL['chain']] ) !!}";
                            
                        }else if(!response.data.status && response.data.type == 'Vali-bad'){
                        	
                        	vm.str_personal = '';
                        	vm.str_job = '';
                        	vm.str_bank = '';
    						let error_data = response.data.core_msg.core_msg;
    						let str_personal = '';
    						let str_job = '';
    						let str_bank = '';
                        
                			error_data.forEach(function(item, index){
                				
                				if(item == 'name'){
                					if(str_personal == ''){
                						str_personal = '申請人姓名';
                					}else{
                					    if (!str_personal.includes("申請人姓名")) {
                						    str_personal = str_personal + '、申請人姓名';
                					    }
                					}
                				}else if(item == 'birth'){
                					if(str_personal == ''){
                						str_personal = '出生日期';
                					}else{
                					    if (!str_personal.includes("出生日期")) {
                						    str_personal = str_personal + '、出生日期';
                					    }
                					}
                				}else if(item == 'TWID'){
                					if(str_personal == ''){
                						str_personal = '身分字號';
                					}else{
                					    if (!str_personal.includes("身分字號")) {
                						    str_personal = str_personal + '、身分字號';
                					    }
                					}
                				}else if(item == 'email'){
                					if(str_personal == ''){
                						str_personal = '電子信箱';
                					}else{
                					    if (!str_personal.includes("電子信箱")) {
                						    str_personal = str_personal + '、電子信箱';
                					    }
                					}
                				}else if(item == 'phone'){
                					if(str_personal == ''){
                						str_personal = '手機號碼';
                					}else{
                					    if (!str_personal.includes("手機號碼")) {
                						    str_personal = str_personal + '、手機號碼';
                					    }
                					}
                				}else if(item == 'resident_tel'){
                					if(str_personal == ''){
                						str_personal = '戶籍市話';
                					}else{
                					    if (!str_personal.includes("戶籍市話")) {
                						    str_personal = str_personal + '、戶籍市話';
                					    }
                					}
                				}else if(item == 'current_tel'){
                					if(str_personal == ''){
                						str_personal = '現住市話';
                					}else{
                					    if (!str_personal.includes("現住市話")) {
                						    str_personal = str_personal + '、現住市話';
                					    }
                					}
                				}else if(item == 'type'){
                					if(str_personal == ''){
                						str_personal = '身分別';
                					}else{
                					    if (!str_personal.includes("身分別")) {
                						    str_personal = str_personal + '、身分別';
                					    }
                					}
                				}else if(item == 'house_type'){
                					if(str_personal == ''){
                						str_personal = '住房所有權';
                					}else{
                					    if (!str_personal.includes("住房所有權")) {
                						    str_personal = str_personal + '、住房所有權';
                					    }
                					}
                				}else if(item == 'can_apply'){
                					if(str_personal == ''){
                						str_personal = '可照會時段';
                					}else{
                					    if (!str_personal.includes("可照會時段")) {
                						    str_personal = str_personal + '、可照會時段';
                					    }
                					}
                				}else if(item == 'resident_county' || item == 'resident_district' || item == 'resident_addr'){
                					if(str_personal == ''){
                						str_personal = '戶籍地址';
                					}else{
                					    if (!str_personal.includes("戶籍地址")) {
                						    str_personal = str_personal + '、戶籍地址';
                					    }
                					}
                				}else if(item == 'current_county' || item == 'current_district' || item == 'current_addr'){
                					if(str_personal == ''){
                						str_personal = '聯絡地址';
                					}else{
                					    if (!str_personal.includes("聯絡地址")) {
                						    str_personal = str_personal + '、聯絡地址';
                					    }
                					}
                				}
                				
                				if(str_personal != ''){
                					vm.str_personal = str_personal + '欄位資料有誤！';
                					$('#error_personal').show();
                				}
                				
                				if(item == 'jobtype'){
                					if(str_job == ''){
                						str_job = '工作狀態';
                					}else{
                					    if (!str_job.includes("工作狀態")) {
                						    str_job = str_job + '、工作狀態';
                					    }
                					}
                				}else if(item == 'company_name'){
                					if(str_job == ''){
                						str_job = '公司名稱';
                					}else{
                					    if (!str_job.includes("公司名稱")) {
                						    str_job = str_job + '、公司名稱';
                					    }
                					}
                				}else if(item == 'company_tel'){
                					if(str_job == ''){
                						str_job = '公司電話';
                					}else{
                					    if (!str_job.includes("公司電話")) {
                						    str_job = str_job + '、公司電話';
                					    }
                					}
                				}else if(item == 'company_county' || item == 'company_district' || item == 'company_addr'){
                					if(str_job == ''){
                						str_job = '公司地址';
                					}else{
                					    if (!str_job.includes("公司地址")) {
                						    str_job = str_job + '、公司地址';
                					    }
                					}
                				}else if(item == 'seniority_year' || item == 'seniority_month'){
                					if(str_job == ''){
                						str_job = '年資';
                					}else{
                					    if (!str_job.includes("年資")) {
                						    str_job = str_job + '、年資';
                					    }
                					}
                				}else if(item == 'salary'){
                					if(str_job == ''){
                						str_job = '月薪';
                					}else{
                					    if (!str_job.includes("月薪")) {
                					    	str_job = str_job + '、月薪';
                					    }
                					}
                				}
                				
                				if(str_job != ''){
                					vm.str_job = str_job + '欄位資料有誤！';
                					$('#error_job').show();
                				}
                				
                				if(item == 'bankstatus'){
                					if(str_bank == ''){
                						str_bank = '信用卡狀態';
                					}else{
                					    if (!str_bank.includes("信用卡狀態")) {
                						    str_bank = str_bank + '、信用卡狀態';
                					    }
                					}
                				}else if(item == 'bank'){
                					if(str_bank == ''){
                						str_bank = '信用卡號';
                					}else{
                					    if (!str_bank.includes("信用卡號")) {
                						    str_bank = str_bank + '、信用卡號';
                					    }
                					}
                				}else if(item == 'bankYear' || item == 'bankMonth'){
                					if(str_bank == ''){
                						str_bank = '發卡銀行';
                					}else{
                					    if (!str_bank.includes("發卡銀行")) {
                						    str_bank = str_bank + '、發卡銀行';
                					    }
                					}
                				}else if(item == 'card'){
                					if(str_bank == ''){
                						str_bank = '有效年月';
                					}else{
                					    if (!str_bank.includes("有效年月")) {
                						    str_bank = str_bank + '、有效年月';
                					    }
                					}
                				}
                				
                				if(str_bank != ''){
                					vm.str_bank = str_bank + '欄位資料有誤！';
                					$('#error_bank').show();
                				}
                			})
                			
                        }else{
							$('#error').show();                        
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                    console.log(e);
                }
            }
        },
        filters:{
        	currency(price){
              var TWD = parseFloat(price);
              //return TWD.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
              return TWD.toLocaleString('en-US');  /* 寫法二：轉為千分號*/ 
            }
        }
    });
</script>
@stop