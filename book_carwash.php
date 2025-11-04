<?php
// Get current page for background styling
$current_page = basename($_SERVER['PHP_SELF']);
$page_class = str_replace('.php', '-page', $current_page);
?>
<?php
// Get current page for background styling
$current_page = basename($_SERVER['PHP_SELF']);
$page_class = str_replace('.php', '-page', $current_page);

// Display error messages if any
$error_message = '';
if (isset($_GET['error'])) {
    $error_message = isset($_GET['message']) ? urldecode($_GET['message']) : 'There was an error processing your booking. Please try again.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Car Wash Services | EMVASI Alumni Club</title>
    <meta name="description" content="Professional car wash services in Eswatini. Speed cleaning, standard wash, valet services & mobile carwash with vehicle-specific detergents.">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="includes/assets/css/style.css">
   <style>
    /* === BACKGROUND COLOR === */
    body.book-carwash-page {
        background-color: #064174ff !important;
    }

    /* Content sections with white background for contrast */
    .services-section,
    .gallery-section,
    .value-proposition,
    .testimonials-section,
    .booking-section {
        background: white;
        margin: 20px 0;
        padding: 40px 0;
        border-radius: 15px;
    }
    
    /* === FIX: MAKE SERVICES SECTION TEXT BLACK === */
    .services-section,
    .services-section h2,
    .services-section h3,
    .services-section p,
    .services-section li,
    .services-section .section-intro,
    .services-section .service-price,
    .services-section .service-features {
        color: #333 !important;
    }
    
    /* Service cards */
    .service-image {
        height: 200px;
        background-size: cover;
        background-position: center;
        border-radius: 10px 10px 0 0;
        position: relative;
    }
    
    .service-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #e53e3e;
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .before-after {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin: 30px 0;
    }
    
    .comparison-image {
        height: 150px;
        background-size: cover;
        background-position: center;
        border-radius: 8px;
        position: relative;
    }
    
    .comparison-label {
        position: absolute;
        bottom: 10px;
        left: 10px;
        background: rgba(0,0,0,0.7);
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 0.8rem;
    }

    /* === ENSURES FORM CONTRAST === */
    .booking-form {
        background: white !important;
        color: #333 !important;
    }

    .booking-form .form-group label {
        color: #333 !important;
    }

    .booking-form input,
    .booking-form select,
    .booking-form textarea {
        background: white !important;
        color: #333 !important;
        border: 2px solid #e1e5e9 !important;
    }
    
    .booking-section {
        background: white !important;
        color: #333 !important;
    }
    
    .booking-form {
        background: white !important;
    }
    
    .booking-form h2,
    .booking-form h3,
    .booking-form p,
    .booking-form label,
    .form-intro {
        color: #333 !important;
    }
    
    .carwash-form input,
    .carwash-form select,
    .carwash-form textarea {
        background: white !important;
        color: #333 !important;
        border: 2px solid #e1e5e9 !important;
    }
    
    .carwash-form input::placeholder {
        color: #666 !important;
    }
    .service-hero .hero-content {
    max-width: 600px; /* match form */
    margin: 0 auto;
    padding: 60px 20px;
    text-align: center;
}

.hero-buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
}

    
</style>
</head>
<!-- FIXED: Removed duplicate body tag -->
<body class="<?php echo $page_class; ?>" style="background-color: #0f304dff !important;">
    <?php include('includes/header.php'); ?>

    <main>
        <!-- Hero Section with Background Image -->
        <section class="service-hero" style="background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('/alumni_website/includes/assets/images/carwash1.png') center/cover;">
            <div class="container">
                <div class="hero-content">
                    <h1>Premium Car Wash Services</h1>
                    <p class="hero-subtitle">Eswatini's Most Exclusive Vehicle Care Experience</p>
                    <p class="hero-description">Professional cleaning with specialized detergents for your specific vehicle type. 
                    We bring the premium carwash experience to you!</p>
                    <div class="hero-buttons">
                        <a href="#booking" class="btn btn-primary">Book Now</a>
                        <a href="#services" class="btn btn-secondary">Our Services</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Overview Section with Images -->
        <section id="services" class="services-section">
            <div class="container">
                <h2>Our Premium Services</h2>
                <p class="section-intro">Choose from our range of exclusive cleaning packages designed for both individual and fleet vehicles</p>
                
                <div class="services-grid">
                    <!-- Speed Cleaning Service -->
                    <div class="service-card">
                        <div class="service-image" style="background-image: url('includes/assets/images/carwash2.png');">
                            <div class="service-badge">30 Min Service</div>
                        </div>
                        <div class="service-content">
                            <div class="service-icon">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <h3>Speed Cleaning</h3>
                            <p class="service-price">From E150</p>
                            <p>Quick exterior wash and interior wipe-down. Perfect for busy professionals.</p>
                            
                            <div class="before-after">
                                <div class="comparison-image" style="background-image: url('includes/assets/images/before_washRR.png');">
                                    <div class="comparison-label">Before</div>
                                </div>
                                <div class="comparison-image" style="background-image: url('includes/assets/images/afterRR.png');">
                                    <div class="comparison-label">After</div>
                                </div>
                            </div>
                            
                            <ul class="service-features">
                                <li><i class="fas fa-check"></i> Exterior wash & dry</li>
                                <li><i class="fas fa-check"></i> Interior dusting</li>
                                <li><i class="fas fa-check"></i> Window cleaning</li>
                                <li><i class="fas fa-check"></i> 30-minute service</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Standard Carwash Service -->
                    <div class="service-card featured">
                        <div class="service-image" style="background-image: url('includes/assets/images/standard-carwash1.png');">
                            <div class="service-badge">Most Popular</div>
                        </div>
                        <div class="service-content">
                            <div class="service-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <h3>Standard Carwash</h3>
                            <p class="service-price">From E250</p>
                            <p>Our most popular package with comprehensive interior and exterior cleaning.</p>
                            
                            <div class="before-after">
                                <div class="comparison-image" style="background-image: url('includes/assets/images/GD6dirty.png');">
                                    <div class="comparison-label">Before</div>
                                </div>
                                <div class="comparison-image" style="background-image: url('includes/assets/images/cleangd6.png');">
                                    <div class="comparison-label">After</div>
                                </div>
                            </div>
                            
                            <ul class="service-features">
                                <li><i class="fas fa-check"></i> Complete exterior wash</li>
                                <li><i class="fas fa-check"></i> Interior vacuuming</li>
                                <li><i class="fas fa-check"></i> Tire dressing</li>
                                <li><i class="fas fa-check"></i> Dashboard polishing</li>
                                <li><i class="fas fa-check"></i> 1-hour service</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Valet Cleaning Service -->
                    <div class="service-card">
                        <div class="service-image" style="background-image: url('includes/assets/images/standard-carwash.png');">
                            <div class="service-badge">Premium</div>
                        </div>
                        <div class="service-content">
                            <div class="service-icon">
                                <i class="fas fa-crown"></i>
                            </div>
                            <h3>Valet Cleaning</h3>
                            <p class="service-price">From E450</p>
                            <p>Premium detailing service for the ultimate vehicle care experience.</p>
                            
                            <div class="before-after">
                                <div class="comparison-image" style="background-image: url('includes/assets/images/valet1.png');">
                        
                                </div>
                                <div class="comparison-image" style="background-image: url('includes/assets/images/valet2.png');">
                                    
                                </div>
                            </div>
                            
                            <ul class="service-features">
                                <li><i class="fas fa-check"></i> Premium wax treatment</li>
                                <li><i class="fas fa-check"></i> Leather conditioning</li>
                                <li><i class="fas fa-check"></i> Engine bay cleaning</li>
                                <li><i class="fas fa-check"></i> Fabric protection</li>
                                <li><i class="fas fa-check"></i> 2-3 hour service</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ADDED: Booking Form Section -->
                <!-- Enhanced Booking Form Section with Fleet Support -->
        <section id="booking" class="booking-section">
            <div class="container">
                <div class="booking-container">
                    <div class="booking-form">
                        <h2>Book Your Car Wash</h2>
                        <p class="form-intro">Fill in your details and we'll contact you to confirm your booking</p>
                        
                        <form action="carwash_process.php" method="POST" class="carwash-form" id="carwashForm">
                            <form action="carwash_process.php" method="POST" class="carwash-form" id="carwashForm">
    <!-- Error Message Display -->
    <?php if (!empty($error_message)): ?>
    <div class="error-message" style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
        <strong>Error:</strong> <?php echo htmlspecialchars($error_message); ?>
    </div>
    <?php endif; ?>
    
    <!-- Rest of your form fields -->
                            <!-- Vehicle Type Selection -->
                            <div class="form-group">
                                <label for="vehicle_type">Vehicle Type *</label>
                                <select id="vehicle_type" name="vehicle_type" required onchange="toggleFleetFields()">
                                    <option value="">Select Vehicle Type</option>
                                    <option value="individual">Individual Vehicle</option>
                                    <option value="fleet">Fleet/Company Vehicles</option>
                                </select>
                            </div>

                            <!-- Individual Vehicle Section -->
                            <div id="individualVehicleSection">
                                <!-- Vehicle Details -->
                                <div class="form-group">
                                    <label for="vehicle_make">Vehicle Make *</label>
                                    <select id="vehicle_make" name="vehicle_make">
                                        <option value="">Select Vehicle Make</option>
                                        <option value="toyota">Toyota</option>
                                        <option value="mercedes">Mercedes-Benz</option>
                                        <option value="bmw">BMW</option>
                                        <option value="audi">Audi</option>
                                        <option value="ford">Ford</option>
                                        <option value="nissan">Nissan</option>
                                        <option value="honda">Honda</option>
                                        <option value="hyundai">Hyundai</option>
                                        <option value="volkswagen">Volkswagen</option>
                                        <option value="landrover">Land Rover</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="vehicle_model">Vehicle Model *</label>
                                    <input type="text" id="vehicle_model" name="vehicle_model" placeholder="e.g., Corolla, X5, C-Class">
                                </div>

                                <div class="form-group">
                                    <label for="vehicle_year">Vehicle Year</label>
                                    <input type="number" id="vehicle_year" name="vehicle_year" placeholder="e.g., 2020" min="1990" max="2024">
                                </div>
                            </div>

                            <!-- Fleet Vehicles Section -->
                            <div id="fleetVehiclesSection" style="display: none;">
                                <div class="fleet-header">
                                    <h4>Fleet Vehicle Details</h4>
                                    <p>Add all vehicles in your fleet to ensure customized cleaning for each</p>
                                </div>

                                <div class="form-group">
                                    <label for="fleet_size">Number of Vehicles in Fleet *</label>
                                    <select id="fleet_size" name="fleet_size" onchange="generateFleetForm()">
                                        <option value="">Select Number</option>
                                        <option value="1">1 Vehicle</option>
                                        <option value="2">2 Vehicles</option>
                                        <option value="3">3 Vehicles</option>
                                        <option value="4">4 Vehicles</option>
                                        <option value="5">5 Vehicles</option>
                                        <option value="6">6-10 Vehicles</option>
                                        <option value="11">11+ Vehicles (Contact for quote)</option>
                                    </select>
                                </div>

                                <div id="fleetVehiclesContainer">
                                    <!-- Fleet vehicles will be generated here dynamically -->
                                </div>
                            </div>

                            <!-- Service Selection -->
                            <div class="form-group">
                                <label for="service_type">Service Type *</label>
                                <select id="service_type" name="service_type" required>
                                    <option value="">Select Service</option>
                                    <option value="speed">Speed Cleaning (From E150)</option>
                                    <option value="standard">Standard Carwash (From E250)</option>
                                    <option value="valet">Valet Cleaning (From E450)</option>
                                </select>
                            </div>

                            <!-- Service Location -->
                            <div class="form-group">
                                <label for="service_location">Service Location *</label>
                                <select id="service_location" name="service_location" required>
                                    <option value="">Select Location</option>
                                    <option value="onsite">On-site (Our Location)</option>
                                    <option value="mobile">Mobile Service (We come to you)</option>
                                </select>
                            </div>

                            <!-- Mobile Address Field -->
                            <div class="form-group mobile-address" style="display: none;">
                                <label for="service_address">Service Address *</label>
                                <input type="text" id="service_address" name="service_address" placeholder="Enter your full address for mobile service">
                            </div>

                            <!-- Customer Information -->
                            <div class="form-group">
                                <label for="customer_name">Your Name *</label>
                                <input type="text" id="customer_name" name="customer_name" placeholder="Enter your full name" required>
                            </div>

                            <div class="form-group">
                                <label for="customer_phone">Phone Number *</label>
                                <input type="tel" id="customer_phone" name="customer_phone" placeholder="+268 XXX XXXX" required>
                            </div>

                            <div class="form-group">
                                <label for="customer_email">Email Address</label>
                                <input type="email" id="customer_email" name="customer_email" placeholder="your.email@example.com">
                            </div>

                            <!-- Company Information (for fleets) -->
                            <div class="form-group company-info" style="display: none;">
                                <label for="company_name">Company Name *</label>
                                <input type="text" id="company_name" name="company_name" placeholder="Enter company name">
                            </div>

                            <!-- Preferred Date & Time -->
                            <div class="form-group">
                                <label for="preferred_date">Preferred Date *</label>
                                <input type="date" id="preferred_date" name="preferred_date" required>
                            </div>

                            <div class="form-group">
                                <label for="preferred_time">Preferred Time *</label>
                                <select id="preferred_time" name="preferred_time" required>
                                    <option value="">Select Time</option>
                                    <option value="08:00">8:00 AM</option>
                                    <option value="09:00">9:00 AM</option>
                                    <option value="10:00">10:00 AM</option>
                                    <option value="11:00">11:00 AM</option>
                                    <option value="12:00">12:00 PM</option>
                                    <option value="13:00">1:00 PM</option>
                                    <option value="14:00">2:00 PM</option>
                                    <option value="15:00">3:00 PM</option>
                                    <option value="16:00">4:00 PM</option>
                                </select>
                            </div>

                            <!-- Special Instructions -->
                            <div class="form-group">
                                <label for="special_instructions">Special Instructions</label>
                                <textarea id="special_instructions" name="special_instructions" placeholder="Any specific requirements or notes about your vehicles..." rows="3"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary btn-large">Book Car Wash</button>
                        </form>
                    </div>

                    <div class="booking-info">
                        <div class="info-card fleet-info" style="display: none;">
                            <h4>🚗 Fleet Services</h4>
                            <p>We specialize in fleet vehicle cleaning with:</p>
                            <ul>
                                <li>Customized cleaning for each vehicle type</li>
                                <li>Bulk pricing discounts</li>
                                <li>Scheduled maintenance programs</li>
                                <li>Detailed cleaning reports</li>
                            </ul>
                        </div>

                        <h3>Why Book With Us?</h3>
                        <div class="info-points">
                            <div class="info-item">
                                <i class="fas fa-clock"></i>
                                <div>
                                    <h4>Flexible Scheduling</h4>
                                    <p>Book at your convenience with our easy online scheduling</p>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <h4>Multiple Locations</h4>
                                    <p>Service available throughout Eswatini with mobile options</p>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-certificate"></i>
                                <div>
                                    <h4>Quality Assured</h4>
                                    <p>Professional service with premium, vehicle-safe products</p>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-phone"></i>
                                <div>
                                    <h4>Quick Confirmation</h4>
                                    <p>We'll confirm your booking within 2 hours</p>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="contact-card">
                            <h4>Need Immediate Assistance?</h4>
                            <p><i class="fas fa-phone"></i> +268 3502 5802</p>
                            <p><i class="fas fa-envelope"></i> carwash@emvasialumni.org</p>
                            <p><i class="fas fa-map-marker-alt"></i> UNESWA Kwaluseni Campus</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include('includes/footer.php'); ?>

    <script>
    // Show/hide mobile address field
    document.getElementById('service_location').addEventListener('change', function() {
        const mobileAddressField = document.querySelector('.mobile-address');
        const addressInput = document.getElementById('service_address');
        
        if (this.value === 'mobile') {
            mobileAddressField.style.display = 'block';
            addressInput.required = true;
        } else {
            mobileAddressField.style.display = 'none';
            addressInput.required = false;
            addressInput.value = '';
        }
    });

    // Toggle between individual and fleet vehicle forms
    function toggleFleetFields() {
        const vehicleType = document.getElementById('vehicle_type').value;
        const individualSection = document.getElementById('individualVehicleSection');
        const fleetSection = document.getElementById('fleetVehiclesSection');
        const companyInfo = document.querySelector('.company-info');
        const fleetInfo = document.querySelector('.fleet-info');

        if (vehicleType === 'fleet') {
            individualSection.style.display = 'none';
            fleetSection.style.display = 'block';
            companyInfo.style.display = 'block';
            fleetInfo.style.display = 'block';
            
            // Clear individual vehicle fields
            document.getElementById('vehicle_make').value = '';
            document.getElementById('vehicle_model').value = '';
            document.getElementById('vehicle_year').value = '';
        } else {
            individualSection.style.display = 'block';
            fleetSection.style.display = 'none';
            companyInfo.style.display = 'none';
            fleetInfo.style.display = 'none';
            
            // Clear fleet fields
            document.getElementById('fleet_size').value = '';
            document.getElementById('fleetVehiclesContainer').innerHTML = '';
        }
    }

    // Generate fleet vehicle forms based on fleet size
    function generateFleetForm() {
        const fleetSize = document.getElementById('fleet_size').value;
        const container = document.getElementById('fleetVehiclesContainer');
        
        container.innerHTML = '';
        
        if (fleetSize === '11') {
            container.innerHTML = `
                <div class="fleet-vehicle-card">
                    <div class="vehicle-number">Large Fleet</div>
                    <p>For fleets of 11+ vehicles, please contact us directly for a customized quote and scheduling.</p>
                    <p><strong>Phone:</strong> +268 3502 5802</p>
                    <p><strong>Email:</strong> fleet@emvasialumni.org</p>
                </div>
            `;
            return;
        }
        
        const numberOfVehicles = parseInt(fleetSize);
        
        for (let i = 1; i <= numberOfVehicles; i++) {
            const vehicleCard = document.createElement('div');
            vehicleCard.className = 'fleet-vehicle-card';
            vehicleCard.innerHTML = `
                <div class="vehicle-number">Vehicle ${i}</div>
                <div class="fleet-form-grid">
                    <div class="form-group">
                        <label for="fleet_make_${i}">Vehicle Make *</label>
                        <select id="fleet_make_${i}" name="fleet_make_${i}" required>
                            <option value="">Select Make</option>
                            <option value="toyota">Toyota</option>
                            <option value="mercedes">Mercedes-Benz</option>
                            <option value="bmw">BMW</option>
                            <option value="audi">Audi</option>
                            <option value="ford">Ford</option>
                            <option value="nissan">Nissan</option>
                            <option value="honda">Honda</option>
                            <option value="hyundai">Hyundai</option>
                            <option value="volkswagen">Volkswagen</option>
                            <option value="landrover">Land Rover</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="fleet_model_${i}">Vehicle Model *</label>
                        <input type="text" id="fleet_model_${i}" name="fleet_model_${i}" placeholder="e.g., Corolla, X5" required>
                    </div>
                    <div class="form-group">
                        <label for="fleet_year_${i}">Vehicle Year</label>
                        <input type="number" id="fleet_year_${i}" name="fleet_year_${i}" placeholder="e.g., 2020" min="1990" max="2024">
                    </div>
                    <div class="form-group">
                        <label for="fleet_color_${i}">Vehicle Color</label>
                        <input type="text" id="fleet_color_${i}" name="fleet_color_${i}" placeholder="e.g., White, Black">
                    </div>
                </div>
                <div class="form-group">
                    <label for="fleet_notes_${i}">Special Notes for this Vehicle</label>
                    <textarea id="fleet_notes_${i}" name="fleet_notes_${i}" placeholder="Any specific cleaning requirements..." rows="2"></textarea>
                </div>
            `;
            container.appendChild(vehicleCard);
        }
    }

    // Set minimum date to today
    document.getElementById('preferred_date').min = new Date().toISOString().split('T')[0];

    // Form validation
    document.getElementById('carwashForm').addEventListener('submit', function(e) {
        const vehicleType = document.getElementById('vehicle_type').value;
        
        if (vehicleType === 'fleet') {
            const fleetSize = document.getElementById('fleet_size').value;
            if (!fleetSize) {
                e.preventDefault();
                alert('Please select the number of vehicles in your fleet.');
                return;
            }
        }
    });
</script>
</body>
</html>