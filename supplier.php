<?php
include 'db.php';
// supplier.php - List, Add, Edit, Delete Suppliers
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Suppliers</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Suppliers</h2>
    <a href="index.php">Back to Dashboard</a>
    <table border="1" width="100%">
        <tr>
            <th>ID</th><th>Name</th><th>Address</th><th>Phone</th><th>Actions</th>
        </tr>
        <?php
        $stmt = $pdo->query('SELECT * FROM supplier');
        while ($row = $stmt->fetch()) {
            echo "<tr><td>{$row['Supplier_ID']}</td><td>{$row['Supplier_Name']}</td><td>{$row['Address']}</td><td>{$row['Phone']}</td><td><a href='edit_supplier.php?id={$row['Supplier_ID']}'>Edit</a> | <a href='delete_supplier.php?id={$row['Supplier_ID']}'>Delete</a></td></tr>";
        }
        ?>
    </table>
    <h3>Add Supplier</h3>
    <form method="post" action="add_supplier.php">
        <input type="text" name="name" placeholder="Name" required>
        <input type="text" name="address" placeholder="Address" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <button type="submit">Add</button>
    </form>
</div>
</body>
</html>