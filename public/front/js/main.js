$(function () {
  // $(".header-wrap").load("./component/header.html");
  // $(".footer-wrap").load("./component/footer.html");
  // $(".backtop-wrap").load("./component/backtop.html");
    
    $('#lang_ul').hide();
    
    $('#lang_ul').bind('click',function(){
        let icon = $('#lang_icon').attr('click');
            
        if(icon == 'fa fa-chevron-down'){
            $('#lang_icon').attr('click','fa fa-chevron-up');
            $('#lang_ul').show();
        }else if(icon == 'fa fa-chevron-up'){
            $('#lang_icon').attr('click','fa fa-chevron-down');
            $('#lang_ul').hide();
        }
    });
});

function investmentListShow() {
  let investmentLists = document.querySelectorAll('.investment-list')
  investmentLists.forEach(investmentList => {
    let accordionCollapse = investmentList.querySelector('.accordion-collapse')
    accordionCollapse.classList.add("show")
  });
}

function investmentListHide() {
  let investmentLists = document.querySelectorAll('.investment-list')
  investmentLists.forEach((investmentList, i) => {
    if (i == 0) {
      return
    } else {
      let accordionCollapse = investmentList.querySelector('.accordion-collapse')
      accordionCollapse.classList.remove("show")
    }
  });
}
window.addEventListener('load', function () {
  window.innerWidth < 576 && investmentListShow()
  window.innerWidth > 576 && investmentListHide()
  window.addEventListener('resize', function () {
    console.log(window.innerWidth)
    window.innerWidth < 576 && investmentListShow()
    window.innerWidth > 576 && investmentListHide()
  })
})