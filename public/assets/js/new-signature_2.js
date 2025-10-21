// // 簽名js設定


function clearCanvas(i) {
  $(`.js-signature_${i}`).jqSignature('clearCanvas');
  $('.saveBtn').attr('disabled', true);
}

function closeCanvas(i) {
  $('.signature-pad').removeClass('signature-show')
  $('.scroll-to-top').css('display', 'block')
  $('body').css('overflow', 'auto')
  $('.main-header').css('z-index', '998')
}

function saveSignature(i) {
  $(`.signature_${i}`).empty();
  var dataUrl = $(`.js-signature_${i}`).jqSignature('getDataURL');
  var img = $('<img>').attr('src', dataUrl);
  $(`.signature_${i}`).append(img);
  $('.signature-pad').removeClass('signature-show')
  $('.main-header').css('z-index', '998')
  $('.scroll-to-top').css('display', 'block')
  $('body').css('overflow', 'auto')
}


function signaturePadClick(i){
  $('.signature-wrap').append(`
    <div class="signature-pad signature-pad_${i} signature-show">
    <div class="js-signature_${i}"></div>
    <button id="clearBtn" class="signature-close" onclick="closeCanvas(${i});">
      <i class="fas fa-times-circle me-1"></i>關閉
    </button>
    <button id="clearBtn" class="signature-clean" onclick="clearCanvas(${i});">
      <i class="fas fa-trash-alt me-1"></i>清空
    </button>
    <button class="signature-check saveBtn saveBtn_${i}" onclick="saveSignature(${i});" disabled><i
        class="fas fa-check-circle me-1"></i>完成</button>
  </div>
  `)


  $(`.js-signature_${i}`).jqSignature();
  // $(`.signature-pad_${i}`).addClass('signature-show')
  $('.main-header').css('z-index', '1')
  $('.scroll-to-top').css('display', 'none')
  $('body').css('overflow', 'hidden')

  $(`.js-signature_${i}`).on('jq.signature.changed', function () {
    $(`.saveBtn_${i}`).attr('disabled', false);
  });

}