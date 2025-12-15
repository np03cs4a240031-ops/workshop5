<?php
include 'header.php';
include 'functions.php';


$error = $success = "";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
    uploadPortfolioFile($_FILES['portfolio']);
    $success = "File uploaded successfully";
} catch (Exception $e) {
    $error = $e->getMessage();
}
}
?>


<h3>Upload Portfolio</h3>
<p class="error"><?= $error ?></p>
<p class="success"><?= $success ?></p>


<form method="post" enctype="multipart/form-data">
Select File: <input type="file" name="portfolio"><br><br>
<button type="submit">Upload</button>
</form>


<?php include 'footer.php'; ?>