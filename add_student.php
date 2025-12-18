<?php
require_once __DIR__ . "/functions.php";
include "header.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $name   = formatName($_POST["name"]);
        $email  = $_POST["email"];
        $skills = $_POST["skills"];

        if (!validateEmail($email)) {
            throw new Exception("Invalid email format.");
        }

        $skillsArray = cleanSkills($skills);
        saveStudent($name, $email, $skillsArray);

        $message = "<p class='success'>Student added successfully!</p>";
    } catch (Exception $e) {
        $message = "<p class='error'>{$e->getMessage()}</p>";
    }
}
?>

<div class="container">
    <h2>Add Student</h2>
    <?= $message ?>

    <form method="post">
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Skills (comma separated)</label>
        <input type="text" name="skills" required>

        <button type="submit">Save Student</button>
    </form>
</div>

<?php include "footer.php"; ?>
