<?php

include($_SERVER["DOCUMENT_ROOT"] . "/utils/includes.php");

$logs = [];
$error = null;

[$result, $status_code] = api\get_request("api/v1/admin/get-logs", true);

if ($status_code === 200) {
    $data = json_decode($result, true);

  if (isset($data["logs"]) && is_array($data["logs"])) $logs = $data["logs"];
  else $error = "Risposta del server non valida";
}

elseif ($status_code === 403) $error = "Non hai i permessi necessari per visualizzare i log";
elseif ($status_code === 0) $error = "I server ChriSystems non sono disponibili";

else $error = "Errore";

?>

<!DOCTYPE html>
<html lang="it">

<?php include '../includes/head.php'; ?>

<body>

<?php include '../includes/header.php'; ?>

<main id="logs-page">

  <h1>Log API</h1>

  <?php if ($error !== null): ?>

    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>

  <?php else: ?>

    <p>Log disponibili: <?= count($logs) ?></p>

    <div id="logs-list">

      <?php foreach ($logs as $log): ?>

        <?php
        preg_match('/^\[(.*?)] \[(INFO|SUCCESS|WARNING|ERROR)] \[(.*?)] (.*)$/', $log, $matches);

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
