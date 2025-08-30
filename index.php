<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mechanic Repair System</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <div class="container">
      <h1>Mechanic Repair System</h1>
      <p>Effortlessly manage customers, vehicles, mechanics, and repair jobs.</p>
    </div>
  </header>

  <main class="container">
  <section class="login-options">
    <!-- Staff Card -->
    <div class="card">
      <h2>Workshop Staff</h2>
      <p>Login to manage customers, mechanics, vehicles, and repair jobs.</p>
      <a href="login.php?role=staff" class="btn">Staff Login</a>
    </div>

    <!-- Mechanic Card -->
    <div class="card">
      <h2>Mechanic</h2>
      <p>Login to view and update your assigned repair jobs.</p>
      <a href="login.php?role=mechanic" class="btn">Mechanic Login</a>
    </div>

    <!-- Customer Card -->
    <div class="card">
      <h2>Customer</h2>
      <p>Login to view the status of your repair jobs.</p>
      <a href="login.php?role=customer" class="btn">Customer Login</a>
    </div>
  </section>
</main>

  <footer>
    <p>&copy; <?php echo date("Y"); ?> Mechanic Repair System. All Rights Reserved.</p>
  </footer>
</body>
</html>
