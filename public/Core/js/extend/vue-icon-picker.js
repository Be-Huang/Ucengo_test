(function($) {
    function config(target, options , fnPicker) {
        //處理參數


        // $.extend( options );
        
		target.iconpicker(options,function(event){
            fnPicker(event);
		});
    }
    
    $.fn.extend({
	    vueiconpicker: function(options,fnPicker) {
	    	return this.each(function() {
	            config($(this), options, fnPicker);
	        });
	    }
	});
})(jQuery);


Vue.component('fontawesome-iconpicker', {
	props:['id', 'index', 'value', 'type', 'settings'],
	template: '<input class="form-control" type="text" :id="id" :name="type + index" v-model="value" autocomplete="off"/>',
	mounted: function(){
  	var self = this;

  	var input = $('input[name="'+ this.type + this.index +'"]');
  	input.vueiconpicker(this.settings,function(event){});
    
    input.on('iconpickerSelected', function(event){
      /* event.iconpickerValue */
      var iconValue = event.iconpickerValue;
    //   console.log(event.iconpickerValue);
      self.$emit('iconchanged',iconValue, self.index, self.type);
    });
  } 
});


