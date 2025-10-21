@extends('admin.template')

@section('content.main')

<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title">訂單列表</h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{!! URL::route('Admin.view.dashboard', [] ) !!}">儀表板</a></li>
                <li class="breadcrumb-item active" aria-current="page">建立測試訂單</li>
                <li class="breadcrumb-item active" aria-current="page">訂單明細</li>
            </ol>
        </nav>
    </div>
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title">訂單明細｜Info</h2>
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <h4>個人資料</h4>
                                <hr>
                            </div>
                            <div class="col-sm-6">
                                <label for="order_no" class="col-form-label">訂購人名稱</label>
                                <input type="text" class="form-control" v-model="purchaser.name"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">出生日期</label>
                                <input type="date" class="form-control" v-model="purchaser.birth"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">身分證字號</label>
                                <input type="text" class="form-control" v-model="purchaser.TWID"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">身分證發證地點</label>
                                <select class="form-control" v-model="purchaser.TWID_county"/>
                                    <option value="-99">請選擇</option>
                                    <option value="新北市">新北市</option>
                                    <option value="北市">北市</option>
                                    <option value="北縣">北縣</option>
                                    <option value="基市">基市</option>
                                    <option value="桃市">桃市</option>
                                    <option value="桃縣">桃縣</option>
                                    <option value="竹縣">竹縣</option>
                                    <option value="竹市">竹市</option>
                                    <option value="苗縣">苗縣</option>
                                    <option value="中縣">中縣</option>
                                    <option value="中市">中市</option>
                                    <option value="彰縣">彰縣</option>
                                    <option value="投縣">投縣</option>
                                    <option value="雲縣">雲縣</option>
                                    <option value="嘉縣">嘉縣</option>
                                    <option value="嘉市">嘉市</option>
                                    <option value="南縣">南縣</option>
                                    <option value="南市">南市</option>
                                    <option value="高縣">高縣</option>
                                    <option value="高市">高市</option>
                                    <option value="屏縣">屏縣</option>
                                    <option value="東縣">東縣</option>
                                    <option value="花縣">花縣</option>
                                    <option value="澎縣">澎縣</option>
                                    <option value="金門">金門</option>
                                    <option value="連江">連江</option>
                                </select>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">身分證發證日期</label>
                                <br>
                                <div class="row">
                                    <span>民國/</span>
                                    <select class="form-control" style="width:20% !important" v-model="Year_of_Issue">
                                        <option value="-99">請選擇</option>
                                        <option v-for="(row,index) in years" :value="row"> @{{ row }}</option>
                                    </select>
                                    <span>年/</span>
                                    <select class="form-control" style="width:20% !important" v-model="Month_of_Issue">
                                        <option value="-99">請選擇</option>
                                        <option v-for="(row,index) in months" :value="row"> @{{ row }}</option>
                                    </select>
                                    <span>月/</span>
                                    <select class="form-control" style="width:20% !important" v-model="Day_of_Issue">
                                        <option value="-99">請選擇</option>
                                        <option v-for="(row,index) in days" :value="row"> @{{ row }}</option>
                                    </select>
                                    <span>日</span>
                                </div>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">身分證發證類型</label>
                                <select class="form-control" v-model="purchaser.TWID_type"/>
                                    <option value="-99">請選擇</option>
                                    <option value="1">初發</option>
                                    <option value="2">補發</option>
                                    <option value="3">換發</option>
                                </select>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">手機</label>
                                <input type="text" class="form-control" v-model="purchaser.phone"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">電子郵件</label>
                                <input type="text" class="form-control" v-model="purchaser.email"/>
            				</div>
            				<div class="city col-sm-12">
                				<div class="col-sm-12">
                                    <label for="order_no" class="col-form-label">戶籍地址</label>
                                </div>
                                <div class="col-md-12">
                                    <div id="county">
          							    <!-- 縣市選單 -->
          							    <select class="county form-control" data-value="" id="resident_county" v-model="resident_county"></select>
      							    </div>
                                </div>
                                <div class="col-md-12">
                                    <div id="district">
          							    <!-- 區域選單 -->
          							    <select class="district form-control" data-value="" id="resident_district" v-model="resident_district"></select>
      							    </div>
                                </div>
                                <div class="col-sm-12">
                                    <input type="text" class="form-control" v-model="resident_addr"/>
                				</div>
                			</div>
            				<div class="city2 col-sm-12">
                				<div class="col-sm-12">
                				    <label for="order_no" class="col-form-label">現住地址</label>
                				    <br>
                				    <span class="ms-2 fw-normal pointer"><input type="checkbox" class="h-auto w-auto mx-1" id="same_addr">同通訊地址</span>
                				</div>
                				<div class="col-md-12">
                                    <div id="county2">
          							    <!-- 縣市選單 -->
          							    <select class="county2 form-control" data-value="" id="current_county" v-model="current_county"></select>
          							    <input type="text" placeholder="縣市" class="form-control p-2 h-auto" id="inputCity" disabled>
      							    </div>
                                </div>
                                <div class="col-md-12">
                                    <div id="district2">
          							    <!-- 區域選單 -->
          							    <select class="district2 form-control" data-value="" id="current_district" v-model="current_district"></select>
          							    <input type="text" placeholder="鄉鎮" class="form-control p-2 h-auto" id="inputState" disabled>
      							    </div>
                                </div>
                				<div class="col-sm-12">
                                    <input type="text" class="form-control" v-model="current_addr"/>
                				</div>
                			</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">戶籍市話</label>
                                <input type="text" class="form-control" v-model="purchaser.resident_tel"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">現住市話</label>
                                <input type="text" class="form-control" v-model="purchaser.current_tel"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">身份別</label>
                                <select class="form-control" v-model="purchaser.type"/>
                                    <option value="-99">請選擇</option>
                                    <option value="1">一般</option>
                                    <option value="2">學生</option>
                                    <option value="3">軍警</option>
                                </select>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">住房所有權</label>
                                <select class="form-control" v-model="purchaser.house_type"/>
                                    <option value="-99">請選擇</option>
                                    <option value="0">無</option>
                                    <option value="1">自有</option>
                                    <option value="2">配偶</option>
                                </select>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">可照會時段</label>
                                <select class="form-control" v-model="purchaser.can_apply"/>
                                    <option value="-99">請選擇</option>
                                    <option value="1">早（08:00~12:00）</option>
                                    <option value="2">中（12:00~18:00）</option>
                                    <option value="3">晚（18:00~22:00）</option>
                                </select>
            				</div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <h4>職業資料</h4>
                                <hr>
                            </div>
            				<div class="col-sm-8">
                                <label for="order_no" class="col-form-label">工作狀態</label>
                                <select class="form-control" v-model="jobData.jobtype"/>
                                    <option value="-99">請選擇</option>
                                    <option value="1">無</option>
                                    <option value="2">家管</option>
                                    <option value="3">自由業</option>
                                    <option value="4">其他</option>
                                </select>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">公司名稱</label>
                                <input type="text" class="form-control" v-model="jobData.company_name" :disabled="jobData.jobtype != 4"/>
            				</div>
            				<div class="city3 col-sm-12">
                				<div class="col-sm-12">
                                    <label for="order_no" class="col-form-label">公司地址</label>
                                </div>
                                <div class="col-md-12">
                                    <div id="county3">
          							    <!-- 縣市選單 -->
          							    <select class="county3 form-control" data-value="" id="company_county" v-model="company_county"></select>
          							    <input type="text" placeholder="縣市" class="form-control p-2 h-auto" id="_company_county" disabled>
      							    </div>
                                </div>
                                <div class="col-md-12">
                                    <div id="district3">
          							    <!-- 區域選單 -->
          							    <select class="district3 form-control" data-value="" id="company_district" v-model="company_district"></select>
          							    <input type="text" placeholder="縣市" class="form-control p-2 h-auto" id="_company_district" disabled>
      							    </div>
                                </div>
                                <div class="col-sm-12">
                                    <input type="text" class="form-control" v-model="company_addr" :disabled="jobData.jobtype != 4"/>
                				</div>
                			</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">公司電話</label>
                                <input type="text" class="form-control" v-model="jobData.company_tel" :disabled="jobData.jobtype != 4"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">公司分機</label>
                                <input type="text" class="form-control" v-model="jobData.extension" :disabled="jobData.jobtype != 4"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">年資</label>
                                <input type="text" class="form-control" placeholder="年" v-model="jobData.seniority_year" :disabled="jobData.jobtype != 4"/>
                                <input type="text" class="form-control" placeholder="月" v-model="jobData.seniority_month" :disabled="jobData.jobtype != 4"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">月薪</label>
                                <input type="text" class="form-control" v-model="jobData.salary" :disabled="jobData.jobtype != 4"/>
            				</div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <h4>銀行資料</h4>
                                <hr>
                            </div>
            				<div class="col-sm-8">
                                <label for="order_no" class="col-form-label">信用卡狀態</label>
                                <select class="form-control" v-model="bankData.status"/>
                                    <option value="-99">請選擇</option>
                                    <option value="99">正常</option>
                                    <option value="1">沒辦過卡</option>
                                    <option value="2">無卡自停</option>
                                    <option value="3">協商繳款中</option>
                                    <option value="4">曾有延遲繳款</option>
                                </select>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">信用卡號</label>
                                <input type="text" class="form-control" v-model="bankData.card" :disabled="bankData.status < 3"/>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">發卡銀行</label>
                                <select class="form-control" id="BankBranch" v-model="bankData.bank" :disabled="bankData.status < 3">
          							<option value=-99>請選擇</option>
          							<option v-for="(row,index) in bankList" :value="row.code">(@{{ row.code }}) @{{ row.name }}</option>
          						</select>
            				</div>
            				<div class="col-sm-6">
                                <label for="order_no" class="col-form-label">有效年月</label>
                                <input type="text" class="form-control" v-model="bankData.bankMonth" placeholder="月" :disabled="bankData.status < 3"/>
                                <input type="text" class="form-control" v-model="bankData.bankYear" placeholder="年" :disabled="bankData.status < 3"/>
            				</div>
                        </div>
                        <div class="row">
            				<div class="col-lg-8">
            				    <div class="template-demo mt-2">
                                    <button class="btn btn-outline-success btn-icon-text" @click="setOrder()">
                                        <span class="d-inline-block text-left">
                                        下一步 </span>
                                    </button>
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
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/tw-city-selector@2.1.1/dist/tw-city-selector.min.js"></script>

