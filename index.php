<?php
$host = 'localhost';
$dbname = 'quick_cart';
$username = 'root';
$password = '';

// Create database and connection
try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create DB if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    $pdo->exec("USE `$dbname`");
    
    // Create table if not exists
    $tableQuery = "CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        phone VARCHAR(50) NOT NULL,
        address TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($tableQuery);
} catch (PDOException $e) {
    die("Database Connection failed: " . $e->getMessage());
}

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    if ($name && $phone && $address) {
        try {
            $stmt = $pdo->prepare("INSERT INTO orders (name, phone, address) VALUES (:name, :phone, :address)");
            $stmt->execute([
                ':name' => $name,
                ':phone' => $phone,
                ':address' => $address
            ]);
            $success = true;
        } catch (PDOException $e) {
            $error = "Failed to place order: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick-Cart | Buy Premium Headphones</title>
    <!-- Google Fonts for Modern Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <!-- Product Details Section -->
        <div class="product-section">
            <img src="assets/img/product.png" alt="Premium Wireless Headphones" class="product-image">
            <h1 class="product-title">AuraSound Pro</h1>
            <div class="product-price">$299.99</div>
            <p class="product-desc">
                Experience crystal clear audio with active noise cancellation. 
                Premium minimal design in matte black with 40-hour battery life.
            </p>
        </div>

        <!-- Order Form Section -->
        <div class="form-section">
            <div class="form-header">
                <h2>Complete Your Order</h2>
                <p>Please enter your shipping information below.</p>
            </div>

            <?php if ($error): ?>
                <div class="error-msg">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="index.php" method="POST" class="order-form">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required placeholder="John Doe">
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required placeholder="+1 (555) 000-0000">
                </div>

                <div class="form-group">
                    <label for="address">Shipping Address</label>
                    <textarea id="address" name="address" required placeholder="123 Main St, City, Country, Zip"></textarea>
                </div>

                <button type="submit" class="submit-btn">Place Order Securely</button>
            </form>
        </div>
    </div>

    <?php if ($success): ?>
        <script>
            // Show alert and redirect to reset form state and prevent double submission
            alert('Thank you for your order!');
            window.location.href = 'index.php';
        </script>
    <?php endif; ?>

    
</body>
</html>
