<?php

$url = "http://localhost/interoperabilite/api/students.php";
$response = @file_get_contents($url);

if ($response === false) {
    die("Eroare: nu pot accesa API-ul la: $url");
}

$students = json_decode($response, true);

if (!is_array($students)) {
    die("Eroare: răspunsul nu e JSON valid. Răspuns primit:<br><pre>$response</pre>");
}

echo "<h1>Liste des étudiants</h1>";

foreach ($students as $student) {
    echo $student['prenom'] . " - " . $student['age'] . " ans<br>";
}

?>