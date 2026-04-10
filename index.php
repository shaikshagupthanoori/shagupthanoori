<?php
$page_title = 'Home';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Fetch statistics
$stats_query = "SELECT 
    (SELECT COUNT(*) FROM users WHERE user_type = 'resident') as total_users,
    (SELECT COALESCE(SUM(weight_kg), 0) FROM recycling_stats) as total_recycled,
    (SELECT COALESCE(SUM(co2_saved), 0) FROM recycling_stats) as total_co2_saved,
    (SELECT COUNT(*) FROM pickup_requests WHERE status = 'completed') as total_pickups";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// Fetch waste categories
$categories_query = "SELECT * FROM waste_categories LIMIT 6";
$categories_result = mysqli_query($conn, $categories_query);

// Fetch recent blog/posts (optional)
$recent_pickups_query = "SELECT pr.*, u.full_name, wc.category_name 
                         FROM pickup_requests pr 
                         JOIN users u ON pr.user_id = u.id 
                         JOIN waste_categories wc ON pr.waste_category_id = wc.id 
                         WHERE pr.status = 'completed' 
                         ORDER BY pr.created_at DESC LIMIT 3";
$recent_pickups_result = mysqli_query($conn, $recent_pickups_query);
?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-grid">
                <div class="hero-content">
                    <h1>Smart Waste Management For A Greener Future</h1>
                    <p>Transform waste into resources with our intelligent segregation and recycling solutions. Join thousands of eco-conscious citizens making a difference for our planet.</p>
                    <div class="hero-buttons">
                        <a href="register.php" class="btn-primary">Get Started</a>
                        <a href="services.php" class="btn-secondary">Learn More</a>
                    </div>
                    
                    <div class="hero-stats">
                        <div class="hero-stat">
                            <span class="hero-stat-number">5000+</span>
                            <span class="hero-stat-label">Happy Users</span>
                        </div>
                        <div class="hero-stat">
                            <span class="hero-stat-number">250+</span>
                            <span class="hero-stat-label">Tons Recycled</span>
                        </div>
                        <div class="hero-stat">
                            <span class="hero-stat-number">98%</span>
                            <span class="hero-stat-label">Satisfaction</span>
                        </div>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="assets/images/recycling-hero.jpg" alt="Waste recycling illustration" onerror="this.src='https://placehold.co/600x500/7EC8E0/FFFFFF?text=Waste+Management'">
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($stats['total_users'] ?? 0); ?>+</div>
                    <p>Active Users</p>
                    <span>Households & Businesses</span>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($stats['total_recycled'] ?? 0); ?>+</div>
                    <p>KG Recycled</p>
                    <span>Diverted from Landfills</span>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($stats['total_co2_saved'] ?? 0); ?>+</div>
                    <p>CO₂ Saved</p>
                    <span>Carbon Emissions Reduced</span>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($stats['total_pickups'] ?? 0); ?>+</div>
                    <p>Pickups Completed</p>
                    <span>Successful Collections</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Preview Section -->
    <section class="services-preview">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <p class="section-subtitle">Comprehensive waste management solutions tailored to your needs</p>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">🔍</div>
                    <h3>Smart Segregation</h3>
                    <p>AI-powered waste classification and disposal guidance to help you sort waste correctly.</p>
                    <a href="services.php#segregation" class="learn-more">Learn More →</a>
                </div>
                <div class="service-card">
                    <div class="service-icon">📅</div>
                    <h3>Pickup Schedule</h3>
                    <p>Regular waste collection with customizable schedules and timely reminders.</p>
                    <a href="services.php#pickup" class="learn-more">Learn More →</a>
                </div>
                <div class="service-card">
                    <div class="service-icon">🏆</div>
                    <h3>Recycling Program</h3>
                    <p>Earn rewards for proper waste disposal and redeem them for exciting offers.</p>
                    <a href="services.php#recycling" class="learn-more">Learn More →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works">
        <div class="container">
            <h2 class="section-title">How It Works</h2>
            <p class="section-subtitle">Simple steps to start your waste management journey</p>
            <div class="steps-grid">
                <div class="step">
                    <div class="step-number">01</div>
                    <h3>Sign Up</h3>
                    <p>Create your free account and provide your address details</p>
                </div>
                <div class="step">
                    <div class="step-number">02</div>
                    <h3>Sort Waste</h3>
                    <p>Use our guide to properly sort your waste into categories</p>
                </div>
                <div class="step">
                    <div class="step-number">03</div>
                    <h3>Schedule Pickup</h3>
                    <p>Book a pickup for recyclable and organic waste at your convenience</p>
                </div>
                <div class="step">
                    <div class="step-number">04</div>
                    <h3>Track Impact</h3>
                    <p>Monitor your environmental contribution through your dashboard</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Waste Categories Section -->
    <section class="waste-categories">
        <div class="container">
            <h2 class="section-title">Waste Categories We Handle</h2>
            <p class="section-subtitle">We accept various types of waste for recycling and proper disposal</p>
            <div class="categories-grid">
                <?php while($category = mysqli_fetch_assoc($categories_result)): ?>
                <div class="category-card" style="border-left-color: <?php echo $category['color_code']; ?>">
                    <h3><?php echo htmlspecialchars($category['category_name']); ?></h3>
                    <p><?php echo htmlspecialchars($category['description']); ?></p>
                    <small><?php echo htmlspecialchars($category['disposal_guide']); ?></small>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Recent Success Stories -->
    <section class="success-stories">
        <div class="container">
            <h2 class="section-title">Recent Success Stories</h2>
            <p class="section-subtitle">See how our community is making a difference</p>
            <div class="stories-grid">
                <?php if(mysqli_num_rows($recent_pickups_result) > 0): ?>
                    <?php while($pickup = mysqli_fetch_assoc($recent_pickups_result)): ?>
                    <div class="story-card">
                        <div class="story-icon">♻️</div>
                        <h3><?php echo htmlspecialchars($pickup['category_name']); ?> Recycling</h3>
                        <p><?php echo htmlspecialchars($pickup['full_name']); ?> successfully recycled <?php echo $pickup['weight_estimate']; ?> kg of waste.</p>
                        <div class="story-date"><?php echo date('F d, Y', strtotime($pickup['created_at'])); ?></div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="story-card">
                        <div class="story-icon">🌟</div>
                        <h3>Coming Soon</h3>
                        <p>Be the first to share your success story with our community!</p>
                    </div>
                    <div class="story-card">
                        <div class="story-icon">🌱</div>
                        <h3>Join Us</h3>
                        <p>Start recycling today and make a positive impact on the environment.</p>
                    </div>
                    <div class="story-card">
                        <div class="story-icon">🏆</div>
                        <h3>Earn Rewards</h3>
                        <p>Get rewarded for your recycling efforts and track your progress.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="features-grid">
                <div class="feature-block">
                    <div class="feature-icon">🌍</div>
                    <h3>Environmental Impact</h3>
                    <p>Track your carbon footprint reduction and see how you're helping the planet.</p>
                </div>
                <div class="feature-block">
                    <div class="feature-icon">📱</div>
                    <h3>Easy to Use</h3>
                    <p>User-friendly platform accessible from any device, anytime.</p>
                </div>
                <div class="feature-block">
                    <div class="feature-icon">🔒</div>
                    <h3>Secure & Safe</h3>
                    <p>Your data is protected with enterprise-grade security measures.</p>
                </div>
                <div class="feature-block">
                    <div class="feature-icon">💚</div>
                    <h3>Eco-Friendly</h3>
                    <p>Committed to sustainable practices in everything we do.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-home">
        <div class="container">
            <h2 class="section-title">What Our Users Say</h2>
            <div class="testimonials-slider">
                <div class="testimonial-item">
                    <div class="testimonial-content">
                        <p>"SmartWaste Eco has completely transformed how we handle waste at our office. The segregation tool is incredibly helpful!"</p>
                        <div class="testimonial-author">
                            <strong>Sarah Johnson</strong>
                            <span>Business Owner</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-item">
                    <div class="testimonial-content">
                        <p>"The rewards program motivated our family to recycle more. We've reduced our waste by 50% in just 3 months!"</p>
                        <div class="testimonial-author">
                            <strong>Michael Chen</strong>
                            <span>Homeowner</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-item">
                    <div class="testimonial-content">
                        <p>"Excellent service and very responsive support team. Highly recommended for anyone serious about recycling."</p>
                        <div class="testimonial-author">
                            <strong>Emily Rodriguez</strong>
                            <span>Property Manager</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Make a Difference?</h2>
                <p>Join the smart waste management revolution today and start making a positive impact on our planet.</p>
                <div class="cta-buttons">
                    <a href="register.php" class="btn-primary">Get Started Now</a>
                    <a href="contact.php" class="btn-secondary">Contact Us</a>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
