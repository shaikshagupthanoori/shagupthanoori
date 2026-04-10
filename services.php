<?php
$page_title = 'Services';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Fetch waste items for search
$items_query = "SELECT wi.*, wc.category_name, wc.color_code 
                FROM waste_items wi 
                JOIN waste_categories wc ON wi.category_id = wc.id
                ORDER BY wi.item_name";
$items_result = mysqli_query($conn, $items_query);
$waste_items = [];
while($row = mysqli_fetch_assoc($items_result)) {
    $waste_items[] = $row;
}

// Fetch waste categories for display
$categories_query = "SELECT * FROM waste_categories ORDER BY category_name";
$categories_result = mysqli_query($conn, $categories_query);

// Fetch service statistics
$stats_query = "SELECT 
    (SELECT COUNT(*) FROM pickup_requests WHERE status = 'completed') as total_pickups,
    (SELECT COALESCE(SUM(weight_kg), 0) FROM recycling_stats) as total_recycled,
    (SELECT COUNT(*) FROM users WHERE user_type = 'resident') as total_users";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);
?>

<main>
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Our Services</h1>
            <p>Comprehensive waste management solutions for every need</p>
        </div>
    </section>

    <!-- Service Stats Banner -->
    <section class="service-stats">
        <div class="container">
            <div class="service-stats-grid">
                <div class="service-stat-item">
                    <div class="service-stat-number"><?php echo number_format($stats['total_pickups'] ?? 0); ?>+</div>
                    <div class="service-stat-label">Pickups Completed</div>
                </div>
                <div class="service-stat-item">
                    <div class="service-stat-number"><?php echo number_format($stats['total_recycled'] ?? 0); ?> kg</div>
                    <div class="service-stat-label">Waste Recycled</div>
                </div>
                <div class="service-stat-item">
                    <div class="service-stat-number"><?php echo number_format($stats['total_users'] ?? 0); ?>+</div>
                    <div class="service-stat-label">Happy Users</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Smart Segregation Tool Section -->
    <section id="segregation" class="service-detail-section">
        <div class="container">
            <div class="service-detail">
                <div class="service-detail-content">
                    <div class="service-badge">AI Powered</div>
                    <h2>Smart Waste Segregation Tool</h2>
                    <p>Our intelligent waste segregation tool helps you identify and sort waste correctly. Simply search for any item, and get instant guidance on proper disposal methods, recycling tips, and environmental impact.</p>
                    
                    <div class="search-tool">
                        <div class="search-input-wrapper">
                            <input type="text" id="wasteSearch" placeholder="Search waste item... (e.g., plastic bottle, newspaper, battery)">
                            <button onclick="searchWaste()" class="search-btn">
                                <i class="fas fa-search"></i> Classify
                            </button>
                        </div>
                        <div id="searchResult" class="search-result">
                            <div class="search-placeholder">
                                <i class="fas fa-recycle"></i>
                                <p>Enter a waste item to see how to dispose it properly</p>
                                <small>Try: "plastic bottle", "newspaper", "battery"</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="service-detail-image">
                    <img src="assets/images/segregation-tool.jpg" alt="Smart Segregation Tool" onerror="this.src='https://placehold.co/500x400/7EC8E0/FFFFFF?text=AI+Segregation+Tool'">
                </div>
            </div>
        </div>
    </section>

    <!-- Waste Pickup Scheduling Section -->
    <section id="pickup" class="service-detail-section alternate">
        <div class="container">
            <div class="service-detail reverse">
                <div class="service-detail-content">
                    <div class="service-badge">Convenient</div>
                    <h2>Waste Pickup Scheduling</h2>
                    <p>Schedule regular waste collection for your household or business. Choose from multiple waste categories, select your preferred date and time, and get real-time updates on your pickup status.</p>
                    
                    <div class="feature-list">
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Flexible scheduling options</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Real-time pickup tracking</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>SMS & Email reminders</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Multiple waste categories</span>
                        </div>
                    </div>
                    
                    <?php if(isLoggedIn()): ?>
                        <a href="dashboard.php?action=schedule" class="btn-primary">
                            <i class="fas fa-calendar-plus"></i> Schedule Pickup
                        </a>
                    <?php else: ?>
                        <a href="register.php" class="btn-primary">
                            <i class="fas fa-user-plus"></i> Sign Up to Schedule
                        </a>
                    <?php endif; ?>
                </div>
                <div class="service-detail-image">
                    <img src="assets/images/pickup-service.jpg" alt="Pickup Service" onerror="this.src='https://placehold.co/500x400/6B3FA0/FFFFFF?text=Pickup+Scheduling'">
                </div>
            </div>
        </div>
    </section>

    <!-- Recycling Rewards Program Section -->
    <section id="recycling" class="service-detail-section">
        <div class="container">
            <div class="service-detail">
                <div class="service-detail-content">
                    <div class="service-badge">Rewards</div>
                    <h2>Recycling Rewards Program</h2>
                    <p>Earn points for every kilogram of waste you recycle. Redeem your points for exciting rewards including discounts, vouchers, and eco-friendly products. The more you recycle, the more you earn!</p>
                    
                    <div class="rewards-info">
                        <div class="reward-points">
                            <span class="points-value">10 pts</span>
                            <span class="points-label">per kg recycled</span>
                        </div>
                        <div class="reward-points">
                            <span class="points-value">2x</span>
                            <span class="points-label">points on weekends</span>
                        </div>
                    </div>
                    
                    <?php if(isLoggedIn()): ?>
                        <a href="dashboard.php" class="btn-primary">
                            <i class="fas fa-trophy"></i> View Your Points
                        </a>
                    <?php else: ?>
                        <a href="register.php" class="btn-primary">
                            <i class="fas fa-gift"></i> Join Program
                        </a>
                    <?php endif; ?>
                </div>
                <div class="service-detail-image">
                    <img src="assets/images/rewards-program.jpg" alt="Rewards Program" onerror="this.src='https://placehold.co/500x400/9B7BC5/FFFFFF?text=Rewards+Program'">
                </div>
            </div>
        </div>
    </section>

    <!-- E-Waste Disposal Section -->
    <section id="ewaste" class="service-detail-section alternate">
        <div class="container">
            <div class="service-detail reverse">
                <div class="service-detail-content">
                    <div class="service-badge">Eco-Friendly</div>
                    <h2>E-Waste Disposal</h2>
                    <p>Safe and responsible disposal of electronic waste. We partner with certified recyclers to ensure hazardous materials are handled properly and valuable components are recovered.</p>
                    
                    <div class="ewaste-items">
                        <span>💻 Laptops</span>
                        <span>📱 Mobile Phones</span>
                        <span>🔋 Batteries</span>
                        <span>🖨️ Printers</span>
                        <span>📺 Monitors</span>
                        <span>⌨️ Keyboards</span>
                    </div>
                    
                    <a href="contact.php" class="btn-secondary">
                        <i class="fas fa-envelope"></i> Request Information
                    </a>
                </div>
                <div class="service-detail-image">
                    <img src="assets/images/ewaste-disposal.jpg" alt="E-Waste Disposal" onerror="this.src='https://placehold.co/500x400/4A2A6E/FFFFFF?text=E-Waste+Disposal'">
                </div>
            </div>
        </div>
    </section>

    <!-- Waste Categories Overview -->
    <section class="categories-overview">
        <div class="container">
            <h2 class="section-title">Waste Categories We Accept</h2>
            <p class="section-subtitle">Learn about different waste types and how to dispose them properly</p>
            
            <div class="categories-full-grid">
                <?php while($category = mysqli_fetch_assoc($categories_result)): ?>
                <div class="category-full-card" style="border-top-color: <?php echo $category['color_code']; ?>">
                    <div class="category-header">
                        <h3><?php echo htmlspecialchars($category['category_name']); ?></h3>
                    </div>
                    <div class="category-body">
                        <p><?php echo htmlspecialchars($category['description']); ?></p>
                        <div class="disposal-guide">
                            <strong>Disposal Guide:</strong>
                            <p><?php echo htmlspecialchars($category['disposal_guide']); ?></p>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Pricing Plans Section -->
    <section class="pricing-section">
        <div class="container">
            <h2 class="section-title">Pricing Plans</h2>
            <p class="section-subtitle">Choose the plan that works best for you</p>
            
            <div class="pricing-grid">
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3>Basic</h3>
                        <div class="price">Free</div>
                        <p>Perfect for households</p>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> Waste segregation guide</li>
                        <li><i class="fas fa-check"></i> Monthly pickup schedule</li>
                        <li><i class="fas fa-check"></i> Basic recycling tips</li>
                        <li><i class="fas fa-check"></i> Email support</li>
                        <li><i class="fas fa-times"></i> Rewards points</li>
                        <li><i class="fas fa-times"></i> Priority support</li>
                    </ul>
                    <a href="register.php" class="btn-secondary">Get Started</a>
                </div>
                
                <div class="pricing-card featured">
                    <div class="popular-badge">Most Popular</div>
                    <div class="pricing-header">
                        <h3>Premium</h3>
                        <div class="price">$9.99<span>/month</span></div>
                        <p>For eco-conscious families</p>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> All Basic features</li>
                        <li><i class="fas fa-check"></i> Weekly pickup service</li>
                        <li><i class="fas fa-check"></i> Rewards points (2x)</li>
                        <li><i class="fas fa-check"></i> Priority support</li>
                        <li><i class="fas fa-check"></i> Impact tracking dashboard</li>
                        <li><i class="fas fa-check"></i> Monthly recycling report</li>
                    </ul>
                    <a href="register.php" class="btn-primary">Subscribe Now</a>
                </div>
                
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3>Business</h3>
                        <div class="price">$49.99<span>/month</span></div>
                        <p>For businesses & organizations</p>
                    </div>
                    <ul class="pricing-features">
                        <li><i class="fas fa-check"></i> All Premium features</li>
                        <li><i class="fas fa-check"></i> Daily pickup service</li>
                        <li><i class="fas fa-check"></i> Custom recycling reports</li>
                        <li><i class="fas fa-check"></i> Dedicated account manager</li>
                        <li><i class="fas fa-check"></i> API access</li>
                        <li><i class="fas fa-check"></i> Bulk waste collection</li>
                    </ul>
                    <a href="contact.php" class="btn-secondary">Contact Sales</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="services-faq">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How does the segregation tool work?</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Simply type the name of any waste item in the search box, and our AI-powered tool will tell you which category it belongs to and how to dispose it properly.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How do I schedule a pickup?</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>After creating an account, go to your dashboard and click on "Schedule Pickup". Select the waste type, date, time, and provide any special instructions.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>What items are accepted for recycling?</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>We accept plastic, glass, paper, organic waste, e-waste, and metals. Use our segregation tool to check if specific items are recyclable.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How do I earn rewards points?</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>You earn 10 points for every kilogram of waste you recycle. Points are automatically added to your account when pickups are completed.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Get Started?</h2>
                <p>Join thousands of users who are making a difference with SmartWaste Eco</p>
                <div class="cta-buttons">
                    <a href="register.php" class="btn-primary">Create Free Account</a>
                    <a href="contact.php" class="btn-secondary">Contact Us</a>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
