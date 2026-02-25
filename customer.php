<?php
include 'db.php';
// customer.php - List, Add, Edit, Delete Customers
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customers</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Customers</h2>
    <a href="index.php">Back to Dashboard</a>
    <table border="1" width="100%">
        <tr>
            <th>ID</th><th>Name</th><th>Phone</th><th>Address</th><th>Actions</th>
        </tr>
        <?php
        $stmt = $pdo->query('SELECT * FROM customer');
        while ($row = $stmt->fetch()) {
            echo "<tr><td>{$row['Customer_ID']}</td><td>{$row['Customer_Name']}</td><td>{$row['Phone']}</td><td>{$row['Address']}</td><td><a href='edit_customer.php?id={$row['Customer_ID']}'>Edit</a> | <a href='delete_customer.php?id={$row['Customer_ID']}'>Delete</a></td></tr>";
        }
        ?>
    </table>
    <h3>Add Customer</h3>
    <form method="post" action="add_customer.php">
        <input type="text" name="name" placeholder="Name" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <input type="text" name="address" placeholder="Address" required>
        <button type="submit">Add</button>
    </form>
</div>
</body>
</html>