// Studio Alptech — interazioni di base

// Preloader: si nasconde a caricamento completato (min 500ms per far vedere l'animazione)
window.addEventListener('load', function () {
  var preloader = document.querySelector('.preloader');
  if (!preloader) return;
  setTimeout(function () {
    preloader.classList.add('nascosto');
  }, 500);
});

// Menu mobile
(function () {
  var hamburger = document.querySelector('.hamburger');
  var nav = document.querySelector('.nav');
  if (!hamburger || !nav) return;

  hamburger.addEventListener('click', function () {
    var aperto = nav.classList.toggle('aperto');
    hamburger.classList.toggle('aperto', aperto);
    hamburger.setAttribute('aria-expanded', aperto ? 'true' : 'false');
  });

  nav.addEventListener('click', function (e) {
    if (e.target.tagName === 'A') {
      nav.classList.remove('aperto');
      hamburger.classList.remove('aperto');
      hamburger.setAttribute('aria-expanded', 'false');
    }
  });
})();

// Form contatti: solo dimostrativo in questa anteprima, nessun invio
(function () {
  var form = document.querySelector('.form-contatti form');
  if (!form) return;

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }
    var avviso = document.querySelector('.avviso-form');
    if (avviso) {
      avviso.classList.add('visibile');
      avviso.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
  });
})();
