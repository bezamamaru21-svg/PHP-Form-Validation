<!DOCTYPE html><?php

if (isset($_POST['submit'])) {

    $customer_name = $_POST['customer_name'];
    $email = $_POST['email'];
    $product = $_POST['product'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $address = $_POST['address'];

    $errors = [];

    if (empty($customer_name)) {
        $errors[] = "Customer Name is required.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $customer_name)) {
        $errors[] = "Customer Name must contain only letters and spaces.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid Email Address.";
    }

    if (empty($product)) {
        $errors[] = "Please select a Product.";
    }

    if (!is_numeric($quantity) || $quantity <= 0 || $quantity != (int)$quantity) {
        $errors[] = "Quantity must be a positive integer.";
    }

    if (!is_numeric($price) || $price <= 0) {
        $errors[] = "Unit Price must be a positive number.";
    }

    if (strlen($address) < 10) {
        $errors[] = "Delivery Address must contain at least 10 characters.";
    }

    if (empty($errors)) {
        $total = $quantity * $price;
    }
}

?>
<html>
<head>
    <title>Product Order Form</title>
<link rel="stylesheet" href="style.css"></head>
<body>

    <h2>Product Order Form</h2>

    <form method="POST" action="">

        <label>Customer Name:</label>
        <input type="text" name="customer_name">
        <br><br>

        <label>Email Address:</label>
        <input type="email" name="email">
        <br><br>

        <label>Product Name:</label>
        <select name="product">
            <option value="">Select Product</option>
            <option value="Laptop">Laptop</option>
            <option value="Mobile Phone">Mobile Phone</option>
            <option value="Keyboard">Keyboard</option>
            <option value="Mouse">Mouse</option>
        </select>
        <br><br>

        <label>Quantity:</label>
        <input type="number" name="quantity">
        <br><br>

        <label>Unit Price:</label>
        <input type="number" name="price">
        <br><br>

        <label>Delivery Address:</label>
        <textarea name="address"></textarea>
        <br><br>

        <button type="submit" name="submit">Place Order</button>

    </form>
<?php

if (isset($_POST['submit'])) {

    if (!empty($errors)) {

        echo "<h3 style='color:red;'>Please correct these errors:</h3>";

        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }

    } else {

        echo "<h3 style='color:green;'>Order Placed Successfully!</h3>";

        echo "Customer Name: " . htmlspecialchars($customer_name) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Product: " . htmlspecialchars($product) . "<br>";
        echo "Quantity: " . htmlspecialchars($quantity) . "<br>";
        echo "Unit Price: " . htmlspecialchars($price) . "<br>";
        echo "Delivery Address: " . htmlspecialchars($address) . "<br>";
        echo "Total Price: " . number_format($total, 2) . "<br>";

    }
}

?>
</body>
</html>