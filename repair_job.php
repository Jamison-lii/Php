<?php
include "db_connect.php"; // Make sure this path is correct

// 1️⃣ Handle Create
if (isset($_POST['create'])) {
    $vehicle_id = $_POST['vehicle_id']; 
    $mech_id = $_POST['mech_id'];
    $problem_description = $_POST['problem_description'];
    $cost = $_POST['cost'];
    $repair_date = $_POST['repair_date'];

    $sql = "INSERT INTO repair_job (vehicle_id, mech_id, problem_description, cost, repair_date)
            VALUES ($vehicle_id, $mech_id, '$problem_description', $cost, '$repair_date')";
    if ($conn->query($sql) === TRUE) {
        $success = "Repair job added successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// 2️⃣ Handle Update
if (isset($_POST['update'])) {
    $rep_id = $_POST['rep_id'];
    $problem_description = $_POST['problem_description'];
    $cost = $_POST['cost'];

    $sql = "UPDATE repair_job 
            SET problem_description='$problem_description', cost=$cost
            WHERE rep_id=$rep_id";
    if ($conn->query($sql) === TRUE) {
        $success = "Repair job updated successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// 3️⃣ Handle Delete
if (isset($_POST['delete'])) {
    $rep_id = $_POST['rep_id'];
    $sql = "DELETE FROM repair_job WHERE rep_id=$rep_id"; 
    if ($conn->query($sql) === TRUE) {
        $success = "Repair job deleted successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Repair Job Dashboard</title>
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
        h2 {
            margin-top: 30px;
        }
        form input[type=text],
        form input[type=number],
        form input[type=date] {
            padding: 8px;
            margin: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 180px;
        }
        input[type=submit], .action-btn {
            background: #2d3e50;
            color: white;
            border: none;
            padding: 6px 12px;
            margin: 3px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        input[type=submit]:hover, .action-btn:hover {
            background: #1b2838;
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
        .success { color: green; margin: 10px 0; }
        .error { color: red; margin: 10px 0; }
        form { margin: 0; }
    </style>
</head>
<body>
<div class="container">
    <h1>Repair Job Dashboard</h1>

    <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <h2>Add Repair Job</h2>
    <form method="POST">
        Vehicle ID: <input type="number" name="vehicle_id" required>
        Mechanic ID: <input type="number" name="mech_id" required>
        Problem Description: <input type="text" name="problem_description" required>
        Cost: <input type="number" name="cost" required>
        Repair Date: <input type="date" name="repair_date" required>
        <input type="submit" name="create" value="Add Job">
    </form>

    <h2>Existing Repair Jobs</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Vehicle ID</th>
            <th>Mechanic ID</th>
            <th>Description</th>
            <th>Cost</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM repair_job");
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                ?>
                <tr>
                    <td><?php echo $row['rep_id']; ?></td>
                    <td><?php echo $row['vehicle_id']; ?></td>
                    <td><?php echo $row['mech_id']; ?></td>
                    <td><?php echo $row['problem_description']; ?></td>
                    <td><?php echo $row['cost']; ?></td>
                    <td><?php echo $row['repair_date']; ?></td>
                    <td>
                        <!-- Update form -->
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="rep_id" value="<?php echo $row['rep_id']; ?>">
                            <input type="text" name="problem_description" placeholder="New Description" required>
                            <input type="number" name="cost" placeholder="New Cost" required>
                            <input type="submit" name="update" value="Update" class="action-btn">
                        </form>

                        <!-- Delete form -->
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="rep_id" value="<?php echo $row['rep_id']; ?>">
                            <input type="submit" name="delete" value="Delete" class="action-btn">
                        </form>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='7'>No repair jobs found.</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
