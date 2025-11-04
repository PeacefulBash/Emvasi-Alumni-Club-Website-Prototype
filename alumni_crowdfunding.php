<?php
include('includes/header.php');  // Shared header
include('dbConfig.php');  // DB connection

// Fetch active campaigns with creator names from alumni table
$stmt = $conn->prepare("
    SELECT c.*, a.name AS creator_name 
    FROM crowdfunding_campaigns c 
    LEFT JOIN alumni a ON c.creator_id = a.id 
    WHERE c.status = 'Active' 
    ORDER BY c.created_at DESC 
    LIMIT 6
");
$stmt->execute();
$campaigns = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMVASI Alumni Investment Hub | Crowdfund & Invest</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue-primary: #007BFF;
            --blue-secondary: #0056B3;
            --blue-accent: #17A2B8;
            --bg-light: #F8F9FA;
            --text-dark: #343A40;
            --text-light: #6C757D;
            --white: #FFFFFF;
            --shadow: 0 4px 12px rgba(0, 123, 255, 0.15);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; color: var(--text-dark); background: var(--bg-light); line-height: 1.6; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        
        /* Hero */
        .hero { 
            background: linear-gradient(rgba(2, 44, 88, 0.7), rgba(80, 81, 82, 0.7)), url('images/alumni-bg.jpg') center/cover no-repeat; /* Replace with your image */
            height: 80vh; min-height: 500px; display: flex; align-items: center; justify-content: center; text-align: center; color: var(--white); position: relative; 
        }
        .hero::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.3); }
        .hero-content { position: relative; z-index: 1; max-width: 800px; }
        .hero h1 { font-size: 3.5rem; margin-bottom: 20px; font-weight: 700; }
        .hero p { font-size: 1.2rem; margin-bottom: 30px; }
        .cta-btn { background: var(--white); color: var(--blue-primary); padding: 15px 30px; border: none; border-radius: 50px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: all 0.3s; text-decoration: none; display: inline-block; position: relative; }
        .cta-btn:hover { transform: translateY(-2px); box-shadow: var(--shadow); }
        .cta-btn[title]:hover::after { content: attr(title); position: absolute; bottom: -30px; left: 50%; transform: translateX(-50%); background: var(--blue-secondary); color: var(--white); padding: 5px 10px; border-radius: 5px; font-size: 0.8rem; white-space: nowrap; z-index: 10; }

        /* Features */
        .features { padding: 80px 0; background: var(--white); }
        .features h2 { text-align: center; font-size: 2.5rem; margin-bottom: 50px; color: var(--blue-primary); }
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        .feature-card { text-align: center; padding: 30px; background: var(--bg-light); border-radius: 15px; box-shadow: var(--shadow); transition: transform 0.3s; }
        .feature-card:hover { transform: translateY(-5px); }
        .feature-card i { font-size: 3rem; color: var(--blue-accent); margin-bottom: 20px; }
        .feature-card h3 { font-size: 1.5rem; margin-bottom: 15px; color: var(--blue-secondary); }
        .feature-card p { color: var(--text-light); }

        /* Campaigns */
        .campaigns { padding: 80px 0; background: var(--bg-light); }
        .campaigns h2 { text-align: center; font-size: 2.5rem; margin-bottom: 20px; color: var(--blue-primary); }
        .campaigns-search { text-align: center; margin-bottom: 30px; }
        .search-input { width: 100%; max-width: 500px; padding: 12px; border: 2px solid #E9ECEF; border-radius: 25px; font-size: 1rem; }
        .campaigns-filters { text-align: center; margin-bottom: 40px; }
        .filter-btn { background: var(--blue-primary); color: var(--white); padding: 10px 20px; border: none; border-radius: 25px; margin: 0 5px; cursor: pointer; transition: all 0.3s; }
        .filter-btn:hover, .filter-btn.active { background: var(--blue-secondary); }
        .campaigns-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px; }
        .campaign-card { background: var(--white); border-radius: 15px; overflow: hidden; box-shadow: var(--shadow); transition: transform 0.3s; }
        .campaign-card:hover { transform: translateY(-5px); }
        .campaign-image { height: 200px; background: #E9ECEF; display: flex; align-items: center; justify-content: center; font-size: 4rem; color: var(--text-light); }
        .campaign-content { padding: 20px; }
        .campaign-title { font-size: 1.5rem; margin-bottom: 10px; color: var(--blue-primary); }
        .campaign-creator { font-size: 0.9rem; color: var(--text-light); margin-bottom: 10px; }
        .campaign-description { color: var(--text-light); margin-bottom: 15px; font-size: 0.95rem; }
        .progress-bar { height: 8px; background: #E9ECEF; border-radius: 4px; overflow: hidden; margin-bottom: 10px; }
        .progress-fill { height: 100%; background: var(--blue-accent); transition: width 0.5s ease-in-out; }
        .campaign-stats { display: flex; justify-content: space-between; font-size: 0.9rem; color: var(--text-light); }
        .donate-btn { width: 100%; background: var(--blue-primary); color: var(--white); border: none; padding: 12px; border-radius: 8px; cursor: pointer; margin-top: 15px; transition: all 0.3s; position: relative; }
        .donate-btn:hover { background: var(--blue-secondary); }
        .donate-btn[title]:hover::after { content: attr(title); position: absolute; bottom: -30px; left: 50%; transform: translateX(-50%); background: var(--blue-secondary); color: var(--white); padding: 5px 10px; border-radius: 5px; font-size: 0.8rem; white-space: nowrap; z-index: 10; }

        /* Modals */
        .modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); display: none; align-items: center; justify-content: center; z-index: 1000; }
        .modal-overlay.active { display: flex; }
        .modal { background: var(--white); border-radius: 15px; max-width: 600px; width: 90%; max-height: 90vh; overflow-y: auto; box-shadow: var(--shadow); }
        .modal-header { background: var(--blue-primary); color: var(--white); padding: 20px; text-align: center; border-radius: 15px 15px 0 0; }
        .modal-body { padding: 30px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: var(--blue-secondary); }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px; border: 2px solid #E9ECEF; border-radius: 8px; font-size: 1rem; }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus { border-color: var(--blue-primary); outline: none; }
        .form-group textarea { resize: vertical; min-height: 100px; }
        .submit-btn { width: 100%; background: var(--blue-accent); color: var(--white); border: none; padding: 15px; border-radius: 8px; font-size: 1.1rem; cursor: pointer; transition: all 0.3s; }
        .submit-btn:hover { background: var(--blue-secondary); }
        .close-modal { position: absolute; top: 15px; right: 20px; background: none; border: none; color: var(--white); font-size: 1.5rem; cursor: pointer; }

        /* Donate Modal */
        .donate-modal { max-width: 500px; }
        .donate-options { display: flex; gap: 10px; margin-bottom: 20px; }
        .donate-option { flex: 1; padding: 10px; background: var(--bg-light); border: 2px solid #E9ECEF; border-radius: 8px; cursor: pointer; text-align: center; transition: all 0.3s; }
        .donate-option:hover, .donate-option.selected { border-color: var(--blue-primary); background: var(--blue-accent); color: var(--white); }

        /* FAQ Section */
        .faq { padding: 80px 0; background: var(--white); }
        .faq h2 { text-align: center; font-size: 2.5rem; margin-bottom: 40px; color: var(--blue-primary); }
        .faq-item { margin-bottom: 20px; }
        .faq-question { font-weight: 600; color: var(--blue-secondary); cursor: pointer; display: flex; justify-content: space-between; align-items: center; }
        .faq-answer { display: none; color: var(--text-light); margin-top: 10px; }
        .faq-answer.active { display: block; }

        /* Footer */
        .footer { background: var(--blue-secondary); color: var(--white); text-align: center; padding: 40px 20px; }
        .footer a { color: var(--blue-accent); text-decoration: none; }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 { font-size: 2.5rem; }
            .features-grid, .campaigns-grid { grid-template-columns: 1fr; }
            .donate-options { flex-direction: column; }
        }
    </style>
