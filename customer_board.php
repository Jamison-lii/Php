<?php
session_start();
include 'db_connect.php';

// Make sure the customer is logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php?role=customer");
    exit();
}

$customer_id = $_SESSION['customer_id'];
$customer_name = $_SESSION['username'];

// Fetch all vehicles for this customer
$vehicles_sql = "SELECT * FROM vehicle WHERE customer_id = ?";
$stmt = $conn->prepare($vehicles_sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$vehicles_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Dashboard</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f4f4;
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 1000px;
        margin: 40px auto;
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }
    h1, h2 {
        color: #2d3e50;
    }
    table {
        border-collapse: collapse;
        width: 100%;
        margin-top: 20px;
    }
    th, td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: left;
    }
    th {
        background: #2d3e50;
        color: white;
    }
    tr:nth-child(even) {
        background: #f9f9f9;
    }
</style>
</head>
<body>
<div class="container">
    <h1>Welcome, <?php echo htmlspecialchars($customer_name); ?> 👋</h1>
    <p>Here are your vehicles and their repair jobs:</p>

    <?php if ($vehicles_result->num_rows > 0): ?>
        <?php while ($vehicle = $vehicles_result->fetch_assoc()): ?>
            <h2>Vehicle: <?php echo htmlspecialchars($vehicle['model']); ?> (<?php echo $vehicle['plate_number']; ?>)</h2>
            
            <?php
            // Fetch repair jobs for this vehicle
            $rep_sql = "SELECT r.rep_id, r.problem_description, r.cost, r.repair_date, r.status,
                               m.Name AS mechanic_name
                        FROM repair_job r
                        LEFT JOIN mechanic m ON r.mech_id = m.mech_id
                        WHERE r.vehicle_id = ?";
            $rep_stmt = $conn->prepare($rep_sql);
            $rep_stmt->bind_param("i", $vehicle['vehicle_id']);
            $rep_stmt->execute();
            $rep_result = $rep_stmt->get_result();
            ?>

            <?php if ($rep_result->num_rows > 0): ?>
                <table>
                    <tr>
                        <th>Repair ID</th>
                        <th>Description</th>
                        <th>Cost</th>
                        <th>Repair Date</th>
                        <th>Status</th>
                        <th>Mechanic</th>
                    </tr>
                    <?php while ($rep = $rep_result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $rep['rep_id']; ?></td>
                            <td><?php echo htmlspecialchars($rep['problem_description']); ?></td>
                            <td><?php echo $rep['cost']; ?></td>
                            <td><?php echo $rep['repair_date']; ?></td>
                            <td><?php echo $rep['status']; ?></td>
                            <td><?php echo htmlspecialchars($rep['mechanic_name']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            <?php else: ?>
                <p>No repair jobs for this vehicle yet.</p>
            <?php endif; ?>

        <?php endwhile; ?>
    <?php else: ?>
        <p>You have no vehicles registered.</p>
    <?php endif; ?>
</div>
</body>
</html>
