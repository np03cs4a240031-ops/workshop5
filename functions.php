<?php
function formatName($name) {
    return ucwords(trim($name));
}


function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}


function cleanSkills($string) {
    $skills = explode(',', $string);
    return array_map('trim', $skills);
}


function saveStudent($name, $email, $skillsArray) {
    $file = "students.txt";
    $data = $name . " | " . $email . " | " . implode(',', $skillsArray) . "\n";
    file_put_contents($file, $data, FILE_APPEND);
}


function uploadPortfolioFile($file) {
    $allowed = ['pdf','jpg','png'];
    $maxSize = 2 * 1024 * 1024;


$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));


if (!in_array($ext, $allowed)) {
    throw new Exception("Invalid file type");
}


if ($file['size'] > $maxSize) {
    throw new Exception("File too large");
}


if (!is_dir('uploads')) {
    mkdir('uploads');
}


$newName = 'portfolio_' . time() . '.' . $ext;
    move_uploaded_file($file['tmp_name'], 'uploads/' . $newName);
}
?>