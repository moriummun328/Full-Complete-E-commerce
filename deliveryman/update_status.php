<?php
session_start();
require_once "dbConfig.php";

if(!isset($_SESSION['delivery_logged_in'])){
    die("Please login first.");
}

$delivery_id = $_SESSION['delivery_logged_in'];

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])){
    $order_id = (int)$_POST['order_id'];
    $status   = $_POST['status'];

    $allowed_status = ['pending','delivered','completed','canceled'];
    if(!in_array($status, $allowed_status)){
        die("Invalid status value!");
    }

    // 1️⃣ Update order status
    $stmt = $DB_con->prepare("UPDATE orders SET status=? WHERE id=? AND delivery_man_id=?");
    $stmt->execute([$status, $order_id, $delivery_id]);

    // 2️⃣ Get order + user info
    $orderQuery = $DB_con->prepare("
        SELECT o.global_order_id, o.status, u.username, u.email
        FROM orders o
        JOIN users u ON o.user_id = u.id
        WHERE o.id=?
    ");
    $orderQuery->execute([$order_id]);
    $order = $orderQuery->fetch(PDO::FETCH_ASSOC);

    // 3️⃣ Send email to customer
    if($order && filter_var($order['email'], FILTER_VALIDATE_EMAIL)){
        $to = $order['email'];
        $subject = "Order Status Updated - Order #".$order['global_order_id'];
        $message = "Dear {$order['username']},\n\nYour order #{$order['global_order_id']} status has been updated to ".ucfirst($status).".\n\nThank you!";
        $headers = "From: yourgmail@gmail.com";

        @mail($to, $subject, $message, $headers);
    }

    // 4️⃣ Admin panel notification
    $_SESSION['success'] = "Order #{$order['global_order_id']} updated to ".ucfirst($status)." successfully!";
    header("Location: index.php?page=order_history");
    exit;
}
