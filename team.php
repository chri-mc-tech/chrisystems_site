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

<?php
include 'includes/header.php';
?>

<main id="team-page">

  <section id="team-intro">
    <h1>Il nostro team</h1>

    <p>
      Qui puoi conoscere le persone che contribuiscono allo sviluppo
      dei nostri progetti.
    </p>
  </section>

  <section id="team-members">

    <div class="team-card">
      <img src="assets/images/christopher.jpg" alt="Christopher">

      <div class="team-info">
        <h2>Christopher</h2>
        <span>Fondatore, CEO & CTO</span>
        <p>
          Ciao, sono Christopher, fondatore di ChriSystems.
          Mi occupo dello sviluppo dei progetti, della programmazione e della gestione del team.
        </p>
      </div>
    </div>

    <div class="team-card">
      <img src="assets/images/riccardo.jpeg" alt="Riccardo">

      <div class="team-info">
        <h2>Riccardo</h2>
        <span>Junior Developer & QA Tester</span>
        <p>
          Ciao, sono Riccardo. Sono ancora agli inizi nel mondo dell'informatica e sto imparando a programmare.
          Mi occupo principalmente di testare i progetti e segnalare errori o problemi.
        </p>
      </div>
    </div>

    <!--

    <div class="team-card">
      <img src="assets/images/joelle.jpeg" alt="Joelle">

      <div class="team-info">
        <h2>Joelle</h2>
        <span>QA Tester & Social Media Manager</span>
        <p>
          Ciao, sono Joelle. Mi occupo di testare i progetti e di
          gestire i social media di ChriSystems.
        </p>
      </div>
    </div>

    -->

    <div class="team-card">
      <img src="assets/images/nicolò.png" alt="Nicolò">

      <div class="team-info">
        <h2>Nicolò</h2>
        <span>QA Tester</span>
        <p>
          Ciao, sono Nicolò. Mi occupo di testare i progetti e segnalare bug.
        </p>
      </div>
    </div>

    <div class="team-card">
      <img src="assets/images/monster.jpeg" alt="Monster">

      <div class="team-info">
        <h2>Monster</h2>
        <span>Energy Supplier</span>
        <p>
          Alla base del funzionamento del team.
        </p>
      </div>
    </div>

  </section>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>
