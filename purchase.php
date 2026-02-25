<?php
include 'db.php';
// purchase.php - List, Add Purchases
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Purchases</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Purchases</h2>
    <a href="index.php">Back to Dashboard</a>
    <table border="1" width="100%">
        <tr>
            <th>ID</th><th>Date</th><th>Product</th><th>Quantity</th><th>Total Cost</th>
        </tr>
        <?php
        $stmt = $pdo->query('SELECT pu.*, pr.Product_Name FROM purchase pu JOIN product pr ON pu.Product_ID = pr.Product_ID');
        while ($row = $stmt->fetch()) {
            echo "<tr><td>{$row['Purchase_ID']}</td><td>{$row['Purchase_Date']}</td><td>{$row['Product_Name']}</td><td>{$row['Quantity']}</td><td>{$row['Total_Cost']}</td></tr>";
        }
        ?>
    </table>
    <h3>Add Purchase</h3>
    <form method="post" action="add_purchase.php">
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
        <input type="number" name="quantity" placeholder="Quantity" required>
        <input type="number" name="total_cost" placeholder="Total Cost" required>
        <button type="submit">Add</button>
    </form>
</div>
</body>
</html>