</head>
<body>
    <!-- Hero -->
    <section class="hero">
        <div class="hero-content">
            <h1>Invest in Tomorrow's Leaders Today</h1>
            <p>Join EMVASI Alumni in crowdfunding innovative projects, startups, and community initiatives. Your investment builds our network stronger.</p>
            <button class="cta-btn" onclick="openModal('create-modal')" title="Launch your own project or startup">Start a Campaign</button>
            <button class="cta-btn" onclick="openModal('login-modal')" style="margin-left: 10px; background: transparent; border: 2px solid var(--white);" title="Login or register to invest">Login / Register</button>
        </div>
    </section>

    <!-- Features -->
    <section class="features">
        <div class="container">
            <h2>Why Invest with Us?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <i class="fas fa-users"></i>
                    <h3>Alumni Network</h3>
                    <p>Connect with fellow alumni, share opportunities, and invest in trusted ventures from your community.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-chart-line"></i>
                    <h3>Track Progress</h3>
                    <p>Real-time updates, milestones, and transparent reporting on your investments.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Secure & Compliant</h3>
                    <p>PCI-compliant payments and regulatory adherence for safe equity/donation investments.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Campaigns -->
    <section class="campaigns">
        <div class="container">
            <h2>Featured Campaigns</h2>
            <div class="campaigns-search">
                <input type="text" class="search-input" placeholder="Search campaigns..." oninput="searchCampaigns(this.value)">
            </div>
            <div class="campaigns-filters">
                <button class="filter-btn active" onclick="filterCampaigns('all')">All</button>
                <button class="filter-btn" onclick="filterCampaigns('Business')">Business</button>
                <button class="filter-btn" onclick="filterCampaigns('Startup')">Startup</button>
                <button class="filter-btn" onclick="filterCampaigns('Education')">Education</button>
            </div>
            <div class="campaigns-grid" id="campaigns-grid">
                <?php if (empty($campaigns)): ?>
                    <p style="text-align: center; color: var(--text-light);">No campaigns yet. Be the first to create one!</p>
                <?php else: ?>
                    <?php foreach ($campaigns as $campaign): 
                        $progress = $campaign['goal_amount'] > 0 ? ($campaign['current_amount'] / $campaign['goal_amount'] * 100) : 0;
                    ?>
                        <div class="campaign-card" data-category="<?php echo htmlspecialchars($campaign['category']); ?>" data-title="<?php echo htmlspecialchars(strtolower($campaign['title'])); ?>">
                            <div class="campaign-image">
                                <?php echo $campaign['image'] ? '<img src="' . htmlspecialchars($campaign['image']) . '" alt="' . htmlspecialchars($campaign['title']) . '">' : '<i class="fas fa-image"></i>'; ?>
                            </div>
                            <div class="campaign-content">
                                <h3 class="campaign-title"><?php echo htmlspecialchars($campaign['title']); ?></h3>
                                <p class="campaign-creator">By <?php echo htmlspecialchars($campaign['creator_name'] ?: 'Anonymous'); ?></p>
                                <p class="campaign-description"><?php echo substr(htmlspecialchars($campaign['description']), 0, 100) . '...'; ?></p>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo min($progress, 100); ?>%;"></div>
                                </div>
                                <div class="campaign-stats">
                                    <span>E<?php echo number_format($campaign['current_amount'], 2); ?> raised</span>
                                    <span>E<?php echo number_format($campaign['goal_amount'] - $campaign['current_amount'], 2); ?> to go</span>
                                </div>
                                <button class="donate-btn" onclick="openDonateModal(<?php echo $campaign['id']; ?>, '<?php echo htmlspecialchars($campaign['title']); ?>')" title="Support this campaign with a secure donation">Invest Now</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq">
        <div class="container">
            <h2>Frequently Asked Questions</h2>
            <div class="faq-item">
                <div class="faq-question">How does crowdfunding work? <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer">You can back projects by pledging funds. If the campaign reaches its goal by the end date, funds are transferred to the creator.</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Is my investment secure? <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer">We use Stripe for PCI-compliant payments, ensuring your data and transactions are secure.</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Can anyone start a campaign? <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer">Yes, registered alumni and verified users can create campaigns for business, education, or community projects.</div>
            </div>
        </div>
    </section>

    <!-- Create Campaign Modal -->
    <div class="modal-overlay" id="create-modal">
        <div class="modal">
            <div class="modal-header">
                <h3>Create New Campaign</h3>
                <button class="close-modal" onclick="closeModal('create-modal')">&times;</button>
            </div>
            <div class="modal-body">
                <form id="campaign-form" action="crowdfunding_process.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Title <span style="color: red;">*</span></label>
                        <input type="text" name="title" required>
                    </div>
                    <div class="form-group">
                        <label>Description <span style="color: red;">*</span></label>
                        <textarea name="description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Goal Amount (E) <span style="color: red;">*</span></label>
                        <input type="number" name="goal_amount" step="0.01" min="1" required>
                    </div>
                    <div class="form-group">
                        <label>Category <span style="color: red;">*</span></label>
                        <select name="category" required>
                            <option value="Business">Business</option>
                            <option value="Education">Education</option>
                            <option value="Startup">Startup</option>
                            <option value="Community">Community</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Start Date <span style="color: red;">*</span></label>
                        <input type="date" name="start_date" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>End Date <span style="color: red;">*</span></label>
                        <input type="date" name="end_date" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Image (Optional)</label>
                        <input type="file" name="image" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label>Video URL (Optional)</label>
                        <input type="url" name="video_url" placeholder="e.g., https://youtube.com/embed/VIDEO_ID">
                    </div>
                    <button type="submit" class="submit-btn">Launch Campaign</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Donate Modal -->
    <div class="modal-overlay" id="donate-modal">
        <div class="modal donate-modal">
            <div class="modal-header">
                <h3 id="donate-modal-title">Invest in Campaign</h3>
                <button class="close-modal" onclick="closeModal('donate-modal')">&times;</button>
            </div>
            <div class="modal-body">
                <form id="donate-form" action="donation_process.php" method="POST">
                    <div class="form-group">
                        <label>Donation Amount (E) <span style="color: red;">*</span></label>
                        <div class="donate-options">
                            <div class="donate-option" data-amount="50">E50</div>
                            <div class="donate-option" data-amount="100">E100</div>
                            <div class="donate-option" data-amount="500">E500</div>
                        </div>
                        <input type="number" name="amount" id="donate-amount" step="0.01" min="1" required placeholder="Enter custom amount">
                    </div>
                    <div class="form-group">
                        <label>Message (Optional)</label>
                        <textarea name="message" placeholder="Add a note to the campaign creator"></textarea>
                    </div>
                    <div class="form-group">
                        <label><input type="checkbox" name="anonymous"> Donate Anonymously</label>
                    </div>
                    <input type="hidden" name="campaign_id" id="donate-campaign-id">
                    <button type="submit" class="submit-btn">Proceed to Payment</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Login Modal -->
    <div class="modal-overlay" id="login-modal">
        <div class="modal login-modal">
            <div class="modal-header">
                <h3>Login</h3>
                <button class="close-modal" onclick="closeModal('login-modal')">&times;</button>
            </div>
            <div class="modal-body">
                <form action="login_process.php" method="POST">
                    <div class="form-group">
                        <label>Email <span style="color: red;">*</span></label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Password <span style="color: red;">*</span></label>
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit" class="submit-btn">Login</button>
                </form>
                <p style="text-align: center; margin-top: 20px;">New? <a href="#" onclick="switchModal('login-modal', 'register-modal')">Register here</a></p>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal-overlay" id="register-modal">
        <div class="modal register-modal">
            <div class="modal-header">
                <h3>Register</h3>
                <button class="close-modal" onclick="closeModal('register-modal')">&times;</button>
            </div>
            <div class="modal-body">
                <form action="register_process.php" method="POST">
                    <div class="form-group">
                        <label>Name <span style="color: red;">*</span></label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Email <span style="color: red;">*</span></label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Password <span style="color: red;">*</span></label>
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit" class="submit-btn">Register</button>
                </form>
                <p style="text-align: center; margin-top: 20px;">Already have an account? <a href="#" onclick="switchModal('register-modal', 'login-modal')">Login here</a></p>
            </div>
        </div>
    </div>
    <script>
        // Modal Controls
        function openModal(id) { document.getElementById(id).classList.add('active'); }
        function closeModal(id) { document.getElementById(id).classList.remove('active'); }
        function switchModal(from, to) { closeModal(from); openModal(to); }

        // Campaign Search
        function searchCampaigns(query) {
            const cards = document.querySelectorAll('.campaign-card');
            query = query.toLowerCase();
            cards.forEach(card => {
                const title = card.dataset.title;
                card.style.display = title.includes(query) ? 'block' : 'none';
            });
        }

        // Campaign Filter
        function filterCampaigns(category) {
            const buttons = document.querySelectorAll('.filter-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            const cards = document.querySelectorAll('.campaign-card');
            cards.forEach(card => {
                const cardCategory = card.dataset.category;
                card.style.display = (category === 'all' || cardCategory === category) ? 'block' : 'none';
            });
        }

        // Donate Modal
        function openDonateModal(campaignId, campaignTitle) {
            const modal = document.getElementById('donate-modal');
            const title = document.getElementById('donate-modal-title');
            const campaignIdInput = document.getElementById('donate-campaign-id');
            title.textContent = `Invest in ${campaignTitle}`;
            campaignIdInput.value = campaignId;
            modal.classList.add('active');

            // Donation amount selection
            const options = document.querySelectorAll('.donate-option');
            const amountInput = document.getElementById('donate-amount');
            options.forEach(option => {
                option.addEventListener('click', () => {
                    options.forEach(opt => opt.classList.remove('selected'));
                    option.classList.add('selected');
                    amountInput.value = option.dataset.amount;
                });
            });
        }

        // FAQ Toggle
        document.querySelectorAll('.faq-question').forEach(item => {
            item.addEventListener('click', () => {
                const answer = item.nextElementSibling;
                answer.classList.toggle('active');
                const icon = item.querySelector('i');
                icon.classList.toggle('fa-chevron-down');
                icon.classList.toggle('fa-chevron-up');
            });
        });

        // Progress Bar Animation on Load
        document.addEventListener('DOMContentLoaded', () => {
            const progressBars = document.querySelectorAll('.progress-fill');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                }, 100);
            });
        });
       

    </script>
     <?php include('includes/footer.php'); ?>
</body>
</html>