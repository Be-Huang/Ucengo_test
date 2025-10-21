(function($) {
    function config( options , fnPicker) {
        //處理參數
        var settings = {
                title: "通知",
                text: "確定操作嗎？",
                type: "warning",
                showCancelButton: true, // 顯示取消按鈕
                confirmButtonColor: "#DD6B55", //確認按鈕顏色
                confirmButtonText: "確定", //確認按鈕文字
                cancelButtonText: "取消", //取消按鈕文字
                closeOnConfirm: false, // 點擊確認關閉視窗
                showLoaderOnConfirm: true //點擊確認顯示 loading(ajax)
            };

        $.extend(settings, options);


		swal(settings,function(isConfirm){
            fnPicker(isConfirm);

		});
    }
    
    $.fn.extend({
	    _confirmAlert: function(options, fnPicker) {
	        return this.each(function() {
	            config( options , fnPicker );
	        });
	    }
	});
})(jQuery);


$.extend({
    confirmAlert: function(options, fnAleart){
        $('<div></div>')._confirmAlert(options, fnAleart);
    }
})