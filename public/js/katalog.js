(function () {
  'use strict';

  var box = null;

  function build() {
    box = document.createElement('div');
    box.className = 'lightbox';
    box.hidden = true;
    box.innerHTML =
      '<div class="lightbox__scrim" data-lb-close></div>' +
      '<figure class="lightbox__figure">' +
        '<img alt="">' +
        '<figcaption><strong></strong><span></span></figcaption>' +
        '<button type="button" class="lightbox__close" data-lb-close aria-label="Tutup">&times;</button>' +
      '</figure>';
    document.body.appendChild(box);
    box.addEventListener('click', function (e) {
      if (e.target.closest('[data-lb-close]')) close();
    });
  }

  function open(btn) {
    if (!box) build();
    box.querySelector('img').src = btn.dataset.src;
    box.querySelector('img').alt = btn.dataset.title || '';
    box.querySelector('strong').textContent = btn.dataset.title || '';
    box.querySelector('span').textContent = btn.dataset.desc || '';
    box.hidden = false;
    document.body.classList.add('is-locked');
  }

  function close() {
    if (!box) return;
    box.hidden = true;
    document.body.classList.remove('is-locked');
  }

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-lightbox]');
    if (btn) open(btn);
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') close();
  });
})();