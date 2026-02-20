<?php

class StudentService
{
    public static function getAllStudents()
    {
        $url = API_BASE_URL . '/students.php'; 
        // Dacă e Flask, pui '/students' în loc de '/students.php'

        $response = file_get_contents($url);

        return json_decode($response, true);
    }
}

?>