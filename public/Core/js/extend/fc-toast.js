(function($) {
    function config(base, options ) {
        //處理參數
        var settings = {
            text: "Don't forget to star the repository if you like it.", // Text that is to be shown in the toast
            heading: 'Note', // Optional heading to be shown on the toast
            icon: 'warning', // Type of toast icon info|warning|error|success
            showHideTransition: 'fade', // fade, slide or plain
            allowToastClose: true, // Boolean value true or false
            hideAfter: 3000, // false to make it sticky or number representing the miliseconds as time after which toast needs to be hidden
            stack: false, // false if there should be only one toast at a time or a number representing the maximum number of toasts to be shown at a time
            position: 'top-center', // bottom-left or bottom-right or bottom-center or top-left or top-right or top-center or mid-center or an object representing the left, right, top, bottom values
            
            
            
            textAlign: 'left',  // Text alignment i.e. left, right or center
            loader: false,  // Whether to show loader or not. True by default
            loaderBg: '#9EC600',  // Background color of the toast loader
            beforeShow: function () {}, // will be triggered before the toast is shown
            afterShown: function () {}, // will be triggered after the toat has been shown
            beforeHide: function () {}, // will be triggered before the toast gets hidden
            afterHidden: function () {}  // will be triggered after the toast has been hidden
        };
		
        $.extend(settings, base, options);
        
        $.toast(settings);
    }
    
    $.fn.extend({
	    _infotoast: function(options) {
	        return this.each(function() {
	            var base = {
	                icon: 'info'
	            }
	            config( base, options);
	        });
	    },
	    _warningtoast: function(options) {
	        return this.each(function() {
	            var base = {
	                icon: 'warning'
	            }
	            config( base, options);
	        });
	    },
	    _errortoast: function(options) {
	        return this.each(function() {
	            var base = {
	                icon: 'error'
	            }
	            config( base, options);
	        });
	    },
	    _successtoast: function(options) {
	        return this.each(function() {
	            var base = {
	                icon: 'success'
	            }
	            config( base, options);
	        });
	    }
	    
	});
})(jQuery);

$.extend({
    infotoast: function(options){
        $('<div></div>')._infotoast(options);
    },
    warningtoast: function(options){
        $('<div></div>')._warningtoast(options);
    },
    errortoast: function(options){
        $('<div></div>')._errortoast(options);
    },
    successtoast: function(options){
        $('<div></div>')._successtoast(options);
    }
})