/* Additional styles for index page */

/* Hero Stats */
.hero-stats {
    display: flex;
    gap: 30px;
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid rgba(107, 63, 160, 0.2);
}

.hero-stat {
    display: flex;
    flex-direction: column;
}

.hero-stat-number {
    font-size: 1.5rem;
    font-weight: 800;
    font-family: 'Playfair Display', serif;
    color: #6B3FA0;
}

.hero-stat-label {
    font-size: 0.85rem;
    color: #6B6885;
}

/* Section Subtitle */
.section-subtitle {
    text-align: center;
    color: #6B6885;
    margin-bottom: 50px;
    font-size: 1.1rem;
}

/* Service Icons */
.service-icon {
    font-size: 2.5rem;
    margin-bottom: 20px;
}

/* Success Stories */
.success-stories {
    padding: 80px 0;
    background: #F8F6FC;
}

.stories-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

.story-card {
    background: white;
    padding: 30px;
    border-radius: 20px;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.story-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(107, 63, 160, 0.1);
}

.story-icon {
    font-size: 2.5rem;
    margin-bottom: 15px;
}

.story-card h3 {
    margin-bottom: 10px;
    color: #4A2A6E;
}

.story-card p {
    color: #6B6885;
    margin-bottom: 15px;
    line-height: 1.5;
}

