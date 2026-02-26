<?php include('includes/header.php'); ?>

<main>
    <!-- Hero Section with Gala Background -->
    <section class="gala-hero">
        <div class="overlay"></div>
        <div class="content">
            <h1>EMVASI Alumni Gala Dinner</h1>
        </div>
    </section>

    <!-- Gala Dinner Information Section -->
    <section class="gala-info">
        <p style="font-style: italic; text-align:center;">
            An evening of elegance, networking, and celebration as we unite in a night of grandeur and sophistication.
        </p>

        <div class="gala-highlights">
            <h3>Evening Highlights</h3>
            <div class="features-grid">
                <div class="feature-item">
                    <img src='../alumni_website/includes/assets/images/masquerade.jfif' alt="Masquerade Theme">
                    <div class="feature-content">
                        <h4>Elegant Masquerade Theme</h4>
                        <p>Experience the mystery and glamour of a traditional masquerade ball with stunning decorations and ambiance.</p>
                    </div>
                </div>

                <div class="feature-item">
                    <img src='../alumni_website/includes/assets/images/dining.jfif' alt="Gourmet Dining">
                    <div class="feature-content">
                        <h4>Gourmet Dining Experience</h4>
                        <p>Indulge in an exquisite multi-course meal prepared by renowned chefs with premium beverage selections.</p>
                    </div>
                </div>

                <div class="feature-item">
                    <img src='../alumni_website/includes/assets/images/music.jfif' alt="Live Entertainment">
                    <div class="feature-content">
                        <h4>Live Entertainment</h4>
                        <p>Enjoy live music performances, a professional DJ, and dancing throughout the evening.</p>
                    </div>
                </div>

                <div class="feature-item">
                    <img src='../alumni_website/includes/assets/images/networking.jfif' alt="Networking">
                    <div class="feature-content">
                        <h4>Networking Opportunities</h4>
                        <p>Connect with successful alumni across different generations and industry sectors.</p>
                    </div>
                </div>

                <div class="feature-item">
                    <img src='../alumni_website/includes/assets/images/awards.jfif' alt="Awards Ceremony">
                    <div class="feature-content">
                        <h4>Awards Ceremony</h4>
                        <p>Witness the recognition of outstanding alumni achievements and contributions.</p>
                    </div>
                </div>

                <div class="feature-item">
                    <img src='../alumni_website/includes/assets/images/photography.jfif' alt="Professional Photography">
                    <div class="feature-content">
                        <h4>Professional Photography</h4>
                        <p>Capture memorable moments with our professional photographers and photo booth stations.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="event-details-card">
            <h3>Event Details</h3>
            <div class="details-grid">
                <div class="detail-column">
                    <div class="detail-pair">
                        <strong>Date:</strong>
                        <span>4 December, 2025</span>
                    </div>
                    <div class="detail-pair">
                        <strong>Time:</strong>
                        <span>6:00 PM - 11:00 PM</span>
                    </div>
                    <div class="detail-pair">
                        <strong>Dress Code:</strong>
                        <span>Black tie event or Imvunulo</span>
                    </div>
                </div>
                <div class="detail-column">
                    <div class="detail-pair">
                        <strong>Venue:</strong>
                        <span>UNESWA Kwaluseni Campus<br>Alumni Clubhouse</span>
                    </div>
                    <div class="detail-pair">
                        <strong>Tickets:</strong>
                        <span>Limited Seats Available</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gala Booking Form -->
        <section class="form-section">
            <h2>Book Your Seat / Table</h2>

            <?php
            if (isset($_GET['msg'])) {
                echo '<div class="message">' . htmlspecialchars($_GET['msg']) . '</div>';
            }
            ?>

            <form action="gala_process.php" method="POST" enctype="multipart/form-data">
    <label for="name_or_organization">Name or Organization</label>
    <input type="text" name="name_or_organization" id="name_or_organization" placeholder="Your full name or company name" required>

    <label for="email">Email</label>
    <input type="email" name="email" id="email" placeholder="you@example.com" required>

    <label for="phone">Phone Number</label>
    <input type="text" name="phone" id="phone" placeholder="+268 7XXXXXXXX" required>

    <label for="booking_type">Booking Type</label>
    <select name="booking_type" id="booking_type" required>
        <option value="">-- Select --</option>
        <option value="individual">Individual Seat (E800)</option>
        <option value="corporate">Corporate Table (10 seats, E30,000)</option>
    </select>

    <label for="seats_booked">Volume</label>
    <input type="number" name="seats_booked" id="seats_booked" placeholder="1 for individual, 10 for corporate table" min="1" required>

    <label for="payment_method">Payment Method</label>
    <select name="payment_method" id="payment_method" required>
        <option value="">-- Select Payment Method --</option>
        <option value="mobile_money">Mobile Money</option>
        <option value="deltapay">DeltaPay</option>
        <option value="debit_order">Debit Order</option>
    </select>

    <!-- Upload proof for Mobile Money / DeltaPay -->
    <div id="proof_section" style="display: none;">
        <label for="proof_of_payment">Upload Proof of Payment</label>
        <input type="file" name="proof_of_payment" id="proof_of_payment" accept=".jpg,.jpeg,.png,.pdf">
    </div>

    <!-- Debit Order Details -->
    <div id="bank_section" style="display: none;">
        <label for="bank_name">Bank Name</label>
        <input type="text" name="bank_name" id="bank_name" placeholder="e.g., FNB Eswatini">

        <label for="branch_name">Branch Name</label>
        <input type="text" name="branch_name" id="branch_name" placeholder="e.g., Matsapha">

        <label for="branch_code">Branch Code</label>
        <input type="text" name="branch_code" id="branch_code" placeholder="e.g., 123456">

        <label for="debit_amount">Amount to Debit (E)</label>
        <input type="number" name="debit_amount" id="debit_amount" placeholder="Same as total amount" step="0.01">
    </div>

    <label for="total_amount">Total Amount (E)</label>
    <input type="number" name="total_amount" id="total_amount" placeholder="Automatically calculated" readonly>

    <button type="submit">Book Now</button>
</form>

        </section>
    </section>
</main>

<?php include('includes/footer.php'); ?>

<script>
const bookingType = document.getElementById('booking_type');
const seatsInput = document.getElementById('seats_booked');
const totalAmount = document.getElementById('total_amount');

function updateTotal() {
    let seats = parseInt(seatsInput.value) || 0;
    let total = 0;
    if (bookingType.value === 'individual') {
        total = seats * 800;
    } else if (bookingType.value === 'corporate') {
        total = seats * 30000;
    }
    totalAmount.value = total;
}

bookingType.addEventListener('change', updateTotal);
seatsInput.addEventListener('input', updateTotal);
const paymentMethod = document.getElementById('payment_method');
const proofSection = document.getElementById('proof_section');
const bankSection = document.getElementById('bank_section');

paymentMethod.addEventListener('change', function() {
    if (paymentMethod.value === 'mobile_money' || paymentMethod.value === 'deltapay') {
        proofSection.style.display = 'block';
        bankSection.style.display = 'none';
    } else if (paymentMethod.value === 'debit_order') {
        proofSection.style.display = 'none';
        bankSection.style.display = 'block';
    } else {
        proofSection.style.display = 'none';
        bankSection.style.display = 'none';
    }
});
</script>
