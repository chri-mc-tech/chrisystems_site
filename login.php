<?php

include($_SERVER["DOCUMENT_ROOT"] . "/utils/includes.php");

$result = null;
$message_type = null;
$status_code = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  [$result, $status_code] = api\post_request(
          "api/v1/auth/login",
          ["identifier" => $_POST["identifier"], "password" => $_POST["password"]],
          false,
          ["Beta-Key" => $_POST["beta-key"]]
  );


  if ($status_code == 200) {
    if (!empty($result)) {
      session_regenerate_id(true);
      $_SESSION["token"] = trim($result);
      $_SESSION["beta-key"] = $_POST["beta-key"];

      header("Location: account.php");
      exit;
    }
    else {
      $result = "Il server ha restituito una risposta non valida";
      $message_type = "error";
    }

  }
  elseif ($status_code == 400) {
    $message_type = "error";
    if ($result == "Invalid Identifier") $result = "Nessun account trovato con le credenziali inserite";
  }
  elseif ($status_code == 401) {
    $message_type = "error";

    if ($result == "Wrong Credentials") $result = "Credenziali errate";
  }
  elseif ($status_code == 0) {
    $result = "I server ChriSystems non sono disponibili. Riprova più tardi";
    $message_type = "warn";
  }
  else {
    $message_type = "error";
  }
}

?>

<!DOCTYPE html>
<html lang="it">

<?php include 'includes/head.php'; ?>

<body>

<?php include 'includes/header.php'; ?>

<main class="auth-container">

  <div class="auth-card">

    <h1>Accedi</h1>

    <?php if ($result !== null): ?>
      <p class="auth-message auth-<?= $message_type ?>">
        <?= htmlspecialchars($result, ENT_QUOTES, 'UTF-8') ?>
      </p>
    <?php endif; ?>

    <form method="POST">

      <div class="form-group">
        <label for="identifier">Username o Email</label>
        <input type="text" id="identifier" name="identifier" required
               autocomplete="username"
               value="<?= htmlspecialchars($_POST["identifier"] ?? "", ENT_QUOTES, 'UTF-8') ?>">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required
               autocomplete="current-password">
      </div>

      <div class="form-group">
        <label for="beta-key">Codice beta</label>
        <input type="password" id="beta-key" name="beta-key" required>
      </div>

      <button type="submit" class="auth-button" id="auth-button">
        Accedi
      </button>

      <p id="loading" hidden>Accesso in corso...</p>

    </form>

    <p class="auth-footer">
      Non hai ancora un account? <a href="register.php">Registrati</a>
    </p>

  </div>

</main>

<script>
    document.querySelector("form").addEventListener("submit", function () {
        const button = document.getElementById("auth-button");

        button.disabled = true;
        button.textContent = "Attendi...";
        document.getElementById("loading").hidden = false;
    });
</script>

</body>
</html>
