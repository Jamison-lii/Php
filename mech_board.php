<?php
session_start();
include 'db_connect.php';

// Make sure the mechanic is logged in
if (!isset($_SESSION['mech_id'])) {
    header("Location: login.php"); // redirect if not logged in
    exit();
}

$mech_id = $_SESSION['mech_id'];

// 1️⃣ Handle status update
if (isset($_POST['update_status'])) {
    $rep_id = $_POST['rep_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE repair_job SET status=? WHERE rep_id=? AND mech_id=?");
    $stmt->bind_param("sii", $status, $rep_id, $mech_id);
    $stmt->execute();
}

// 2️⃣ Fetch repair jobs assigned to this mechanic
$sql = "SELECT r.*, v.model AS vehicle_model, v.plate_number
        FROM repair_job r
        JOIN vehicle v ON r.vehicle_id = v.vehicle_id
        WHERE r.mech_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $mech_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mechanic Dashboard</title>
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
        h1 {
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
            text-align: center;
        }
        th {
            background: #2d3e50;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        select, input[type=submit] {
            padding: 6px 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            cursor: pointer;
        }
        input[type=submit] {
            background: #2d3e50;
            color: white;
            border: none;
            font-weight: bold;
        }
        input[type=submit]:hover, select:hover {
            background: #1b2838;
            color: white;
        }
        form { margin: 0; }
    </style>
</head>
<body>
<div class="container">
    <h1>My Repair Jobs</h1>
    <table>
        <tr>
            <th>Repair ID</th>
            <th>Vehicle</th>
            <th>Plate Number</th>
            <th>Description</th>
            <th>Cost</th>
            <th>Repair Date</th>
            <th>Status</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['rep_id']}</td>
                        <td>{$row['vehicle_model']}</td>
                        <td>{$row['plate_number']}</td>
                        <td>{$row['problem_description']}</td>
                        <td>{$row['cost']}</td>
                        <td>{$row['repair_date']}</td>
                        <td>
                            <form method='POST'>
                                <input type='hidden' name='rep_id' value='{$row['rep_id']}'>
                                <select name='status'>
                                    <option value='Pending' ".($row['status']=='Pending'?'selected':'').">Pending</option>
                                    <option value='Repairing' ".($row['status']=='Repairing'?'selected':'').">Repairing</option>
                                    <option value='Completed' ".($row['status']=='Completed'?'selected':'').">Completed</option>
                                </select>
                                <input type='submit' name='update_status' value='Update'>
                            </form>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No repair jobs assigned to you.</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
