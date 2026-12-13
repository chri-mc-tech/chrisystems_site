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

    <h1>Privacy Policy</h1>
    <p><strong>Ultimo aggiornamento:</strong> 12 dicembre 2026</p>

    <h2>1. Informazioni generali</h2>
    <p>
      ChriSystems è un progetto indipendente dedicato allo sviluppo software
      e ad attività tecnologiche.
      Per informazioni sulla privacy:
      <a href="mailto:privacy@chrisystems.com">privacy@chrisystems.com</a>.
    </p>

    <h2>2. Dati raccolti e utilizzo</h2>
    <p>
      Per il funzionamento dei servizi possono essere raccolti:
    </p>
    <ul>
      <li>dati dell'account: username, email e password salvata esclusivamente sotto forma di hash;</li>
      <li>dati di utilizzo: punteggi, record, statistiche e risultati di giochi e applicazioni;</li>
      <li>dati tecnici: indirizzi IP utilizzati temporaneamente per sicurezza e prevenzione degli abusi;</li>
      <li>date e orari di creazione dell'account e ultimo accesso.</li>
    </ul>
    <p>
      I dati vengono utilizzati esclusivamente per autenticazione, funzionamento
      dei servizi, classifiche, sicurezza e comunicazioni necessarie, come
      verifiche email e avvisi relativi agli account.
      Non vengono utilizzati per pubblicità o marketing.
    </p>

    <h2>3. Visibilità dei dati</h2>
    <p>
      Username, punteggi, record e statistiche possono essere visibili
      pubblicamente attraverso profili e classifiche.
      Email e password non sono visibili agli altri utenti.
    </p>

    <h2>4. Cookie e servizi esterni</h2>
    <p>
      Il sito utilizza cookie tecnici necessari alla gestione delle sessioni
      e all'autenticazione.
      Non vengono utilizzati strumenti di analytics o profilazione pubblicitaria.
    </p>
    <p>
      Per l'erogazione dei servizi vengono utilizzati Cloudflare e servizi
      email di Google. Questi fornitori possono trattare dati tecnici
      secondo le rispettive politiche.
    </p>

    <h2>5. Conservazione e cancellazione</h2>
    <p>
      I dati dell'account vengono conservati fino alla sua cancellazione.
      L'utente può eliminare il proprio account attraverso l'apposita
      funzionalità sul sito. La cancellazione comporta anche la rimozione
      dei dati associati e dei risultati dalle classifiche.
    </p>
    <p>
      Gli indirizzi IP utilizzati per finalità tecniche vengono conservati
      temporaneamente. I log e le eventuali copie di sicurezza seguono
      i tempi e le configurazioni dei sistemi e dei fornitori.
    </p>

    <h2>6. Diritti e contatti</h2>
    <p>
      Gli utenti possono esercitare i diritti previsti dal GDPR, tra cui
      accesso, rettifica, cancellazione, limitazione e opposizione al trattamento,
      contattando:
      <a href="mailto:privacy@chrisystems.com">privacy@chrisystems.com</a>.
    </p>
    <p>
      È inoltre possibile presentare reclamo al Garante per la protezione
      dei dati personali.
    </p>

  </article>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>
