<?php
/**
 * UNIVIBES Festival Booking Processing
 * File: univibes_process.php
 */

require_once('dbConfig.php');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Common fields
    $customer_name = trim($_POST['customer_name']);
    $customer_email = trim($_POST['customer_email']);
    $customer_phone = trim($_POST['customer_phone']);
    $booking_type = $_POST['booking_type'];
    $item_type = $_POST['item_type'];
    $unit_price = floatval($_POST['unit_price']);
    $total_amount = floatval($_POST['total_amount']);
    $payment_method = $_POST['payment_method'];
    $special_requests = trim($_POST['special_requests'] ?? '');
    
    // Validation
    if (empty($customer_name) || empty($customer_email) || empty($customer_phone)) {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields']);
        exit;
    }
    
    try {
        if ($booking_type === 'ticket') {
            // Ticket booking
            $quantity = intval($_POST['quantity']);
            
            // Check ticket availability
            $stmt = $conn->prepare("SELECT tickets_available FROM festival_tickets WHERE ticket_type = ?");
            $stmt->bind_param("s", $item_type);
            $stmt->execute();
            $result = $stmt->get_result();
            $ticket = $result->fetch_assoc();
            
            if (!$ticket || $ticket['tickets_available'] < $quantity) {
                echo json_encode(['success' => false, 'message' => 'Not enough tickets available']);
                exit;
            }
            
            // Insert ticket order
            $stmt = $conn->prepare("INSERT INTO festival_ticket_orders (customer_name, customer_email, customer_phone, ticket_type, quantity, unit_price, total_amount, payment_method, special_requests) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssiddss", $customer_name, $customer_email, $customer_phone, $item_type, $quantity, $unit_price, $total_amount, $payment_method, $special_requests);
            
            if ($stmt->execute()) {
                // Update ticket availability
                $update_stmt = $conn->prepare("UPDATE festival_tickets SET tickets_sold = tickets_sold + ?, tickets_available = tickets_available - ? WHERE ticket_type = ?");
                $update_stmt->bind_param("iis", $quantity, $quantity, $item_type);
                $update_stmt->execute();
                
                $order_id = $conn->insert_id;
                echo json_encode([
                    'success' => true, 
                    'message' => 'Ticket booking confirmed!', 
                    'order_id' => $order_id,
                    'redirect_url' => 'univibes.php?success=1'
                ]);
            }
            
        } elseif ($booking_type === 'room') {
            // Room booking
            $check_in_date = $_POST['check_in_date'];
            $check_out_date = $_POST['check_out_date'];
            $number_of_guests = intval($_POST['number_of_guests']);
            
            // Check room availability
            $stmt = $conn->prepare("SELECT rooms_available FROM festival_accommodation WHERE room_type = ?");
            $stmt->bind_param("s", $item_type);
            $stmt->execute();
            $result = $stmt->get_result();
            $room = $result->fetch_assoc();
            
            if (!$room || $room['rooms_available'] < 1) {
                echo json_encode(['success' => false, 'message' => 'No rooms available for selected type']);
                exit;
            }
            
            // Calculate nights
            $check_in = new DateTime($check_in_date);
            $check_out = new DateTime($check_out_date);
            $number_of_nights = $check_out->diff($check_in)->days;
            
            // Insert room booking
            $stmt = $conn->prepare("INSERT INTO festival_room_bookings (customer_name, customer_email, customer_phone, room_type, check_in_date, check_out_date, number_of_nights, number_of_guests, room_price, total_amount, special_requests) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssiidss", $customer_name, $customer_email, $customer_phone, $item_type, $check_in_date, $check_out_date, $number_of_nights, $number_of_guests, $unit_price, $total_amount, $special_requests);
            
            if ($stmt->execute()) {
                // Update room availability
                $update_stmt = $conn->prepare("UPDATE festival_accommodation SET rooms_booked = rooms_booked + 1, rooms_available = rooms_available - 1 WHERE room_type = ?");
                $update_stmt->bind_param("s", $item_type);
                $update_stmt->execute();
                
                $booking_id = $conn->insert_id;
                echo json_encode([
                    'success' => true, 
                    'message' => 'Room booking confirmed!', 
                    'booking_id' => $booking_id,
                    'redirect_url' => 'univibes.php?success=1'
                ]);
            }
            
        } elseif ($booking_type === 'vendor') {
            // Vendor space booking
            $business_name = trim($_POST['business_name']);
            $business_type = $_POST['business_type'];
            $number_of_days = intval($_POST['number_of_days']);
            
            // Check space availability
            $stmt = $conn->prepare("SELECT spaces_available FROM festival_vendor_spaces WHERE space_type = ?");
            $stmt->bind_param("s", $item_type);
            $stmt->execute();
            $result = $stmt->get_result();
            $space = $result->fetch_assoc();
            
            if (!$space || $space['spaces_available'] < 1) {
                echo json_encode(['success' => false, 'message' => 'No vendor spaces available for selected type']);
                exit;
            }
            
            // Insert vendor booking
            $stmt = $conn->prepare("INSERT INTO festival_vendor_bookings (business_name, contact_person, email, phone, business_type, space_type, products_description, number_of_days, daily_rate, total_amount, special_requirements) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssssiids", $business_name, $customer_name, $customer_email, $customer_phone, $business_type, $item_type, $special_requests, $number_of_days, $unit_price, $total_amount, $special_requests);
            
            if ($stmt->execute()) {
                // Update space availability
                $update_stmt = $conn->prepare("UPDATE festival_vendor_spaces SET spaces_booked = spaces_booked + 1, spaces_available = spaces_available - 1 WHERE space_type = ?");
                $update_stmt->bind_param("s", $item_type);
                $update_stmt->execute();
                
                $booking_id = $conn->insert_id;
                echo json_encode([
                    'success' => true, 
                    'message' => 'Vendor space booking confirmed!', 
                    'booking_id' => $booking_id,
                    'redirect_url' => 'univibes.php?success=1'
                ]);
            }
        }
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
    
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>