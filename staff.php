<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'staff') {
    header("Location: ../auth/login.php?role=staff");
    exit();
}
$username = $_SESSION['username'];
include 'db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Dashboard</title>
<link rel="stylesheet" href="../styles.css">
<style>
    body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f4f4f4; }
    header { background: #2d3e50; color: white; padding: 15px 20px; text-align: center; }
    nav { display: flex; justify-content: center; background: #1b2735; padding: 10px 0; }
    nav a { color: white; text-decoration: none; margin: 0 15px; font-weight: bold; transition: color 0.3s; }
    nav a:hover { color: #00c0ff; }
    .container { max-width: 1200px; margin: 40px auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    h1, h2 { color: #2d3e50; }
    .logout-btn { background: #ff4b5c; color: white; padding: 8px 15px; border: none; border-radius: 5px; float: right; cursor: pointer; }
    .logout-btn:hover { background: #e84352; }
    table { border-collapse: collapse; width: 100%; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
    th { background: #2d3e50; color: white; }
    tr:nth-child(even) { background: #f9f9f9; }
</style>
</head>
<body>
<header>
    <h2>Workshop Staff Dashboard</h2>
</header>

<nav>
    <a href="staff.php">Home</a>
    <a href="mechanic.php">Manage Mechanics</a>
    <a href="vehicle.php">Manage Vehicles</a>
    <a href="repair_job.php">Repair Jobs</a>
    <a href="customer.php">Customers</a>
    <form action="logout.php" method="POST" style="margin-left:auto; margin-right:20px;">
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</nav>

<div class="container">
    <h1>Welcome, <?php echo htmlspecialchars($username); ?> 👋</h1>
    <p>Below are all customers, their vehicles, and assigned repair jobs with mechanics.</p>

    <h2>Customer Vehicles & Repair Jobs</h2>
    <table>
        <tr>
            <th>Customer Name</th>
            <th>Contact</th>
            <th>Vehicle Model</th>
            <th>Plate Number</th>
            <th>Repair Job</th>
            <th>Cost</th>
            <th>Repair Date</th>
            <th>Assigned Mechanic</th>
        </tr>

        <?php
        // Query to get customers, their vehicles, repair jobs, and mechanics
        $sql = "
            SELECT c.name AS customer_name, c.contact, v.model AS vehicle_model, v.plate_number,
                   r.problem_description, r.cost, r.repair_date,
                   m.name AS mechanic_name
            FROM customers c
            LEFT JOIN vehicle v ON v.customer_id = c.customer_id
            LEFT JOIN repair_job r ON r.vehicle_id = v.vehicle_id
            LEFT JOIN mechanic m ON m.mech_id = r.mech_id
            ORDER BY c.name, v.model, r.repair_date
        ";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['customer_name']}</td>
                    <td>{$row['contact']}</td>
                    <td>{$row['vehicle_model']}</td>
                    <td>{$row['plate_number']}</td>
                    <td>{$row['problem_description']}</td>
                    <td>{$row['cost']}</td>
                    <td>{$row['repair_date']}</td>
                    <td>{$row['mechanic_name']}</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No customers or repair jobs found.</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
