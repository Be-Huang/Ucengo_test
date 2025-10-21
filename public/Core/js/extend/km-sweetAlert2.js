(function($) {
    function config( options , fnPicker, resultCallback, errorCallback=function(){}) {
        // console.log(success_parm);
        //處理參數
        var settings = {
            title: "通知",
            text: "確定操作嗎？",
            icon: "warning",
            showCancelButton: true, // 顯示取消按鈕
            confirmButtonColor: "#DD6B55", //確認按鈕顏色
            confirmButtonText: "確定", //確認按鈕文字
            cancelButtonText: "取消", //取消按鈕文字
            showLoaderOnConfirm: true, //點擊確認顯示 loading(ajax)
            preConfirm: () => {
                return fnPicker();
            },
            allowOutsideClick: () => !Swal.isLoading()
        };

        $.extend(settings, options);

		Swal.fire(settings)
		.then((result) => {
		    if(result.hasOwnProperty("dismiss")){
		        if( (result.dismiss == "backdrop") || (result.dismiss == "cancel") ){
		            errorCallback();
		            return "close";
		        }
		    }
		    resultCallback(result);
		    return;
		});
    }
    
    $.fn.extend({
	    _confirmAlert: function(options, fnPicker, callBack, errorCallback=function(){}) {
	        return this.each(function() {
	            config( options , fnPicker, callBack, errorCallback);
	        });
	    }
	});
})(jQuery);

$.extend({
    confirmAlert: function(options, fnAleart, callBack, errorCallback=function(){}){
        $('<div></div>')._confirmAlert(options, fnAleart, callBack, errorCallback);
    }
})