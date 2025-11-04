<?php
include('includes/header.php');
include('dbConfig.php');

// Function to generate a random referral code
function generateReferralCode($length = 6) {
    return strtoupper(substr(md5(uniqid(rand(), true)), 0, $length));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    // Generate a unique referral code
    $referral_code = generateReferralCode();

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO affiliates (name, email, phone, referral_code) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $referral_code);

    if ($stmt->execute()) {
        echo "<script>alert('Affiliate registration successful! Your referral code is: " . htmlspecialchars($referral_code) . "');</script>";
    } else {
        echo "<script>alert('Error: " . htmlspecialchars($stmt->error) . "');</script>";
    }

    $stmt->close();
}

$conn->close();
?>

<main>
    <section class="form-section affiliate-form">
        <h2>Affiliate Program Registration</h2>
        <p>Earn rewards when people register or make purchases using your unique referral link.</p>

        <form action="affiliate.php" method="POST">
            <label>Full Name</label>
            <input type="text" name="name" class="bordered-input" required>

            <label>Email</label>
            <input type="email" name="email" class="bordered-input" required>

            <label>Phone</label>
            <input type="text" name="phone" class="bordered-input" required>

            <button type="submit">Register as Affiliate</button>
        </form>
    </section>
</main>

<?php include('includes/footer.php'); ?>
