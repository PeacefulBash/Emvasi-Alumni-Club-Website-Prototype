<?php
include('galadbConfig.php'); // Connect to alumni_db

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form inputs
    $name_or_organization = trim($_POST['name_or_organization']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $booking_type = $_POST['booking_type'];
    $seats_booked = (int)$_POST['seats_booked'];
   $payment = isset($_POST['payment']) ? $_POST['payment'] : 'pending';


    // Determine price
    $price = ($booking_type === 'Corporate Table') ? 30000 : 800;
    $total_amount = $price * $seats_booked;

    // Prepare insert query (match your columns)
    $sql = "INSERT INTO gala_bookings (name_or_organization, email, payment, phone, booking_type, seats_booked, total_amount)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    // Check if prepare() failed
    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param("sssssid", $name_or_organization, $email, $payment, $phone, $booking_type, $seats_booked, $total_amount);

    // Execute and handle response
    if ($stmt->execute()) {
        echo "
        <html>
            <head>
                <meta http-equiv='refresh' content='5;url=gala.php'>
                <link rel='stylesheet' href='includes/assets/css/style.css'>
            </head>
            <body class='thank-you'>
                <div class='thank-you-box'>
                    <h1>🎭 Thank You, $name_or_organization!</h1>
                    <p>Your booking for the <strong>EMVASI Gala Dinner</strong> has been received.</p>
                    <p><strong>Booking Type:</strong> $booking_type</p>
                    <p><strong>Seats Booked:</strong> $seats_booked</p>
                    <p><strong>Total Amount:</strong> E" . number_format($total_amount, 2) . "</p>
                    <p>Payment Method: $payment</p>
                    <p><em>Redirecting you back to the Gala page...</em></p>
                </div>
            </body>
        </html>
        ";
    } else {
        echo "Error executing query: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
