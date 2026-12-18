<!DOCTYPE html><?php

if (isset($_POST['register'])) {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    $errors = [];

    if (empty($username)) {
        $errors[] = "Username is required.";
    } elseif (strlen($username) < 5) {
        $errors[] = "Username must contain at least 5 characters.";
    } elseif (preg_match("/\s/", $username)) {
        $errors[] = "Username must not contain spaces.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password must contain at least 8 characters.";
    } elseif (!preg_match("/[A-Z]/", $password) ||
              !preg_match("/[a-z]/", $password) ||
              !preg_match("/[0-9]/", $password) ||
              !preg_match("/[^a-zA-Z0-9]/", $password)) {
        $errors[] = "Password must contain uppercase, lowercase, number and special character.";
    }

    if ($password != $confirm_password) {
        $errors[] = "Passwords do not match.";
    }
}
?>
<html>
<head>
    <title>User Account Registration</title>
<link rel="stylesheet" href="style.css"></head>
<body>

    <h2>User Account Registration Form</h2>

    <form method="POST" action="">

        <label>Username:</label>
        <input type="text" name="username">
        <br><br>

        <label>Email:</label>
        <input type="email" name="email">
        <br><br>

        <label>Password:</label>
        <input type="password" name="password">
        <br><br>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password">
        <br><br>

        <button type="submit" name="register">Register</button>

    </form>
<?php

if (isset($_POST['register'])) {

    if (!empty($errors)) {

        echo "<h3 style='color:red;'>Registration Failed!</h3>";

        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }

    } else {

        echo "<h3 style='color:green;'>Registration Successful!</h3>";

        echo "Username: " . htmlspecialchars($username) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";

        echo "Your account has been registered successfully.";
    }
}

?>
</body>
</html>