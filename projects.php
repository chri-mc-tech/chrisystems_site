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

<main style="
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    width: 100%;
    min-height: 100vh;">
  <h1>Pagina in costruzione</h1>
</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>
