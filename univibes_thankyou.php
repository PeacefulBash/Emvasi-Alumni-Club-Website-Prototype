<?php
/**
 * ====================================================================
 * UNIVIBES FESTIVAL - THANK YOU PAGE WITH QR CODES
 * ====================================================================
 */

// Include database configuration
require_once('dbConfig.php');

// Include QR code library
require_once('includes/phpqrcode/qrlib.php');

// Set current page class for styling
$current_page = basename($_SERVER['PHP_SELF']);
$page_class = str_replace('.php', '-page', $current_page);

// Get booking details from URL parameters or database
$booking_id = $_GET['booking_id'] ?? null;
$booking_type = $_GET['type'] ?? null;
$booking_data = null;

if ($booking_id && $booking_type) {
    try {
        if ($booking_type === 'ticket') {
            $stmt = $conn->prepare("SELECT * FROM festival_ticket_orders WHERE id = ?");
            $stmt->bind_param("i", $booking_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $booking_data = $result->fetch_assoc();
            $booking_data['type'] = 'ticket';
            
        } elseif ($booking_type === 'room') {
            $stmt = $conn->prepare("SELECT * FROM festival_room_bookings WHERE id = ?");
            $stmt->bind_param("i", $booking_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $booking_data = $result->fetch_assoc();
            $booking_data['type'] = 'room';
            
        } elseif ($booking_type === 'vendor') {
            $stmt = $conn->prepare("SELECT * FROM festival_vendor_bookings WHERE id = ?");
            $stmt->bind_param("i", $booking_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $booking_data = $result->fetch_assoc();
            $booking_data['type'] = 'vendor';
        }
        
    } catch (Exception $e) {
        // Handle error
        $booking_data = null;
    }
}
/*
// Generate QR code if booking data exists
$qr_code_path = null;
if ($booking_data) {
    // Create QR code directory if it doesn't exist
    $qr_dir = 'includes/qrcodes/';
    if (!is_dir($qr_dir)) {
        mkdir($qr_dir, 0755, true);
    }
    
    // Generate unique QR code filename
    $qr_filename = 'booking_' . $booking_type . '_' . $booking_id . '.png';
    $qr_code_path = $qr_dir . $qr_filename;
    
    // QR code content
    $qr_content = "UNIVIBES FESTIVAL 2026\n";
    $qr_content .= "Booking ID: " . $booking_data['order_number'] ?? $booking_data['booking_number'] ?? 'N/A' . "\n";
    $qr_content .= "Type: " . ucfirst($booking_type) . "\n";
    $qr_content .= "Customer: " . $booking_data['customer_name'] . "\n";
    $qr_content .= "Amount: E " . $booking_data['total_amount'] . "\n";
    $qr_content .= "Status: CONFIRMED\n";
    $qr_content .= "Valid for UNIVIBES Festival 2026";
    
    // Generate QR code
    QRcode::png($qr_content, $qr_code_path, QR_ECLEVEL_L, 8);
}
    */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - UNIVIBES Festival 2026</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="includes/assets/css/style.css">
    <style>
        /* ====================================================================
           THANK YOU PAGE STYLES
           ==================================================================== */
        :root {
            --festival-primary: #8B4513;
            --festival-secondary: #FFD700;
            --festival-accent: #DC143C;
            --festival-success: #228B22;
            --festival-info: #1E90FF;
            --festival-bg-light: #FFF8DC;
            --festival-bg-dark: #2F4F4F;
            --festival-bg-white: #FFFFFF;
            --festival-text-dark: #2F4F4F;
            --festival-text-medium: #696969;
            --festival-text-light: #808080;
            --festival-text-white: #FFFFFF;
        }

        body.thank-you-page {
            background: linear-gradient(135deg, var(--festival-bg-light) 0%, #F5F5DC 100%);
            font-family: 'Poppins', sans-serif;
            color: var(--festival-text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Playfair Display', serif;
            color: var(--festival-text-dark);
            font-weight: 600;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Thank You Hero */
        .thank-you-hero {
            background: linear-gradient(135deg, var(--festival-bg-dark) 0%, var(--festival-primary) 100%);
            color: var(--festival-text-white);
            padding: 80px 0 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .thank-you-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('images/festival-hero-bg.jpg') center/cover;
            opacity: 0.2;
            z-index: 0;
        }

        .thank-you-hero .container {
            position: relative;
            z-index: 1;
        }

        .success-icon {
            font-size: 4rem;
            color: var(--festival-secondary);
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
            40% {transform: translateY(-10px);}
            60% {transform: translateY(-5px);}
        }

        .hero-title {
            font-size: 3rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-subtitle {
            font-size: 1.3rem;
            font-weight: 300;
            margin-bottom: 30px;
            color: var(--festival-bg-light);
        }

        /* Booking Confirmation Section */
        .confirmation-section {
            padding: 60px 0;
            background: var(--festival-bg-white);
        }

        .confirmation-card {
            background: var(--festival-bg-white);
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 800px;
            margin: 0 auto;
        }

        .confirmation-header {
            background: linear-gradient(135deg, var(--festival-primary) 0%, var(--festival-bg-dark) 100%);
            color: var(--festival-text-white);
            padding: 30px;
            text-align: center;
        }

        .confirmation-title {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .booking-number {
            font-size: 1.2rem;
            opacity: 0.9;
            font-family: 'Poppins', monospace;
        }

        .confirmation-body {
            padding: 40px;
        }

        .booking-details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .detail-group {
            background: var(--festival-bg-light);
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid var(--festival-primary);
        }

        .detail-label {
            font-size: 0.9rem;
            color: var(--festival-text-medium);
            font-weight: 600;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .detail-value {
            font-size: 1.1rem;
            color: var(--festival-text-dark);
            font-weight: 700;
        }

        /* QR Code Section */
        .qr-section {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            margin: 30px 0;
        }

        .qr-title {
            font-size: 1.5rem;
            color: var(--festival-primary);
            margin-bottom: 20px;
        }

        .qr-code-container {
            display: inline-block;
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .qr-code {
            max-width: 250px;
            height: auto;
            border: 2px solid #ddd;
            border-radius: 10px;
        }

        .qr-instructions {
            color: var(--festival-text-medium);
            font-size: 0.95rem;
            line-height: 1.5;
            max-width: 400px;
            margin: 0 auto;
        }

        /* Next Steps Section */
        .next-steps {
            background: var(--festival-bg-light);
            padding: 40px;
            border-radius: 15px;
            margin-top: 30px;
        }

        .steps-title {
            font-size: 1.5rem;
            color: var(--festival-primary);
            margin-bottom: 25px;
            text-align: center;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .step-item {
            text-align: center;
            padding: 20px;
        }

        .step-icon {
            font-size: 2.5rem;
            color: var(--festival-primary);
            margin-bottom: 15px;
        }

        .step-text {
            font-size: 0.95rem;
            color: var(--festival-text-dark);
            line-height: 1.4;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--festival-primary);
            color: white;
        }

        .btn-secondary {
            background: var(--festival-bg-light);
            color: var(--festival-text-dark);
            border: 2px solid var(--festival-primary);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        /* Print Styles */
        @media print {
            .action-buttons,
            .site-footer {
                display: none;
            }
            
            .confirmation-card {
                box-shadow: none;
                border: 2px solid #000;
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.2rem;
            }
            
            .confirmation-body {
                padding: 20px;
            }
            
            .booking-details-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
        }

        /* Error State */
        .error-state {
            text-align: center;
            padding: 80px 20px;
        }

        .error-icon {
            font-size: 4rem;
            color: var(--festival-accent);
            margin-bottom: 20px;
        }

        .error-title {
            font-size: 2rem;
            color: var(--festival-text-dark);
            margin-bottom: 15px;
        }
    </style>
</head>
<body class="<?php echo $page_class; ?>">
    <?php include('includes/header.php'); ?>

    <!-- THANK YOU HERO -->
    <section class="thank-you-hero">
        <div class="container">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1 class="hero-title">Booking Confirmed! 🎉</h1>
            <p class="hero-subtitle">Thank you for choosing UNIVIBES Festival 2026</p>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <main>
        <div class="container">
            <?php if ($booking_data): ?>
            <!-- BOOKING CONFIRMATION -->
            <section class="confirmation-section">
                <div class="confirmation-card">
                    <div class="confirmation-header">
                        <h2 class="confirmation-title">Booking Confirmation</h2>
                        <div class="booking-number">
                            <?php 
                            $ref_number = $booking_data['order_number'] ?? $booking_data['booking_number'] ?? 'N/A';
                            echo "Reference: " . $ref_number;
                            ?>
                        </div>
                    </div>
                    
                    <div class="confirmation-body">
                        <!-- Booking Details -->
                        <div class="booking-details-grid">
                            <div class="detail-group">
                                <div class="detail-label">Customer Name</div>
                                <div class="detail-value"><?php echo htmlspecialchars($booking_data['customer_name']); ?></div>
                            </div>
                            
                            <div class="detail-group">
                                <div class="detail-label">Email</div>
                                <div class="detail-value"><?php echo htmlspecialchars($booking_data['customer_email']); ?></div>
                            </div>
                            
                            <div class="detail-group">
                                <div class="detail-label">Phone</div>
                                <div class="detail-value"><?php echo htmlspecialchars($booking_data['customer_phone']); ?></div>
                            </div>
                            
                            <div class="detail-group">
                                <div class="detail-label">Booking Type</div>
                                <div class="detail-value"><?php echo ucfirst($booking_data['type']); ?></div>
                            </div>
                            
                            <div class="detail-group">
                                <div class="detail-label">Total Amount</div>
                                <div class="detail-value">E <?php echo number_format($booking_data['total_amount'], 2); ?></div>
                            </div>
                            
                            <div class="detail-group">
                                <div class="detail-label">Booking Date</div>
                                <div class="detail-value">
                                    <?php 
                                    $booking_date = $booking_data['order_date'] ?? $booking_data['booking_date'] ?? date('Y-m-d H:i:s');
                                    echo date('F j, Y \a\t g:i A', strtotime($booking_date));
                                    ?>
                                </div>
                            </div>
                        </div>

                        <!-- Type-Specific Details -->
                        <?php if ($booking_data['type'] === 'ticket'): ?>
                        <div class="detail-group">
                            <div class="detail-label">Ticket Details</div>
                            <div class="detail-value">
                                <?php echo ucfirst($booking_data['ticket_type']); ?> Ticket × <?php echo $booking_data['quantity']; ?>
                            </div>
                        </div>
                        <?php elseif ($booking_data['type'] === 'room'): ?>
                        <div class="detail-group">
                            <div class="detail-label">Stay Details</div>
                            <div class="detail-value">
                                <?php echo ucfirst($booking_data['room_type']); ?> Room • 
                                <?php echo $booking_data['number_of_nights']; ?> nights • 
                                <?php echo $booking_data['number_of_guests']; ?> guests
                            </div>
                        </div>
                        <div class="detail-group">
                            <div class="detail-label">Check-in / Check-out</div>
                            <div class="detail-value">
                                <?php echo date('M j, Y', strtotime($booking_data['check_in_date'])); ?> - 
                                <?php echo date('M j, Y', strtotime($booking_data['check_out_date'])); ?>
                            </div>
                        </div>
                        <?php elseif ($booking_data['type'] === 'vendor'): ?>
                        <div class="detail-group">
                            <div class="detail-label">Vendor Details</div>
                            <div class="detail-value">
                                <?php echo htmlspecialchars($booking_data['business_name']); ?> • 
                                <?php echo ucfirst($booking_data['business_type']); ?> • 
                                <?php echo $booking_data['number_of_days']; ?> days
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- QR CODE SECTION -->
                        <div class="qr-section">
                            <h3 class="qr-title">Your Digital Ticket</h3>
                            <div class="qr-code-container">
                                <?php if ($qr_code_path && file_exists($qr_code_path)): ?>
                                <img src="<?php echo $qr_code_path; ?>" alt="Booking QR Code" class="qr-code">
                                <?php else: ?>
                                <div style="padding: 50px; color: var(--festival-text-medium);">
                                    <i class="fas fa-qrcode" style="font-size: 3rem; margin-bottom: 15px;"></i>
                                    <p>QR Code Generating...</p>
                                </div>
                                <?php endif; ?>
                            </div>
                            <p class="qr-instructions">
                                <strong>Present this QR code at the festival entrance.</strong><br>
                                This digital ticket contains all your booking information and will be scanned for verification.
                            </p>
                        </div>

                        <!-- NEXT STEPS -->
                        <div class="next-steps">
                            <h3 class="steps-title">What's Next?</h3>
                            <div class="steps-grid">
                                <div class="step-item">
                                    <div class="step-icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <p class="step-text">You'll receive a confirmation email with all details within 24 hours</p>
                                </div>
                                <div class="step-item">
                                    <div class="step-icon">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </div>
                                    <p class="step-text">Complete your payment using the method selected during booking</p>
                                </div>
                                <div class="step-item">
                                    <div class="step-icon">
                                        <i class="fas fa-qrcode"></i>
                                    </div>
                                    <p class="step-text">Save or print this QR code - you'll need it for festival entry</p>
                                </div>
                                <div class="step-item">
                                    <div class="step-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <p class="step-text">Mark your calendar! Festival dates: December 15-17, 2026</p>
                                </div>
                            </div>
                        </div>

                        <!-- ACTION BUTTONS -->
                        <div class="action-buttons">
                            <button onclick="window.print()" class="btn btn-primary">
                                <i class="fas fa-print"></i> Print Confirmation
                            </button>
                            <a href="univibes.php" class="btn btn-secondary">
                                <i class="fas fa-home"></i> Back to Home
                            </a>
                            <a href="mailto:?subject=UNIVIBES Festival Booking&body=Check out my booking confirmation!" class="btn btn-secondary">
                                <i class="fas fa-share"></i> Share Booking
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <?php else: ?>
            <!-- ERROR STATE -->
            <section class="confirmation-section">
                <div class="error-state">
                    <div class="error-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h2 class="error-title">Booking Not Found</h2>
                    <p>We couldn't find the booking details you're looking for.</p>
                    <div class="action-buttons" style="margin-top: 30px;">
                        <a href="univibes.php" class="btn btn-primary">
                            <i class="fas fa-home"></i> Back to Booking Page
                        </a>
                        <a href="contact.php" class="btn btn-secondary">
                            <i class="fas fa-envelope"></i> Contact Support
                        </a>
                    </div>
                </div>
            </section>
            <?php endif; ?>
        </div>
    </main>

    <?php include('includes/footer.php'); ?>

    <script>
        // Auto-scroll to confirmation section
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                document.querySelector('.confirmation-section').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }, 500);
        });

        // Print functionality
        function printConfirmation() {
            window.print();
        }

        // Share functionality
        function shareBooking() {
            if (navigator.share) {
                navigator.share({
                    title: 'UNIVIBES Festival Booking',
                    text: 'Check out my UNIVIBES Festival 2026 booking confirmation!',
                    url: window.location.href
                });
            } else {
                // Fallback for browsers that don't support Web Share API
                const emailSubject = 'UNIVIBES Festival Booking Confirmation';
                const emailBody = `Check out my UNIVIBES Festival 2026 booking confirmation!`;
                window.location.href = `mailto:?subject=${encodeURIComponent(emailSubject)}&body=${encodeURIComponent(emailBody)}`;
            }
        }
    </script>
</body>
</html>