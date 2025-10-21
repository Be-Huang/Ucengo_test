(function($) {
    function config(target, options , fnPicker) {
        //處理參數
  //      var settings = {
		// 	locale: {
		// 		// applyLabel : "確定",
		// 		// cancelLabel : "取消",
		// 		// fromLabel : "開始日期",
		// 		// toLabel : "結束日期",
		// 		// daysOfWeek : [ "日", "一", "二", "三", "四", "五", "六" ],
		// 		// monthNames : [ "1月", "2月", "3月", "4月", "5月", "6月","7月", "8月", "9月", "10月", "11月", "12月" ],
		// 		format: 'hh:mm'
		// 	},
		// 	timePicker: true,
		// 	timePickerIncrement: 1,
		// 	timePicker24Hour:true,
		// 	timePickerSeconds: true,
		// 	autoUpdateInput: false,
			
		// };
		
		var settings = {
	      timePicker: true,
	          timePickerIncrement: 10,
	          timePicker24Hour:true,
	          autoUpdateInput: false,
	          // timePickerSeconds: true,
	          locale: {
	              format: 'HH:mm'
	          }
	    };

        $.extend(settings, options);


		target.daterangepicker(settings,function(start, end, label){
			
	        
            fnPicker(start, end, label);

		}).on('show.daterangepicker', function (ev, picker) {
	        picker.container.find(".calendar-table").hide(); //Hide calendar
	    });
    }
    
    $.fn.extend({
	    vuedatepicker2: function(options,fnPicker) {
	    	return this.each(function() {
	            config($(this), options, fnPicker);
	        });
	    }
	});
})(jQuery);


Vue.component('date-range-picker-time', {
	props:['id', 'index', 'value', 'type', 'settings'],
	template: '<input class="form-control" type="text" :id="id" :name="type + index" v-model="value" autocomplete="off"/>',
	watch:{
		// value: function(val, oldVal){
		// 	var self = this;
		// 	console.log("[ val ] => " + val);
		// 	console.log("[ oldVal ] => " + oldVal);
		// 	var input = $('input[name="'+ self.type + self.index +'"]');
			
			
		// }
	},
	created(){
		console.log("[ value ] => " + this.value);
	},
	mounted: function(){
  	var self = this;
  	
  	// console.log("[ value ] => " + self.value);
	
  	var input = $('input[name="'+ this.type + this.index +'"]');
  	// input.val(self.value);
  	input.vuedatepicker2(this.settings,function(start, end, label){});

    input.on('apply.daterangepicker', function(ev, picker) {
      self.$emit('daterangechanged',picker, self.index, self.type);
    });
  } 
});