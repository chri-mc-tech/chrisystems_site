<header id="header">
  <nav class="navbar">

    <div style="display: flex; flex-direction: row; gap: 20px; align-items: center;">
      <img src="assets/logo.ico" width="50px" height="50px">
      <a href="index.php" class="navbar-title">ChriSystems</a>
    </div>

    <div class="navbar-links">
      <a href="index.php">Home</a>
      <a href="projects.php">Projects</a>
      <a href="team.php">Team</a>
      <a href="gallery.php">Gallery</a>
    </div>

    <?php
    if (isset($_SESSION["token"])) { ?>
      <div class="navbar-auth">
        <a href="logout.php" class="navbar-login">Logout</a>
        <a href="account.php" class="navbar-register">Account</a>
      </div>


      <?php
    }
    else { ?>
    <div class="navbar-auth">
      <a href="login.php" class="navbar-login">Accedi</a>
      <a href="register.php" class="navbar-register">Registrati</a>
    </div>

    <?php
    }


    ?>


  </nav>
</header>
