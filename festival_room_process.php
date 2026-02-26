<?php
require_once('dbConfig.php');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['customer_name']);
    $customer_email = trim($_POST['customer_email']);
    $customer_phone = trim($_POST['customer_phone']);
    $room_type = $_POST['room_type'];
    $check_in_date = $_POST['check_in_date'];
    $check_out_date = $_POST['check_out_date'];
    $number_of_guests = intval($_POST['number_of_guests']);
    $special_requests = trim($_POST['special_requests'] ?? '');
    
    // Calculate nights and get room price
    $check_in = new DateTime($check_in_date);
    $check_out = new DateTime($check_out_date);
    $number_of_nights = $check_out->diff($check_in)->days;
    
    $stmt = $conn->prepare("SELECT room_price, rooms_available FROM festival_accommodation WHERE room_type = ?");
    $stmt->bind_param("s", $room_type);
    $stmt->execute();
    $result = $stmt->get_result();
    $room = $result->fetch_assoc();
    
    if (!$room || $room['rooms_available'] < 1) {
        echo json_encode(['success' => false, 'message' => 'No rooms available for selected type']);
        exit;
    }
    
    $room_price = $room['room_price'];
    $total_amount = $room_price * $number_of_nights;
    
    // Insert booking
    $stmt = $conn->prepare("INSERT INTO festival_room_bookings (customer_name, customer_email, customer_phone, room_type, check_in_date, check_out_date, number_of_nights, number_of_guests, room_price, total_amount, special_requests) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssiidss", $customer_name, $customer_email, $customer_phone, $room_type, $check_in_date, $check_out_date, $number_of_nights, $number_of_guests, $room_price, $total_amount, $special_requests);
    
    if ($stmt->execute()) {
        // Update room availability
        $update_stmt = $conn->prepare("CALL UpdateRoomAvailability(?)");
        $update_stmt->bind_param("s", $room_type);
        $update_stmt->execute();
        
        $booking_id = $conn->insert_id;
        echo json_encode([
            'success' => true, 
            'message' => 'Room booking confirmed!', 
            'booking_id' => $booking_id,
            'redirect_url' => 'festival_vendor.php?success=1&type=room&id=' . $booking_id
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
    }
}
?>