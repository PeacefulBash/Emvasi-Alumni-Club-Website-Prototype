<?php
/**
 * ====================================================================
 * UNIVIBES FESTIVAL - COMPLETE BOOKING SYSTEM
 * ====================================================================
 */

// Include database configuration
require_once('dbConfig.php');

// Set current page class for styling
$current_page = basename($_SERVER['PHP_SELF']);
$page_class = str_replace('.php', '-page', $current_page);

// Success message handling
$booking_success = isset($_GET['success']) ? true : false;

// Get real data from database or use fallback
$ticket_availability = [];
$room_availability = [];
$vendor_spaces = [];

try {
    // Get ticket availability
    $ticket_result = $conn->query("SELECT ticket_type, ticket_price, total_tickets, tickets_sold, tickets_available FROM festival_tickets");
    while ($row = $ticket_result->fetch_assoc()) {
        $ticket_availability[$row['ticket_type']] = $row;
        $ticket_availability[$row['ticket_type']]['percentage'] = round(($row['tickets_sold'] / $row['total_tickets']) * 100);
    }

    // Get room availability
    $room_result = $conn->query("SELECT room_type, room_price, total_rooms, rooms_booked, rooms_available FROM festival_accommodation");
    while ($row = $room_result->fetch_assoc()) {
        $room_availability[$row['room_type']] = $row;
        $room_availability[$row['room_type']]['percentage'] = round(($row['rooms_booked'] / $row['total_rooms']) * 100);
    }

    // Get vendor spaces
    $vendor_result = $conn->query("SELECT space_type, space_price, total_spaces, spaces_booked, spaces_available FROM festival_vendor_spaces");
    while ($row = $vendor_result->fetch_assoc()) {
        $vendor_spaces[$row['space_type']] = $row;
        $vendor_spaces[$row['space_type']]['percentage'] = round(($row['spaces_booked'] / $row['total_spaces']) * 100);
    }

} catch (Exception $e) {
    // Fallback data if database is not set up
    $ticket_availability = [
        'premium' => ['ticket_type' => 'premium', 'ticket_price' => 500, 'total_tickets' => 500, 'tickets_sold' => 387, 'tickets_available' => 113, 'percentage' => 77],
        'general' => ['ticket_type' => 'general', 'ticket_price' => 300, 'total_tickets' => 2000, 'tickets_sold' => 1642, 'tickets_available' => 358, 'percentage' => 82],
        'kids' => ['ticket_type' => 'kids', 'ticket_price' => 150, 'total_tickets' => 300, 'tickets_sold' => 215, 'tickets_available' => 85, 'percentage' => 72],
        'vip' => ['ticket_type' => 'vip', 'ticket_price' => 800, 'total_tickets' => 100, 'tickets_sold' => 89, 'tickets_available' => 11, 'percentage' => 89]
    ];

    $room_availability = [
        'single' => ['room_type' => 'single', 'room_price' => 200, 'total_rooms' => 50, 'rooms_booked' => 42, 'rooms_available' => 8, 'percentage' => 84],
        'double' => ['room_type' => 'double', 'room_price' => 300, 'total_rooms' => 30, 'rooms_booked' => 25, 'rooms_available' => 5, 'percentage' => 83],
        'family' => ['room_type' => 'family', 'room_price' => 450, 'total_rooms' => 20, 'rooms_booked' => 18, 'rooms_available' => 2, 'percentage' => 90]
    ];

    $vendor_spaces = [
        'premium' => ['space_type' => 'premium', 'space_price' => 2500, 'total_spaces' => 10, 'spaces_booked' => 7, 'spaces_available' => 3, 'percentage' => 70],
        'standard' => ['space_type' => 'standard', 'space_price' => 1500, 'total_spaces' => 15, 'spaces_booked' => 7, 'spaces_available' => 8, 'percentage' => 47],
        'basic' => ['space_type' => 'basic', 'space_price' => 800, 'total_spaces' => 25, 'spaces_booked' => 10, 'spaces_available' => 15, 'percentage' => 40]
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNIVIBES Festival 2024 - Book Tickets & Vendor Spaces</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="includes/assets/css/style.css">
    <style>
        /* ====================================================================
           FESTIVAL COLOR SCHEME
           ==================================================================== */
        :root {
            --festival-primary: #13185aff;
            --festival-secondary: #5544b8ff;
            --festival-accent: #7d07ebff;
            --festival-success: #0b018fff;
            --festival-info: #1E90FF;
            --festival-bg-light: #474743ff;
            --festival-bg-dark: #2F4F4F;
            --festival-bg-white: #b3b2b6ff;
            --festival-text-dark: #ffffffff;
            --festival-text-medium: #696969;
            --festival-text-light: #808080;
            --festival-text-white: #ddddddff;
        }

        body.festival_vendor-page {
            background: linear-gradient(135deg, var(--festival-bg-light) 0%, #F5F5DC 100%);
            font-family: 'Poppins', sans-serif;
            color: var(--festival-text-dark);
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

        /* ====================================================================
           HERO SECTION WITH COUNTDOWN
           ==================================================================== */
        .festival-hero {
            background: linear-gradient(135deg, var(--festival-bg-dark) 0%, var(--festival-primary) 100%);
            color: var(--festival-text-white);
            padding: 80px 0 60px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .festival-hero::before {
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

        .festival-hero .container {
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 3.5rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-subtitle {
            font-size: 1.4rem;
            font-weight: 300;
            margin-bottom: 30px;
            color: var(--festival-secondary);
        }

        .countdown-timer {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 30px 0;
        }

        .countdown-item {
            background: rgba(255,255,255,0.2);
            padding: 15px 20px;
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }

        .countdown-number {
            font-size: 2.5rem;
            font-weight: 700;
            display: block;
        }

        .countdown-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .urgent-badge {
            background: var(--festival-accent);
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            margin-top: 15px;
            display: inline-block;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        /* ====================================================================
           TICKET SALES SECTION WITH SCARCITY MARKETING
           ==================================================================== */
        .tickets-section {
            padding: 80px 0;
            background: var(--festival-bg-white);
        }

        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-header h2 {
            font-size: 2.8rem;
            color: var(--festival-primary);
            margin-bottom: 15px;
        }

        .section-description {
            color: var(--festival-text-medium);
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
        }

        .scarcity-alert {
            background: linear-gradient(135deg, #FFE4E1 0%, #3012b6ff 100%);
            border: 2px solid var(--festival-accent);
            border-radius: 15px;
            padding: 20px;
            margin: 30px 0;
            text-align: center;
        }

        .scarcity-alert i {
            color: var(--festival-accent);
            font-size: 1.5rem;
            margin-right: 10px;
        }

        .tickets-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .ticket-card {
            background: var(--festival-bg-white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: 3px solid transparent;
            position: relative;
        }

        .ticket-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .ticket-card.popular {
            border-color: var(--festival-secondary);
            transform: scale(1.05);
        }

        .ticket-card.popular::before {
            content: 'MOST POPULAR';
            position: absolute;
            top: 15px;
            right: -35px;
            background: var(--festival-secondary);
            color: var(--festival-text-dark);
            padding: 8px 40px;
            font-size: 0.8rem;
            font-weight: 700;
            transform: rotate(45deg);
            z-index: 2;
        }

        .ticket-header {
            padding: 25px;
            text-align: center;
            color: var(--festival-text-white);
            position: relative;
        }

        .ticket-header.premium { background: linear-gradient(135deg, #160261ff 0%, #f3f3f5ff 100%); }
        .ticket-header.vip { background: linear-gradient(135deg, #fa0505ff 0%, #b8ade9ff 100%); }
        .ticket-header.general { background: linear-gradient(135deg, #1E90FF 0%, #4169E1 100%); }
        .ticket-header.kids { background: linear-gradient(135deg, #2b3ea7ff 0%, #7390c5ff 100%); }

        .ticket-type {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .ticket-price {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .ticket-features {
            padding: 25px;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0 0 20px 0;
        }

        .feature-list li {
            padding: 8px 0;
            display: flex;
            align-items: center;
        }

        .feature-list i {
            color: var(--festival-success);
            margin-right: 10px;
            font-size: 1rem;
        }

        .availability-meter {
            margin: 20px 0;
        }

        .meter-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .meter-bar {
            height: 8px;
            background: #eee;
            border-radius: 4px;
            overflow: hidden;
        }

        .meter-fill {
            height: 100%;
            background: var(--festival-success);
            border-radius: 4px;
            transition: width 0.3s ease;
        }

        .meter-fill.high { background: var(--festival-accent); }
        .meter-fill.medium { background: #5495dfff; }

        .low-stock {
            color: var(--festival-accent);
            font-weight: 600;
            font-size: 0.9rem;
            text-align: center;
            margin: 10px 0;
        }

        .buy-ticket-btn {
            width: 100%;
            padding: 15px;
            background: var(--festival-primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .buy-ticket-btn:hover {
            background: var(--festival-bg-dark);
            transform: translateY(-2px);
        }

        /* ====================================================================
           ACCOMMODATION SECTION
           ==================================================================== */
        .accommodation-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #F8F8FF 0%, #F0F8FF 100%);
        }

        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .room-card {
            background: var(--festival-bg-white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.15);
        }

        .room-image {
            height: 200px;
            background: linear-gradient(135deg, var(--festival-primary) 0%, var(--festival-bg-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }

        .room-content {
            padding: 25px;
        }

        .room-type {
            font-size: 1.4rem;
            color: var(--festival-primary);
            margin-bottom: 10px;
        }

        .room-price {
            font-size: 1.8rem;
            color: var(--festival-success);
            font-weight: 700;
            margin-bottom: 15px;
        }

        .room-features {
            margin-bottom: 20px;
        }

        .room-features span {
            display: inline-block;
            background: var(--festival-bg-light);
            padding: 5px 12px;
            border-radius: 15px;
            margin: 0 5px 5px 0;
            font-size: 0.85rem;
        }

        .book-room-btn {
            width: 100%;
            padding: 12px;
            background: var(--festival-info);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .book-room-btn:hover {
            background: #1a75ff;
            transform: translateY(-2px);
        }

        /* ====================================================================
           VENDOR SPACES SECTION
           ==================================================================== */
        .spaces-section {
            padding: 80px 0;
            background: var(--festival-bg-white);
        }

        .spaces-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .space-card {
            background: var(--festival-bg-white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: 3px solid transparent;
        }

        .space-card:hover {
            transform: translateY(-8px);
            border-color: var(--festival-secondary);
            box-shadow: 0 12px 35px rgba(0,0,0,0.15);
        }

        .space-card.premium { border-color: var(--festival-secondary); }
        .space-card.standard { border-color: var(--festival-primary); }
        .space-card.basic { border-color: var(--festival-info); }

        .space-header {
            padding: 25px;
            text-align: center;
            color: var(--festival-text-white);
        }

        .space-header.premium { background: linear-gradient(135deg, var(--festival-secondary) 0%, #5648d3ff 100%); }
        .space-header.standard { background: linear-gradient(135deg, var(--festival-primary) 0%, #208ed8ff 100%); }
        .space-header.basic { background: linear-gradient(135deg, var(--festival-info) 0%, #4169E1 100%); }

        .space-type {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .space-price {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .space-period {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .space-features {
            padding: 25px;
        }

        .availability-badge {
            display: inline-block;
            background: var(--festival-success);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-top: 15px;
        }

        .availability-badge.low {
            background: var(--festival-accent);
        }

        .book-space-btn {
            width: 100%;
            padding: 15px;
            background: var(--festival-primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
        }

        .book-space-btn:hover {
            background: var(--festival-bg-dark);
            transform: translateY(-2px);
        }

        /* ====================================================================
           MODAL STYLES
           ==================================================================== */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .booking-modal {
            background: var(--festival-bg-white);
            border-radius: 20px;
            max-width: 600px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .modal-header {
            background: linear-gradient(135deg, var(--festival-primary) 0%, var(--festival-bg-dark) 100%);
            color: var(--festival-text-white);
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 20px 20px 0 0;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 1.8rem;
            color: var(--festival-text-white);
        }

        .close-modal {
            background: none;
            border: none;
            color: var(--festival-text-white);
            font-size: 2rem;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .close-modal:hover {
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 30px;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: var(--festival-text-dark);
            font-weight: 600;
            font-size: 1rem;
        }

        .form-label .required {
            color: var(--festival-accent);
            margin-left: 3px;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 14px 18px;
            background: var(--festival-bg-white);
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            color: var(--festival-text-dark);
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--festival-primary);
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .selected-item-info {
            background: var(--festival-bg-light);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 4px solid var(--festival-primary);
        }

        .item-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .item-name {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--festival-primary);
        }

        .item-cost {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--festival-success);
        }

        .submit-booking-btn {
            width: 100%;
            padding: 18px;
            background: var(--festival-success);
            color: var(--festival-text-white);
            border: none;
            border-radius: 8px;
            font-size: 1.2rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
        }

        .submit-booking-btn:hover {
            background: #1E7A1E;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(34, 139, 34, 0.3);
        }

        .submit-booking-btn i {
            margin-right: 10px;
        }

        /* ====================================================================
           RESPONSIVE DESIGN
           ==================================================================== */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            .hero-subtitle {
                font-size: 1.1rem;
            }
            .countdown-timer {
                gap: 10px;
            }
            .countdown-item {
                padding: 10px 15px;
            }
            .countdown-number {
                font-size: 2rem;
            }
            .tickets-grid,
            .rooms-grid,
            .spaces-grid {
                grid-template-columns: 1fr;
            }
            .ticket-card.popular {
                transform: none;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
            .modal-body {
                padding: 20px;
            }
        }
    </style>
</head>
<body class="<?php echo $page_class; ?>">
    <?php include('includes/header.php'); ?>
    
    <!-- SUCCESS MESSAGE -->
    <?php if ($booking_success): ?>
    <div class="success-message show">
        <i class="fas fa-check-circle"></i>
        <strong>Booking Submitted Successfully!</strong> We've received your booking and will contact you shortly.
    </div>
    <?php endif; ?>

    <!-- HERO SECTION WITH COUNTDOWN -->
    <section class="festival-hero">
        <div class="container">
            <h1 class="hero-title">UNIVIBES Festival 2026</h1>
            <p class="hero-subtitle">The Ultimate Campus Experience - Limited Tickets Available!</p>
            
            <div class="countdown-timer">
                <div class="countdown-item">
                    <span class="countdown-number" id="days">00</span>
                    <span class="countdown-label">Days</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-number" id="hours">00</span>
                    <span class="countdown-label">Hours</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-number" id="minutes">00</span>
                    <span class="countdown-label">Minutes</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-number" id="seconds">00</span>
                    <span class="countdown-label">Seconds</span>
                </div>
            </div>
            
            <div class="urgent-badge">
                <i class="fas fa-exclamation-triangle"></i>
                LAST CHANCE! Premium tickets selling fast - Don't miss out!
            </div>
        </div>
    </section>

    <!-- TICKET SALES SECTION -->
    <section class="tickets-section">
        <div class="container">
            <div class="section-header">
                <h2>🎫 Festival Tickets</h2>
                <p class="section-description">Choose your festival experience. Limited tickets available - Book now to avoid disappointment!</p>
            </div>

            <!-- Scarcity Alert -->
            <div class="scarcity-alert">
                <i class="fas fa-fire"></i>
                <strong>HOT DEAL:</strong> Over <?php echo $ticket_availability['premium']['percentage']; ?>% of Premium tickets already sold! 
                Only <?php echo $ticket_availability['premium']['tickets_available']; ?> left at this price.
            </div>
            
            <div class="tickets-grid">
                <!-- VIP TICKET -->
                <div class="ticket-card">
                    <div class="ticket-header vip">
                        <div class="ticket-type">VIP Experience</div>
                        <div class="ticket-price">E <?php echo $ticket_availability['vip']['ticket_price']; ?></div>
                        <div class="ticket-period">All Access Pass</div>
                    </div>
                    <div class="ticket-features">
                        <ul class="feature-list">
                            <li><i class="fas fa-check"></i> Front Row Stage Access</li>
                            <li><i class="fas fa-check"></i> VIP Lounge Access</li>
                            <li><i class="fas fa-check"></i> Meet & Greet with Artists</li>
                            <li><i class="fas fa-check"></i> Premium Festival Merch Pack</li>
                        </ul>
                        
                        <div class="availability-meter">
                            <div class="meter-label">
                                <span>Available: <?php echo $ticket_availability['vip']['tickets_available']; ?>/<?php echo $ticket_availability['vip']['total_tickets']; ?></span>
                                <span><?php echo $ticket_availability['vip']['percentage']; ?>% Sold</span>
                            </div>
                            <div class="meter-bar">
                                <div class="meter-fill high" style="width: <?php echo $ticket_availability['vip']['percentage']; ?>%"></div>
                            </div>
                        </div>
                        
                        <?php if ($ticket_availability['vip']['tickets_available'] < 20): ?>
                        <div class="low-stock">
                            <i class="fas fa-bolt"></i> Almost Gone! Only <?php echo $ticket_availability['vip']['tickets_available']; ?> left
                        </div>
                        <?php endif; ?>
                        
                        <button class="buy-ticket-btn" onclick="openBookingModal('ticket', 'vip', <?php echo $ticket_availability['vip']['ticket_price']; ?>, 'VIP Experience')">
                            <i class="fas fa-ticket-alt"></i> Book VIP Ticket
                        </button>
                    </div>
                </div>

                <!-- PREMIUM TICKET -->
                <div class="ticket-card popular">
                    <div class="ticket-header premium">
                        <div class="ticket-type">Premium Access</div>
                        <div class="ticket-price">E <?php echo $ticket_availability['premium']['ticket_price']; ?></div>
                        <div class="ticket-period">3-Day Pass</div>
                    </div>
                    <div class="ticket-features">
                        <ul class="feature-list">
                            <li><i class="fas fa-check"></i> 3-Day Festival Access</li>
                            <li><i class="fas fa-check"></i> Priority Stage Viewing</li>
                            <li><i class="fas fa-check"></i> Premium Merchandise Item</li>
                            <li><i class="fas fa-check"></i> Fast Track Entry</li>
                        </ul>
                        
                        <div class="availability-meter">
                            <div class="meter-label">
                                <span>Available: <?php echo $ticket_availability['premium']['tickets_available']; ?>/<?php echo $ticket_availability['premium']['total_tickets']; ?></span>
                                <span><?php echo $ticket_availability['premium']['percentage']; ?>% Sold</span>
                            </div>
                            <div class="meter-bar">
                                <div class="meter-fill high" style="width: <?php echo $ticket_availability['premium']['percentage']; ?>%"></div>
                            </div>
                        </div>
                        
                        <div class="low-stock">
                            <i class="fas fa-exclamation-circle"></i> Selling Fast! Book now to secure your spot
                        </div>
                        
                        <button class="buy-ticket-btn" onclick="openBookingModal('ticket', 'premium', <?php echo $ticket_availability['premium']['ticket_price']; ?>, 'Premium Access')">
                            <i class="fas fa-crown"></i> Book Premium Ticket
                        </button>
                    </div>
                </div>

                <!-- GENERAL TICKET -->
                <div class="ticket-card">
                    <div class="ticket-header general">
                        <div class="ticket-type">General Admission</div>
                        <div class="ticket-price">E <?php echo $ticket_availability['general']['ticket_price']; ?></div>
                        <div class="ticket-period">3-Day Pass</div>
                    </div>
                    <div class="ticket-features">
                        <ul class="feature-list">
                            <li><i class="fas fa-check"></i> 3-Day Festival Access</li>
                            <li><i class="fas fa-check"></i> Main Stage Access</li>
                            <li><i class="fas fa-check"></i> Food Court Access</li>
                            <li><i class="fas fa-check"></i> Festival Activities</li>
                        </ul>
                        
                        <div class="availability-meter">
                            <div class="meter-label">
                                <span>Available: <?php echo $ticket_availability['general']['tickets_available']; ?>/<?php echo $ticket_availability['general']['total_tickets']; ?></span>
                                <span><?php echo $ticket_availability['general']['percentage']; ?>% Sold</span>
                            </div>
                            <div class="meter-bar">
                                <div class="meter-fill medium" style="width: <?php echo $ticket_availability['general']['percentage']; ?>%"></div>
                            </div>
                        </div>
                        
                        <button class="buy-ticket-btn" onclick="openBookingModal('ticket', 'general', <?php echo $ticket_availability['general']['ticket_price']; ?>, 'General Admission')">
                            <i class="fas fa-music"></i> Book General Ticket
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ACCOMMODATION SECTION -->
    <section class="accommodation-section">
        <div class="container">
            <div class="section-header">
                <h2>🏨 Festival Accommodation</h2>
                <p class="section-description">Stay close to the action with our premium accommodation options</p>
            </div>
            
            <div class="rooms-grid">
                <!-- SINGLE ROOM -->
                <div class="room-card">
                    <div class="room-image">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="room-content">
                        <h3 class="room-type">Single Room</h3>
                        <div class="room-price">E <?php echo $room_availability['single']['room_price']; ?>/night</div>
                        <div class="room-features">
                            <span>Single bed</span>
                            <span>Private bathroom</span>
                            <span>Free WiFi</span>
                            <span>Air conditioning</span>
                        </div>
                        <div class="availability-meter">
                            <div class="meter-label">
                                <span>Available: <?php echo $room_availability['single']['rooms_available']; ?>/<?php echo $room_availability['single']['total_rooms']; ?></span>
                                <span><?php echo $room_availability['single']['percentage']; ?>% Booked</span>
                            </div>
                            <div class="meter-bar">
                                <div class="meter-fill high" style="width: <?php echo $room_availability['single']['percentage']; ?>%"></div>
                            </div>
                        </div>
                        <?php if ($room_availability['single']['rooms_available'] < 5): ?>
                        <div class="low-stock">
                            <i class="fas fa-exclamation-triangle"></i> Only <?php echo $room_availability['single']['rooms_available']; ?> rooms left!
                        </div>
                        <?php endif; ?>
                        <button class="book-room-btn" onclick="openBookingModal('room', 'single', <?php echo $room_availability['single']['room_price']; ?>, 'Single Room')">
                            Book Single Room
                        </button>
                    </div>
                </div>

                <!-- DOUBLE ROOM -->
                <div class="room-card">
                    <div class="room-image">
                        <i class="fas fa-bed"></i>
                    </div>
                    <div class="room-content">
                        <h3 class="room-type">Double Room</h3>
                        <div class="room-price">E <?php echo $room_availability['double']['room_price']; ?>/night</div>
                        <div class="room-features">
                            <span>Double bed</span>
                            <span>Private bathroom</span>
                            <span>Free WiFi</span>
                            <span>Mini fridge</span>
                        </div>
                        <div class="availability-meter">
                            <div class="meter-label">
                                <span>Available: <?php echo $room_availability['double']['rooms_available']; ?>/<?php echo $room_availability['double']['total_rooms']; ?></span>
                                <span><?php echo $room_availability['double']['percentage']; ?>% Booked</span>
                            </div>
                            <div class="meter-bar">
                                <div class="meter-fill high" style="width: <?php echo $room_availability['double']['percentage']; ?>%"></div>
                            </div>
                        </div>
                        <?php if ($room_availability['double']['rooms_available'] < 3): ?>
                        <div class="low-stock">
                            <i class="fas fa-exclamation-triangle"></i> Only <?php echo $room_availability['double']['rooms_available']; ?> rooms left!
                        </div>
                        <?php endif; ?>
                        <button class="book-room-btn" onclick="openBookingModal('room', 'double', <?php echo $room_availability['double']['room_price']; ?>, 'Double Room')">
                            Book Double Room
                        </button>
                    </div>
                </div>

                <!-- FAMILY SUITE -->
                <div class="room-card">
                    <div class="room-image">
                        <i class="fas fa-home"></i>
                    </div>
                    <div class="room-content">
                        <h3 class="room-type">Family Suite</h3>
                        <div class="room-price">E <?php echo $room_availability['family']['room_price']; ?>/night</div>
                        <div class="room-features">
                            <span>Sleeps 4</span>
                            <span>2 Bedrooms</span>
                            <span>Kitchenette</span>
                            <span>Living area</span>
                        </div>
                        <div class="availability-meter">
                            <div class="meter-label">
                                <span>Available: <?php echo $room_availability['family']['rooms_available']; ?>/<?php echo $room_availability['family']['total_rooms']; ?></span>
                                <span><?php echo $room_availability['family']['percentage']; ?>% Booked</span>
                            </div>
                            <div class="meter-bar">
                                <div class="meter-fill high" style="width: <?php echo $room_availability['family']['percentage']; ?>%"></div>
                            </div>
                        </div>
                        <?php if ($room_availability['family']['rooms_available'] < 3): ?>
                        <div class="low-stock">
                            <i class="fas fa-exclamation-triangle"></i> Only <?php echo $room_availability['family']['rooms_available']; ?> suites left!
                        </div>
                        <?php endif; ?>
                        <button class="book-room-btn" onclick="openBookingModal('room', 'family', <?php echo $room_availability['family']['room_price']; ?>, 'Family Suite')">
                            Book Family Suite
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- VENDOR SPACES SECTION -->
    <section class="spaces-section">
        <div class="container">
            <div class="section-header">
                <h2>📍 Vendor Spaces</h2>
                <p class="section-description">Book your spot at the most anticipated campus festival of the year</p>
            </div>
            
            <div class="spaces-grid">
                <!-- PREMIUM SPACE -->
                <div class="space-card premium">
                    <div class="space-header premium">
                        <div class="space-type">🌟 Premium Space</div>
                        <div class="space-price">E <?php echo $vendor_spaces['premium']['space_price']; ?></div>
                        <div class="space-period">Per Festival Day</div>
                    </div>
                    <div class="space-features">
                        <ul class="feature-list">
                            <li><i class="fas fa-check"></i> Prime Location - Main Stage</li>
                            <li><i class="fas fa-check"></i> 6m x 4m Space</li>
                            <li><i class="fas fa-check"></i> Premium Branding</li>
                            <li><i class="fas fa-check"></i> VIP Access Passes</li>
                        </ul>
                        <div class="availability-badge <?php echo $vendor_spaces['premium']['spaces_available'] < 5 ? 'low' : ''; ?>">
                            <?php echo $vendor_spaces['premium']['spaces_available']; ?> Spaces Left
                        </div>
                        <button class="book-space-btn" onclick="openBookingModal('vendor', 'premium', <?php echo $vendor_spaces['premium']['space_price']; ?>, 'Premium Vendor Space')">
                            <i class="fas fa-crown"></i> Book Premium Space
                        </button>
                    </div>
                </div>

                <!-- STANDARD SPACE -->
                <div class="space-card standard">
                    <div class="space-header standard">
                        <div class="space-type">⭐ Standard Space</div>
                        <div class="space-price">E <?php echo $vendor_spaces['standard']['space_price']; ?></div>
                        <div class="space-period">Per Festival Day</div>
                    </div>
                    <div class="space-features">
                        <ul class="feature-list">
                            <li><i class="fas fa-check"></i> Food Court Location</li>
                            <li><i class="fas fa-check"></i> 4m x 3m Space</li>
                            <li><i class="fas fa-check"></i> Standard Branding</li>
                            <li><i class="fas fa-check"></i> General Access Passes</li>
                        </ul>
                        <div class="availability-badge">
                            <?php echo $vendor_spaces['standard']['spaces_available']; ?> Spaces Available
                        </div>
                        <button class="book-space-btn" onclick="openBookingModal('vendor', 'standard', <?php echo $vendor_spaces['standard']['space_price']; ?>, 'Standard Vendor Space')">
                            <i class="fas fa-star"></i> Book Standard Space
                        </button>
                    </div>
                </div>

                <!-- BASIC SPACE -->
                <div class="space-card basic">
                    <div class="space-header basic">
                        <div class="space-type">🔹 Basic Space</div>
                        <div class="space-price">E <?php echo $vendor_spaces['basic']['space_price']; ?></div>
                        <div class="space-period">Per Festival Day</div>
                    </div>
                    <div class="space-features">
                        <ul class="feature-list">
                            <li><i class="fas fa-check"></i> General Area Location</li>
                            <li><i class="fas fa-check"></i> 3m x 2m Space</li>
                            <li><i class="fas fa-check"></i> Basic Branding</li>
                            <li><i class="fas fa-check"></i> Vendor Pass</li>
                        </ul>
                        <div class="availability-badge">
                            <?php echo $vendor_spaces['basic']['spaces_available']; ?> Spaces Available
                        </div>
                        <button class="book-space-btn" onclick="openBookingModal('vendor', 'basic', <?php echo $vendor_spaces['basic']['space_price']; ?>, 'Basic Vendor Space')">
                            <i class="fas fa-store"></i> Book Basic Space
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- BOOKING MODAL -->
    <div class="modal-overlay" id="bookingModal">
        <div class="booking-modal">
            <div class="modal-header">
                <h3><i class="fas fa-calendar-check"></i> <span id="modalTitle">Book Now</span></h3>
                <button class="close-modal" onclick="closeBookingModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="modal-body">
                <form id="bookingForm" action="univibes_process.php" method="POST">
                    <!-- SELECTED ITEM INFO -->
                    <div class="selected-item-info">
                        <div class="item-details">
                            <span class="item-name" id="selectedItemName">Premium Ticket</span>
                            <span class="item-cost" id="selectedItemCost">E 500</span>
                        </div>
                        <p id="selectedItemDescription">3-Day festival access with premium benefits</p>
                    </div>
                    
                    <!-- CUSTOMER INFORMATION -->
                    <h4 style="color: var(--festival-primary); margin-bottom: 20px; border-bottom: 2px solid #ddd; padding-bottom: 10px;">
                        <i class="fas fa-user"></i> Your Information
                    </h4>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">
                                Full Name <span class="required">*</span>
                            </label>
                            <input type="text" name="customer_name" class="form-input" placeholder="Enter your full name" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                Phone Number <span class="required">*</span>
                            </label>
                            <input type="tel" name="customer_phone" class="form-input" placeholder="+268 XXX XXXX" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            Email Address <span class="required">*</span>
                        </label>
                        <input type="email" name="customer_email" class="form-input" placeholder="your.email@example.com" required>
                    </div>

                    <!-- BOOKING DETAILS -->
                    <div id="bookingDetails">
                        <!-- Dynamic content based on booking type -->
                    </div>

                    <!-- PAYMENT OPTIONS -->
                    <h4 style="color: var(--festival-primary); margin: 30px 0 20px; border-bottom: 2px solid #ddd; padding-bottom: 10px;">
                        <i class="fas fa-credit-card"></i> Payment Information
                    </h4>
                    
                    <div class="form-group">
                        <label class="form-label">
                            Payment Method <span class="required">*</span>
                        </label>
                        <select name="payment_method" class="form-select" required>
                            <option value="">Select payment method</option>
                            <option value="mobile_money">Mobile Money</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="credit_card">Credit Card</option>
                            <option value="cash">Deltapay</option>
                        </select>
                        <small style="color: var(--festival-text-medium); display: block; margin-top: 5px;">
                            <i class="fas fa-info-circle"></i> Payment instructions will be sent to your email
                        </small>
                    </div>

                    <!-- SPECIAL REQUESTS -->
                    <div class="form-group">
                        <label class="form-label">
                            Special Requests (Optional)
                        </label>
                        <textarea name="special_requests" class="form-textarea" placeholder="Any special requirements or requests..." rows="3"></textarea>
                    </div>
                    
                    <!-- COST SUMMARY -->
                    <div class="selected-item-info">
                        <h4 style="color: var(--festival-primary); margin-bottom: 15px;">
                            <i class="fas fa-receipt"></i> Booking Summary
                        </h4>
                        <div class="item-details">
                            <span>Item:</span>
                            <span id="summaryItem">Premium Ticket</span>
                        </div>
                        <div class="item-details">
                            <span>Unit Price:</span>
                            <span id="summaryUnitPrice">E 500</span>
                        </div>
                        <div class="item-details">
                            <span>Quantity/Duration:</span>
                            <span id="summaryQuantity">1</span>
                        </div>
                        <div class="item-details" style="font-size: 1.3rem; font-weight: 700; border-top: 2px solid #ddd; padding-top: 10px;">
                            <span>Total Amount:</span>
                            <span id="summaryTotal" style="color: var(--festival-success);">E 500</span>
                        </div>
                    </div>
                    
                    <!-- Hidden fields -->
                    <input type="hidden" name="booking_type" id="bookingType">
                    <input type="hidden" name="item_type" id="itemType">
                    <input type="hidden" name="unit_price" id="unitPrice">
                    <input type="hidden" name="total_amount" id="totalAmount">
                    
                    <!-- SUBMIT BUTTON -->
                    <button type="submit" class="submit-booking-btn">
                        <i class="fas fa-check-circle"></i> Confirm Booking
                    </button>
                </form>
            </div>
        </div>
    </div>

    <?php include('includes/footer.php'); ?>

    <!-- ====================================================================
         JAVASCRIPT - Booking System
         ==================================================================== -->
    <script>
        // Countdown Timer
        function updateCountdown() {
            const festivalDate = new Date('2026-12-15T00:00:00').getTime();
            const now = new Date().getTime();
            const distance = festivalDate - now;
            
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            
            document.getElementById('days').textContent = days.toString().padStart(2, '0');
            document.getElementById('hours').textContent = hours.toString().padStart(2, '0');
            document.getElementById('minutes').textContent = minutes.toString().padStart(2, '0');
            document.getElementById('seconds').textContent = seconds.toString().padStart(2, '0');
            
            if (distance < 0) {
                clearInterval(countdownTimer);
                document.querySelector('.countdown-timer').innerHTML = '<div class="urgent-badge">Festival Started!</div>';
            }
        }
        
        const countdownTimer = setInterval(updateCountdown, 1000);
        updateCountdown();

        // Booking Modal Functions
        let currentBookingType = '';
        let currentItemType = '';
        let currentUnitPrice = 0;

        function openBookingModal(bookingType, itemType, unitPrice, itemName) {
            currentBookingType = bookingType;
            currentItemType = itemType;
            currentUnitPrice = unitPrice;
            
            const modal = document.getElementById('bookingModal');
            const modalTitle = document.getElementById('modalTitle');
            const itemNameElement = document.getElementById('selectedItemName');
            const itemCostElement = document.getElementById('selectedItemCost');
            const bookingDetails = document.getElementById('bookingDetails');
            
            // Update modal content based on booking type
            modalTitle.textContent = `Book ${itemName}`;
            itemNameElement.textContent = itemName;
            itemCostElement.textContent = `E ${unitPrice}`;
            
            // Set hidden fields
            document.getElementById('bookingType').value = bookingType;
            document.getElementById('itemType').value = itemType;
            document.getElementById('unitPrice').value = unitPrice;
            
            // Generate dynamic form content
            let detailsHTML = '';
            
            if (bookingType === 'ticket') {
                detailsHTML = `
                    <h4 style="color: var(--festival-primary); margin: 30px 0 20px; border-bottom: 2px solid #ddd; padding-bottom: 10px;">
                        <i class="fas fa-ticket-alt"></i> Ticket Details
                    </h4>
                    <div class="form-group">
                        <label class="form-label">
                            Number of Tickets <span class="required">*</span>
                        </label>
                        <select name="quantity" class="form-select" required onchange="updateTotalCost()">
                            <option value="1">1 Ticket</option>
                            <option value="2">2 Tickets</option>
                            <option value="3">3 Tickets</option>
                            <option value="4">4 Tickets</option>
                            <option value="5">5 Tickets</option>
                        </select>
                    </div>`;
                    
            } else if (bookingType === 'room') {
                const tomorrow = new Date();
                tomorrow.setDate(tomorrow.getDate() + 1);
                const nextWeek = new Date();
                nextWeek.setDate(nextWeek.getDate() + 7);
                
                detailsHTML = `
                    <h4 style="color: var(--festival-primary); margin: 30px 0 20px; border-bottom: 2px solid #ddd; padding-bottom: 10px;">
                        <i class="fas fa-calendar-alt"></i> Stay Details
                    </h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">
                                Check-in Date <span class="required">*</span>
                            </label>
                            <input type="date" name="check_in_date" class="form-input" required 
                                   min="${new Date().toISOString().split('T')[0]}" 
                                   value="${tomorrow.toISOString().split('T')[0]}"
                                   onchange="updateTotalCost()">
                        </div>
                        <div class="form-group">
                            <label class="form-label">
                                Check-out Date <span class="required">*</span>
                            </label>
                            <input type="date" name="check_out_date" class="form-input" required 
                                   min="${tomorrow.toISOString().split('T')[0]}"
                                   value="${nextWeek.toISOString().split('T')[0]}"
                                   onchange="updateTotalCost()">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            Number of Guests <span class="required">*</span>
                        </label>
                        <select name="number_of_guests" class="form-select" required>
                            <option value="1">1 Guest</option>
                            <option value="2">2 Guests</option>
                            <option value="3">3 Guests</option>
                            <option value="4">4 Guests</option>
                        </select>
                    </div>`;
                    
            } else if (bookingType === 'vendor') {
                detailsHTML = `
                    <h4 style="color: var(--festival-primary); margin: 30px 0 20px; border-bottom: 2px solid #ddd; padding-bottom: 10px;">
                        <i class="fas fa-store"></i> Vendor Details
                    </h4>
                    <div class="form-group">
                        <label class="form-label">
                            Business Name <span class="required">*</span>
                        </label>
                        <input type="text" name="business_name" class="form-input" placeholder="Enter your business name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            Business Type <span class="required">*</span>
                        </label>
                        <select name="business_type" class="form-select" required>
                            <option value="">Select business type</option>
                            <option value="food">Food & Beverage</option>
                            <option value="clothing">Clothing & Fashion</option>
                            <option value="art">Arts & Crafts</option>
                            <option value="tech">Technology</option>
                            <option value="services">Services</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            Number of Days <span class="required">*</span>
                        </label>
                        <select name="number_of_days" class="form-select" required onchange="updateTotalCost()">
                            <option value="1">1 Day</option>
                            <option value="2">2 Days</option>
                            <option value="3">3 Days (Full Festival)</option>
                        </select>
                    </div>`;
            }
            
            bookingDetails.innerHTML = detailsHTML;
            
            // Update cost summary
            updateTotalCost();
            
            // Show modal
            modal.classList.add('active');
        }

        function closeBookingModal() {
            const modal = document.getElementById('bookingModal');
            modal.classList.remove('active');
        }

        function updateTotalCost() {
            const quantity = getQuantity();
            const totalAmount = currentUnitPrice * quantity;
            
            // Update display
            document.getElementById('summaryItem').textContent = document.getElementById('selectedItemName').textContent;
            document.getElementById('summaryUnitPrice').textContent = `E ${currentUnitPrice}`;
            document.getElementById('summaryQuantity').textContent = getQuantityDisplay();
            document.getElementById('summaryTotal').textContent = `E ${totalAmount}`;
            
            // Update hidden field
            document.getElementById('totalAmount').value = totalAmount;
        }

        function getQuantity() {
            if (currentBookingType === 'ticket') {
                return parseInt(document.querySelector('select[name="quantity"]')?.value || 1);
            } else if (currentBookingType === 'room') {
                const checkIn = new Date(document.querySelector('input[name="check_in_date"]').value);
                const checkOut = new Date(document.querySelector('input[name="check_out_date"]').value);
                const nights = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
                return Math.max(1, nights);
            } else if (currentBookingType === 'vendor') {
                return parseInt(document.querySelector('select[name="number_of_days"]')?.value || 1);
            }
            return 1;
        }

        function getQuantityDisplay() {
            if (currentBookingType === 'ticket') {
                const quantity = getQuantity();
                return `${quantity} ticket${quantity > 1 ? 's' : ''}`;
            } else if (currentBookingType === 'room') {
                const nights = getQuantity();
                return `${nights} night${nights > 1 ? 's' : ''}`;
            } else if (currentBookingType === 'vendor') {
                const days = getQuantity();
                return `${days} day${days > 1 ? 's' : ''}`;
            }
            return '1';
        }

        // Close modal when clicking outside
        document.getElementById('bookingModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeBookingModal();
            }
        });

        // Form submission handling
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show loading state
            const submitBtn = this.querySelector('.submit-booking-btn');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            submitBtn.disabled = true;
            
            // Submit form
            fetch('univibes_process.php', {
                method: 'POST',
                body: new FormData(this)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Booking submitted successfully! We will contact you shortly for payment details.');
                    closeBookingModal();
                    window.location.href = data.redirect_url;
                } else {
                    alert('Error: ' + data.message);
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
    </script>
    
</body>
</html>