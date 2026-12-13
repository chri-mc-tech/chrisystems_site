<?php

session_set_cookie_params([
        "secure" => true,
        "httponly" => true,
        "samesite" => "Lax"
]);

session_start();

?>

<!DOCTYPE html>
<html lang="it">

<?php include 'includes/head.php'; ?>

<body>

<?php include 'includes/header.php'; ?>

<main id="docs-page">

  <article class="document">

    <h1>Termini e condizioni</h1>
    <p><strong>Ultimo aggiornamento:</strong> 12 dicembre 2026</p>

    <h2>1. Ambito di applicazione</h2>
    <p>
      I presenti termini regolano l'accesso e l'utilizzo del sito,
      degli account, delle applicazioni, dei giochi, delle API e degli
      altri servizi offerti da ChriSystems.
      Utilizzando tali servizi, l'utente dichiara di aver letto e accettato
      i presenti termini.
    </p>

    <h2>2. Account e sicurezza</h2>
    <p>
      Gli account sono personali e non possono essere ceduti, venduti
      o condivisi con altre persone. L'utente è responsabile della
      riservatezza delle proprie credenziali e delle attività effettuate
      tramite il proprio account.
    </p>
    <p>
      In caso di accesso sospetto o utilizzo non autorizzato,
      l'utente è tenuto a comunicarlo tempestivamente a ChriSystems.
      È vietato creare account con informazioni false o utilizzare
      l'identità di altre persone senza autorizzazione.
    </p>

    <h2>3. Utilizzo consentito</h2>
    <p>
      L'utente si impegna a utilizzare i servizi nel rispetto della legge
      e dei presenti termini. È vietato:
    </p>
    <ul>
      <li>accedere senza autorizzazione ad account, server, database o sistemi;</li>
      <li>tentare di compromettere, danneggiare o interrompere i servizi;</li>
      <li>diffondere malware o utilizzare i servizi per attività dannose;</li>
      <li>aggirare sistemi di sicurezza, autenticazione o limitazioni tecniche;</li>
      <li>abusare delle API, effettuare richieste eccessive o automatizzate
        che compromettano la disponibilità dei servizi;</li>
      <li>manipolare classifiche, punteggi o statistiche in modo fraudolento;</li>
      <li>utilizzare i servizi per attività illegali o non autorizzate.</li>
    </ul>

    <h2>4. Sospensione e disattivazione</h2>
    <p>
      ChriSystems si riserva la possibilità di limitare, sospendere
      o disattivare l'accesso a un account o a un servizio in caso di
      violazione dei presenti termini, attività sospette, rischi per
      la sicurezza o necessità tecniche.
    </p>
    <p>
      Quando possibile, l'utente verrà informato del provvedimento.
      Nei casi urgenti, la sospensione potrà avvenire senza preavviso
      per proteggere i servizi e gli altri utenti.
    </p>

    <h2>5. Proprietà intellettuale e licenze</h2>
    <p>
      Software, giochi, grafica, marchi e contenuti di ChriSystems
      sono protetti dalle norme sulla proprietà intellettuale.
      La loro disponibilità sul sito non comporta automaticamente
      il diritto di copiarli, modificarli o ridistribuirli.
    </p>
    <p>
      Le eventuali licenze associate ai singoli progetti stabiliscono
      i permessi di utilizzo, modifica e distribuzione, anche per scopi
      commerciali. In materia di proprietà intellettuale prevalgono
      le condizioni della licenza specifica.
      I contenuti di terze parti restano soggetti alle rispettive licenze.
    </p>

    <h2>6. Disponibilità e modifiche dei servizi</h2>
    <p>
      I servizi sono forniti secondo la loro disponibilità e possono
      essere modificati, aggiornati, sospesi o interrotti per manutenzione,
      problemi tecnici, sicurezza o altre necessità.
      Non è garantita la disponibilità continua o priva di errori.
    </p>
    <p>
      ChriSystems può modificare funzionalità, requisiti e caratteristiche
      dei servizi. Quando possibile, le modifiche rilevanti verranno
      comunicate agli utenti.
    </p>

    <h2>7. Dati e perdita di informazioni</h2>
    <p>
      L'utente è responsabile di conservare eventuali copie dei dati
      o dei contenuti importanti quando il servizio lo consente.
      ChriSystems adotta misure tecniche ragionevoli per proteggere
      i propri sistemi, ma non può garantire l'assenza assoluta
      di guasti, errori, attacchi informatici o perdita di dati.
    </p>
    <p>
      La gestione dei dati personali e la cancellazione degli account
      sono descritte nella
      <a href="privacy.php">Privacy Policy</a>.
    </p>

    <h2>8. Responsabilità</h2>
    <p>
      L'utente è responsabile delle proprie attività e delle conseguenze
      derivanti dalla violazione dei presenti termini o dall'utilizzo
      illecito dei servizi.
    </p>
    <p>
      Nei limiti consentiti dalla legge, ChriSystems non garantisce
      che i servizi soddisfino ogni specifica esigenza dell'utente
      e non risponde di disservizi causati da fattori esterni,
      interruzioni di rete, piattaforme di terze parti o eventi
      fuori dal proprio ragionevole controllo.
    </p>
    <p>
      Nessuna disposizione dei presenti termini esclude o limita
      responsabilità o diritti che non possono essere esclusi
      o limitati dalla legge.
    </p>

    <h2>9. Servizi di terze parti</h2>
    <p>
      Alcuni servizi possono integrare o rimandare a piattaforme esterne,
      come GitHub e Discord. ChriSystems non controlla tali piattaforme
      e il loro utilizzo è regolato dai rispettivi termini e condizioni.
    </p>

    <h2>10. Modifiche, legge applicabile e contatti</h2>
    <p>
      I presenti termini possono essere aggiornati nel tempo.
      La versione aggiornata sarà pubblicata su questa pagina.
      L'utilizzo continuato dei servizi dopo la pubblicazione delle
      modifiche comporta l'applicazione dei nuovi termini, nei limiti
      consentiti dalla legge.
    </p>
    <p>
      Si applica la legge italiana, fatti salvi gli eventuali diritti
      inderogabili riconosciuti dalla normativa applicabile.
      Per informazioni o segnalazioni è possibile contattare
      <a href="mailto:team@chrisystems.com">team@chrisystems.com</a>.
    </p>

  </article>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>