<?php
include('includes/header.php');
include('dbConfig.php');
$ref_code = isset($_GET['ref']) ? $_GET['ref'] : NULL;
?>

<head>
    <style>
        .why-register-content {
            color: #000000ff;
        }

        .why-register-content ul,
        .why-register-content li,
        .why-register-content p {
            color: #000000ff;
        }

        .form-section.alumni-register {
            background: linear-gradient(135deg, #0072ff, #00c6ff);
            padding: 40px;
            border-radius: 15px;
            color: white;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            max-width: 800px;
            margin: 50px auto;
        }

        .form-section h2 {
            text-align: center;
            color: #fff;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
            outline: none;
            font-size: 1rem;
        }

        button {
            background: #004a99;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #003366;
        }

        .bank-details,
        .mobile-money-details,
        .deltapay-details,
        #otherQualificationDiv,
        #proofOfPaymentDiv {
            display: none;
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }

        .info-section {
            text-align: center;
            margin-bottom: 20px;
        }

        .uneswa-link {
            color: #004a99;
            text-decoration: underline;
        }
    </style>
</head>

<main>
    <!-- University Information Link -->
    <section class="info-section">
        <div class="container">
            <p>
                Learn more about the
                <a href="https://www.uneswa.ac.sz/" target="_blank" class="uneswa-link">University of Eswatini</a>
                and the services we offer to our alumni and community.
            </p>
        </div>
    </section>

    <!-- Why Register Section -->
    <section class="why-register-section">
        <div class="container">
            <h2>Why Register as a UNESWA Alumni Member?</h2>
            <div class="why-register-content">
                <ul>
                    
                    <li>Access exclusive alumni events and networking opportunities.</li>
                    <li>Contribute to UNESWA’s growth and mentorship programs.</li>
                    <li>Stay updated with university news and developments through the newsletter.</li>
                    <li>Earn yourself a rewards card and get discounts almost everywhere.</li>
                    <li>The only gateway to subscription</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="form-section alumni-register">
        <h2>Alumni Registration</h2>

        <!-- Important: enctype added for file uploads -->
        <form action="register_process.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="ref_code" value="<?php echo $ref_code; ?>">

            <div class="form-group">
                <label>Student ID (if from UNESWA)</label>
                <input type="text" name="student_ID" placeholder="Leave blank if not applicable">
            </div>

           
            <div class="form-group">
                <label>Institution</label>
                <input type="text" name="institution" placeholder="University/Organization" required>
            </div>

            <div class="form-group">
                <label>Highest Education Level</label>
                <select name="highest_education_level" id="educationLevel" required>
                    <option value="">-- Select --</option>
                    <option value="Certificate">Certificate</option>
                    <option value="Diploma">Diploma</option>
                    <option value="Associate Degree">Associate Degree</option>
                    <option value="Bachelor’s Degree">Bachelor’s Degree</option>
                    <option value="Master’s Degree">Master’s Degree</option>
                    <option value="Doctorate (PhD)">Doctorate (PhD)</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <!-- "Other" Qualification -->
            <div class="form-group" id="otherQualificationDiv">
                <label>Please specify your qualification</label>
                <input type="text" name="other_qualification" placeholder="Enter your qualification">
            </div>
 <div class="form-group">
                <label>Current Title</label>
                <select name="current_title" required>
                    <option value="">-- Select --</option>
                    <option value="Mr">Mr</option>
                    <option value="Ms">Ms</option>
                    <option value="Mrs">Mrs</option>
                    <option value="Dr">Dr</option>
                    <option value="Prof">Prof</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Surname</label>
                <input type="text" name="surname" required>
            </div>
             <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="date_of_birth">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" required>
            </div>

            <div class="form-group">
                <label>Campus (if applicable)</label>
                <input type="text" name="campus" placeholder="e.g., Kwaluseni">
            </div>

            <div class="form-group">
                <label>Graduation Year</label>
                <input type="number" name="graduation_year" placeholder="e.g., 2024">
            </div>

            <div class="form-group">
                <label>Faculty Associated With</label>
                <input type="text" name="faculty_associated_with" placeholder="e.g., Science, Education">
            </div>

            <!-- Payment Section -->
            <div class="form-group">
                <label>Payment Method</label>
                <select name="payment_method" id="payment_method" required>
                    <option value="">-- Select Payment Method --</option>
                    <option value="Mobile Money">Mobile Money</option>
                    <option value="Deltapay">Deltapay</option>
                    <option value="Debit/Credit Card">Debit/Credit Card</option>
                </select>
            </div>

            <!-- Bank Details -->
            <div class="bank-details" id="bank_details">
                <h3>Bank Details for Debit Order Authorization</h3>
                <p>Please fill in your details below for debit order deduction.</p>
                <div class="form-group">
                    <label>Bank Name</label>
                    <input type="text" name="bank_name">
                </div>
                <div class="form-group">
                    <label>Branch Name</label>
                    <input type="text" name="branch_name">
                </div>
                <div class="form-group">
                    <label>Branch Code</label>
                    <input type="text" name="branch_code">
                </div>
                <div class="form-group">
                    <label>Account Number</label>
                    <input type="text" name="account_number">
                </div>
            </div>

            <!-- Mobile Money -->
            <div class="mobile-money-details" id="mobile_money_details">
                <h3>Mobile Money Payment</h3>
                <p>
                    Please send your registration payment using the <strong>Retail Code: 12121</strong>. In reference, write your registration name.  
                    After payment, kindly upload your proof of payment below.(Screenshot)
                </p>
            </div>

            <!-- Deltapay -->
            <div class="deltapay-details" id="deltapay_details">
                <h3>Deltapay Payment Details</h3>
                <p>Please enter your Deltapay reference or transaction ID and upload your proof of payment.</p>
                <div class="form-group">
                    <label>Deltapay Reference / Transaction ID</label>
                    <input type="text" name="deltapay_reference" placeholder="Enter your Deltapay reference">
                </div>
            </div>

            <!-- Proof of Payment Upload -->
            <div class="form-group" id="proofOfPaymentDiv">
                <label>Upload Proof of Payment</label>
                <input type="file" name="proof_of_payment" accept=".jpg,.jpeg,.png,.pdf">
            </div>

            <button type="submit">Register Now</button>
        </form>
    </section>
</main>

<script>
    // Show "Other" qualification field
    document.getElementById("educationLevel").addEventListener("change", function () {
        const otherDiv = document.getElementById("otherQualificationDiv");
        otherDiv.style.display = this.value === "Other" ? "block" : "none";
    });

    // Toggle payment-related sections
    document.getElementById('payment_method').addEventListener('change', function() {
        const bankDetails = document.getElementById('bank_details');
        const mobileDetails = document.getElementById('mobile_money_details');
        const deltaDetails = document.getElementById('deltapay_details');
        const proofDiv = document.getElementById('proofOfPaymentDiv');

        // Reset visibility
        bankDetails.style.display = 'none';
        mobileDetails.style.display = 'none';
        deltaDetails.style.display = 'none';
        proofDiv.style.display = 'none';

        if (this.value === 'Debit/Credit Card') {
            bankDetails.style.display = 'block';
            proofDiv.style.display = 'none';
        } else if (this.value === 'Mobile Money') {
            mobileDetails.style.display = 'block';
            proofDiv.style.display = 'block';
        } else if (this.value === 'Deltapay') {
            deltaDetails.style.display = 'block';
            proofDiv.style.display = 'block';
        }
    });
</script>

<?php include('includes/footer.php'); ?>
