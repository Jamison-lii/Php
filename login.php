<?php
session_start();
include "db_connect.php";

$role = isset($_GET['role']) ? $_GET['role'] : 'staff';
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    if ($role == 'staff') {
        // STAFF LOGIN
        $stmt = $conn->prepare("SELECT staff_id, name, pass FROM workshop_staff WHERE name = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($staff_id, $name, $hashedPass);
            $stmt->fetch();

            if (password_verify($password, $hashedPass)) {
                $_SESSION['role'] = 'staff';
                $_SESSION['staff_id'] = $staff_id;
                $_SESSION['username'] = $name;
                header("Location: staff.php");
                exit();
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "No staff account found with that username.";
        }
        $stmt->close();

    } elseif ($role == 'mechanic') {
        // MECHANIC LOGIN
        $stmt = $conn->prepare("SELECT mech_id, Name, password FROM mechanic WHERE Name = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($mech_id, $name, $hashedPass);
            $stmt->fetch();

            if (password_verify($password, $hashedPass)) {
                $_SESSION['role'] = 'mechanic';
                $_SESSION['mech_id'] = $mech_id;
                $_SESSION['username'] = $name;  
                header("Location: mech_board.php"); 
                exit();
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "No mechanic account found with that username.";
        }
        $stmt->close();

    } elseif ($role == 'customer') {
        // CUSTOMER LOGIN
        $stmt = $conn->prepare("SELECT customer_id, name, password FROM customers WHERE name = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($customer_id, $name, $hashedPass);
            $stmt->fetch();

            if (password_verify($password, $hashedPass)) {
                $_SESSION['role'] = 'customer';
                $_SESSION['customer_id'] = $customer_id;
                $_SESSION['username'] = $name;
                header("Location: customer_board.php"); // Redirect to customer dashboard
                exit();
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "No customer account found with that name.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo ucfirst($role); ?> Login</title>
  <link rel="stylesheet" href="../styles.css">
  <style>
    .login-form {
      max-width: 400px;
      margin: 60px auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .login-form h2 {
      margin-bottom: 20px;
      color: #2d3e50;
    }
    .login-form input[type="text"], 
    .login-form input[type="password"] {
      width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 6px;
    }
    .login-form button {
      width: 100%; padding: 10px; background: #2d3e50; color: white; border: none; border-radius: 6px; font-weight: bold;
    }
    .error {
      color: red; margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <div class="login-form">
    <h2><?php echo ucfirst($role); ?> Login</h2>
    <?php if ($error): ?>
      <p class="error"><?= $error ?></p>
    <?php endif; ?>
    <form method="POST">
      <input type="hidden" name="role" value="<?php echo $role; ?>">
      <input type="text" name="username" placeholder="Name" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>
