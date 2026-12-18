<!DOCTYPE html><?php

if (isset($_POST['submit'])) {

    $student_name = $_POST['student_name'];
    $student_id = $_POST['student_id'];
    $assignment = $_POST['assignment'];
    $midterm = $_POST['midterm'];
    $final = $_POST['final'];

    $errors = [];

    if (empty($student_name)) {
        $errors[] = "Student Name is required.";
    }

    if (empty($student_id)) {
        $errors[] = "Student ID is required.";
    }

    if (!is_numeric($assignment) || $assignment < 0 || $assignment > 20) {
        $errors[] = "Assignment Mark must be between 0 and 20.";
    }

    if (!is_numeric($midterm) || $midterm < 0 || $midterm > 30) {
        $errors[] = "Midterm Mark must be between 0 and 30.";
    }

    if (!is_numeric($final) || $final < 0 || $final > 50) {
        $errors[] = "Final Mark must be between 0 and 50.";
    }

    if (empty($errors)) {

        $total = $assignment + $midterm + $final;

        if ($total >= 90) {
            $grade = "A+";
        } elseif ($total >= 85) {
            $grade = "A";
        } elseif ($total >= 75) {
            $grade = "B";
        } elseif ($total >= 60) {
            $grade = "C";
        } elseif ($total >= 50) {
            $grade = "D";
        } else {
            $grade = "F";
        }
    }
}

?>
<html>
<head>
    <title>Student Grade Evaluation</title>
<link rel="stylesheet" href="style.css"></head>
<body>

    <h2>University Student Grade Evaluation</h2>

    <form method="POST" action="">

        <label>Student Name:</label>
        <input type="text" name="student_name">
        <br><br>

        <label>Student ID:</label>
        <input type="text" name="student_id">
        <br><br>

        <label>Assignment Mark (out of 20):</label>
        <input type="number" name="assignment">
        <br><br>

        <label>Midterm Exam Mark (out of 30):</label>
        <input type="number" name="midterm">
        <br><br>

        <label>Final Exam Mark (out of 50):</label>
        <input type="number" name="final">
        <br><br>

        <button type="submit" name="submit">Calculate Grade</button>

    </form>
<?php

if (isset($_POST['submit'])) {

    if (!empty($errors)) {

        echo "<h3 style='color:red;'>Please correct these errors:</h3>";

        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }

    } else {

        echo "<h3 style='color:green;'>Grade Evaluation Successful!</h3>";

        echo "Student Name: " . htmlspecialchars($student_name) . "<br>";
        echo "Student ID: " . htmlspecialchars($student_id) . "<br>";
        echo "Assignment Mark: " . htmlspecialchars($assignment) . "<br>";
        echo "Midterm Mark: " . htmlspecialchars($midterm) . "<br>";
        echo "Final Mark: " . htmlspecialchars($final) . "<br>";
        echo "Total Mark: " . $total . "/100<br>";
        echo "Grade: " . $grade . "<br>";

    }
}

?>
</body>
</html>