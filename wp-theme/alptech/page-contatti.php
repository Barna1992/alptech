<?php /* Template Name: Contatti */ ?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contatti — Studio Alptech | Sedico (BL)</title>
  <meta name="description" content="Contatta lo Studio Alptech: Z.I. Gresal 4, 32036 Sedico (BL). Richiedi una consulenza per impianti, antincendio, efficienza energetica e direzione lavori.">
  <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/img/favicon-48.png">
  <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/style.css">
  <?php wp_head(); ?>
</head>
<body>

  <div class="preloader" aria-hidden="true">
    <span></span><span></span><span></span><span></span><span></span>
  </div>

  <header class="header">
    <div class="container header-inner">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="brand">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.png" alt="Logo Studio Alptech">
        <span class="brand-nome">STUDIO <span>ALPTECH</span>
          <span class="brand-sotto">CONSULENZA E PROGETTAZIONE</span>
        </span>
      </a>
      <nav class="nav" aria-label="Navigazione principale">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        <a href="<?php echo esc_url(home_url('/chi-siamo/')); ?>">Chi siamo</a>
        <a href="<?php echo esc_url(home_url('/servizi/')); ?>">Servizi</a>
        <a href="<?php echo esc_url(home_url('/contatti/')); ?>" class="attivo">Contatti</a>
        <a href="<?php echo esc_url(home_url('/contatti/')); ?>" class="btn btn-pieno">Richiedi una consulenza</a>
      </nav>
      <button class="hamburger" aria-label="Apri il menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>

  <main>

    <section class="intestazione-pagina">
      <div class="container">
        <span class="occhiello">Contatti</span>
        <h1>Contattaci</h1>
        <p>Compila il modulo o vieni a trovarci in studio: ti risponderemo il prima possibile.</p>
      </div>
    </section>

    <section class="sezione">
      <div class="container blocco-contatti">

        <div class="form-contatti">
          <form novalidate>
            <div class="campi-due">
              <div class="campo">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" autocomplete="given-name" required>
              </div>
              <div class="campo">
                <label for="cognome">Cognome</label>
                <input type="text" id="cognome" name="cognome" autocomplete="family-name" required>
              </div>
            </div>
            <div class="campi-due">
              <div class="campo">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" autocomplete="email" required>
              </div>
              <div class="campo">
                <label for="telefono">Telefono</label>
                <input type="tel" id="telefono" name="telefono" autocomplete="tel">
              </div>
            </div>
            <div class="campo">
              <label for="messaggio">Cosa possiamo fare per te?</label>
              <textarea id="messaggio" name="messaggio" required></textarea>
            </div>
            <label class="campo-privacy">
              <input type="checkbox" name="privacy" required>
              <span>Ho letto e accetto la <a href="<?php echo esc_url(home_url('/privacy/')); ?>">privacy policy</a>.</span>
            </label>
            <button type="submit" class="btn btn-pieno">Invia il tuo messaggio »</button>
            <div class="avviso-form" role="status">
              <strong>Anteprima:</strong> l'invio del modulo non è ancora attivo. Sarà abilitato con la pubblicazione del sito definitivo.
            </div>
          </form>
        </div>

        <div class="info-contatti">
          <div class="blocco">
            <h3>Sede di Sedico</h3>
            <p>Z.I. Gresal 4<br>32036 Sedico (BL)</p>
            <p>lun–ven: 8:00–12:00 / 14:00–18:00<br>sab–dom: chiuso</p>
            <iframe class="mappa" title="Mappa: Z.I. Gresal 4, Sedico (BL)" loading="lazy"
              src="https://www.openstreetmap.org/export/embed.html?bbox=12.1010%2C46.1040%2C12.1210%2C46.1145&amp;layer=mapnik&amp;marker=46.1093%2C12.1106"></iframe>
            <p style="font-size:0.8rem;margin-top:0.4rem"><a href="https://www.openstreetmap.org/?mlat=46.1093&amp;mlon=12.1106#map=17/46.1093/12.1106" target="_blank" rel="noopener">Visualizza mappa più grande</a></p>
          </div>
          <div class="blocco">
            <h3>Sede di Santo Stefano di Cadore</h3>
            <p>Piazza Roma 18<br>32045 Santo Stefano di Cadore (BL)</p>
            <p>Si riceve su appuntamento</p>
            <iframe class="mappa mappa-secondaria" title="Mappa: Piazza Roma 18, Santo Stefano di Cadore (BL)" loading="lazy"
              src="https://www.openstreetmap.org/export/embed.html?bbox=12.5398%2C46.5535%2C12.5598%2C46.5635&amp;layer=mapnik&amp;marker=46.5585%2C12.5498"></iframe>
            <p style="font-size:0.8rem;margin-top:0.4rem"><a href="https://www.openstreetmap.org/?mlat=46.5585&amp;mlon=12.5498#map=18/46.5585/12.5498" target="_blank" rel="noopener">Visualizza mappa più grande</a></p>
          </div>
          <div class="blocco">
            <h3>Email</h3>
            <p><a href="mailto:info@studioalptech.com">info@studioalptech.com</a></p>
          </div>
        </div>

      </div>
    </section>

  </main>

  <footer class="footer">
    <div class="container footer-inner">
      <div>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="brand">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.png" alt="Logo Studio Alptech">
          <span class="brand-nome">STUDIO <span>ALPTECH</span>
            <span class="brand-sotto">CONSULENZA E PROGETTAZIONE</span>
          </span>
        </a>
        <p>Soluzioni tecniche e innovative per edifici più efficienti, sicuri e sostenibili.</p>
      </div>
      <div>
        <h4>Link rapidi</h4>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
          <li><a href="<?php echo esc_url(home_url('/chi-siamo/')); ?>">Chi siamo</a></li>
          <li><a href="<?php echo esc_url(home_url('/servizi/')); ?>">Servizi</a></li>
          <li><a href="<?php echo esc_url(home_url('/contatti/')); ?>">Contatti</a></li>
        </ul>
      </div>
      <div>
        <h4>Servizi</h4>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/servizi/')); ?>#impianti">Progettazione impianti</a></li>
          <li><a href="<?php echo esc_url(home_url('/servizi/')); ?>#efficienza">Efficienza energetica</a></li>
          <li><a href="<?php echo esc_url(home_url('/servizi/')); ?>#incendi">Prevenzione incendi</a></li>
          <li><a href="<?php echo esc_url(home_url('/servizi/')); ?>#direzione">Direzione lavori</a></li>
          <li><a href="<?php echo esc_url(home_url('/servizi/')); ?>#consulenza">Consulenza tecnica</a></li>
        </ul>
      </div>
      <div class="footer-info">
        <h4>Dove siamo</h4>
        <p><strong>Z.I. Gresal 4</strong> — 32036 Sedico (BL)</p>
        <p><strong>Piazza Roma 18</strong> — 32045 Santo Stefano di Cadore (BL)<br>su appuntamento</p>
        <p>P.IVA 01267490256</p>
        <p><strong>Orari:</strong> lun–ven 8:00–12:00 / 14:00–18:00<br>sab–dom chiuso</p>
        <p style="margin-top:1rem"><a href="<?php echo esc_url(home_url('/contatti/')); ?>" class="btn btn-chiaro">Richiedi una consulenza</a></p>
      </div>
    </div>
    <div class="container footer-fondo">
      <span>© 2026 Studio Alptech — P.IVA 01267490256 — Tutti i diritti riservati</span>
      <nav aria-label="Link legali">
        <a href="<?php echo esc_url(home_url('/privacy/')); ?>">Privacy Policy</a>
        <a href="<?php echo esc_url(home_url('/cookie/')); ?>">Cookie Policy</a>
      </nav>
    </div>
  </footer>

  <script src="<?php echo get_template_directory_uri(); ?>/assets/js/main.js"></script>
  <?php wp_footer(); ?>
</body>
</html>
