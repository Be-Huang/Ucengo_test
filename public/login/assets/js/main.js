setTimeout(function () {
  let loader = document.querySelector('.loading')
    loader.style.opacity = "0"
    setTimeout(function () {
      loader.style.display = "none"
    }, 100);
}, 1000);