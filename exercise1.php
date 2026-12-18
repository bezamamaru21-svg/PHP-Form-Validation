
<!DOCTYPE html><?php

if (isset($_POST['submit'])) {

    $fullname = $_POST['fullname'];
    $studentid = $_POST['studentid'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = isset($_POST['gender']) ? $_POST['gender'] : "";
    $department = $_POST['department'];
    $year = $_POST['year'];

    $errors = [];

    if (empty($fullname)) {
        $errors[] = "Full Name is required.";
    }

    if (empty($studentid)) {
        $errors[] = "Student ID is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid Email Address.";
    }

    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        $errors[] = "Phone must be exactly 10 digits.";
    }

    if (empty($gender)) {
        $errors[] = "Please select Gender.";
    }

    if (empty($department)) {
        $errors[] = "Please select Department.";
    }

    if (!is_numeric($year) || $year < 1 || $year > 5) {
        $errors[] = "Year must be between 1 and 5.";
    }
}
?>
<html>
<head>
    <title>Student Registration Form</title>
<link rel="stylesheet" href="style.css"></head>
<body>

    <h2>Student Registration System</h2>
    <form method="POST" action="">

        <label>Full Name:</label>
        <input type="text" name="fullname">
        <br><br>

        <label>Student ID:</label>
        <input type="text" name="studentid">
        <br><br>

        <label>Email Address:</label>
        <input type="email" name="email">
        <br><br>

        <label>Phone Number:</label>
        <input type="text" name="phone">
        <br><br>

        <label>Gender:</label>
        <input type="radio" name="gender" value="Male"> Male
        <input type="radio" name="gender" value="Female"> Female
        <br><br>

        <label>Department:</label>
        <select name="department">
            <option value="">Select Department</option>
            <option value="Software Engineering">Software Engineering</option>
            <option value="Computer Science">Computer Science</option>
            <option value="Information Technology">Information Technology</option>
        </select>
        <br><br>

        <label>Year of Study:</label>
        <input type="number" name="year">
        <br><br>

        <button type="submit" name="submit">Register</button>

    </form>
<?php
if (isset($_POST['submit'])) {

    if (!empty($errors)) {
        echo "<h3 style='color:red;'>Please correct these errors:</h3>";

        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }

    } else {
        echo "<h3 style='color:green;'>Registration Successful!</h3>";

        echo "Full Name: " . htmlspecialchars($fullname) . "<br>";
        echo "Student ID: " . htmlspecialchars($studentid) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Phone: " . htmlspecialchars($phone) . "<br>";
        echo "Gender: " . htmlspecialchars($gender) . "<br>";
        echo "Department: " . htmlspecialchars($department) . "<br>";
        echo "Year: " . htmlspecialchars($year) . "<br>";
    }
}
?>
</body>
</html>