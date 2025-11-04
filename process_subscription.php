<?php
include('dbConfig.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1️⃣ Clean inputs
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $membership_plan = trim($_POST['membership_plan']);
    $payment_method = trim($_POST['payment_method']);
    $additional_info = trim($_POST['additional_info']);
    $subscription_date = date('Y-m-d');
    $status = "Pending";
    // Check if email exists in alumni table
$stmt_alumni = $conn->prepare("SELECT id FROM alumni WHERE email = ?");
$stmt_alumni->bind_param("s", $email);
$stmt_alumni->execute();
$stmt_alumni->store_result();

if ($stmt_alumni->num_rows === 0) {
    $stmt_alumni->close();
    echo "<script>
            alert('Only registered alumni can subscribe. Please check your email or register as an alumni first.');
            window.location.href='subscription.php';
          </script>";
    exit();
}
$stmt_alumni->close();


    // 2️⃣ Handle affiliate_id
    $affiliate_id = isset($_POST['affiliate_id']) && !empty($_POST['affiliate_id']) ? $conn->real_escape_string($_POST['affiliate_id']) : null;
// 3️⃣ Handle bank details if payment method is credit or debit card
$bank_name = !empty($_POST['bank_name']) ? trim($_POST['bank_name']) : null;
$branch_name = !empty($_POST['branch_name']) ? trim($_POST['branch_name']) : null;
$branch_code = !empty($_POST['branch_code']) ? trim($_POST['branch_code']) : null;
$account_number = !empty($_POST['account_number']) ? trim($_POST['account_number']) : null;

    // Optional: validate affiliate exists
    if ($affiliate_id !== null) {
        $stmt_aff = $conn->prepare("SELECT id FROM affiliates WHERE id = ?");
        $stmt_aff->bind_param("i", $affiliate_id);
        $stmt_aff->execute();
        $result_aff = $stmt_aff->get_result();
        if ($result_aff->num_rows === 0) {
            $affiliate_id = null; // invalid affiliate
        }
        $stmt_aff->close();
    }

    // 3️⃣ Check if email already exists
    $stmt_email = $conn->prepare("SELECT id FROM members WHERE email = ?");
    $stmt_email->bind_param("s", $email);
    $stmt_email->execute();
    $stmt_email->store_result();

    if ($stmt_email->num_rows > 0) {
        $stmt_email->close();
        echo "<script>
                alert('The email address you entered is already subscribed.');
                window.location.href='subscription.php';
              </script>";
        exit();
    }
    $stmt_email->close();

    // 4️⃣ Insert new member
  $stmt_insert = $conn->prepare("INSERT INTO members 
    (full_name, email, phone, membership_plan, payment_method, additional_info, subscription_date, status, affiliate_id, created_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

$stmt_insert->bind_param(
    "sssssssis",
    $full_name,
    $email,
    $phone,
    $membership_plan,
    $payment_method,
    $additional_info,
    $subscription_date,
    $status,
    $affiliate_id
);



    if ($stmt_insert->execute()) {
        $stmt_insert->close();
        header("Location: thankyouSub.php");
        exit();
    } else {
        echo "<script>
                alert('Error: " . addslashes($stmt_insert->error) . "');
                window.location.href='subscription.php';
              </script>";
    }

    $conn->close();
}
?>
