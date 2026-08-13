<?php /* Template Name: Chi siamo */ ?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chi siamo — Studio Alptech | I fondatori</title>
  <meta name="description" content="Studio Alptech nasce nel 2022 dall'esperienza dei periti industriali Francesco Comis e Andrea Menin nel settore dell'impiantistica e dell'edilizia.">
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
        <a href="<?php echo esc_url(home_url('/chi-siamo/')); ?>" class="attivo">Chi siamo</a>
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

    <section class="intestazione-pagina">
      <div class="container">
        <span class="occhiello">Chi siamo</span>
        <h1>Ingegneria e innovazione,<br>dal 2022 al vostro fianco</h1>
        <p>Lo Studio Alptech nasce nel 2022 dall'incontro di due professionisti con esperienza decennale e ventennale nel settore dell'impiantistica e dell'edilizia, per rispondere alle esigenze di un mercato in continua evoluzione.</p>
      </div>
    </section>

    <section class="sezione">
      <div class="container due-colonne">
        <div class="colonna-foto">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/fondatore.webp" alt="Professionista con casco di cantiere accanto allo schema impiantistico di un'abitazione" loading="lazy">
        </div>
        <div>
          <span class="occhiello">Il nostro approccio</span>
          <h2>Un team di professionisti <span class="blu">sempre aggiornato</span></h2>
          <p>Siamo un team di professionisti che operano con impegno e passione mantenendo sempre saldo l'aggiornamento sulle nuove norme, tecnologie e soluzioni attuabili.</p>
          <p>In particolare svolgiamo attività legate alla progettazione di impianti elettrici e speciali, fotovoltaici e pratiche edilizie, con una specializzazione consolidata nella prevenzione incendi e nell'efficienza energetica.</p>
          <a href="<?php echo esc_url(home_url('/servizi/')); ?>" class="btn btn-pieno">I nostri servizi →</a>
        </div>
      </div>
    </section>

    <section class="sezione sezione-chiara">
      <div class="container">
        <span class="occhiello">I fondatori</span>
        <h2>Chi guida lo studio</h2>

        <div class="griglia-fondatori">
          <article class="fondatore">
            <h3>Per. Ind. Dott. Francesco Comis</h3>
            <p class="ruolo">Fondatore</p>
            <p>Nato e cresciuto nell'alto bellunese nel 1983. Dopo un periodo di apprendistato presso uno studio tecnico si è dedicato alla libera professione dal 2010. Fonda lo Studio Alptech nel 2022 portando con sé un'esperienza decennale nel settore dell'impiantistica e dell'edilizia, ampliando l'offerta di servizi per rispondere alle esigenze di un mercato in continua evoluzione.</p>
            <h4>Formazione</h4>
            <ul>
              <li>Diploma di Perito Elettrotecnico</li>
              <li>Diploma di Perito Edile</li>
              <li>Laurea in Ingegneria Civile</li>
              <li>Laurea in Ingegneria della Sicurezza (in conseguimento)</li>
              <li>Iscrizione all'Albo professionale dei Periti laureati di Belluno al n. 1588</li>
            </ul>
            <h4>Corsi e specializzazioni</h4>
            <ul>
              <li>Professionista abilitato antincendio iscritto negli elenchi del Ministero dell'Interno — BL01588P00110</li>
            </ul>
          </article>

          <article class="fondatore">
            <h3>Per. Ind. Andrea Menin</h3>
            <p class="ruolo">Fondatore</p>
            <p>Nato e cresciuto nel basso bellunese nel 1980. Dopo un periodo di apprendistato presso uno studio tecnico si è dedicato alla libera professione dal 2003. Fonda nel 2022 insieme al Per. Ind. Francesco Comis lo Studio Alptech portando con sé un'esperienza ventennale nel settore dell'impiantistica e della gestione pubblica degli impianti, contribuendo con le proprie competenze alla crescita dello studio e all'ampliamento dei servizi offerti.</p>
            <h4>Formazione</h4>
            <ul>
              <li>Diploma di Perito Elettrotecnico</li>
              <li>Iscrizione all'Albo professionale dei Periti laureati di Belluno al n. 1503</li>
            </ul>
          </article>
        </div>
      </div>
    </section>

    <section class="fascia-cta">
      <div class="container">
        <h2>Vuoi conoscerci meglio?</h2>
        <p>Vieni a trovarci in studio a Sedico o scrivici: saremo felici di ascoltare il tuo progetto.</p>
        <a href="<?php echo esc_url(home_url('/contatti/')); ?>" class="btn btn-pieno">Contattaci</a>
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
