<?php
include "header.php";

function formatName($name) {
    return ucwords(trim($name));
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function cleanSkills($string) {
    return array_map("trim", explode(",", $string));
}

function saveStudent($name, $email, $skillsArray) {
    $skills = implode(" | ", $skillsArray);
    file_put_contents("students.txt", "$name,$email,$skills\n", FILE_APPEND);
}

$error = $success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $name = formatName($_POST["name"]);
        $email = $_POST["email"];
        $skills = $_POST["skills"];

        if (!$name || !$email || !$skills) {
            throw new Exception("All fields are required.");
        }

        if (!validateEmail($email)) {
            throw new Exception("Invalid email format.");
        }

        saveStudent($name, $email, cleanSkills($skills));
        $success = "Student added successfully.";
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<h2>Add Student Information</h2>

<?php if ($error) echo "<div class='error'>$error</div>"; ?>
<?php if ($success) echo "<div class='success'>$success</div>"; ?>

<form method="post">
    <label>Name</label>
    <input type="text" name="name">

    <label>Email</label>
    <input type="text" name="email">

    <label>Skills (comma separated)</label>
    <input type="text" name="skills">

    <button type="submit">Save Student</button>
</form>

<?php include "footer.php"; ?>
