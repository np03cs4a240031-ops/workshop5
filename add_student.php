<?php
include 'header.php';
include 'functions.php';


$error = $success = "";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (empty($_POST['name']) || empty($_POST['email']) || empty($_POST['skills'])) {
        throw new Exception("All fields are required");
}


$name = formatName($_POST['name']);
$email = $_POST['email'];
$skills = cleanSkills($_POST['skills']);


if (!validateEmail($email)) {
    throw new Exception("Invalid email format");
}


saveStudent($name, $email, $skills);
$success = "Student saved successfully";


} catch (Exception $e) {
    $error = $e->getMessage();
}
}
?>


<h3>Add Student</h3>
<p class="error"><?= $error ?></p>
<p class="success"><?= $success ?></p>


<form method="post">
Name: <input type="text" name="name" require><br><br>
Email: <input type="text" name="email" require><br><br>
Skills: <input type="text" name="skills" require><br><br>
<button type="submit">Touch me</button>
</form>
<br><br>
<button type="button" onclick="location.href='index.php'">Back to List</button>

<?php include 'footer.php'; ?>