<?php
header('Content-Type: application/json; charset=utf-8');

$students = [
    ["id" => 1, "prenom" => "Youcef", "age" => 21],
    ["id" => 2, "prenom" => "Samir", "age" => 41],
];

echo json_encode($students);

?>