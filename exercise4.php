<!DOCTYPE html><?php

if (isset($_POST['submit'])) {

    $student_name = $_POST['student_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $duration = $_POST['duration'];
    $learning_mode = $_POST['learning_mode'];
    $experience = $_POST['experience'];

    $errors = [];

    if (empty($student_name)) {
        $errors[] = "Student Name is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid Email Address.";
    }

    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        $errors[] = "Phone Number must contain exactly 10 digits.";
    }

    if (empty($course)) {
        $errors[] = "Please select a Course Name.";
    }

    if (!is_numeric($duration) || $duration < 1 || $duration > 12) {
        $errors[] = "Course Duration must be between 1 and 12 months.";
    }

    if (empty($learning_mode)) {
        $errors[] = "Please select Learning Mode.";
    }

    if (empty($experience)) {
        $errors[] = "Please select Previous Experience.";
    }
}
?>
<html>
<head>
    <title>Online Course Enrollment</title>
<link rel="stylesheet" href="style.css"></head>
<body>

    <h2>Online Course Enrollment Form</h2>

    <form method="POST" action="">

        <label>Student Name:</label>
        <input type="text" name="student_name">
        <br><br>

        <label>Email Address:</label>
        <input type="email" name="email">
        <br><br>

        <label>Phone Number:</label>
        <input type="text" name="phone">
        <br><br>

        <label>Course Name:</label>
        <select name="course">
            <option value="">Select Course</option>
            <option value="PHP">PHP</option>
            <option value="Web Design">Web Design</option>
            <option value="JavaScript">JavaScript</option>
            <option value="Database">Database</option>
        </select>
        <br><br>

        <label>Course Duration (Months):</label>
        <input type="number" name="duration">
        <br><br>

        <label>Learning Mode:</label>
        <select name="learning_mode">
            <option value="">Select Mode</option>
            <option value="Online">Online</option>
            <option value="Face-to-Face">Face-to-Face</option>
        </select>
        <br><br>

        <label>Previous Experience:</label>
        <select name="experience">
            <option value="">Select Answer</option>
            <option value="Yes">Yes</option>
            <option value="No">No</option>
        </select>
        <br><br>

        <button type="submit" name="submit">Enroll Now</button>

    </form>
<?php

if (isset($_POST['submit'])) {

    if (!empty($errors)) {

        echo "<h3 style='color:red;'>Please correct these errors:</h3>";

        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }

    } else {

        echo "<h3 style='color:green;'>Course Enrollment Successful!</h3>";

        echo "Student Name: " . htmlspecialchars($student_name) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Phone: " . htmlspecialchars($phone) . "<br>";
        echo "Course: " . htmlspecialchars($course) . "<br>";
        echo "Duration: " . htmlspecialchars($duration) . " Months<br>";
        echo "Learning Mode: " . htmlspecialchars($learning_mode) . "<br>";
        echo "Previous Experience: " . htmlspecialchars($experience) . "<br>";
    }
}
?>
</body>
</html>