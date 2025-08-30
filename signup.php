<?php
session_start();
include "db_connect.php";

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $password = trim($_POST['password']);
    $contact = trim($_POST['contact']);

    // Check if username already exists
    $stmt = $conn->prepare("SELECT staff_id FROM workshop_staff WHERE name = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $error = "Username already exists!";
    } else {
        // Hash the password
        $hashedPass = password_hash($password, PASSWORD_DEFAULT);

        // Insert new staff
        $insert = $conn->prepare("INSERT INTO workshop_staff (name, pass, contact) VALUES (?, ?, ?)");
        $insert->bind_param("sss", $name, $hashedPass, $contact);
        if ($insert->execute()) {
            $success = "Signup successful! You can now <a href='login.php'>login</a>.";
        } else {
            $error = "Error creating account. Try again!";
        }
        $insert->close();
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Workshop Staff Signup</title>
<style>
body { font-family: Arial, sans-serif; background: #f4f4f4; }
.signup-form {
    max-width: 400px; margin: 60px auto; background: white; padding: 20px;
    border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.signup-form h2 { margin-bottom: 20px; color: #2d3e50; }
.signup-form input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 6px; }
.signup-form button { width: 100%; padding: 10px; background: #2d3e50; color: white; border: none; border-radius: 6px; font-weight: bold; }
.error { color: red; margin-bottom: 10px; }
.success { color: green; margin-bottom: 10px; }
</style>
</head>
<body>
<div class="signup-form">
    <h2>Staff Signup</h2>
    <?php if ($error) echo "<p class='error'>$error</p>"; ?>
    <?php if ($success) echo "<p class='success'>$success</p>"; ?>
    <form method="POST">
        <input type="text" name="name" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="text" name="contact" placeholder="Contact Number" required>
        <button type="submit">Signup</button>
    </form>
</div>
</body>
</html>