/* Services Page Styles */

/* Service Stats Banner */
.service-stats {
    background: linear-gradient(135deg, #6B3FA0, #4A2A6E);
    padding: 50px 0;
    color: white;
}

.service-stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 40px;
    text-align: center;
}

.service-stat-number {
    font-size: 2.5rem;
    font-weight: 800;
    font-family: 'Playfair Display', serif;
    margin-bottom: 8px;
}

.service-stat-label {
    font-size: 1rem;
    opacity: 0.9;
}

/* Service Detail Sections */
.service-detail-section {
    padding: 80px 0;
}

.service-detail-section.alternate {
    background: #F8F6FC;
}

.service-detail {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
}

.service-detail.reverse {
    direction: rtl;
}

.service-detail.reverse .service-detail-content {
    direction: ltr;
}

.service-badge {
    display: inline-block;
    background: linear-gradient(135deg, #7EC8E0, #5BAEC6);
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 20px;
}

.service-detail-content h2 {
    font-size: 2.2rem;
    margin-bottom: 20px;
    color: #4A2A6E;
}

.service-detail-content p {
    color: #6B6885;
    margin-bottom: 25px;
    line-height: 1.6;
}

.service-detail-image img {
    width: 100%;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

/* Search Tool */
.search-tool {
    margin-top: 30px;
}

.search-input-wrapper {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
}

.search-input-wrapper input {
    flex: 1;
    padding: 14px 20px;
    border: 2px solid #D1CBE0;
    border-radius: 50px;
    font-family: 'Lora', serif;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.search-input-wrapper input:focus {
    outline: none;
    border-color: #7EC8E0;
    box-shadow: 0 0 0 3px rgba(126, 200, 224, 0.2);
}

.search-btn {
    background: linear-gradient(135deg, #6B3FA0, #4A2A6E);
    color: white;
    border: none;
    padding: 14px 28px;
    border-radius: 50px;
    cursor: pointer;
    font-family: 'Playfair Display', serif;
    font-weight: 600;
    transition: all 0.3s ease;
}

.search-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(107, 63, 160, 0.3);
}

.search-result {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.search-placeholder {
    text-align: center;
    padding: 30px;
    color: #6B6885;
}

.search-placeholder i {
    font-size: 2.5rem;
    color: #7EC8E0;
    margin-bottom: 15px;
}

.result-card {
    padding: 15px;
}

.result-card h4 {
    color: #6B3FA0;
    margin-bottom: 10px;
    font-size: 1.2rem;
}

.result-card p {
    margin-bottom: 8px;
}

.result-card .hazardous {
    color: #DC3545;
    font-weight: bold;
    margin-top: 10px;
}

/* Feature List */
.feature-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin: 25px 0;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 10px;
}

.feature-item i {
    color: #28A745;
}

/* Rewards Info */
.rewards-info {
    display: flex;
    gap: 30px;
    margin: 25px 0;
    padding: 20px;
    background: linear-gradient(135deg, #F8F6FC, #E8DFF2);
    border-radius: 16px;
}

.reward-points {
    text-align: center;
}

.points-value {
    display: block;
    font-size: 1.8rem;
    font-weight: 800;
    color: #6B3FA0;
    font-family: 'Playfair Display', serif;
}

.points-label {
    font-size: 0.85rem;
    color: #6B6885;
}

/* E-Waste Items */
.ewaste-items {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin: 25px 0;
}

.ewaste-items span {
    background: #F0EDF5;
    padding: 8px 16px;
    border-radius: 25px;
    font-size: 0.9rem;
    color: #4A2A6E;
}

/* Categories Overview */
.categories-overview {
    padding: 80px 0;
    background: #F8F6FC;
}

.categories-full-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

.category-full-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    border-top: 4px solid;
    transition: transform 0.3s ease;
}

.category-full-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.category-header {
    padding: 20px;
    background: #F8F6FC;
}

.category-header h3 {
    margin: 0;
    color: #4A2A6E;
}

.category-body {
    padding: 20px;
}

.category-body p {
    color: #6B6885;
    margin-bottom: 15px;
    line-height: 1.5;
}

.disposal-guide {
    background: #F8F6FC;
    padding: 12px;
    border-radius: 12px;
}

.disposal-guide strong {
    display: block;
    margin-bottom: 5px;
    color: #4A2A6E;
}

.disposal-guide p {
    margin: 0;
    font-size: 0.9rem;
}

/* Pricing Section */
.pricing-section {
    padding: 80px 0;
}

.pricing-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
}

.pricing-card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    position: relative;
}

.pricing-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(107, 63, 160, 0.15);
}

