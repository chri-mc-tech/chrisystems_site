<?php

include($_SERVER["DOCUMENT_ROOT"] . "/utils/includes.php");

[$result, $status_code] = api\get_request("api/v1/account/info", true);

if ($status_code === 200) $data = json_decode($result, true);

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

  foreach ($data as $key => $value) {
    echo $key . ": " . $value . "<br>";
  }

  ?>



</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>