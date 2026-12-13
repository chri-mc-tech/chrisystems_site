<?php

session_set_cookie_params([
        "secure" => true,
        "httponly" => true,
        "samesite" => "Lax"
]);

session_start();

$result = null;
$status_code = null;
$message_type = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  if (!isset($_POST["terms"])) {
    $result = "Devi accettare i Termini e condizioni";
    $message_type = "error";
  } else {

    $curl = curl_init("http://192.168.1.131/api/v1/auth/register");

    $data = json_encode([
            "username" => $_POST["username"],
            "email" => $_POST["email"],
            "password" => $_POST["password"]
    ]);

    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
    curl_setopt($curl, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Test-Key: " . $_POST["beta-code"]
    ]);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    $result = curl_exec($curl);
    $curl_error = curl_errno($curl);
    $status_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if ($status_code == 201) {
      $message_type = "success";
      $result = "Registrazione effettuata con successo";
    }
    elseif ($status_code == 400) {
      $message_type = "error";

      if ($result == "Invalid Username") {
        $result = "Username non valido. "
                . "Lo username deve contenere 3-16 caratteri, "
                . "utilizzando solo lettere inglesi (A-Z), numeri (0-9) "
                . "e underscore (_). Deve contenere almeno una lettera "
                . "e non può iniziare o terminare con _ oppure contenerne due consecutivi";
      }
      if ($result == "Invalid Email") $result = "Email non valida. L'email deve avere un formato valido";
      if ($result == "Invalid Password") $result = "Password non valida";
      if ($result == "Username Already Used") $result = "Username già utilizzato";
      if ($result == "Email Already Used") $result = "Email già utilizzata";
    }
    elseif ($status_code == 401) {
      $message_type = "error";
      if ($result == "Wrong Credentials") $result = "Credenziali errate";
    }
    elseif ($curl_error !== 0 || $status_code == 0) {
      $result = "I server ChriSystems non sono disponibili. Riprova più tardi";
      $message_type = "warn";
    }
    else {
      $message_type = "error";
    }
  }
}

$reset_form = $status_code == 201;

?>

<!DOCTYPE html>
<html lang="it">

<?php include 'includes/head.php'; ?>

<body>

<?php include 'includes/header.php'; ?>

<main class="auth-container">

  <div class="auth-card">

    <h1>Crea un account</h1>

    <?php if ($result !== null): ?>
      <p class="auth-message auth-<?= $message_type ?>">
        <?= htmlspecialchars($result, ENT_QUOTES, 'UTF-8') ?>
      </p>
    <?php endif; ?>

    <form method="POST">

      <div class="form-group">
        <label for="username">Nome utente</label>
        <input type="text" id="username" name="username" required
               autocomplete="username"
               value="<?= !$reset_form ? htmlspecialchars($_POST["username"] ?? "", ENT_QUOTES, 'UTF-8') : "" ?>">
      </div>

      <div class="form-group">
        <label for="email">Indirizzo email</label>
        <input type="email" id="email" name="email" required
               autocomplete="email"
               value="<?= !$reset_form ? htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, 'UTF-8') : "" ?>">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required
               autocomplete="new-password">
      </div>

      <div class="form-group">
        <label for="beta-code">Codice beta</label>
        <input type="password" id="beta-code" name="beta-code" required>
      </div>

      <div class="form-legal">

        <label class="legal-checkbox">
          <input type="checkbox" name="terms" required>
          <span>
            Accetto i <a href="terms.php" target="_blank">Termini e condizioni</a>.
          </span>
        </label>

        <p>
          Prima di creare un account, consulta la nostra
          <a href="privacy.php" target="_blank">Informativa sulla privacy</a>.
        </p>

      </div>

      <button type="submit" class="auth-button" id="auth-button">
        Crea account
      </button>

      <p id="loading" hidden>Registrazione in corso...</p>

    </form>

    <p class="auth-footer">
      Hai già un account? <a href="login.php">Accedi</a>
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
