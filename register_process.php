<?php
// register_process.php
include('dbConfig.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

// --- 1) Collect & sanitize input ---
$student_ID = $_POST['student_ID'] ?? null;
$current_title = $_POST['current_title'] ?? null;
$institution = $_POST['institution'] ?? null;
$highest_education_level = $_POST['highest_education_level'] ?? null;
$date_of_birth = $_POST['date_of_birth'] ?? null;
$name = $_POST['name'] ?? null;
$surname = $_POST['surname'] ?? null;
$email = $_POST['email'] ?? null;
$phone = $_POST['phone'] ?? null;
$campus = $_POST['campus'] ?? null;
$graduation_year = $_POST['graduation_year'] ?? null;
$faculty_associated_with = $_POST['faculty_associated_with'] ?? null;
$ref_code = $_POST['ref_code'] ?? null;

// Payment fields
$payment_method = $_POST['payment_method'] ?? null;
$bank_name = !empty($_POST['bank_name']) ? trim($_POST['bank_name']) : null;
$branch_name = !empty($_POST['branch_name']) ? trim($_POST['branch_name']) : null;
$branch_code = !empty($_POST['branch_code']) ? trim($_POST['branch_code']) : null;
$account_number = !empty($_POST['account_number']) ? trim($_POST['account_number']) : null;

// --- Required validation ---
if (empty($name) || empty($surname) || empty($email)) {
    echo "<script>alert('Please provide name, surname and email.'); window.location.href='register.php';</script>";
    exit;
}

// --- 2) Check for duplicate email ---
$stmt_check = $conn->prepare("SELECT id FROM alumni WHERE email = ?");
if (!$stmt_check) {
    die("Prepare (check email) failed: " . $conn->error);
}
$stmt_check->bind_param("s", $email);
$stmt_check->execute();
$stmt_check->store_result();

if ($stmt_check->num_rows > 0) {
    $stmt_check->close();
    echo "<script>alert('Email already registered. Please login or use a different email.'); window.location.href='register.php';</script>";
    exit;
}
$stmt_check->close();

// --- 3) Resolve affiliate reference ---
$affiliate_id = null;
if (!empty($ref_code)) {
    $stmt_aff = $conn->prepare("SELECT id FROM affiliates WHERE affiliate_code = ?");
    if ($stmt_aff) {
        $stmt_aff->bind_param("s", $ref_code);
        $stmt_aff->execute();
        $res_aff = $stmt_aff->get_result();
        if ($res_aff && $res_aff->num_rows > 0) {
            $row_aff = $res_aff->fetch_assoc();
            $affiliate_id = (int)$row_aff['id'];
        }
        $stmt_aff->close();
    }
}

// --- 4) Handle proof of payment upload (if any) ---
$proof_file_path = null;

if (
    isset($_FILES['proof_of_payment']) &&
    $_FILES['proof_of_payment']['error'] === UPLOAD_ERR_OK &&
    $payment_method !== 'Debit/Credit Card'   // Skip proof for card users
) {
    $upload_dir = __DIR__ . '/uploads/proofs/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_tmp = $_FILES['proof_of_payment']['tmp_name'];
    $file_name = basename($_FILES['proof_of_payment']['name']);
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'pdf'];

    if (in_array($file_ext, $allowed)) {
        $new_name = uniqid('proof_', true) . '.' . $file_ext;
        $target = $upload_dir . $new_name;

        if (move_uploaded_file($file_tmp, $target)) {
            $proof_file_path = 'uploads/proofs/' . $new_name; // relative path to save in DB
        } else {
            die("Error: Could not save proof file.");
        }
    } else {
        die("Invalid proof file type. Only JPG, PNG, or PDF allowed.");
    }
}

// --- 5) Insert new alumni record ---
$sql = "INSERT INTO alumni (
    student_ID,
    current_title,
    institution,
    highest_education_level,
    date_of_birth,
    name,
    surname,
    email,
    phone,
    campus,
    graduation_year,
    faculty_associated_with,
    referred_by,
    payment_method,
    bank_name,
    branch_name,
    branch_code,
    account_number,
    proof_of_payment,
    reg_date
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare (insert alumni) failed: " . $conn->error);
}

$params = [
    $student_ID,
    $current_title,
    $institution,
    $highest_education_level,
    $date_of_birth,
    $name,
    $surname,
    $email,
    $phone,
    $campus,
    $graduation_year,
    $faculty_associated_with,
    $affiliate_id,
    $payment_method,
    $bank_name,
    $branch_name,
    $branch_code,
    $account_number,
    $proof_file_path
];

$types = str_repeat('s', 12) . 'i' . str_repeat('s', 6); // 12 strings, 1 int, 6 strings

$bind_names = [$types];
foreach ($params as $key => &$val) {
    $bind_names[] = &$val;
}
call_user_func_array([$stmt, 'bind_param'], $bind_names);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: thank_you.php");
    exit;
} else {
    $stmt_error = $stmt->error;
    $stmt->close();
    die("Insert failed: " . $stmt_error);
}

$conn->close();
?>
