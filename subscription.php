<!DOCTYPE html>
<html lang="en">
    <?php
    include('includes/header.php');
    include('dbConfig.php'); // <- make sure this is before using $conn

    $affiliate_id = null; 
    $affiliate_name = "";

    // Handle query string affiliate
    if (isset($_GET['ref'])) {
        $ref_code = $_GET['ref'];
        $stmt = $conn->prepare("SELECT id, name FROM affiliates WHERE affiliate_code = ?");
        $stmt->bind_param("s", $ref_code);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $affiliate = $result->fetch_assoc();
            $affiliate_id = $affiliate['id'];
            $affiliate_name = $affiliate['name'];
        }
        $stmt->close();
    }
    ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Club Membership Subscription</title>
    <style>
        /* ===== GLOBAL STYLES ===== */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Poppins", sans-serif;
            color: #2d0769;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: linear-gradient(135deg, #454546ff 0%, #dedfe0ff 100%);
        }

        /* ===== MAIN CONTENT ===== */
        main {
            flex: 1;
            padding-top: 40px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ===== HERO SECTION ===== */
        .hero {
            background: linear-gradient(135deg, rgba(26, 54, 93, 0.9) 0%, rgba(45, 55, 72, 0.9) 100%), url('images/club-hero.jpg') center/cover;
            color: white;
            padding: 80px 0;
            text-align: center;
            width: 100%;
            margin-bottom: 40px;
            border-radius: 0 0 20px 20px;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .hero h1 {
            font-size: 2.8rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .hero-subtitle {
            font-size: 1.4rem;
            margin-bottom: 1.5rem;
            color: #e2e8f0;
            font-weight: 300;
        }

        .hero-description {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 2.5rem;
            color: #cbd5e0;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 8px;
            background: #ffce00;
            color: #1a1a1a;
            text-decoration: none;
            font-weight: 600;
            margin-top: 10px;
        }

        /* ===== SUBSCRIPTION PACKAGES ===== */
        .subscription-section {
            padding: 60px 0;
            width: 100%;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 50px;
            color: #2d0769;
            position: relative;
        }

        .section-title:after {
            content: '';
            display: block;
            width: 100px;
            height: 4px;
            background: #00529b;
            margin: 15px auto;
            border-radius: 2px;
        }

        .packages-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .package-card {
            background: #e7eaecff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }

        .package-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .package-header {
            padding: 25px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .package-card.elementary .package-header {
            background: linear-gradient(135deg, rgba(176, 224, 255, 0.9), rgba(128, 193, 255, 0.9));
            position: relative;
        }
        .package-card.elementary .package-header::after {
            content: "★";
            position: absolute;
            right: 10px;
            top: 10px;
            font-size: 24px;
            color: #ffffff;
        }

        .package-card.vantage .package-header {
            background: linear-gradient(135deg, rgba(125, 255, 160, 0.9), rgba(40, 204, 106, 0.9));
            position: relative;
        }
        .package-card.vantage .package-header::after {
            content: "★★";
            position: absolute;
            right: 10px;
            top: 10px;
            font-size: 24px;
            color: #ffffff;
        }

        .package-card.premium .package-header {
            background: linear-gradient(135deg, rgba(255, 213, 128, 0.9), rgba(255, 179, 71, 0.9));
            position: relative;
        }
        .package-card.premium .package-header::after {
            content: "★★★";
            position: absolute;
            right: 10px;
            top: 10px;
            font-size: 24px;
            color: #ffffff;
        }

        .package-card.quantum .package-header {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.9), rgba(139, 117, 0, 0.9));
            position: relative;
        }
        .package-card.quantum .package-header::after {
            content: "★★★★";
            position: absolute;
            right: 10px;
            top: 10px;
            font-size: 24px;
            color: #ffffff;
        }

        .package-name {
            font-size: 1.8rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .package-price {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
            color: #1b1b1b;
        }

        .package-period {
            font-size: 1rem;
            opacity: 0.9;
        }

        .package-features {
            padding: 25px;
        }

        .feature-list {
            list-style: none;
            margin-bottom: 30px;
        }

        .feature-list li {
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
            position: relative;
            padding-left: 30px;
        }

        .feature-list li:before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #4CAF50;
            font-weight: bold;
        }

        .package-button {
            display: block;
            width: 100%;
            padding: 15px;
            text-align: center;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            border: none;
            margin-top: 15px;
        }

        .package-card.elementary .package-button {
            background: #160049ff;
            color: white;
        }

        .package-card.vantage .package-button {
            background: #2196F3;
            color: white;
        }

        .package-card.premium .package-button {
            background: #FF9800;
            color: white;
        }

        .package-card.quantum .package-button {
            background: #9C27B0;
            color: white;
        }

        .package-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        /* ===== CLUB BENEFITS SECTION ===== */
        .benefits-section {
            padding: 80px 0;
            width: 100%;
            background: linear-gradient(135deg, #1a365d 0%, #2d3748 100%);
            color: white;
        }

        .benefits-content {
            max-width: 1000px;
            margin: 0 auto;
        }

        .benefits-section .section-title {
            color: white;
        }

        .benefits-section .section-title:after {
            background: #999998ff;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .benefit-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 30px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: transform 0.3s ease;
            text-align: center;
        }

        .benefit-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
        }

        .benefit-image {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 20px;
            border: 3px solid #10066dff;
        }

        .benefit-title {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #b6b4abff;
        }

        .benefit-description {
            line-height: 1.6;
        }

        /* ===== FORM STYLES ===== */
        .form-section {
            background: #ffffff;
            max-width: 900px;
            width: 92%;
            margin: 40px auto;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            animation: fadeIn 1s ease-in-out;
            color: #333;
        }

        .form-section h2 {
            text-align: center;
            color: #2d0769;
            margin-bottom: 25px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            background: #fff;
            color: #333;
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            box-sizing: border-box;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #00529b;
            box-shadow: 0 0 5px rgba(0,82,155,0.3);
            outline: none;
        }

        .form-section button {
            width: 100%;
            padding: 14px;
            background: #00529b;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-section button:hover {
            background: #003d73;
            transform: translateY(-2px);
        }

        .small-note {
            font-size: 0.9rem;
            color: #666;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 768px) {
            .hero {
                padding: 60px 0;
            }
            
            .hero h1 {
                font-size: 2.2rem;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .packages-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .benefits-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .form-section {
                width: 95%;
                padding: 25px 15px;
                margin: 20px auto;
            }
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 1s ease-in-out;
        }

        /* small helper for hidden sections */
        .hidden { display: none !important; }
    </style>
</head>
<body>
    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <h1>Exclusive Club Membership</h1>
                <p class="hero-subtitle">Join our premium community and unlock exceptional benefits</p>
                <p class="hero-description">Become part of an exclusive network of like-minded individuals with access to premium facilities, events, and services.</p>
                 <a href="register.php" class="btn">Become a Member To Subscribe</a>
            </div>
        </section>

        <!-- Subscription Packages Section -->
        <section class="subscription-section container">
            <h2 class="section-title">Choose Your Membership Tier</h2>
            <div class="packages-container">
                <!-- Elementary Package -->
                <div class="package-card elementary fade-in">
                    <div class="package-header">
                        <h3 class="package-name">Elementary</h3>
                        <div class="package-price">E1000.00</div>
                        <div class="package-period">per month</div>
                    </div>
                    <div class="package-features">
                        <ul class="feature-list">
                            <li>Access to club facilities during standard hours</li>
                            <li>Basic fitness classes</li>
                            <li>Member newsletter</li>
                            <li>Guest passes (2 per month)</li>
                            <li>Standard locker access</li>
                            <li>Online member portal</li>
                        </ul>
                        <button class="package-button">Select Plan</button>
                    </div>
                </div>

                <!-- Vantage Package -->
                <div class="package-card vantage fade-in">
                    <div class="package-header">
                        <h3 class="package-name">Vantage</h3>
                        <div class="package-price">E1200.00</div>
                        <div class="package-period">per month</div>
                    </div>
                    <div class="package-features">
                        <ul class="feature-list">
                            <li>All Elementary features</li>
                            <li>Extended facility access hours</li>
                            <li>Premium fitness classes</li>
                            <li>Guest passes (4 per month)</li>
                            <li>Priority booking for events</li>
                            <li>Premium locker access</li>
                            <li>Complimentary towel service</li>
                        </ul>
                        <button class="package-button">Select Plan</button>
                    </div>
                </div>

                <!-- Premium Package -->
                <div class="package-card premium fade-in">
                    <div class="package-header">
                        <h3 class="package-name">Equilibrium</h3>
                        <div class="package-price">E1400.00</div>
                        <div class="package-period">per month</div>
                    </div>
                    <div class="package-features">
                        <ul class="feature-list">
                            <li>All Vantage features</li>
                            <li>24/7 facility access</li>
                            <li>All premium fitness classes included</li>
                            <li>Unlimited guest passes</li>
                            <li>Personal locker with nameplate</li>
                            <li>Complimentary wellness assessment</li>
                            <li>VIP event invitations</li>
                            <li>Priority customer service</li>
                        </ul>
                        <button class="package-button">Select Plan</button>
                    </div>
                </div>

                <!-- Quantum Package -->
                <div class="package-card quantum fade-in">
                    <div class="package-header">
                        <h3 class="package-name">Quantum</h3>
                        <div class="package-price">E1600.00</div>
                        <div class="package-period">per month</div>
                    </div>
                    <div class="package-features">
                        <ul class="feature-list">
                            <li>All Premium features</li>
                            <li>Executive lounge access</li>
                            <li>Dedicated concierge service</li>
                            <li>Personal training sessions (2 per month)</li>
                            <li>Spa and wellness center access</li>
                            <li>Exclusive member events</li>
                            <li>Complimentary valet parking</li>
                            <li>Partner discounts and benefits</li>
                        </ul>
                        <button class="package-button">Select Plan</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Club Benefits Section -->
        <section class="benefits-section">
            <div class="benefits-content container">
                <h2 class="section-title">Club Member Benefits</h2>
                
                <div class="benefits-grid">
                    <!-- Networking -->
                    <div class="benefit-card fade-in">
                        <img src="/alumni_website/includes/assets/images/networking.png" alt="Networking" class="benefit-image">
                        <h3 class="benefit-title">Exclusive Networking</h3>
                        <p class="benefit-description">
                            Connect with professionals, entrepreneurs, and community leaders through our curated events and member mixers.
                        </p>
                    </div>

                    <!-- Facilities -->
                    <div class="benefit-card fade-in">
                        <img src="/alumni_website/includes/assets/images/networking.png" alt="Premium Facilities" class="benefit-image">
                        <h3 class="benefit-title">Premium Facilities</h3>
                        <p class="benefit-description">
                            Access state-of-the-art fitness centers, lounges, meeting rooms, and recreational areas designed for your comfort.
                        </p>
                    </div>

                    <!-- Events -->
                    <div class="benefit-card fade-in">
                        <img src="/alumni_website/includes/assets/images/seminars.png" alt="Member Events" class="benefit-image">
                        <h3 class="benefit-title">Member Events</h3>
                        <p class="benefit-description">
                            Enjoy exclusive access to workshops, seminars, social gatherings, and special events throughout the year.
                        </p>
                    </div>

                    <!-- Wellness -->
                    <div class="benefit-card fade-in">
                        <img src="/alumni_website/includes/assets/images/wellness.png" alt="Wellness Programs" class="benefit-image">
                        <h3 class="benefit-title">Wellness Programs</h3>
                        <p class="benefit-description">
                            Participate in fitness classes, wellness workshops, and health assessments to support your wellbeing.
                        </p>
                    </div>

                    <!-- Business -->
                    <div class="benefit-card fade-in">
                        <img src="/alumni_website/includes/assets/images/room.png" alt="Business Services" class="benefit-image">
                        <h3 class="benefit-title">Business Services</h3>
                        <p class="benefit-description">
                            Utilize our meeting rooms, business center, and concierge services to support your professional needs.
                        </p>
                    </div>

                    <!-- Community -->
                    <div class="benefit-card fade-in">
                        <img src="/alumni_website/includes/assets/images/philanthropy.png" alt="Community Impact" class="benefit-image">
                        <h3 class="benefit-title">Community Impact</h3>
                        <p class="benefit-description">
                            Join community initiatives, volunteer opportunities, and philanthropic events organized by the club.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Registration Form -->
        <section class="form-section fade-in">
            <h2>Join Our Club Today</h2>

            <!-- IMPORTANT: enctype for file uploads -->
            <form id="membership-form" action="process_subscription.php" method="POST" enctype="multipart/form-data">
                <?php if ($affiliate_name): ?>
                    <p style="text-align:center; color:#00529b; margin-bottom:20px;">
                        You are being referred by <strong><?php echo htmlspecialchars($affiliate_name); ?></strong>
                    </p>
                <?php endif; ?>

                <div class="form-group">
                    <label for="full-name">Full Name</label>
                    <input type="text" id="full-name" name="full_name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>
                
                <div class="form-group">
                    <label for="membership-plan">Select Membership Plan</label>
                    <select id="membership-plan" name="membership_plan" required>
                        <option value="">Choose a plan</option>
                        <?php
                        $sql = "SELECT plan_name, monthly_price FROM membership_plans WHERE is_active = 1";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $val = strtolower($row['plan_name']);
                                echo '<option value="' . htmlspecialchars($val) . '">' 
                                    . htmlspecialchars($row['plan_name']) . ' - E' 
                                    . htmlspecialchars(number_format($row['monthly_price'], 2)) 
                                    . '/month</option>';
                            }
                        } else {
                            echo '<option disabled>No active plans found</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="payment-method">Payment Method</label>
                    <select id="payment-method" name="payment_method" required>
                        <option value="">Select payment method</option>
                        <option value="credit_card">Credit Card</option>
                        <option value="debit_card">Debit Card</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="mobile_money">Mobile Money</option>
                        <option value="deltapay">DeltaPay</option>
                    </select>
                </div>

                <!-- Credit / Debit Card (Debit-order) -->
                <div id="card-section" class="hidden">
                    <div class="form-group">
                        <label for="card-holder">Cardholder Name</label>
                        <input type="text" id="card-holder" name="card_holder">
                    </div>
                    <div class="form-group">
                        <label for="card-number">Card Number</label>
                        <input type="text" id="card-number" name="card_number" maxlength="19" inputmode="numeric" pattern="[0-9\s]{12,19}">
                        <small class="small-note">We do not store card details. This is used only when processing payment authorizations.</small>
                    </div>
                    <div class="form-group">
                        <label for="expiry-date">Expiry Date</label>
                        <input type="month" id="expiry-date" name="expiry_date">
                    </div>

                    <!-- Debit order bank details (for Debit Card / debit order) -->
                    <div class="bank-details" id="debit-bank-details">
                        <h3>Bank Details for Debit Order Authorization</h3>
                        <div class="form-group">
                            <label for="bank-name">Bank Name</label>
                            <input type="text" id="bank-name" name="bank_name">
                        </div>
                        <div class="form-group">
                            <label for="branch-name">Branch Name</label>
                            <input type="text" id="branch-name" name="branch_name">
                        </div>
                        <div class="form-group">
                            <label for="branch-code">Branch Code</label>
                            <input type="text" id="branch-code" name="branch_code">
                        </div>
                        <div class="form-group">
                            <label for="account-number">Account Number</label>
                            <input type="text" id="account-number" name="account_number">
                        </div>
                        <p class="small-note">By providing these details you authorize debit order deductions as per our terms.</p>
                    </div>
                </div>

                <!-- Bank Transfer Section -->
                <div id="bank-transfer-section" class="hidden">
                    <h3>Bank Transfer Details</h3>
                    <div class="form-group">
                        <label for="bt-bank-name">Bank Name</label>
                        <input type="text" id="bt-bank-name" name="bt_bank_name">
                    </div>
                    <div class="form-group">
                        <label for="bt-branch-name">Branch Name</label>
                        <input type="text" id="bt-branch-name" name="bt_branch_name">
                    </div>
                    <div class="form-group">
                        <label for="bt-account-number">Account Number</label>
                        <input type="text" id="bt-account-number" name="bt_account_number">
                    </div>
                    <div class="form-group">
                        <label for="bt-transaction-id">Bank Transaction ID / Reference</label>
                        <input type="text" id="bt-transaction-id" name="bt_transaction_id">
                    </div>
                    <p class="small-note">Please use your name as reference when doing the bank transfer and upload proof below.</p>
                </div>

                <!-- Mobile Money Section -->
                <div id="mobile-money-section" class="hidden">
                    <h3>Mobile Money Payment</h3>
                    <div class="form-group">
                        <label for="mobile-provider">Mobile Money Provider</label>
                        <select id="mobile-provider" name="mobile_provider">
                            <option value="">Select provider</option>
                            <option value="MTN MoMo">MTN MoMo</option>
                            <option value="Eswatini Mobile e-Mali">Eswatini Mobile e-Mali</option>
                            <option value="Vodacom M-Pesa">Vodacom M-Pesa</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="mobile-transaction-id">Transaction ID / Reference</label>
                        <input type="text" id="mobile-transaction-id" name="mobile_transaction_id">
                    </div>
                    <p class="small-note">Send payment using Retail Code: <strong>12121</strong> (change when MTN provides final code). Upload your proof below.</p>
                </div>

                <!-- DeltaPay Section -->
                <div id="deltapay-section" class="hidden">
                    <h3>DeltaPay Payment</h3>
                    <div class="form-group">
                        <label for="deltapay-id">DeltaPay Account / Transaction ID</label>
                        <input type="text" id="deltapay-id" name="deltapay_id">
                    </div>
                    <p class="small-note">Ensure your DeltaPay transaction is complete before submitting and upload the proof below.</p>
                </div>

                <!-- Proof of Payment (common for all methods; required as requested) -->
                <div class="form-group">
                    <label for="proof-of-payment">Upload Proof of Payment (PDF/JPG/PNG)</label>
                    <input type="file" id="proof-of-payment" name="proof_of_payment" accept=".pdf,.jpg,.jpeg,.png" required>
                    <small class="small-note">Proof required for all payment methods. Max file size should be enforced server-side.</small>
                </div>

                <div class="form-group">
                    <label for="message">Additional Information (Optional)</label>
                    <textarea id="message" name="additional_info" rows="4"></textarea>
                </div>

                <!-- preserve affiliate id -->
                <input type="hidden" name="affiliate_id" value="<?php echo htmlspecialchars($affiliate_id); ?>">

                <button type="submit">Submit Application</button>
            </form>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Fade-in observer
            const fadeElements = document.querySelectorAll('.fade-in');
            const fadeInObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = 1;
                        entry.target.style.transform = 'translateY(0)';
                        fadeInObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });

            fadeElements.forEach(el => {
                el.style.opacity = 0;
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                fadeInObserver.observe(el);
            });

            // Package selection buttons set the membership-plan select
            const packageButtons = document.querySelectorAll('.package-button');
            packageButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const packageName = this.closest('.package-card').querySelector('.package-name').textContent.trim();
                    // Convert to the same value format as the select options (lowercase)
                    const normalized = packageName.toLowerCase();
                    const select = document.getElementById('membership-plan');
                    // Attempt to find matching option; if not found, set the text as value
                    let found = false;
                    for (let i = 0; i < select.options.length; i++) {
                        if (select.options[i].value === normalized) {
                            select.selectedIndex = i;
                            found = true;
                            break;
                        }
                    }
                    if (!found) {
                        // create a temporary option to hold this value so it will submit
                        const opt = document.createElement('option');
                        opt.value = normalized;
                        opt.text = packageName + ' (selected)';
                        opt.selected = true;
                        select.appendChild(opt);
                    }

                    // Scroll to form
                    document.querySelector('.form-section').scrollIntoView({ behavior: 'smooth' });
                });
            });

            // Payment method dynamic sections
            const paymentSelect = document.getElementById('payment-method');
            const cardSection = document.getElementById('card-section');
            const debitBankDetails = document.getElementById('debit-bank-details');
            const bankTransferSection = document.getElementById('bank-transfer-section');
            const mobileSection = document.getElementById('mobile-money-section');
            const deltapaySection = document.getElementById('deltapay-section');

            function hideAllPaymentSections() {
                cardSection.classList.add('hidden');
                debitBankDetails.classList.add('hidden');
                bankTransferSection.classList.add('hidden');
                mobileSection.classList.add('hidden');
                deltapaySection.classList.add('hidden');

                // remove required attributes for fields inside those sections
                const sections = [cardSection, debitBankDetails, bankTransferSection, mobileSection, deltapaySection];
                sections.forEach(sec => {
                    if (!sec) return;
                    sec.querySelectorAll('input, select').forEach(el => {
                        el.required = false;
                    });
                });
            }

            function showCardAndDebitFields() {
                cardSection.classList.remove('hidden');
                debitBankDetails.classList.remove('hidden');

                // make relevant inputs required
                cardSection.querySelectorAll('input').forEach(el => el.required = true);
                debitBankDetails.querySelectorAll('input').forEach(el => el.required = true);
            }

            function showBankTransferFields() {
                bankTransferSection.classList.remove('hidden');
                bankTransferSection.querySelectorAll('input').forEach(el => el.required = true);
            }

            function showMobileFields() {
                mobileSection.classList.remove('hidden');
                mobileSection.querySelectorAll('input, select').forEach(el => el.required = true);
                // keep proof required (it's global)
            }

            function showDeltaFields() {
                deltapaySection.classList.remove('hidden');
                deltapaySection.querySelectorAll('input').forEach(el => el.required = true);
            }

            // initial hide
            hideAllPaymentSections();

            paymentSelect.addEventListener('change', function() {
                hideAllPaymentSections();
                const v = this.value;
                if (!v) return;
                if (v === 'credit_card' || v === 'debit_card') {
                    showCardAndDebitFields();
                } else if (v === 'bank_transfer') {
                    showBankTransferFields();
                } else if (v === 'mobile_money') {
                    showMobileFields();
                } else if (v === 'deltapay') {
                    showDeltaFields();
                } else {
                    // cash or others -> no extra fields but proof of payment still required
                }
            });

            // Education level "Other" handling on other page? if present
            const educationLevel = document.getElementById('education_level');
            if (educationLevel) {
                const otherDiv = document.getElementById('other_qualification_div');
                educationLevel.addEventListener('change', function () {
                    if (!otherDiv) return;
                    otherDiv.style.display = this.value === 'Other' ? 'block' : 'none';
                    if (this.value === 'Other') {
                        otherDiv.querySelector('input').required = true;
                    } else {
                        otherDiv.querySelector('input').required = false;
                    }
                });
            }

            // (Optional) basic client-side file size check for proof (e.g., 5 MB)
            const proofInput = document.getElementById('proof-of-payment');
            if (proofInput) {
                proofInput.addEventListener('change', function() {
                    const maxBytes = 5 * 1024 * 1024; // 5MB
                    if (this.files && this.files[0] && this.files[0].size > maxBytes) {
                        alert('File too large. Maximum allowed size is 5 MB.');
                        this.value = '';
                    }
                });
            }

        }); // DOMContentLoaded end
    </script>
</body>
<?php include('includes/footer.php'); ?>
</html>
