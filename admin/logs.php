
<?php

session_set_cookie_params([
  "secure" => true,
  "httponly" => true,
  "samesite" => "Lax"
]);

session_start();

if (!isset($_SESSION["token"])) {
  header("Location: ../login.php");
  exit;
}

$logs = [];
$error = null;

$curl = curl_init("https://api.chrisystems.com/api/v1/admin/get-logs");

curl_setopt($curl, CURLOPT_HTTPGET, true);
curl_setopt($curl, CURLOPT_HTTPHEADER, [
  "Content-Type: application/json",
  "Beta-Key: " . $_SESSION["beta-key"],
  "token: " . $_SESSION["token"]
]);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$result = curl_exec($curl);
$curl_error = curl_errno($curl);
$status_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);

curl_close($curl);

if ($status_code == 401) {
  $_SESSION = [];
  session_destroy();
  header("Location: ../login.php");
  exit;
}
elseif ($status_code == 403) {
  $error = "Non hai i permessi necessari per visualizzare i log";
}
elseif ($curl_error !== 0 || $status_code == 0) {
  $error = "I server ChriSystems non sono disponibili";
}
elseif ($status_code == 200) {
  $data = json_decode($result, true);

  if (isset($data["logs"]) && is_array($data["logs"])) {
    $logs = $data["logs"];
  } else {
    $error = "Risposta del server non valida";
  }
}
else {
  $error = "Errore durante il recupero dei log";
}

?>

<!DOCTYPE html>
<html lang="it">

<?php include '../includes/head.php'; ?>

<body>

<?php include '../includes/header.php'; ?>

<main id="logs-page">

  <h1>API Logs</h1>

  <?php if ($error !== null): ?>

    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>

  <?php else: ?>

    <p>Log disponibili: <?= count($logs) ?></p>

    <div id="logs-list">


      <?php foreach ($logs as $log): ?>

        <?php
        preg_match('/^\[(.*?)\] \[(INFO|SUCCESS|WARNING|ERROR)\] \[(.*?)\] (.*)$/', $log, $matches);

        $time = $matches[1] ?? "";
        $level = $matches[2] ?? "INFO";
        $function = $matches[3] ?? "";
        $message = $matches[4] ?? $log;
        ?>

        <div class="log-entry">

    <span class="log-time">
      <?= htmlspecialchars($time, ENT_QUOTES, 'UTF-8') ?>
    </span>

          <span class="log-level log-<?= strtolower($level) ?>">
      <?= htmlspecialchars($level, ENT_QUOTES, 'UTF-8') ?>
    </span>

          <span class="log-function">
      <?= htmlspecialchars($function, ENT_QUOTES, 'UTF-8') ?>
    </span>

          <span class="log-message">
      <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
    </span>

        </div>

      <?php endforeach; ?>

    </div>

  <?php endif; ?>


</main>

<?php include '../includes/footer.php'; ?>

</body>
</html>
