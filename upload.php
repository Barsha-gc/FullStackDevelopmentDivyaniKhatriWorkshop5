<?php
session_start();

include "header.php";
include "functions.php";

// Show message once
$message = "";
if (isset($_SESSION['upload_message'])) {
    $message = $_SESSION['upload_message'];
    unset($_SESSION['upload_message']); // 🔥 remove after showing once
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $fileName = uploadPortfolioFile($_FILES["portfolio"]);
        $_SESSION['upload_message'] =
            "<p class='success'>File uploaded successfully: <strong>$fileName</strong></p>";
    } catch (Exception $e) {
        $_SESSION['upload_message'] =
            "<p class='error'>{$e->getMessage()}</p>";
    }

    // ✅ Redirect to prevent re-submit on refresh
    header("Location: upload.php");
    exit;
}
?>

<div class="container">
    <h2>Upload Portfolio</h2>

    <?= $message ?>

    <form method="post" enctype="multipart/form-data">
        <input type="file" name="portfolio" required>
        <button type="submit">Upload</button>
    </form>
</div>

<?php include "footer.php"; ?>
