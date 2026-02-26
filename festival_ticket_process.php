<?php
require_once('dbConfig.php');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['customer_name']);
    $customer_email = trim($_POST['customer_email']);
    $customer_phone = trim($_POST['customer_phone']);
    $ticket_type = $_POST['ticket_type'];
    $quantity = intval($_POST['quantity']);
    $payment_method = $_POST['payment_method'];
    $special_requests = trim($_POST['special_requests'] ?? '');
    
    // Get ticket price
    $stmt = $conn->prepare("SELECT ticket_price, tickets_available FROM festival_tickets WHERE ticket_type = ?");
    $stmt->bind_param("s", $ticket_type);
    $stmt->execute();
    $result = $stmt->get_result();
    $ticket = $result->fetch_assoc();
    
    if (!$ticket || $ticket['tickets_available'] < $quantity) {
        echo json_encode(['success' => false, 'message' => 'Not enough tickets available']);
        exit;
    }
    
    $unit_price = $ticket['ticket_price'];
    $total_amount = $unit_price * $quantity;
    
    // Insert order
    $stmt = $conn->prepare("INSERT INTO festival_ticket_orders (customer_name, customer_email, customer_phone, ticket_type, quantity, unit_price, total_amount, payment_method, special_requests) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssiddss", $customer_name, $customer_email, $customer_phone, $ticket_type, $quantity, $unit_price, $total_amount, $payment_method, $special_requests);
    
    if ($stmt->execute()) {
        // Update ticket availability
        $update_stmt = $conn->prepare("CALL UpdateTicketAvailability(?, ?)");
        $update_stmt->bind_param("si", $ticket_type, $quantity);
        $update_stmt->execute();
        
        $order_id = $conn->insert_id;
        echo json_encode([
            'success' => true, 
            'message' => 'Ticket order placed successfully!', 
            'order_id' => $order_id,
            'redirect_url' => 'festival_vendor.php?success=1&type=ticket&id=' . $order_id
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
    }
}
?>