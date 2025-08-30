<?php
include "db_connect.php";

// ✅ CREATE
if (isset($_POST['create'])) {
    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $years_of_experience = $_POST['years_of_experience'];
    $password = $_POST['password'];

    $hashedPass = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO mechanic (Name, specialization, years_of_experience, password) 
            VALUES ('$name', '$specialization', '$years_of_experience', '$hashedPass')";
    if ($conn->query($sql) === TRUE) {
        echo "<p class='success'>✅ Mechanic added successfully!</p>";
    } else {
        echo "<p class='error'>❌ Error: " . $conn->error . "</p>";
    }
}

// ✅ UPDATE
if (isset($_POST['update'])) {
    $mech_id = $_POST['mech_id'];
    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $years_of_experience = $_POST['years_of_experience'];

    $sql = "UPDATE mechanic 
            SET Name='$name', specialization='$specialization', years_of_experience='$years_of_experience' 
            WHERE mech_id=$mech_id";
    if ($conn->query($sql) === TRUE) {
        echo "<p class='success'>✅ Mechanic updated successfully!</p>";
    } else {
        echo "<p class='error'>❌ Error: " . $conn->error . "</p>";
    }
}

// ✅ DELETE
if (isset($_POST['delete'])) {
    $mech_id = $_POST['mech_id'];
    $sql = "DELETE FROM mechanic WHERE mech_id=$mech_id";
    if ($conn->query($sql) === TRUE) {
        echo "<p class='success'>🗑️ Mechanic deleted successfully!</p>";
    } else {
        echo "<p class='error'>❌ Error: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mechanic Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0; padding: 0;
        }
        .container {
            max-width: 900px;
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
        form input[type=password] {
            padding: 8px;
            margin: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .action-btn, input[type=submit] {
            background: #2d3e50;
            color: white;
            border: none;
            padding: 8px 12px;
            margin: 3px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        .action-btn:hover, input[type=submit]:hover {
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
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
<div class="container">
    <h2>Add Mechanic</h2>
    <form method="POST">
        Name: <input type="text" name="name" required>
        Specialization: <input type="text" name="specialization" required>
        Years of Experience: <input type="number" name="years_of_experience" required>
        Password: <input type="password" name="password" required>
        <input type="submit" name="create" value="Add Mechanic">
    </form>

    <h2>Mechanics List</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Specialization</th>
            <th>Experience (Years)</th>
            <th>Actions</th>
        </tr>
        <?php
        $sql = "SELECT * FROM mechanic";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['mech_id']}</td>
                    <td>{$row['Name']}</td>
                    <td>{$row['specialization']}</td>
                    <td>{$row['years_of_experience']}</td>
                    <td>
                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='mech_id' value='{$row['mech_id']}'>
                            <input type='text' name='name' placeholder='New Name' required>
                            <input type='text' name='specialization' placeholder='New Specialization' required>
                            <input type='number' name='years_of_experience' placeholder='Years' required>
                            <input type='submit' name='update' value='Update' class='action-btn'>
                        </form>

                        <form method='POST' style='display:inline;'>
                            <input type='hidden' name='mech_id' value='{$row['mech_id']}'>
                            <input type='submit' name='delete' value='Delete' class='action-btn'>
                        </form>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No mechanics found.</td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
