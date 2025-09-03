<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "product_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $total = $price * $quantity;

    $sql = "INSERT INTO products (name, price, quantity, total) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sddd", $name, $price, $quantity, $total);
    $stmt->execute();
    $stmt->close();
}

// Get all products
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
$products = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Calculate grand total
$grandTotal = 0;
foreach ($products as $product) {
    $grandTotal += $product['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Management</title>
</head>
<body>
    <form method="POST" action="">
        <input type="text" id="name" name="name" placeholder="Product Name" required>
        <input type="number" id="price" name="price" placeholder="Price" required>
        <input type="number" id="quantity" name="quantity" placeholder="Quantity" required>
        <button type="submit" id="submit">Add Product</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody id="products">
            <?php foreach ($products as $product): ?>
            <tr>
                <td><?php echo $product['name']; ?></td>
                <td>K<?php echo $product['price']; ?></td>
                <td><?php echo $product['quantity']; ?></td>
                <td>K<?php echo $product['total']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot id="total">
            <tr>
                <th>Grand Total</th>
                <th></th>
                <th></th>
                <th></th>
                <th>K<?php echo $grandTotal; ?></th>
            </tr>
        </tfoot>
    </table>
</body>
</html>