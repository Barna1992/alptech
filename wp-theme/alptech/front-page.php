<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Studio Alptech — Consulenza e Progettazione | Sedico (BL)</title>
  <meta name="description" content="Studio Alptech offre servizi di consulenza e progettazione integrata per impianti tecnologici, energia e sostenibilità a Sedico, Belluno.">
  <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/img/favicon-48.png">
  <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/style.css">
  <meta property="og:title" content="Studio Alptech — Consulenza e Progettazione">
  <meta property="og:description" content="Soluzioni tecniche per il futuro: impianti, efficienza energetica, prevenzione incendi, direzione lavori.">
  <meta property="og:image" content="<?php echo get_template_directory_uri(); ?>/assets/img/hero.jpg">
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
        <a href="<?php echo esc_url(home_url('/')); ?>" class="attivo">Home</a>
        <a href="<?php echo esc_url(home_url('/chi-siamo/')); ?>">Chi siamo</a>
        <a href="<?php echo esc_url(home_url('/servizi/')); ?>">Servizi</a>
        <a href="<?php echo esc_url(home_url('/contatti/')); ?>">Contatti</a>
        <a href="<?php echo esc_url(home_url('/contatti/')); ?>" class="btn btn-pieno">Richiedi una consulenza</a>
      </nav>
      <button class="hamburger" aria-label="Apri il menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>

  <main>

    <section class="hero">
      <div class="container hero-inner">
        <div>
          <h1>Soluzioni tecniche<br>per il <span>futuro</span></h1>
          <p>Studio Alptech offre servizi di consulenza e progettazione integrata per impianti tecnologici, energia e sostenibilità. Competenza, innovazione e attenzione al dettaglio al servizio dei tuoi progetti.</p>
          <div class="hero-azioni">
            <a href="<?php echo esc_url(home_url('/servizi/')); ?>" class="btn btn-pieno">I nostri servizi →</a>
            <a href="<?php echo esc_url(home_url('/chi-siamo/')); ?>" class="btn btn-contorno">Scopri di più</a>
          </div>
        </div>
        <div class="hero-foto">
          <picture>
            <source srcset="<?php echo get_template_directory_uri(); ?>/assets/img/hero.webp" type="image/webp">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/hero.jpg" alt="Edificio moderno con facciata in vetro ai piedi delle montagne" width="1600" height="898">
          </picture>
        </div>
      </div>
    </section>

    <section class="sezione">
      <div class="container">
        <span class="occhiello">I nostri servizi</span>
        <h2>Competenze al servizio dei tuoi progetti</h2>

        <div class="griglia-servizi">
          <article class="card">
            <div class="card-icona">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="1"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01M16 6h.01M12 6h.01M8 10h.01M16 10h.01M12 10h.01M8 14h.01M16 14h.01M12 14h.01"/></svg>
            </div>
            <h3>Progettazione impianti</h3>
            <p>Progettazione di impianti elettrici, speciali e fotovoltaici per edifici civili e industriali.</p>
            <a class="link-avanti" href="<?php echo esc_url(home_url('/servizi/')); ?>#impianti">Scopri di più</a>
          </article>

          <article class="card">
            <div class="card-icona">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
            </div>
            <h3>Efficienza energetica</h3>
            <p>Analisi, diagnosi e soluzioni per migliorare le prestazioni energetiche degli edifici.</p>
            <a class="link-avanti" href="<?php echo esc_url(home_url('/servizi/')); ?>#efficienza">Scopri di più</a>
          </article>

          <article class="card">
            <div class="card-icona">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
            </div>
            <h3>Prevenzione incendi</h3>
            <p>Progettazione antincendio, valutazioni del rischio e pratiche VVF.</p>
            <a class="link-avanti" href="<?php echo esc_url(home_url('/servizi/')); ?>#incendi">Scopri di più</a>
          </article>

          <article class="card">
            <div class="card-icona">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 18a1 1 0 0 0 1 1h18a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1Z"/><path d="M10 10V5a2 2 0 0 1 4 0v5"/><path d="M4 15v-3a8 8 0 0 1 16 0v3"/></svg>
            </div>
            <h3>Direzione lavori</h3>
            <p>Direzione lavori e contabilità per garantire qualità e rispetto di tempi e costi.</p>
            <a class="link-avanti" href="<?php echo esc_url(home_url('/servizi/')); ?>#direzione">Scopri di più</a>
          </article>

          <article class="card">
            <div class="card-icona">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
            </div>
            <h3>Consulenza tecnica</h3>
            <p>Supporto tecnico specialistico per aziende e professionisti.</p>
            <a class="link-avanti" href="<?php echo esc_url(home_url('/servizi/')); ?>#consulenza">Scopri di più</a>
          </article>
        </div>

        <!-- Numeri indicativi dal mockup: da confermare con lo studio prima della pubblicazione definitiva -->
        <div class="statistiche">
          <div class="stat">
            <div class="numero">250<span>+</span></div>
            <div class="etichetta">Progetti realizzati</div>
          </div>
          <div class="stat">
            <div class="numero">120<span>+</span></div>
            <div class="etichetta">Clienti soddisfatti</div>
          </div>
          <div class="stat">
            <div class="numero">15<span>+</span></div>
            <div class="etichetta">Anni di esperienza</div>
          </div>
          <div class="stat">
            <div class="numero">100<span>%</span></div>
            <div class="etichetta">Impegno per la sostenibilità</div>
          </div>
        </div>
      </div>
    </section>

    <section class="sezione sezione-chiara">
      <div class="container due-colonne">
        <div class="colonna-foto">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/team-progetti.webp" alt="Casco di cantiere con logo Alptech su un progetto tecnico, con il team sullo sfondo" loading="lazy">
        </div>
        <div>
          <span class="occhiello">Chi siamo</span>
          <h2>Studio Alptech<br><span class="blu">ingegneria e innovazione</span></h2>
          <p>Siamo uno studio tecnico specializzato nella progettazione e consulenza di impianti tecnologici e soluzioni per l'efficienza energetica.</p>
          <p>Lavoriamo con passione per offrire ai nostri clienti soluzioni su misura, affidabili e sostenibili.</p>
          <a href="<?php echo esc_url(home_url('/chi-siamo/')); ?>" class="btn btn-pieno">Scopri di più su di noi →</a>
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
