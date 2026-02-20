<?php

$url = "http://localhost/interoperabilite/api/students.php";
$response = file_get_contents($url);

echo "<pre>";
echo $response;
echo "</pre>";

?>