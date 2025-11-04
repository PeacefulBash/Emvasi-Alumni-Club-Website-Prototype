<?php
/**
 * Coffee Shop Order Processing
 * File: coffee_shop_process.php
 */

// Include database configuration
require_once('dbConfig.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $customer_name = trim($_POST['customer_name']);
    $customer_phone = trim($_POST['customer_phone']);
    $customer_email = trim($_POST['customer_email'] ?? '');
    $order_type = $_POST['order_type'];
    $delivery_address = trim($_POST['delivery_address'] ?? '');
    $preferred_date = $_POST['preferred_date'];
    $preferred_time = $_POST['preferred_time'];
    $special_instructions = trim($_POST['special_instructions'] ?? '');
    $order_items = $_POST['order_items'];
    $total_amount = $_POST['total_amount'];
    
    // Simple validation
    if (empty($customer_name) || empty($customer_phone) || empty($preferred_date) || empty($preferred_time)) {
        // Redirect back with error message (you can handle this in coffee_shop.php if needed)
        header('Location: coffee_shop.php?error=missing_fields');
        exit;
    }
    
    // Prepare and execute SQL
    $stmt = $conn->prepare("INSERT INTO coffee_orders (customer_name, customer_phone, customer_email, order_type, delivery_address, preferred_date, preferred_time, special_instructions, order_items, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("sssssssssd", $customer_name, $customer_phone, $customer_email, $order_type, $delivery_address, $preferred_date, $preferred_time, $special_instructions, $order_items, $total_amount);
    
    if ($stmt->execute()) {
        $order_id = $conn->insert_id;
        // Redirect to success page
        header('Location: coffee_shop.php?success=1&order_id=' . $order_id);
    } else {
        // Redirect back with error message
        header('Location: coffee_shop.php?error=database_error');
    }
    
    $stmt->close();
} else {
    // Redirect back for invalid request
    header('Location: coffee_shop.php?error=invalid_request');
}

$conn->close();
?>