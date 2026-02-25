<?php
include 'db.php';
// sales.php - List, Add Sales
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Sales</h2>
    <a href="index.php">Back to Dashboard</a>
    <table border="1" width="100%">
        <tr>
            <th>ID</th><th>Date</th><th>Product</th><th>Customer</th><th>Quantity</th><th>Total Cost</th>
        </tr>
        <?php
        $stmt = $pdo->query('SELECT sa.*, pr.Product_Name, cu.Customer_Name FROM sales sa JOIN product pr ON sa.Product_ID = pr.Product_ID JOIN customer cu ON sa.Customer_ID = cu.Customer_ID');
        while ($row = $stmt->fetch()) {
            echo "<tr><td>{$row['Sale_ID']}</td><td>{$row['Sale_Date']}</td><td>{$row['Product_Name']}</td><td>{$row['Customer_Name']}</td><td>{$row['Quantity']}</td><td>{$row['Total_Cost']}</td></tr>";
        }
        ?>
    </table>
    <h3>Add Sale</h3>
    <form method="post" action="add_sales.php">
        <input type="date" name="date" required>
        <select name="product_id" required>
            <option value="">Select Product</option>
            <?php
            $products = $pdo->query('SELECT * FROM product');
            while ($p = $products->fetch()) {
                echo "<option value='{$p['Product_ID']}'>{$p['Product_Name']}</option>";
            }
            ?>
        </select>
        <select name="customer_id" required>
            <option value="">Select Customer</option>
            <?php
            $customers = $pdo->query('SELECT * FROM customer');
            while ($c = $customers->fetch()) {
                echo "<option value='{$c['Customer_ID']}'>{$c['Customer_Name']}</option>";
            }
            ?>
        </select>
        <input type="number" name="quantity" placeholder="Quantity" required>
        <input type="number" name="total_cost" placeholder="Total Cost" required>
        <button type="submit">Add</button>
    </form>
</div>
</body>
</html>