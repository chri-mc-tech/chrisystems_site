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

<main>
  <section id="hero">

    <div id="hero-content">

      <h1>ChriSystems</h1>

      <p>
        Siamo un team di appassionati di tecnologia e sviluppo software
      </p>

      <div id="hero-actions">
        <a href="projects.php" class="button button-secondary">Scopri i progetti</a>
        <a href="team.php" class="button button-secondary">Il nostro team</a>
      </div>

    </div>

  </section>

  <section id="tech-stack">

    <h1>Tech Stack</h1>

    <div class="tech-category">
      <h2>Tecnologie principali</h2>

      <div class="tech-icons">

        <div class="tech-item">
          <img src="assets/icons/cpp.svg" alt="C++">
          <span>C++</span>
        </div>

        <div class="tech-item">
          <img src="assets/icons/git.svg" alt="Git">
          <span>Git</span>
        </div>

        <div class="tech-item">
          <img src="assets/icons/github.svg" alt="GitHub">
          <span>GitHub</span>
        </div>

        <div class="tech-item">
          <img src="assets/icons/linux.svg" alt="Linux">
          <span>Linux</span>
        </div>

        <div class="tech-item">
          <img src="assets/icons/cloudflare.svg" alt="Cloudflare">
          <span>Cloudflare</span>
        </div>

      </div>
    </div>

    <div class="tech-category">
      <h2>Altre conoscenze</h2>

      <div class="tech-icons">

        <div class="tech-item">
          <img src="assets/icons/c.svg" alt="C">
          <span>C</span>
        </div>

        <div class="tech-item">
          <img src="assets/icons/python.svg" alt="Python">
          <span>Python</span>
        </div>

        <div class="tech-item">
          <img src="assets/icons/html.svg" alt="HTML">
          <span>HTML</span>
        </div>

        <div class="tech-item">
          <img src="assets/icons/css.svg" alt="CSS">
          <span>CSS</span>
        </div>

        <div class="tech-item">
          <img src="assets/icons/php.svg" alt="PHP">
          <span>PHP</span>
        </div>

        <div class="tech-item">
          <img src="assets/icons/java.svg" alt="Java">
          <span>Java</span>
        </div>

        <div class="tech-item">
          <img src="assets/icons/assembly.svg" alt="Assembly">
          <span>Assembly</span>
        </div>

        <div class="tech-item">
          <img src="assets/icons/postgresql.svg" alt="PostgreSQL">
          <span>PostgreSQL</span>
        </div>

        <div class="tech-item">
          <img src="assets/icons/bash.svg" alt="Bash">
          <span>Bash</span>
        </div>

        <div class="tech-item">
          <img src="assets/icons/docker.svg" alt="Docker">
          <span>Docker</span>
        </div>

      </div>
    </div>

  </section>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>