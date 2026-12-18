<!DOCTYPE html><?php

if (isset($_POST['submit'])) {

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $errors = [];

    if (empty($fullname)) {
        $errors[] = "Full Name is required.";
    } elseif (strlen($fullname) < 3) {
        $errors[] = "Full Name must contain at least 3 characters.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid Email Address.";
    }

    if (empty($subject)) {
        $errors[] = "Subject is required.";
    } elseif (strlen($subject) < 5) {
        $errors[] = "Subject must contain at least 5 characters.";
    }

    if (strlen($message) < 20 || strlen($message) > 500) {
        $errors[] = "Message must contain 20 to 500 characters.";
    }
}

?>
<html>
<head>
    <title>Contact Us Form</title>
<link rel="stylesheet" href="style.css"></head>
<body>

    <h2>Contact Us Form</h2>

    <form method="POST" action="">

        <label>Full Name:</label>
        <input type="text" name="fullname">
        <br><br>

        <label>Email Address:</label>
        <input type="email" name="email">
        <br><br>

        <label>Subject:</label>
        <input type="text" name="subject">
        <br><br>

        <label>Message:</label>
        <textarea name="message"></textarea>
        <br><br>

        <button type="submit" name="submit">Send Message</button>

    </form>
<?php

if (isset($_POST['submit'])) {

    if (!empty($errors)) {

        echo "<h3 style='color:red;'>Please correct these errors:</h3>";

        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }

    } else {

        echo "<h3 style='color:green;'>Message Sent Successfully!</h3>";

        echo "Full Name: " . htmlspecialchars($fullname) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Subject: " . htmlspecialchars($subject) . "<br>";
        echo "Message: " . htmlspecialchars($message) . "<br>";

    }
}

?>
</body>
</html>