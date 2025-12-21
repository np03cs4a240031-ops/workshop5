<?php include 'header.php'; ?>


<h3>Students List</h3>


<?php
if (file_exists('students.txt')) {
    $lines = file('students.txt');
foreach ($lines as $line) {
    list($name, $email, $skills) = explode('|', $line);
    echo "<p><b>Name:</b> $name <br>";
    echo "<b>Email:</b> $email <br>";
    echo "<b>Skills:</b> ";
    print_r(explode(',', $skills));
    echo "</p><hr>";
}
}
?>
<br><br>
<button type="button" onclick="location.href='index.php'">Back to List</button>

<?php include 'footer.php'; ?>