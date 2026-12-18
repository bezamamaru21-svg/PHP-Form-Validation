<!DOCTYPE html><?php

if (isset($_POST['submit'])) {

    $fullname = $_POST['fullname'];
    $student_id = $_POST['student_id'];
    $dob = $_POST['dob'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $department = $_POST['department'];
    $cgpa = $_POST['cgpa'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $terms = isset($_POST['terms']) ? $_POST['terms'] : "";

    $errors = [];

    // Full Name
    if (empty($fullname)) {
        $errors[] = "Full Name is required.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $fullname)) {
        $errors[] = "Full Name must contain only letters and spaces.";
    }

    // Student ID
    if (empty($student_id)) {
        $errors[] = "Student ID is required.";
    }

    // Date of Birth
    $birthDate = DateTime::createFromFormat('Y-m-d', $dob);
    $today = new DateTime();

    if (empty($dob) || !$birthDate || $birthDate->format('Y-m-d') != $dob) {
        $errors[] = "Please enter a valid Date of Birth.";
    } elseif ($birthDate > $today) {
        $errors[] = "Date of Birth cannot be in the future.";
    } elseif ($birthDate->diff($today)->y < 16) {
        $errors[] = "You must be at least 16 years old.";
    }

    // Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid Email Address.";
    }

    // Phone
    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        $errors[] = "Phone must contain exactly 10 digits.";
    }

    // Gender
    if (empty($gender)) {
        $errors[] = "Please select Gender.";
    }

    // Department
    if (empty($department)) {
        $errors[] = "Please select Department.";
    }

    // CGPA
    if (!is_numeric($cgpa) || $cgpa < 0 || $cgpa > 4) {
        $errors[] = "CGPA must be between 0 and 4.";
    }

    // Username
    if (empty($username)) {
        $errors[] = "Username is required.";
    } elseif (strlen($username) < 5) {
        $errors[] = "Username must contain at least 5 characters.";
    }

    // Password
    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 8 ||
              !preg_match("/[A-Z]/", $password) ||
              !preg_match("/[a-z]/", $password) ||
              !preg_match("/[0-9]/", $password) ||
              !preg_match("/[^a-zA-Z0-9]/", $password)) {
        $errors[] = "Password must contain at least 8 characters, uppercase, lowercase, number and special character.";
    }

    // Confirm Password
    if ($password != $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // Terms
    if (empty($terms)) {
        $errors[] = "You must accept Terms and Conditions.";
    }

}

?>
<html>
<head>
    <title>University Student Application</title>
<link rel="stylesheet" href="style.css"></head>
<body>

    <h2>University Student Application Form</h2>

    <form method="POST" action="">

        <label>Full Name:</label>
        <input type="text" name="fullname">
        <br><br>

        <label>Student ID:</label>
        <input type="text" name="student_id">
        <br><br>

        <label>Date of Birth:</label>
        <input type="date" name="dob">
        <br><br>

        <label>Email:</label>
        <input type="email" name="email">
        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone">
        <br><br>

        <label>Gender:</label>
        <select name="gender">
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
        <br><br>

        <label>Department:</label>
        <select name="department">
            <option value="">Select Department</option>
            <option value="Software Engineering">Software Engineering</option>
            <option value="Computer Science">Computer Science</option>
            <option value="Information Technology">Information Technology</option>
        </select>
        <br><br>

        <label>CGPA:</label>
        <input type="number" step="0.01" name="cgpa">
        <br><br>

        <label>Username:</label>
        <input type="text" name="username">
        <br><br>

        <label>Password:</label>
        <input type="password" name="password">
        <br><br>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password">
        <br><br>

        <input type="checkbox" name="terms" value="accepted">
        I accept the Terms and Conditions.
        <br><br>

        <button type="submit" name="submit">Apply Now</button>

    </form>
<?php

if (isset($_POST['submit'])) {

    if (!empty($errors)) {

        echo "<h3 style='color:red;'>Application Failed! Please correct these errors:</h3>";

        foreach ($errors as $error) {
            echo "<p style='color:red;'>" . htmlspecialchars($error) . "</p>";
        }

    } else {

        echo "<h2 style='color:green;'>Application Submitted Successfully!</h2>";

        echo "<h3>Student Application Summary</h3>";

        echo "Full Name: " . htmlspecialchars($fullname) . "<br>";
        echo "Student ID: " . htmlspecialchars($student_id) . "<br>";
        echo "Date of Birth: " . htmlspecialchars($dob) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Phone: " . htmlspecialchars($phone) . "<br>";
        echo "Gender: " . htmlspecialchars($gender) . "<br>";
        echo "Department: " . htmlspecialchars($department) . "<br>";
        echo "CGPA: " . htmlspecialchars($cgpa) . "<br>";
        echo "Username: " . htmlspecialchars($username) . "<br>";

        echo "<p>Your application has been received successfully.</p>";

    }
}

?>
</body>
</html>