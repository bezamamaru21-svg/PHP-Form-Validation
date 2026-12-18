<!DOCTYPE html><?php

if (isset($_POST['submit'])) {

    $employee_name = $_POST['employee_name'];
    $employee_id = $_POST['employee_id'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $salary = $_POST['salary'];
    $employment_type = $_POST['employment_type'];

    $errors = [];

    if (empty($employee_name)) {
        $errors[] = "Employee Name is required.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $employee_name)) {
        $errors[] = "Employee Name must contain only letters and spaces.";
    }

    if (empty($employee_id)) {
        $errors[] = "Employee ID is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid Email Address.";
    }

    if (!is_numeric($age) || $age < 18 || $age > 65) {
        $errors[] = "Age must be between 18 and 65.";
    }

    if (!is_numeric($salary) || $salary <= 0) {
        $errors[] = "Monthly Salary must be a positive number.";
    }

    if (empty($employment_type)) {
        $errors[] = "Please select Employment Type.";
    }
}
?>
<html>
<head>
    <title>Employee Information Form</title>
<link rel="stylesheet" href="style.css"></head>
<body>

    <h2>Employee Information Form</h2>

    <form method="POST" action="">

        <label>Employee Name:</label>
        <input type="text" name="employee_name">
        <br><br>

        <label>Employee ID:</label>
        <input type="text" name="employee_id">
        <br><br>

        <label>Email Address:</label>
        <input type="email" name="email">
        <br><br>

        <label>Age:</label>
        <input type="number" name="age">
        <br><br>

        <label>Monthly Salary:</label>
        <input type="number" name="salary">
        <br><br>

        <label>Employment Type:</label>
        <select name="employment_type">
            <option value="">Select Type</option>
            <option value="Permanent">Permanent</option>
            <option value="Contract">Contract</option>
            <option value="Temporary">Temporary</option>
        </select>
        <br><br>

        <button type="submit" name="submit">Submit</button>

    </form>
<?php

if (isset($_POST['submit'])) {

    if (!empty($errors)) {

        echo "<h3 style='color:red;'>Please correct these errors:</h3>";

        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }

    } else {

        echo "<h3 style='color:green;'>Employee Information Submitted Successfully!</h3>";

        echo "Employee Name: " . htmlspecialchars($employee_name) . "<br>";
        echo "Employee ID: " . htmlspecialchars($employee_id) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Age: " . htmlspecialchars($age) . "<br>";
        echo "Monthly Salary: " . htmlspecialchars($salary) . "<br>";
        echo "Employment Type: " . htmlspecialchars($employment_type) . "<br>";
    }
}
?>
</body>
</html>