.pricing-card.featured {
    border: 2px solid #7EC8E0;
    transform: scale(1.02);
}

.popular-badge {
    position: absolute;
    top: -12px;
    right: 20px;
    background: linear-gradient(135deg, #7EC8E0, #6B3FA0);
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.pricing-header h3 {
    font-size: 1.5rem;
    margin-bottom: 15px;
}

.price {
    font-size: 2.5rem;
    font-weight: 800;
    color: #6B3FA0;
    margin-bottom: 10px;
}

.price span {
    font-size: 0.9rem;
    font-weight: normal;
    color: #6B6885;
}

.pricing-features {
    list-style: none;
    margin: 30px 0;
    text-align: left;
}

.pricing-features li {
    padding: 10px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.pricing-features i {
    width: 20px;
}

.pricing-features .fa-check {
    color: #28A745;
}

.pricing-features .fa-times {
    color: #DC3545;
}

/* FAQ Section */
.services-faq {
    padding: 80px 0;
    background: #F8F6FC;
}

.faq-grid {
    max-width: 800px;
    margin: 0 auto;
}

.faq-item {
    background: white;
    border-radius: 12px;
    margin-bottom: 15px;
    overflow: hidden;
}

.faq-question {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.faq-question:hover {
    background: #F8F6FC;
}

.faq-question h3 {
    margin: 0;
    font-size: 1rem;
}

.faq-toggle {
    font-size: 1.3rem;
    font-weight: bold;
    color: #6B3FA0;
    transition: transform 0.3s ease;
}

.faq-item.active .faq-toggle {
    transform: rotate(45deg);
}

.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease;
    padding: 0 20px;
}

.faq-item.active .faq-answer {
    max-height: 200px;
    padding: 0 20px 20px 20px;
}

.faq-answer p {
    color: #6B6885;
    line-height: 1.6;
}

/* CTA Buttons */
.cta-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-top: 30px;
}

/* Responsive */
@media (max-width: 1024px) {
    .service-detail {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .service-detail.reverse {
        direction: ltr;
    }
    
    .categories-full-grid,
    .pricing-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .service-stats-grid {
        gap: 20px;
    }
}

@media (max-width: 768px) {
    .service-stats-grid,
    .categories-full-grid,
    .pricing-grid {
        grid-template-columns: 1fr;
    }
    
    .service-detail-content h2 {
        font-size: 1.8rem;
    }
    
    .search-input-wrapper {
        flex-direction: column;
    }
    
    .feature-list {
        grid-template-columns: 1fr;
    }
    
    .rewards-info {
        flex-direction: column;
        gap: 15px;
    }
    
    .cta-buttons {
        flex-direction: column;
    }
    
    .cta-buttons .btn-primary,
    .cta-buttons .btn-secondary {
        width: 100%;
        text-align: center;
    }
}

@media (max-width: 480px) {
    .service-stat-number {
        font-size: 1.8rem;
    }
    
    .ewaste-items span {
        font-size: 0.8rem;
    }
}
</style>

<script>
// Waste items data from PHP
const wasteDatabase = <?php echo json_encode($waste_items); ?>;

function searchWaste() {
    const searchTerm = document.getElementById('wasteSearch').value.toLowerCase().trim();
    const resultDiv = document.getElementById('searchResult');
    
    if(!searchTerm) {
        resultDiv.innerHTML = `
            <div class="search-placeholder">
                <i class="fas fa-exclamation-triangle"></i>
                <p>Please enter a waste item to search.</p>
            </div>
        `;
        return;
    }
    
    // Search for matching items
    const matched = wasteDatabase.find(item => 
        item.item_name.toLowerCase().includes(searchTerm)
    );
    
    if(matched) {
        resultDiv.innerHTML = `
            <div class="result-card">
                <h4><i class="fas fa-recycle"></i> ${matched.item_name}</h4>
                <p><strong>Category:</strong> <span style="color: ${matched.color_code}">${matched.category_name}</span></p>
                <p><strong>Disposal Method:</strong> ${matched.disposal_method}</p>
                <p><strong>Recycling Tips:</strong> ${matched.recycling_tips}</p>
                ${matched.is_hazardous ? '<p class="hazardous"><i class="fas fa-exclamation-triangle"></i> Hazardous Waste - Handle with care</p>' : ''}
            </div>
        `;
    } else {
        resultDiv.innerHTML = `
            <div class="search-placeholder">
                <i class="fas fa-search"></i>
                <p>No matching item found for "${searchTerm}"</p>
                <small>Try: "plastic bottle", "newspaper", "battery", "glass jar"</small>
            </div>
        `;
    }                                                                            
}

// Allow Enter key to search
document.getElementById('wasteSearch').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        searchWaste();
    }
});

// FAQ Accordion
document.querySelectorAll('.faq-item').forEach(item => {
    const question = item.querySelector('.faq-question');
    question.addEventListener('click', () => {
        item.classList.toggle('active');
    });
});
</script>

<?php include 'includes/footer.php'; ?>