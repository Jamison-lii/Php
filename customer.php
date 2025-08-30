<?php
include 'db_connect.php';

// ✅ CREATE
if (isset($_POST['create'])) {
    $name = $_POST['name']; 
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // hash password

    $sql = "INSERT INTO customers (name, contact, address, password)
            VALUES ('$name', '$contact', '$address', '$password')";
    if ($conn->query($sql) === TRUE) {
        $success = "Customer added successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// ✅ UPDATE
if (isset($_POST['update'])) {
    $customer_id = $_POST['customer_id'];
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];

    // Update password only if provided
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE customers 
                SET name='$name', contact='$contact', address='$address', password='$password'
                WHERE customer_id=$customer_id";
    } else {
        $sql = "UPDATE customers 
                SET name='$name', contact='$contact', address='$address'
                WHERE customer_id=$customer_id";
    }

    if ($conn->query($sql) === TRUE) {
        $success = "Customer updated successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// ✅ DELETE
if (isset($_POST['delete'])) {
    $customer_id = (int)$_POST['customer_id'];
    $sql = "DELETE FROM customers WHERE customer_id=$customer_id";
    if ($conn->query($sql) === TRUE) {
        $success = "Customer deleted successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; margin:0; padding:0; }
        .container { max-width: 1000px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 6px 15px rgba(0,0,0,0.1);}
        h1, h2 { color: #2d3e50; }
        form input[type=text], form input[type=number], form input[type=password] { padding:8px; margin:5px; border:1px solid #ccc; border-radius:5px; }
        input[type=submit], .action-btn { background:#2d3e50; color:white; border:none; padding:8px 12px; margin:3px; border-radius:5px; cursor:pointer; font-weight:bold; }
        input[type=submit]:hover, .action-btn:hover { background:#1b2838; }
        table { border-collapse:collapse; width:100%; margin-top:20px; }
        th, td { border:1px solid #ccc; padding:10px; text-align:left; }
        th { background:#2d3e50; color:white; }
        tr:nth-child(even) { background:#f9f9f9; }
        .success { color:green; margin-bottom:10px; }
        .error { color:red; margin-bottom:10px; }
        form { margin:0; }
    </style>
</head>
<body>
<div class="container">
    <h1>Customer Dashboard</h1>

    <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <h2>Add Customer</h2>
    <form method="POST">
        Name: <input type="text" name="name" required>
        Contact: <input type="number" name="contact" required>
        Address: <input type="text" name="address" required>
        Password: <input type="password" name="password" required>
        <input type="submit" name="create" value="Add Customer">
    </form>

    <h2>Existing Customers</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Contact</th>
            <th>Address</th>
            <th>Actions</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM customers");
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['customer_id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['contact']}</td>
                    <td>{$row['address']}</td>
                    <td>
                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='customer_id' value='{$row['customer_id']}'>
                            <input type='text' name='name' placeholder='Name' required>
                            <input type='number' name='contact' placeholder='Contact' required>
                            <input type='text' name='address' placeholder='Address' required>
                            <input type='password' name='password' placeholder='New Password (optional)'>
                            <input type='submit' name='update' value='Update' class='action-btn'>
                        </form>

                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='customer_id' value='{$row['customer_id']}'>
                            <input type='submit' name='delete' value='Delete' class='action-btn'>
                        </form>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No customers found.</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