<script type="text/javascript">
    $(function(){
	  
	    if (!!window.performance && window.performance.navigation.type === 2) {
            // console.log('backforward');
            $('.loader-wrap').show();
        }
	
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
				
			}else{
				
				$('#current_county').val('');
				$('#current_district').val('');
				$('#current_zip').val('');
				$('#current_addr').val('');
				
				$('#current_county').show();
                $('#current_district').show();
                $('#inputCity').hide();
                $('#inputState').hide();
                
                $('#current_addr').attr('disabled',false);
        
                if($('#current_addr').val() != ""){
          		    vm.error.current_addr = '';
          		}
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
    		    $('#current_addr').val($('#resident_addr').val());
    		    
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
</script>
@stop

@section('vue')
<script type="text/javascript">
    var vm = new Vue({
        el:'.v_table',
        data:{
            url:"{!! URL::route('User.order.getInfo', [] ) !!}",
            updateUrl:"{!! URL::route('User.order.updateData', [] ) !!}",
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
            Year_of_Issue: -99,
            Month_of_Issue: -99,
            Day_of_Issue: -99,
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
        },
        watch:{
            "Year_of_Issue": function(val){ 
                vm.days = [];
                
                if(val != ""){
                    this.error.Date_of_Issue = "";
                }
                
                var year = parseInt(val) + parseInt(1911);
                
                if(this.Month_of_Issue != -99){
                    if( year%4 == 0 && this.Month_of_Issue == 2){
                        
                        for(var i=1; i<30; i++){
                            vm.days.push(i);
                        }
                    }else if( year%4 != 0 && this.Month_of_Issue == 2){
                        
                        for(var i=1; i<29; i++){
                            vm.days.push(i);
                        }
                    }else if(this.Month_of_Issue == 4 || this.Month_of_Issue == 6 || this.Month_of_Issue == 9 || this.Month_of_Issue == 11){
                        
                        for(var i=1; i<31; i++){
                            vm.days.push(i);
                            
                        }
                    }else{
                        
                        for(var i=1; i<32; i++){
                            vm.days.push(i);
                        }
                    }
                }
            },
            "Month_of_Issue": function(val){ console.log(val);
                vm.days = [];
    
                if(val != ""){
                    this.error.Date_of_Issue = "";
                }
                
                var year = parseInt(this.Year_of_Issue) + parseInt(1911);
                
                if(this.Year_of_Issue != -99){
                    
                    if( year%4 == 0 && val == 2){
                        
                        for(var i=1; i<30; i++){
                            vm.days.push(i);
                        }
                    }else if( year%4 != 0 && val == 2){
                        
                        for(var i=1; i<29; i++){
                            vm.days.push(i);
                        }
                    }else if(val == 4 || val == 6 || val == 9 || val == 11){
                        
                        for(var i=1; i<31; i++){
                            vm.days.push(i);
                            
                        }
                    }else{
                        
                        for(var i=1; i<32; i++){
                            vm.days.push(i);
                        }
                    }
                }
                
            },
            "Day_of_Issue": function(val){
                if(val != ""){
                    this.error.Date_of_Issue = "";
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
                        
                        if(response.data.type == 'success'){
                            vm.info = response.data.Info;
                            vm.purchaser = response.data.purchaser;
                            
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
                            
                            for(var i=30;i<= (new Date().getFullYear())-1911 ;i++){
                                vm.years.push(i);
                            }
                    
                            $('#inputCity').hide();
                            $('#inputState').hide();
                            $('#_company_county').show();
                            $('#_company_district').show();
                            $('#company_county').hide();
                            $('#company_district').hide();
                        }
                    }).catch(function(e){
                        console.log(e);
                    })
                }catch(e){
                  console.log(e);  
                }
            },
            setOrder: function(){
                
                this.purchaser.Year_of_Issue = this.Year_of_Issue;
                this.purchaser.Month_of_Issue = this.Month_of_Issue;
                this.purchaser.Day_of_Issue = this.Day_of_Issue;
                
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
                        
                        if(response.data.type == 'success'){
                            
                            var order_no = vm.info.order_no;
                            
                            window.location.href="{!! URL::route('Admin.view.TestOrderContact', [] ) !!}?order="+order_no;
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