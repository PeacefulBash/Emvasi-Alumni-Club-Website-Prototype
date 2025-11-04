<?php
// Include database configuration
require_once('dbConfig.php');

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    try {
        // Get form data with basic validation
        $customer_name = trim($_POST['customer_name']);
        $customer_phone = trim($_POST['customer_phone']);
        $customer_email = isset($_POST['customer_email']) ? trim($_POST['customer_email']) : '';
        $service_type = $_POST['service_type'];
        $service_location = $_POST['service_location'];
        $service_address = isset($_POST['service_address']) ? trim($_POST['service_address']) : '';
        $preferred_date = $_POST['preferred_date'];
        $preferred_time = $_POST['preferred_time'];
        $special_instructions = isset($_POST['special_instructions']) ? trim($_POST['special_instructions']) : '';
        $vehicle_type = $_POST['vehicle_type'];
        
        // Validate required fields
        if (empty($customer_name) || empty($customer_phone) || empty($service_type) || empty($service_location) || empty($preferred_date) || empty($preferred_time)) {
            throw new Exception("Please fill in all required fields");
        }
        
        // Service prices
        $prices = [
            'speed' => 150,
            'standard' => 250,
            'valet' => 450
        ];
        
        if (!isset($prices[$service_type])) {
            throw new Exception("Invalid service type selected");
        }
        
        $base_amount = $prices[$service_type];
        $total_amount = $base_amount;
        $vehicle_count = 1;
        $company_name = '';
        $fleet_size = 1;
        $booking_type = 'individual';
        
        // Handle individual vs fleet bookings
        if ($vehicle_type === 'fleet') {
            $booking_type = 'fleet';
            $company_name = isset($_POST['company_name']) ? trim($_POST['company_name']) : '';
            $fleet_size = isset($_POST['fleet_size']) ? intval($_POST['fleet_size']) : 1;
            
            if ($fleet_size === 11) {
                // Large fleet - redirect to contact
                header("Location: contact.php?service=fleet");
                exit();
            }
            
            $vehicle_count = $fleet_size;
            $total_amount = $base_amount * $fleet_size;
            
            // Apply fleet discount
            if ($fleet_size >= 3 && $fleet_size <= 5) {
                $total_amount = $total_amount * 0.9; // 10% discount
            } elseif ($fleet_size >= 6 && $fleet_size <= 10) {
                $total_amount = $total_amount * 0.85; // 15% discount
            }
            
        } else {
            // Individual vehicle
            $booking_type = 'individual';
            $vehicle_make = trim($_POST['vehicle_make']);
            $vehicle_model = trim($_POST['vehicle_model']);
            $vehicle_year = isset($_POST['vehicle_year']) && !empty($_POST['vehicle_year']) ? intval($_POST['vehicle_year']) : NULL;
        }
        
        // Insert main booking record
        $sql = "INSERT INTO carwash_bookings (
            customer_name, customer_phone, customer_email, 
            booking_type, company_name, fleet_size, vehicle_count,
            service_type, service_location, service_address, 
            preferred_date, preferred_time, special_instructions, total_amount
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Database error: " . $conn->error);
        }
        
        $stmt->bind_param(
            "sssssiissssssd", 
            $customer_name, $customer_phone, $customer_email,
            $booking_type, $company_name, $fleet_size, $vehicle_count,
            $service_type, $service_location, $service_address,
            $preferred_date, $preferred_time, $special_instructions, $total_amount
        );
        
        if (!$stmt->execute()) {
            throw new Exception("Failed to save booking: " . $stmt->error);
        }
        
        $booking_id = $stmt->insert_id;
        $stmt->close();
        
        // Handle vehicle details
        if ($vehicle_type === 'fleet') {
            // Process fleet vehicles
            for ($i = 1; $i <= $fleet_size; $i++) {
                if (isset($_POST["fleet_make_$i"]) && !empty($_POST["fleet_make_$i"])) {
                    $fleet_make = trim($_POST["fleet_make_$i"]);
                    $fleet_model = trim($_POST["fleet_model_$i"]);
                    $fleet_year = isset($_POST["fleet_year_$i"]) && !empty($_POST["fleet_year_$i"]) ? intval($_POST["fleet_year_$i"]) : NULL;
                    $fleet_color = isset($_POST["fleet_color_$i"]) ? trim($_POST["fleet_color_$i"]) : '';
                    $fleet_notes = isset($_POST["fleet_notes_$i"]) ? trim($_POST["fleet_notes_$i"]) : '';
                    
                    // Calculate individual vehicle amount
                    $vehicle_amount = $base_amount;
                    if ($fleet_size >= 3 && $fleet_size <= 5) {
                        $vehicle_amount = $vehicle_amount * 0.9;
                    } elseif ($fleet_size >= 6 && $fleet_size <= 10) {
                        $vehicle_amount = $vehicle_amount * 0.85;
                    }
                    
                    $vehicle_sql = "INSERT INTO fleet_vehicles (
                        booking_id, vehicle_make, vehicle_model, vehicle_year, 
                        vehicle_color, special_notes, service_type, vehicle_amount
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                    
                    $vehicle_stmt = $conn->prepare($vehicle_sql);
                    $vehicle_stmt->bind_param(
                        "ississsd", 
                        $booking_id, $fleet_make, $fleet_model, $fleet_year,
                        $fleet_color, $fleet_notes, $service_type, $vehicle_amount
                    );
                    
                    $vehicle_stmt->execute();
                    $vehicle_stmt->close();
                }
            }
        } else {
            // Handle individual vehicle
            $vehicle_amount = $base_amount;
            $vehicle_sql = "INSERT INTO fleet_vehicles (
                booking_id, vehicle_make, vehicle_model, vehicle_year, 
                vehicle_color, special_notes, service_type, vehicle_amount
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
            $vehicle_stmt = $conn->prepare($vehicle_sql);
            $vehicle_color = '';
            $individual_notes = $special_instructions;
            
            $vehicle_stmt->bind_param(
                "ississsd", 
                $booking_id, $vehicle_make, $vehicle_model, $vehicle_year,
                $vehicle_color, $individual_notes, $service_type, $vehicle_amount
            );
            
            $vehicle_stmt->execute();
            $vehicle_stmt->close();
        }
        
        // Success - redirect to confirmation
        header("Location: carwash_confirmation.php?booking_id=" . $booking_id);
        exit();
        
    } catch (Exception $e) {
        // Error handling
        error_log("Carwash booking error: " . $e->getMessage());
        header("Location: book_carwash.php?error=1&message=" . urlencode($e->getMessage()));
        exit();
    }
    
} else {
    // Not a POST request
    header("Location: book_carwash.php");
    exit();
}

$conn->close();
?>