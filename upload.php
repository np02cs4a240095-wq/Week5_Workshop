<?php
include "header.php";

function uploadPortfolioFile($file) {
    $allowed = ["application/pdf", "image/jpeg", "image/png"];

    if ($file["error"] !== 0)
        throw new Exception("File upload error.");

    if (!in_array($file["type"], $allowed))
        throw new Exception("Only PDF, JPG, PNG allowed.");

    if ($file["size"] > 2 * 1024 * 1024)
        throw new Exception("File must be under 2MB.");

    if (!is_dir("uploads"))
        throw new Exception("Uploads folder missing.");

    $ext = pathinfo($file["name"], PATHINFO_EXTENSION);
    $newName = "portfolio_" . time() . "." . $ext;

    move_uploaded_file($file["tmp_name"], "uploads/" . $newName);
}

$error = $success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        uploadPortfolioFile($_FILES["portfolio"]);
        $success = "Portfolio uploaded successfully.";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<h2>Upload Portfolio File</h2>

<?php if ($error) echo "<div class='error'>$error</div>"; ?>
<?php if ($success) echo "<div class='success'>$success</div>"; ?>

<form method="post" enctype="multipart/form-data">
    <label>Select File</label>
    <input type="file" name="portfolio">

    <button type="submit">Upload File</button>
</form>

<?php include "footer.php"; ?>
