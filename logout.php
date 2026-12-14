<?php

include($_SERVER["DOCUMENT_ROOT"] . "/utils/includes.php");

$_SESSION = [];
session_destroy();

header("Location: /login.php");
exit;

?>