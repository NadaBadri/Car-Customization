<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation Page</title>
</head>
<body>
    <h1>Confirmation Page</h1>
    <?php
        // Check if 'order_id' is present in the query string
        if (isset($_GET['order_id'])) {
            $order_id = htmlspecialchars($_GET['order_id']); 
            echo "<p>Order ID: <strong>$order_id</strong></p>";
        } else {
            echo "<p>No Order ID provided.</p>";
        }
    ?>
</body>
</html>
