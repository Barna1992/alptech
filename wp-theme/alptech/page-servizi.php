<?php /* Template Name: Servizi */ ?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cosa facciamo — Studio Alptech | Impianti, antincendio, efficienza energetica</title>
  <meta name="description" content="Progettazione di impianti elettrici, speciali e fotovoltaici, prevenzione incendi, efficienza energetica e APE, direzione lavori e consulenza tecnica.">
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
        <a href="<?php echo esc_url(home_url('/servizi/')); ?>" class="attivo">Servizi</a>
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
        <span class="occhiello">Cosa facciamo</span>
        <h1>La nostra missione</h1>
        <p>Siamo un team di professionisti che operano con impegno e passione mantenendo sempre saldo l'aggiornamento sulle nuove norme, tecnologie e soluzioni attuabili. In particolare svolgiamo attività legate alla progettazione di impianti elettrici e speciali, fotovoltaici e pratiche edilizie.</p>
      </div>
    </section>

    <section class="sezione" id="impianti">
      <div class="container due-colonne">
        <div class="colonna-foto">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/impianti-schema.webp" alt="Schema degli impianti tecnologici di un'abitazione: fotovoltaico, domotica, impianto elettrico e idraulico" loading="lazy">
        </div>
        <div>
          <span class="occhiello">Servizi</span>
          <h2>Progettazione impianti elettrici, speciali e fotovoltaici</h2>
          <p>Presso il nostro studio possiamo progettare impianti di illuminazione ordinaria e d'emergenza, impianti in alta tensione, cabine di trasformazione media tensione/bassa tensione, impianti di rilevazione fumi a norma UNI ed allarme incendi, quadristica di bassa tensione, reti integrate fonia/dati, impianti fotovoltaici e impianti di protezione scariche atmosferiche.</p>
          <p>Oltre alla progettazione lo studio offre servizi di computi, contabilità e prevenzione che tra le altre cose prevedono anche analisi dei capitolati ed offerte per gli appaltatori, stato d'avanzamento dei lavori, contabilità di cantiere e direzione lavori.</p>
          <p>Per le aziende siamo in grado di offrire redazioni della dichiarazione di rispondenza, di preventivi ed elaborati, analisi di rete ed analisi dei consumi per il risparmio energetico oltre che perizie tecniche e assistenze.</p>
        </div>
      </div>
    </section>

    <section class="sezione sezione-chiara" id="incendi">
      <div class="container due-colonne inversa">
        <div class="colonna-foto">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/prevenzione-incendi.webp" alt="Documentazione antincendio con estintore di sicurezza" loading="lazy">
        </div>
        <div>
          <span class="occhiello">Servizi</span>
          <h2>Prevenzione incendi</h2>
          <p>Nel corso degli anni, le diverse esigenze del mercato e le conseguenti richieste hanno portato lo Studio Alptech a specializzarsi nella prevenzione incendi. Questa specifica attività permette di realizzare un'accurata analisi delle condizioni di rischio e organizzazione delle misure preventive e protettive basandosi soprattutto sull'esperienza maturata negli anni.</p>
          <p><em>Ciò che ci distingue nel settore della prevenzione incendi:</em></p>
          <ul>
            <li><strong>Soluzioni su misura</strong> che progettiamo in base alle esigenze specifiche del cliente, garantendo sicurezza e conformità</li>
            <li><strong>Approccio consulenziale</strong> con una guida passo dopo passo dalla fase iniziale alla realizzazione</li>
            <li><strong>Team qualificato</strong> con tecnici costantemente aggiornati e formati sulle normative antincendio</li>
          </ul>
        </div>
      </div>
    </section>

    <section class="sezione" id="efficienza">
      <div class="container due-colonne">
        <div class="colonna-foto">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/efficienza-energetica.webp" alt="Classi di efficienza energetica accanto a un modello di casa con logo Alptech" loading="lazy">
        </div>
        <div>
          <span class="occhiello">Servizi</span>
          <h2>Efficienza energetica</h2>
          <p>Lo Studio Alptech esegue attestati di prestazione energetica APE su fabbricati residenziali e/o commerciali artigianali. Con tale documento, obbligatorio per legge in caso di compravendita, si certifica il consumo energetico di un edificio.</p>
          <p>Inoltre offriamo assistenza tecnica per la predisposizione della documentazione necessaria per usufruire delle detrazioni fiscali in vigore interfacciandosi direttamente con l'Enea e il GSE.</p>
        </div>
      </div>
    </section>

    <section class="sezione sezione-chiara" id="direzione">
      <div class="container due-colonne inversa">
        <div class="colonna-foto">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/direzione-lavori.webp" alt="Casco con logo Alptech, livella e metro su tavole di progetto" loading="lazy">
        </div>
        <div>
          <span class="occhiello">Servizi</span>
          <h2>Direzione lavori</h2>
          <p>Lo Studio Alptech affianca il cliente (sia pubblico che privato), anche con opportune e collaudate consulenze esterne, per quanto concerne:</p>
          <ul>
            <li><strong>Verifiche preliminari di fattibilità</strong>: per la valutazione delle caratteristiche, costi e risultati attendibili da un progetto architettonico</li>
            <li><strong>Progettazione architettonica dell'opera</strong>: sviluppo del Progetto Preliminare, Definitivo ed Esecutivo (recupero di edifici abitativi e produttivi, manutenzioni ordinarie e straordinarie, ristrutturazione edilizia, nuova costruzione, ecc.)</li>
            <li>Redazione Cronoprogramma Lavori</li>
            <li>Redazione e presentazione di Pratiche Autorizzative Comunali</li>
            <li>Assistenza acquisto materiali presso fornitori di fiducia</li>
            <li>Redazione Capitolati e Contratti</li>
            <li><strong>Direzione lavori</strong>: verifica correttezza lavori svolti, controllo conformità delle opere ai progetti, verifica correttezza tecnica, vidimazione modifiche tecniche, verifica correttezza atti contabili, rilascio di certificati di corretta posa in opera, ecc.</li>
            <li>Sicurezza sul cantiere, secondo le vigenti normative</li>
            <li>Pratiche Catastali, mediante procedura Doc.Fa.</li>
          </ul>
        </div>
      </div>
    </section>

    <section class="sezione" id="consulenza">
      <div class="container due-colonne">
        <div class="colonna-foto">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/consulenza.webp" alt="Scrivania di lavoro con elaborati tecnici e strumenti di progettazione" loading="lazy">
        </div>
        <div>
          <span class="occhiello">Servizi</span>
          <h2>Consulenza tecnica</h2>
          <p>Forniamo Consulenze Tecniche specifiche a privati ed imprese in ambito progettuale per l'edilizia e per la sicurezza sui luoghi di lavoro, perizie di stima, valutazioni operazioni immobiliari e consulenza tecnica di parte in procedimenti civili.</p>
        </div>
      </div>
    </section>

    <section class="fascia-cta">
      <div class="container">
        <h2>Hai un progetto di cui vorresti parlarci?</h2>
        <p>Raccontaci le tue esigenze: ti guideremo verso la soluzione tecnica più adatta.</p>
        <a href="<?php echo esc_url(home_url('/contatti/')); ?>" class="btn btn-pieno">Richiedi una consulenza</a>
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