.story-date {
    font-size: 0.8rem;
    color: #7EC8E0;
}

/* Features Section */
.features-section {
    padding: 80px 0;
    background: white;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
}

.feature-block {
    text-align: center;
    padding: 30px;
}

.feature-icon {
    font-size: 2.5rem;
    margin-bottom: 15px;
}

.feature-block h3 {
    margin-bottom: 10px;
    color: #4A2A6E;
}

.feature-block p {
    color: #6B6885;
    line-height: 1.5;
}

/* Testimonials Home */
.testimonials-home {
    padding: 80px 0;
    background: linear-gradient(120deg, #F8F6FC 0%, #E8DFF2 100%);
}

.testimonials-slider {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
}

.testimonial-item {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease;
}

.testimonial-item:hover {
    transform: translateY(-5px);
}

.testimonial-content p {
    font-style: italic;
    color: #2D2A3A;
    line-height: 1.6;
    margin-bottom: 20px;
}

.testimonial-author strong {
    display: block;
    color: #4A2A6E;
}

.testimonial-author span {
    font-size: 0.85rem;
    color: #6B6885;
}

/* CTA Buttons */
.cta-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-top: 30px;
}

/* Stat Card Enhancements */
.stat-card span {
    display: block;
    font-size: 0.8rem;
    color: #6B6885;
    margin-top: 8px;
}

/* Responsive */
@media (max-width: 1024px) {
    .stories-grid,
    .features-grid,
    .testimonials-slider {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .hero-stats {
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .hero-stat {
        text-align: center;
    }
    
    .stories-grid,
    .features-grid,
    .testimonials-slider {
        grid-template-columns: 1fr;
    }
    
    .cta-buttons {
        flex-direction: column;
    }
    
    .cta-buttons .btn-primary,
    .cta-buttons .btn-secondary {
        width: 100%;
        text-align: center;
    }
    
    .section-subtitle {
        font-size: 1rem;
        padding: 0 20px;
    }
}

@media (max-width: 480px) {
    .hero-stats {
        gap: 15px;
    }
    
    .hero-stat-number {
        font-size: 1.2rem;
    }
    
    .stat-card span {
        font-size: 0.7rem;
    }
}
</style>

<?php include 'includes/footer.php'; ?>