<?php

namespace api {

  function get_request(string $endpoint, bool $auth = false, array $params = [], array $headers = []): array {

    if ($auth && !isset($_SESSION["token"])) {
      header("Location: /login.php");
      exit;
    }

    if (!empty($params)) $endpoint .= "?" . http_build_query($params);

    $default_headers = [
      "Accept" => "application/json"
    ];

    if (isset($_SESSION["beta-key"])) {
      $default_headers["Beta-Key"] = $_SESSION["beta-key"];
    }

    if ($auth) $default_headers["token"] = $_SESSION["token"];

    $headers = array_merge($default_headers, $headers);

    $curl_headers = [];
    foreach ($headers as $name => $value) {
      $curl_headers[] = "$name: $value";
    }

    $curl = curl_init("https://api.chrisystems.com/" . $endpoint);

    curl_setopt($curl, CURLOPT_HTTPGET, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $curl_headers);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    $result = curl_exec($curl);
    $status_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if ($result === false || $status_code === 0) return [null, 0];

    if ($auth && $status_code === 401) {
      $_SESSION = [];
      session_destroy();

      header("Location: /login.php");
      exit;
    }

    return [$result, $status_code];
  }


  function post_request(string $endpoint, array $data, bool $auth = false, array $headers = []): array {

    if ($auth && !isset($_SESSION["token"])) {
      header("Location: /login.php");
      exit;
    }

    $default_headers = [
      "Content-Type" => "application/json",
      "Accept" => "application/json"
    ];

    if (isset($_SESSION["beta-key"])) {
      $default_headers["Beta-Key"] = $_SESSION["beta-key"];
    }

    if ($auth) $default_headers["token"] = $_SESSION["token"];

    $headers = array_merge($default_headers, $headers);

    $curl_headers = [];
    foreach ($headers as $name => $value) {
      $curl_headers[] = "$name: $value";
    }

    $data = json_encode($data);

    if ($data === false) return [null, 0];

    $curl = curl_init("https://api.chrisystems.com/" . $endpoint);

    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $curl_headers);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    $result = curl_exec($curl);
    $status_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if ($result === false || $status_code === 0) return [null, 0];

    if ($auth && $status_code === 401) {
      $_SESSION = [];
      session_destroy();

      header("Location: /login.php");
      exit;
    }

    return [$result, $status_code];
  }

}
