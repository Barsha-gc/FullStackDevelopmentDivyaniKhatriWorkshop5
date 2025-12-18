<?php include "header.php"; ?>

<div class="container">
    <h2>Student List</h2>

    <?php
    if (!file_exists("students.txt") || filesize("students.txt") == 0) {
        echo "<p>No students added yet.</p>";
    } else {
        $lines = file("students.txt", FILE_IGNORE_NEW_LINES);

        foreach ($lines as $line) {

            // Skip invalid or empty lines
            if (substr_count($line, "|") < 2) {
                continue;
            }

            list($name, $email, $skills) = explode("|", $line);
            $skillsArray = explode(",", $skills);

            echo "<div class='student-card'>";
            echo "<strong>Name:</strong> $name<br>";
            echo "<strong>Email:</strong> $email<br>";
            echo "<strong>Skills:</strong><ul>";

            foreach ($skillsArray as $skill) {
                echo "<li>" . trim($skill) . "</li>";
            }

            echo "</ul></div>";
        }
    }
    ?>
</div>

<?php include "footer.php"; ?>
