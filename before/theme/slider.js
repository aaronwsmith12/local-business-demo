jQuery(document).ready(function ($) {
  var slides = $('#slider img'), i = 0;
  slides.eq(0).show();
  if (slides.length < 2) { return; }
  setInterval(function () {
    slides.eq(i).fadeOut(1200, 'easeInOutQuad');
    i = (i + 1) % slides.length;
    slides.eq(i).fadeIn(1200, 'easeInOutQuad');
  }, 4000);
});
