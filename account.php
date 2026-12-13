<?php

session_set_cookie_params([
  "secure" => true,
  "httponly" => true,
  "samesite" => "Lax"
]);

session_start();

if (!isset($_SESSION["token"])) {
  header("Location: login.php");
  exit;
}

$curl = curl_init("https://api.chrisystems.com/api/v1/account/info");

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
  header("Location: login.php");
  exit;
}

$data = json_decode($result, true);

?>

<!DOCTYPE html>
<html lang="it">

<?php include 'includes/head.php'; ?>

<body>

<?php include 'includes/header.php'; ?>

<main style="min-height: 100vh;">

  <div style="height: 100px"></div>

  <h2>Ciao <?php echo $data["username"] ?> </h2>

  <a> debug info <br><br> </a>
  <?php



  if ($status_code == 200) {
    foreach ($data as $key => $value) {
      echo $key . ": " . $value . "<br>";
    }
  }


  ?>



</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>