<?php
include "header.php";

echo "<h2>Student Records</h2>";

if (!file_exists("students.txt")) {
    echo "<p>No student records found.</p>";
} else {
    foreach (file("students.txt") as $line) {
        list($name, $email, $skills) = explode(",", trim($line));
        $skillsArray = explode(" | ", $skills);

        echo "<div class='student'>";
        echo "<strong>Name:</strong> $name<br>";
        echo "<strong>Email:</strong> $email<br>";
        echo "<strong>Skills:</strong> ";
        print_r($skillsArray);
        echo "</div>";
    }
}

include "footer.php";
?>
