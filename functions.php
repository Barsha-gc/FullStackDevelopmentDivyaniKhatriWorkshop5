<?php

// ===============================
// FORMAT STUDENT NAME
// ===============================
function formatName($name)
{
    return ucwords(strtolower(trim($name)));
}

// ===============================
// VALIDATE EMAIL
// ===============================
function validateEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// ===============================
// CLEAN SKILLS INPUT
// ===============================
function cleanSkills($skills)
{
    $skillsArray = explode(",", $skills);
    return array_map('trim', $skillsArray);
}

// ===============================
// SAVE STUDENT TO FILE
// ===============================
function saveStudent($name, $email, $skillsArray)
{
    $file = "students.txt";
    $skills = implode(",", $skillsArray);
    $data = $name . "|" . $email . "|" . $skills . PHP_EOL;
    file_put_contents($file, $data, FILE_APPEND);
}

// ===============================
// UPLOAD PORTFOLIO FILE
// ===============================
function uploadPortfolioFile($file)
{
    if ($file['error'] !== 0) {
        throw new Exception("File upload error.");
    }

    $allowedTypes = ['pdf', 'jpg', 'jpeg', 'png'];
    $maxSize = 2 * 1024 * 1024; // 2MB

    $fileName = $file['name'];
    $fileSize = $file['size'];
    $fileTmp  = $file['tmp_name'];

    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedTypes)) {
        throw new Exception("Only PDF, JPG, PNG files are allowed.");
    }

    if ($fileSize > $maxSize) {
        throw new Exception("File size must be under 2MB.");
    }

    $uploadDir = __DIR__ . "/uploads/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $newFileName = "portfolio_" . time() . "." . $extension;
    $destination = $uploadDir . $newFileName;

    if (!move_uploaded_file($fileTmp, $destination)) {
        throw new Exception("Failed to move uploaded file.");
    }

    return $newFileName;
}
