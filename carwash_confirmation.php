<?php
// Include database configuration
require_once('dbConfig.php');

// Get booking ID from URL
$booking_id = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : 0;

if ($booking_id > 0) {
    // Fetch booking details
    $sql = "SELECT * FROM carwash_bookings WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $booking = $result->fetch_assoc();
    
    if (!$booking) {
        header("Location: book_carwash.php");
        exit();
    }
} else {
    header("Location: book_carwash.php");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);
$page_class = str_replace('.php', '-page', $current_page);

// Define pricing (CRITICAL FIX - was missing!)
$prices = [
    'speed' => 120,
    'standard' => 180,
    'valet' => 250
];

// Service type names
$service_names = [
    'speed' => 'Speed Cleaning',
    'standard' => 'Standard Carwash',
    'valet' => 'Valet Cleaning'
];

// Vehicle type names  
$vehicle_types = [
    'individual' => 'Individual Vehicle',
    'fleet' => 'Fleet/Company Vehicles'
];

// Service location names
$location_names = [
    'onsite' => 'On-site (Our Location)',
    'mobile' => 'Mobile Service'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed | EMVASI Car Wash</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="includes/assets/css/style.css">
    <style>
        /* === BACKGROUND COLOR FOR CONFIRMATION PAGE === */
        body.carwash_confirmation-page {
            background-color: #0f304dff !important;
        }

        .confirmation-hero {
            background: linear-gradient(135deg, #0617aaff, #464948ff);
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        
        .confirmation-card {
            background: blue;
            border-radius: 15px;
            padding: 40px;
            margin: 40px auto;
            max-width: 900px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-left: 5px solid #064380ff;
        }
        
        .booking-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 30px 0;
        }
        
        .detail-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 3px solid #064380ff;
        }
        
        .detail-label {
            font-weight: 600;
            color: #064380ff;
            display: block;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }
        
        .detail-value {
            color: #212529;
            font-size: 1.1rem;
            font-weight: 500;
        }
        
        .success-icon {
            font-size: 4rem;
            color: #28a745;
            margin-bottom: 20px;
        }
        
        .booking-reference {
            background: rgba(255, 255, 255, 0.2);
            padding: 10px 20px;
            border-radius: 25px;
            display: inline-block;
            margin: 10px 0;
            font-weight: 600;
            color: white;
            border: 2px solid white;
        }
        
        .next-steps {
            background: #e3f2fd;
            padding: 25px;
            border-radius: 10px;
            margin: 30px 0;
            border-left: 4px solid #064380ff;
        }
        
        .next-steps h3 {
            color: #064380ff;
            margin-bottom: 15px;
        }
        
        .next-steps ol {
            margin: 0;
            padding-left: 20px;
        }
        
        .next-steps li {
            margin-bottom: 10px;
            line-height: 1.5;
            color: #333;
        }

        .contact-reminder {
            background: #fff3cd;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #ffc107;
            margin: 20px 0;
        }

        .contact-reminder h4 {
            color: #856404;
            margin-bottom: 10px;
        }

        .contact-reminder p {
            color: #333;
            margin: 5px 0;
        }

        /* Fleet Vehicle Styles */
        .fleet-details {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #dee2e6;
        }

        .fleet-details h3 {
            color: #064380ff;
            margin-bottom: 25px;
            font-size: 1.5rem;
        }

        .vehicles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }

        .vehicle-card {
            background: #ffffff;
            border: 2px solid #dee2e6;
            border-radius: 10px;
            padding: 20px;
            border-left: 4px solid #064380ff;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .vehicle-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .vehicle-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
        }

        .vehicle-header h4 {
            color: #064380ff;
            margin: 0;
            font-size: 1.2rem;
        }

        .vehicle-price {
            background: #064380ff;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 1rem;
        }

        .vehicle-details p {
            margin: 8px 0;
            color: #333;
            line-height: 1.6;
        }

        .vehicle-details strong {
            color: #064380ff;
            display: inline-block;
            min-width: 60px;
        }

        .pricing-summary {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-top: 30px;
            border: 2px solid #064380ff;
        }

        .pricing-summary h4 {
            color: #064380ff;
            margin-bottom: 20px;
            font-size: 1.3rem;
        }

        .price-breakdown {
            font-size: 1.05rem;
        }

        .price-breakdown p {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 8px 0;
            color: #333;
        }

        .discount {
            color: #28a745 !important;
            font-weight: 600;
        }

        .total {
            font-size: 1.3rem !important;
            color: #064380ff !important;
            border-top: 2px solid #064380ff;
            padding-top: 15px !important;
            margin-top: 15px !important;
            font-weight: 700 !important;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #064380ff;
            color: white;
        }

        .btn-primary:hover {
            background: #053060ff;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .btn-outline {
            background: transparent;
            color: #064380ff;
            border: 2px solid #064380ff;
        }

        .btn-outline:hover {
            background: #064380ff;
            color: white;
        }
        
        @media (max-width: 768px) {
            .booking-details {
                grid-template-columns: 1fr;
            }
            
            .confirmation-card {
                padding: 25px;
                margin: 20px;
            }

            .vehicles-grid {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body class="<?php echo $page_class; ?>">
    <?php include('includes/header.php'); ?>
    
    <main>
        <section class="confirmation-hero">
            <div class="container">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1>Booking Confirmed!</h1>
                <p class="hero-subtitle">Thank you for choosing EMVASI Car Wash</p>
                <div class="booking-reference">
                    Reference #: CW<?php echo str_pad($booking['id'], 4, '0', STR_PAD_LEFT); ?>
                </div>
                <p>Your booking has been received and we'll contact you shortly to confirm.</p>
            </div>
        </section>

        <section class="confirmation-section">
            <div class="container">
                <div class="confirmation-card">
                    <h2>Booking Details</h2>
                    <p class="section-intro">Here's a summary of your car wash booking</p>
                    
                    <div class="booking-details">
                        <div class="detail-item">
                            <span class="detail-label">Customer Name</span>
                            <div class="detail-value"><?php echo htmlspecialchars($booking['customer_name']); ?></div>
                        </div>
                        
                        <div class="detail-item">
                            <span class="detail-label">Phone Number</span>
                            <div class="detail-value"><?php echo htmlspecialchars($booking['customer_phone']); ?></div>
                        </div>
                        
                        <?php if (!empty($booking['customer_email'])): ?>
                        <div class="detail-item">
                            <span class="detail-label">Email Address</span>
                            <div class="detail-value"><?php echo htmlspecialchars($booking['customer_email']); ?></div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="detail-item">
                            <span class="detail-label">Service Type</span>
                            <div class="detail-value"><?php echo $service_names[$booking['service_type']]; ?></div>
                        </div>
                        
                        <div class="detail-item">
                            <span class="detail-label">Booking Type</span>
                            <div class="detail-value"><?php echo ucfirst($booking['booking_type']); ?> Booking</div>
                        </div>
                        
                        <?php if ($booking['booking_type'] === 'individual'): ?>
                        <div class="detail-item">
                            <span class="detail-label">Vehicle Details</span>
                            <div class="detail-value">
                                <?php echo htmlspecialchars($booking['vehicle_make']); ?> 
                                <?php echo htmlspecialchars($booking['vehicle_model']); ?>
                                <?php echo $booking['vehicle_year'] ? ' (' . $booking['vehicle_year'] . ')' : ''; ?>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="detail-item">
                            <span class="detail-label">Fleet Size</span>
                            <div class="detail-value"><?php echo $booking['fleet_size']; ?> Vehicles</div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="detail-item">
                            <span class="detail-label">Service Date & Time</span>
                            <div class="detail-value">
                                <?php echo date('F j, Y', strtotime($booking['preferred_date'])); ?><br>
                                at <?php echo date('g:i A', strtotime($booking['preferred_time'])); ?>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <span class="detail-label">Service Location</span>
                            <div class="detail-value">
                                <?php echo $location_names[$booking['service_location']]; ?>
                                <?php if ($booking['service_location'] == 'mobile' && !empty($booking['service_address'])): ?>
                                    <br><small style="color: #666; font-size: 0.9rem;"><?php echo htmlspecialchars($booking['service_address']); ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <span class="detail-label">Total Amount</span>
                            <div class="detail-value" style="color: #064380ff; font-size: 1.3rem; font-weight: 700;">
                                E<?php echo number_format($booking['total_amount'], 2); ?>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <span class="detail-label">Booking Date</span>
                            <div class="detail-value">
                                <?php echo date('F j, Y \a\t g:i A', strtotime($booking['booking_date'])); ?>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (!empty($booking['special_instructions'])): ?>
                    <div class="detail-item" style="grid-column: 1 / -1; margin-top: 10px;">
                        <span class="detail-label">Special Instructions</span>
                        <div class="detail-value"><?php echo nl2br(htmlspecialchars($booking['special_instructions'])); ?></div>
                    </div>
                    <?php endif; ?>

                    <?php if ($booking['booking_type'] === 'fleet'): ?>
                    <div class="fleet-details">
                        <h3><i class="fas fa-cars"></i> Fleet Vehicles Details</h3>
                        
                        <?php
                        // Fetch fleet vehicles
                        $fleet_sql = "SELECT * FROM fleet_vehicles WHERE booking_id = ? ORDER BY id";
                        $fleet_stmt = $conn->prepare($fleet_sql);
                        $fleet_stmt->bind_param("i", $booking_id);
                        $fleet_stmt->execute();
                        $fleet_result = $fleet_stmt->get_result();
                        $fleet_vehicles = [];
                        
                        while ($vehicle = $fleet_result->fetch_assoc()) {
                            $fleet_vehicles[] = $vehicle;
                        }
                        $fleet_stmt->close();
                        ?>
                        
                        <div class="vehicles-grid">
                            <?php foreach ($fleet_vehicles as $index => $vehicle): ?>
                            <div class="vehicle-card">
                                <div class="vehicle-header">
                                    <h4><i class="fas fa-car"></i> Vehicle <?php echo $index + 1; ?></h4>
                                    <span class="vehicle-price">E<?php echo number_format($vehicle['vehicle_amount'], 2); ?></span>
                                </div>
                                <div class="vehicle-details">
                                    <p><strong>Make:</strong> <?php echo htmlspecialchars(ucfirst($vehicle['vehicle_make'])); ?></p>
                                    <p><strong>Model:</strong> <?php echo htmlspecialchars($vehicle['vehicle_model']); ?></p>
                                    <?php if ($vehicle['vehicle_year']): ?>
                                    <p><strong>Year:</strong> <?php echo $vehicle['vehicle_year']; ?></p>
                                    <?php endif; ?>
                                    <?php if ($vehicle['vehicle_color']): ?>
                                    <p><strong>Color:</strong> <?php echo htmlspecialchars($vehicle['vehicle_color']); ?></p>
                                    <?php endif; ?>
                                    <p><strong>Service:</strong> <?php echo $service_names[$vehicle['service_type']]; ?></p>
                                    <?php if ($vehicle['special_notes']): ?>
                                    <p><strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($vehicle['special_notes'])); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="pricing-summary">
                            <h4><i class="fas fa-calculator"></i> Pricing Summary</h4>
                            <div class="price-breakdown">
                                <p>
                                    <span>Number of Vehicles:</span>
                                    <strong><?php echo $booking['fleet_size']; ?></strong>
                                </p>
                                <p>
                                    <span>Subtotal:</span>
                                    <strong>E<?php 
                                        $subtotal = 0;
                                        foreach ($fleet_vehicles as $vehicle) {
                                            $subtotal += $vehicle['vehicle_amount'];
                                        }
                                        echo number_format($subtotal, 2); 
                                    ?></strong>
                                </p>
                                <?php if ($booking['fleet_size'] >= 3): ?>
                                <p class="discount">
                                    <span><i class="fas fa-tag"></i> Fleet Discount Applied:</span>
                                    <strong>-<?php 
                                        $discount = 0;
                                        if ($booking['fleet_size'] >= 3 && $booking['fleet_size'] <= 5) {
                                            $discount = 10;
                                        } elseif ($booking['fleet_size'] >= 6 && $booking['fleet_size'] <= 10) {
                                            $discount = 15;
                                        }
                                        echo $discount;
                                    ?>%</strong>
                                </p>
                                <p class="discount">
                                    <span>Discount Amount:</span>
                                    <strong>-E<?php 
                                        $discount_amount = $subtotal - $booking['total_amount'];
                                        echo number_format($discount_amount, 2);
                                    ?></strong>
                                </p>
                                <?php endif; ?>
                                <p class="total">
                                    <span><i class="fas fa-money-bill-wave"></i> Total Amount:</span>
                                    <strong>E<?php echo number_format($booking['total_amount'], 2); ?></strong>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="next-steps">
                        <h3><i class="fas fa-list-check"></i> What Happens Next?</h3>
                        <ol>
                            <li><strong>Confirmation Call:</strong> We'll contact you within 2 hours to confirm your booking details</li>
                            <li><strong>Reminder:</strong> You'll receive an SMS reminder the day before your scheduled service</li>
                            <li><strong>Service Day:</strong> Our professional team will arrive at the scheduled time and location</li>
                            <li><strong>Payment:</strong> Payment can be made conveniently after service completion</li>
                            <li><strong>Quality Check:</strong> We ensure you're completely satisfied with the results</li>
                        </ol>
                    </div>
                    
                    <div class="contact-reminder">
                        <h4><i class="fas fa-phone-alt"></i> Need to Make Changes?</h4>
                        <p>If you need to reschedule or have any questions, please contact us:</p>
                        <p>
                            <i class="fas fa-phone"></i> <strong>+268 3502 5802</strong><br>
                            <i class="fas fa-envelope"></i> <strong>admin_uf@uneswa.ac.sz</strong>
                        </p>
                    </div>
                    
                    <div class="action-buttons" style="text-align: center; margin-top: 30px; display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                        <a href="book_carwash.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Book Another Service
                        </a>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-home"></i> Return to Home
                        </a>
                        <a href="contact.php" class="btn btn-outline">
                            <i class="fas fa-phone"></i> Contact Support
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <?php include('includes/footer.php'); ?>
</body>
</html>
<?php
// Close database connection
if (isset($stmt)) {
    $stmt->close();
}
if (isset($conn)) {
    $conn->close();
}
?>