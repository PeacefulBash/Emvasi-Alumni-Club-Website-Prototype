<?php
include('galadbConfig.php');

// Include the barcode generator library
require_once 'php-barcode-generator-main/src/BarcodeGenerator.php';
require_once 'php-barcode-generator-main/src/BarcodeGeneratorPNG.php';
use Picqer\Barcode\BarcodeGeneratorPNG;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // === 1. Collect and sanitize inputs ===
    $name_or_organization = trim($_POST['name_or_organization']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $booking_type = $_POST['booking_type'];
    $seats_booked = (int)$_POST['seats_booked'];
    $payment_method = $_POST['payment_method'];
    $total_amount = (float)$_POST['total_amount'];

    // Optional debit order details
    $bank_name = $_POST['bank_name'] ?? null;
    $branch_name = $_POST['branch_name'] ?? null;
    $branch_code = $_POST['branch_code'] ?? null;
    $debit_amount = $_POST['debit_amount'] ?? null;

    // === 2. Handle proof of payment upload (if applicable) ===
    $proof_path = null;
    if (($payment_method == 'mobile_money' || $payment_method == 'deltapay') && isset($_FILES['proof_of_payment'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES['proof_of_payment']['name']);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['proof_of_payment']['tmp_name'], $targetFilePath)) {
            $proof_path = $targetFilePath;
        }
    }

    // === 3. Generate unique ticket code and barcode ===
    $ticket_code = 'GALA-' . strtoupper(uniqid());
    $generator = new BarcodeGeneratorPNG();
    $barcodeData = $generator->getBarcode($ticket_code, $generator::TYPE_CODE_128);

    $barcodeDir = 'barcodes/';
    if (!is_dir($barcodeDir)) mkdir($barcodeDir, 0777, true);
    $barcodePath = $barcodeDir . $ticket_code . '.png';
    file_put_contents($barcodePath, $barcodeData);

    // === 4. Insert booking into the database ===
    $query = "INSERT INTO gala_bookings 
        (name_or_organization, email, phone, booking_type, seats_booked, total_amount, 
         payment_method, proof_of_payment, bank_name, branch_name, branch_code, debit_amount, 
         ticket_code, barcode_image)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param(
        "ssssddsssssdss",
        $name_or_organization,
        $email,
        $phone,
        $booking_type,
        $seats_booked,
        $total_amount,
        $payment_method,
        $proof_path,
        $bank_name,
        $branch_name,
        $branch_code,
        $debit_amount,
        $ticket_code,
        $barcodePath
    );

    if ($stmt->execute()) {
        echo "
        <html>
        <head>
            <link rel='stylesheet' href='includes/assets/css/style.css'>
            <meta http-equiv='refresh' content='10;url=gala.php'>
        </head>
        <body class='thank-you'>
            <div class='thank-you-box'>
                <h1>Thank You, $name_or_organization!</h1>
                <p>Your booking for the <strong>EMVASI Alumni Gala Dinner</strong> has been received.</p>
                <p><strong>Booking Type:</strong> $booking_type</p>
                <p><strong>Seats Booked:</strong> $seats_booked</p>
                <p><strong>Total Amount:</strong> E" . number_format($total_amount, 2) . "</p>
                <p><strong>Payment Method:</strong> $payment_method</p>
                <p><strong>Your Ticket Code:</strong> $ticket_code</p>
                <img src='$barcodePath' alt='Ticket Barcode' style='width:250px;height:80px; margin-top:10px;'>
                <p style='margin-top:15px;'><em>Redirecting you back to the Gala page...</em></p>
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
