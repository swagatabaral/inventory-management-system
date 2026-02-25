<?php
include 'db.php';
// product.php - List, Add, Edit, Delete Products
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Products</h2>
    <a href="index.php">Back to Dashboard</a>
    <table border="1" width="100%">
        <tr>
            <th>ID</th><th>Name</th><th>Category</th><th>Unit Price</th><th>Stock</th><th>Supplier</th><th>Actions</th>
        </tr>
        <?php
        $stmt = $pdo->query('SELECT p.*, s.Supplier_Name FROM product p JOIN supplier s ON p.Supplier_ID = s.Supplier_ID');
        while ($row = $stmt->fetch()) {
            echo "<tr><td>{$row['Product_ID']}</td><td>{$row['Product_Name']}</td><td>{$row['Category']}</td><td>{$row['Unit_Price']}</td><td>{$row['Stock_Quantity']}</td><td>{$row['Supplier_Name']}</td><td><a href='edit_product.php?id={$row['Product_ID']}'>Edit</a> | <a href='delete_product.php?id={$row['Product_ID']}'>Delete</a></td></tr>";
        }
        ?>
    </table>
    <h3>Add Product</h3>
    <form method="post" action="add_product.php">
        <input type="text" name="name" placeholder="Name" required>
        <input type="text" name="category" placeholder="Category" required>
        <input type="number" name="price" placeholder="Unit Price" required>
        <input type="number" name="stock" placeholder="Stock Quantity" required>
        <select name="supplier_id" required>
            <option value="">Select Supplier</option>
            <?php
            $suppliers = $pdo->query('SELECT * FROM supplier');
            while ($s = $suppliers->fetch()) {
                echo "<option value='{$s['Supplier_ID']}'>{$s['Supplier_Name']}</option>";
            }
            ?>
        </select>
        <button type="submit">Add</button>
    </form>
</div>
</body>
</html>