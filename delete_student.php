<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $index = $_POST["delete_index"];
    $lines = file("students.txt");

    unset($lines[$index]);
    file_put_contents("students.txt", implode("", $lines));
}

header("Location: students.php");
exit;
