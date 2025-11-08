// script.js - small UI helpers
document.addEventListener('DOMContentLoaded', function () {
  // ensure bootstrap tooltips (if used)
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.forEach(function (el) {
    new bootstrap.Tooltip(el);
  });

  // optional: add simple "lazy load" for product images (native)
  const imgs = document.querySelectorAll('img[data-lazy]');
  imgs.forEach(img => {
    img.setAttribute('loading', 'lazy');
    if(!img.src) img.src = img.dataset.lazy;
  });
});
