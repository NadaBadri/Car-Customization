<?php
session_start();
require_once 'config.php';
include 'header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = intval($_SESSION['user_id']); // Sanitize user ID

// Handle order deletion
if (isset($_POST['delete_order'])) {
    $order_id = intval($_POST['order_id']);
    $user_id = intval($_SESSION['user_id']);
    
    // Verify order belongs to user before deleting
    $delete_query = "DELETE FROM orders WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $delete_query);
    mysqli_stmt_bind_param($stmt, "ii", $order_id, $user_id);
    mysqli_stmt_execute($stmt);
}

$user_id = intval($_SESSION['user_id']);

// Get user information
$user_query = "SELECT first_name, last_name, email FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $user_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user_result = mysqli_stmt_get_result($stmt);
$user_info = mysqli_fetch_assoc($user_result);

if (!$user_info) {
    die("User not found.");
}

// Get user's orders with all details (using JOINs for better performance)
$orders_query = "
    SELECT o.id, o.total_price, o.order_date, 
           b.name AS brand_name, m.name AS model_name,m.price AS model_price, 
           c.name AS color_name, c.type AS color_type, c.price AS color_price, 
           mat.name AS material_name, mat.type AS material_type, mat.price AS material_price, 
           g.name AS glass_name, g.type AS glass_type, g.price AS glass_price,
           (IFNULL(c.price, 0) + IFNULL(mat.price, 0) + IFNULL(g.price, 0) + IFNULL(m.price, 0)) AS total_price,
           o.order_date
    FROM orders o
    JOIN brands b ON o.brand_id = b.id
    JOIN models m ON o.model_id = m.id
    LEFT JOIN options c ON o.color_id = c.id
    LEFT JOIN options mat ON o.material_id = mat.id
    LEFT JOIN options g ON o.glass_id = g.id
    WHERE o.user_id = ?";

$stmt = mysqli_prepare($conn, $orders_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$orders_result = mysqli_stmt_get_result($stmt);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - AURA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100vh;
            background: #000000;
            color: #eee;
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
        }
        
        .account-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .account-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .account-title {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(45deg, #fff, #e7c27d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .account-sections {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .account-section {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 30px;
            transition: transform 0.3s ease;
        }

        .account-section:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.08);
        }

        .section-title {
            font-size: 1.5rem;
            background: linear-gradient(45deg, #d9b99b, #e7c27d);
            -webkit-background-clip: text;
           -webkit-text-fill-color: transparent; 
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-content {
            margin-top: 20px;
        }

        .data-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .data-label {
            color: #888;
        }

        .data-value {
            color: #fff;
            font-weight: 500;
        }
        .order-list {
            list-style: none;
            padding: 0;
        }

        .order-item {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .order-number {
            color: #e7c27d;
            font-weight: 500;
        }

        .order-date {
            color: #888;
        }

        .order-details {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        .delete-btn {
            background: linear-gradient(45deg, #fff, #e7c27d);
            padding: 8px 15px;
            border: none;
            border-radius: 20px;
            color: white;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .delete-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(255, 59, 48, 0.3);
        }
    </style>
</head>
<body>

    <div class="account-container">
        <div class="account-header">
            <h1 class="account-title">My Account</h1>
        </div>

        <div class="account-sections">
            <div class="account-section">
                <div class="section-title">
                    <i class="fas fa-user"></i>
                    Personal Information
                </div>
                <div class="section-content">
                    <div class="data-row">
                        <span class="data-label">Name</span>
                        <span class="data-value"><?php echo htmlspecialchars($user_info['first_name'] . ' ' . $user_info['last_name']); ?></span>
                    </div>
                    <div class="data-row">
                        <span class="data-label">Email</span>
                        <span class="data-value"><?php echo htmlspecialchars($user_info['email']); ?></span>
                    </div>
    
                   
                </div>
            </div>

            <div class="account-section">
                <div class="section-title">
                    <i class="fas fa-car"></i>
                    My Orders
                </div>
                <div class="section-content">
                    <ul class="order-list">
                    <?php while ($order = mysqli_fetch_assoc($orders_result)) { ?>
                        <li class="order-item">
                            <div class="order-header">
                                <span class="order-number">#<?php echo htmlspecialchars($order['id']); ?></span>
                                <span class="order-date"><?php echo htmlspecialchars($order['order_date']); ?></span>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this order?');">
                                        <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order['id']); ?>">
                                        <button type="submit" name="delete_order" class="delete-btn">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form> 
                            </div>
                        <div class="order-details">
                        <div class="data-row">
                            <span class="data-label">Brand</span>
                            <span class="data-value"><?php echo htmlspecialchars($order['brand_name']); ?></span>
                        </div>
                        <div class="data-row">
                            <span class="data-label">Model</span>
                            <span class="data-value"><?php echo htmlspecialchars($order['model_name']); ?></span>
                        </div>
                        <div class="data-row">
                            <span class="data-label">Color</span>
                            <span class="data-value"><?php echo htmlspecialchars($order['color_name']); ?></span>
                        </div>
                        <div class="data-row">
                            <span class="data-label">Material</span>
                            <span class="data-value"><?php echo htmlspecialchars($order['material_name']); ?></span>
                        </div>
                        <div class="data-row">
                            <span class="data-label">Glass</span>
                            <span class="data-value"><?php echo htmlspecialchars($order['glass_name']); ?></span>
                        </div>
                        <div class="data-row">
                            <span class="data-label">Total Price</span>
                            <span class="data-value">$<?php echo htmlspecialchars($order['total_price']); ?></span>
                        </div>
                         </div>
                        </li>
                        <?php } ?>
                    </ul>
                    
                </div>
            </div>

            <div class="account-section">
                <div class="section-title">
                    <i class="fas fa-cog"></i>
                    Settings
                </div>
                <div class="section-content">
                    <div class="data-row">
                        <span class="data-label">Language</span>
                        <span class="data-value">English</span>
                    </div>
                    <div class="data-row">
                        <span class="data-label">Notifications</span>
                        <span class="data-value">abled</span>
                    </div>
                    
                   
                </div>
            </div>
        </div>
    </div>
</body>
</html>