(function($) {
    function config(target, options , fnPicker) {
        //處理參數
        var settings = {
			locale: {
				applyLabel : "確定",
				cancelLabel : "取消",
				fromLabel : "開始日期",
				toLabel : "結束日期",
				daysOfWeek : [ "日", "一", "二", "三", "四", "五", "六" ],
				monthNames : [ "1月", "2月", "3月", "4月", "5月", "6月","7月", "8月", "9月", "10月", "11月", "12月" ],
				format: 'YYYY-MM-DD HH:mm:ss'
			},
			// timePicker: true,
			// timePickerIncrement: 1,
			// timePicker24Hour:true,
			// timePickerSeconds: true,
			autoUpdateInput: false,
			
		};

        $.extend(settings, options);


		target.daterangepicker(settings,function(start, end, label){
            fnPicker(start, end, label);

		});
    }
    
    $.fn.extend({
	    kmdatapicker: function(options, fnPicker) {
	        return this.each(function() {
	            config($(this), options , fnPicker );
	        });
	    },
	    vuedatepicker: function(options,fnPicker) {
	    	return this.each(function() {
	            config($(this), options, fnPicker);
	        });
	    }
	});
})(jQuery);


Vue.component('date-range-picker', {
	props:['id', 'index', 'value', 'type', 'settings', 'userclass', 'placeholder'],
	template: '<input type="text" :class="userclass" :id="id" :name="type + index" :placeholder="placeholder" v-model="value" autocomplete="off"/>',
	mounted: function(){
		var self = this;
		
		console.log("[ settings ] => ",this.settings);
		var input = $('input[name="'+ this.type + this.index +'"]');
		input.vuedatepicker(this.settings,function(start, end, label){});
		
		input.on('apply.daterangepicker', function(ev, picker) {
			self.$emit('daterangechanged',picker, self.index, self.type);
		});
	}
	// watch:{
	// 	settings: function(){
	// 		if(this.type == "end_time"){
	// 			this.reBuild();	
	// 		}
	// 	}
	// },
	// methods:{
	// 	reBuild: function(){
	// 		var self = this;
		
	// 		console.log("[ settings ] => ",this.settings);
	// 		var input = $('input[name="'+ this.type + this.index +'"]');
	// 		input.vuedatepicker(this.settings,function(start, end, label){});
			
	// 		input.on('apply.daterangepicker', function(ev, picker) {
	// 			self.$emit('daterangechanged',picker, self.index, self.type);
	// 		});
	// 	}
	// }
});


