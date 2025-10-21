//自製jQuery Plug-In
 
//使用括弧來圍住function($){}來避免與外界變數衝突，
 
//例如不圍往的話外界可能會不小心用到了Plug-In裡的變數
 
//使用(function($){})(jQuery)來表示function中的$都用jQuery代表， 避免外界用了
 
//jQuery.noConflict()來設定了不同的jQuery符號來取代$符號
 
(function ($) {
 
    $.fn.extend({
 
        overlay: function (base, options) {
 
            //預設參數
 
            var defaultOptions = {
                css:{
                    'background-color': '#000',
                    'color' : '#fff'
                },
                text: "Plase wait...",
                action: "append",
                callback: function (target) {}  //執行完閃爍後要執行的callback
 
            };
 
            $.extend(defaultOptions, base, options);  //覆蓋自訂的參數到預設參數中

            //使用return傳回jQuery物件，使其Plug-In使用時擁有串接特性
 
            return this.each(function () {      //這裡的this是jQuery物件，each()裡的是
 
                                                //JavaScript的DOM物件
 
                var target = $(this);           //取得各別DOM物件的jQuery物件
 
                // var originalVisibilityStatus = $(this).css('visibility'); //取得原來的visibility css屬性
 
                // var currentTimes = 0;           //現在的回數
 
                startOverlay();
 
 
 
                function startOverlay() {
                    
                    var popup = '<div class="popup">'+ defaultOptions.text +'</div>';
                    var fadeMe = '<div class="fadeMe"></div>';
                    
                    if(defaultOptions.action == "append"){
                        append(popup, fadeMe);
                    }else{
                        remove(popup, fadeMe);
                    }
 
                }
 
                function append(popup, fadeMe) {
                    target.append(popup + fadeMe);
                }
 
                function remove(popup, fadeMe) {
                    $(".popup").remove();
                    $(".fadeMe").remove();
                }
 
            });
 
        }
 
    });
 
})(jQuery);

$.extend({
    overlay: function(options){
        var base = {
            action : "append"
        }
        
        $('body').overlay(base, options);
    },
    unoverlay: function(options){
        var base = {
            action : "remove"
        }
        
        $('body').overlay(base, options);
    }
})