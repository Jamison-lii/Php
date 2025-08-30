<?php
include "db_connect.php";

// ✅ CREATE
if (isset($_POST['create'])) {
    $customer_id = $_POST['customer_id'];
    $model = $_POST['model'];
    $state = $_POST['state'];
    $plate_number = $_POST['plate_number'];
    $date_brought_in = $_POST['date_brought_in'];

    $sql = "INSERT INTO vehicle (customer_id, model, state, plate_number, date_brought_in) 
            VALUES ('$customer_id', '$model', '$state', '$plate_number', '$date_brought_in')";
    if ($conn->query($sql) === TRUE) {
        $success = "Vehicle added successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// ✅ UPDATE
if (isset($_POST['update'])) {
    $vehicle_id = $_POST['vehicle_id'];
    $customer_id = $_POST['customer_id'];
    $model = $_POST['model'];
    $state = $_POST['state'];
    $plate_number = $_POST['plate_number'];
    $date_brought_in = $_POST['date_brought_in'];

    $sql = "UPDATE vehicle 
            SET customer_id='$customer_id', model='$model', state='$state', 
                plate_number='$plate_number', date_brought_in='$date_brought_in'
            WHERE vehicle_id=$vehicle_id";
    if ($conn->query($sql) === TRUE) {
        $success = "Vehicle updated successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// ✅ DELETE
if (isset($_POST['delete'])) {
    $vehicle_id = $_POST['vehicle_id'];
    $sql = "DELETE FROM vehicle WHERE vehicle_id=$vehicle_id";
    if ($conn->query($sql) === TRUE) {
        $success = "Vehicle deleted successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vehicle Management</title>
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
        h2 {
            color: #2d3e50;
            margin-bottom: 20px;
        }
        form input[type=text],
        form input[type=number],
        form input[type=date],
        form select {
            padding: 8px;
            margin: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        input[type=submit], .action-btn {
            background: #2d3e50;
            color: white;
            border: none;
            padding: 8px 12px;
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
            text-align: left;
        }
        th {
            background: #2d3e50;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .success {
            color: green;
            margin-bottom: 10px;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Add Vehicle</h2>

    <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        Customer ID: <input type="number" name="customer_id" required>
        Model: <input type="text" name="model" required>
        State: 
        <select name="state" required>
            <option value="Repaired">Repaired</option>
            <option value="Repairing">Repairing</option>
            <option value="New">New</option>
        </select>
        Plate Number: <input type="text" name="plate_number" required>
        Date Brought In: <input type="date" name="date_brought_in" required>
        <input type="submit" name="create" value="Add Vehicle">
    </form>

    <h2>Vehicles List</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Customer ID</th>
            <th>Model</th>
            <th>State</th>
            <th>Plate Number</th>
            <th>Date Brought In</th>
            <th>Actions</th>
        </tr>
        <?php
        $sql = "SELECT * FROM vehicle";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['vehicle_id']}</td>
                    <td>{$row['customer_id']}</td>
                    <td>{$row['model']}</td>
                    <td>{$row['state']}</td>
                    <td>{$row['plate_number']}</td>
                    <td>{$row['date_brought_in']}</td>
                    <td>
                        <!-- Update form -->
                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='vehicle_id' value='{$row['vehicle_id']}'>
                            <input type='number' name='customer_id' placeholder='Customer ID' required>
                            <input type='text' name='model' placeholder='Model' required>
                            <select name='state' required>
                                <option value='Repaired'>Repaired</option>
                                <option value='Repairing'>Repairing</option>
                                <option value='New'>New</option>
                            </select>
                            <input type='text' name='plate_number' placeholder='Plate Number' required>
                            <input type='date' name='date_brought_in' required>
                            <input type='submit' name='update' value='Update' class='action-btn'>
                        </form>

                        <!-- Delete form -->
                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='vehicle_id' value='{$row['vehicle_id']}'>
                            <input type='submit' name='delete' value='Delete' class='action-btn'>
                        </form>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No vehicles found.</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
