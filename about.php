<?php
$page_title = 'About Us';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Fetch some statistics for the about page
$stats_query = "SELECT 
    (SELECT COUNT(*) FROM users WHERE user_type = 'resident') as total_users,
    (SELECT COALESCE(SUM(weight_kg), 0) FROM recycling_stats) as total_recycled,
    (SELECT COALESCE(SUM(co2_saved), 0) FROM recycling_stats) as total_co2_saved,
    (SELECT COUNT(*) FROM pickup_requests WHERE status = 'completed') as total_pickups";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);
?>

<main>
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>About SmartWaste Eco</h1>
            <p>Pioneering sustainable waste management solutions for a cleaner tomorrow</p>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="about-story">
        <div class="container">
            <div class="about-grid">
                <div class="about-content">
                    <h2>Our Story</h2>
                    <p>Founded in 2020, SmartWaste Eco emerged from a simple observation: waste management needed a technological revolution. We saw overflowing landfills, mis-sorted recyclables, and a lack of awareness about proper waste disposal.</p>
                    <p>Today, we've grown into a platform serving thousands of households and businesses, helping them reduce their environmental footprint through intelligent waste management solutions. Our innovative approach combines technology with community engagement to create lasting change.</p>
                    
                    <div class="mission-vision">
                        <div class="mission">
                            <h3>Our Mission</h3>
                            <p>To create a circular economy where waste becomes a resource, not a burden, through innovative technology and community engagement.</p>
                        </div>
                        <div class="vision">
                            <h3>Our Vision</h3>
                            <p>A world with zero waste to landfills, where every material is recycled, composted, or repurposed efficiently.</p>
                        </div>
                    </div>
                </div>
                <div class="about-image">
                    <img src="assets/images/about-us.jpg" alt="Team working for environment" onerror="this.src='https://placehold.co/500x400/6B3FA0/FFFFFF?text=Our+Mission'">
                </div>
            </div>
        </div>
    </section>

    <!-- Impact Statistics Section -->
    <section class="impact-stats">
        <div class="container">
            <h2 class="section-title">Our Impact So Far</h2>
            <div class="impact-grid">
                <div class="impact-card">
                    <div class="impact-number"><?php echo number_format($stats['total_users'] ?? 0); ?>+</div>
                    <p>Active Users</p>
                    <span>Households & Businesses</span>
                </div>
                <div class="impact-card">
                    <div class="impact-number"><?php echo number_format($stats['total_recycled'] ?? 0); ?> kg</div>
                    <p>Waste Recycled</p>
                    <span>Diverted from Landfills</span>
                </div>
                <div class="impact-card">
                    <div class="impact-number"><?php echo number_format($stats['total_co2_saved'] ?? 0); ?> kg</div>
                    <p>CO₂ Saved</p>
                    <span>Carbon Emissions Reduced</span>
                </div>
                <div class="impact-card">
                    <div class="impact-number"><?php echo number_format($stats['total_pickups'] ?? 0); ?>+</div>
                    <p>Pickups Completed</p>
                    <span>Successful Collections</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values Section -->
    <section class="values-section">
        <div class="container">
            <h2 class="section-title">Our Core Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">🌱</div>
                    <h3>Sustainability</h3>
                    <p>Committed to environmental protection and resource conservation for future generations.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">💡</div>
                    <h3>Innovation</h3>
                    <p>Leveraging cutting-edge technology to solve complex waste management challenges.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🤝</div>
                    <h3>Community</h3>
                    <p>Building strong partnerships for collective environmental action and awareness.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🔍</div>
                    <h3>Transparency</h3>
                    <p>Open communication about our processes, impact, and continuous improvement.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- What We Do Section -->
    <section class="what-we-do">
        <div class="container">
            <h2 class="section-title">What We Do</h2>
            <div class="services-grid">
                <div class="service-item">
                    <div class="service-icon">♻️</div>
                    <h3>Smart Segregation</h3>
                    <p>AI-powered waste classification helps users identify and sort waste correctly.</p>
                </div>
                <div class="service-item">
                    <div class="service-icon">📅</div>
                    <h3>Pickup Scheduling</h3>
                    <p>Convenient waste collection scheduling with real-time tracking and reminders.</p>
                </div>
                <div class="service-item">
                    <div class="service-icon">🏆</div>
                    <h3>Rewards Program</h3>
                    <p>Earn points for recycling and redeem them for discounts and eco-friendly products.</p>
                </div>
                <div class="service-item">
                    <div class="service-icon">📊</div>
                    <h3>Impact Tracking</h3>
                    <p>Monitor your environmental contribution with detailed analytics and reports.</p>
                </div>
                <div class="service-item">
                    <div class="service-icon">🎓</div>
                    <h3>Education</h3>
                    <p>Resources and guides to help communities adopt sustainable waste practices.</p>
                </div>
                <div class="service-item">
                    <div class="service-icon">🏢</div>
                    <h3>Corporate Solutions</h3>
                    <p>Tailored waste management solutions for businesses of all sizes.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-choose-us">
        <div class="container">
            <div class="why-grid">
                <div class="why-content">
                    <h2>Why Choose SmartWaste Eco?</h2>
                    <p>We combine technology, expertise, and passion to deliver exceptional waste management solutions.</p>
                    
                    <div class="features-list">
                        <div class="feature">
                            <span class="checkmark">✓</span>
                            <div>
                                <h4>User-Friendly Platform</h4>
                                <p>Intuitive interface designed for everyone, from homeowners to large corporations.</p>
                            </div>
                        </div>
                        <div class="feature">
                            <span class="checkmark">✓</span>
                            <div>
                                <h4>Data-Driven Insights</h4>
                                <p>Real-time analytics to track your recycling impact and environmental contribution.</p>
                            </div>
                        </div>
                        <div class="feature">
                            <span class="checkmark">✓</span>
                            <div>
                                <h4>Eco-Friendly Rewards</h4>
                                <p>Incentives that encourage sustainable behavior and positive environmental action.</p>
                            </div>
                        </div>
                        <div class="feature">
                            <span class="checkmark">✓</span>
                            <div>
                                <h4>24/7 Customer Support</h4>
                                <p>Dedicated support team ready to assist with any questions or concerns.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="why-image">
                    <img src="assets/images/why-choose-us.jpg" alt="Why choose us" onerror="this.src='https://placehold.co/500x500/7EC8E0/FFFFFF?text=Why+Choose+Us'">
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <h2 class="section-title">Meet Our Leadership Team</h2>
            <p class="section-subtitle">Passionate experts dedicated to creating a sustainable future</p>
            
            <div class="team-grid">
                <div class="team-card">
                    <div class="team-image">
                        <img src="assets/images/team-1.jpg" alt="Sarah Johnson" onerror="this.src='https://placehold.co/300x300/6B3FA0/FFFFFF?text=SJ'">
                    </div>
                    <h3>Sarah Johnson</h3>
                    <p class="team-title">Chief Executive Officer</p>
                    <p class="team-bio">Former environmental consultant with over 15 years of experience in sustainable development.</p>
                    <div class="team-social">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                
                <div class="team-card">
                    <div class="team-image">
                        <img src="assets/images/team-2.jpg" alt="Michael Chen" onerror="this.src='https://placehold.co/300x300/7EC8E0/FFFFFF?text=MC'">
                    </div>
                    <h3>Michael Chen</h3>
                    <p class="team-title">Chief Technology Officer</p>
                    <p class="team-bio">Tech innovator specializing in AI and IoT solutions for environmental applications.</p>
                    <div class="team-social">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-github"></i></a>
                    </div>
                </div>
                
                <div class="team-card">
                    <div class="team-image">
                        <img src="assets/images/team-3.jpg" alt="Priya Sharma" onerror="this.src='https://placehold.co/300x300/9B7BC5/FFFFFF?text=PS'">
                    </div>
                    <h3>Priya Sharma</h3>
                    <p class="team-title">Chief Operations Officer</p>
                    <p class="team-bio">Operations expert with a track record of scaling sustainable businesses globally.</p>
                    <div class="team-social">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <h2 class="section-title">What Our Users Say</h2>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="quote-icon">"</div>
                    <p>SmartWaste Eco has transformed how our community handles waste. The segregation tool is incredibly helpful, and the pickup service is always reliable.</p>
                    <div class="testimonial-author">
                        <strong>David Miller</strong>
                        <span>Homeowner</span>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="quote-icon">"</div>
                    <p>The rewards program motivated our entire office to recycle more. We've reduced our waste by 60% in just six months!</p>
                    <div class="testimonial-author">
                        <strong>Emily Rodriguez</strong>
                        <span>Business Owner</span>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="quote-icon">"</div>
                    <p>Finally, a waste management solution that actually works. The dashboard makes it easy to track our environmental impact.</p>
                    <div class="testimonial-author">
                        <strong>James Wilson</strong>
                        <span>Property Manager</span>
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
                <p>Join thousands of eco-conscious individuals and businesses using SmartWaste Eco</p>
                <div class="cta-buttons">
                    <a href="register.php" class="btn-primary">Get Started Today</a>
                    <a href="contact.php" class="btn-secondary">Contact Us</a>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
/* Additional styles for about page */
.mission-vision {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-top: 30px;
}

.mission, .vision {
    background: #F8F6FC;
    padding: 20px;
    border-radius: 16px;
    border-left: 4px solid #6B3FA0;
}

.mission h3, .vision h3 {
    margin-bottom: 10px;
    color: #4A2A6E;
}

.impact-stats {
    background: linear-gradient(135deg, #6B3FA0, #4A2A6E);
    padding: 60px 0;
    color: white;
}

.impact-stats .section-title {
    color: white;
}

.impact-stats .section-title::after {
    background: #7EC8E0;
}

.impact-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
    text-align: center;
}

.impact-card {
    background: rgba(255, 255, 255, 0.1);
    padding: 30px;
    border-radius: 20px;
    backdrop-filter: blur(10px);
    transition: transform 0.3s ease;
}

.impact-card:hover {
    transform: translateY(-5px);
    background: rgba(255, 255, 255, 0.15);
}

.impact-number {
    font-size: 2.5rem;
    font-weight: 800;
    font-family: 'Playfair Display', serif;
    margin-bottom: 10px;
}

.impact-card p {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 5px;
}

.impact-card span {
    font-size: 0.85rem;
    opacity: 0.9;
}

.what-we-do {
    padding: 80px 0;
    background: #FFFFFF;
}

.service-item {
    text-align: center;
    padding: 30px;
    background: #F8F6FC;
    border-radius: 20px;
    transition: all 0.3s ease;
}

.service-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(107, 63, 160, 0.1);
}

.service-icon {
    font-size: 2.5rem;
    margin-bottom: 20px;
}

.service-item h3 {
    margin-bottom: 15px;
    color: #4A2A6E;
}

.service-item p {
    color: #6B6885;
    line-height: 1.6;
}

.why-choose-us {
    padding: 80px 0;
    background: #F8F6FC;
}

.why-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    align-items: center;
}

.why-content h2 {
    font-size: 2rem;
    margin-bottom: 20px;
}

.why-content > p {
    color: #6B6885;
    margin-bottom: 30px;
    font-size: 1.1rem;
}

.features-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.feature {
    display: flex;
    gap: 15px;
    align-items: flex-start;
}

.checkmark {
    width: 30px;
    height: 30px;
    background: #6B3FA0;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    flex-shrink: 0;
}

.feature h4 {
    margin-bottom: 5px;
    color: #4A2A6E;
}

.feature p {
    color: #6B6885;
    font-size: 0.9rem;
}

.why-image img {
    width: 100%;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
}

.team-section {
    padding: 80px 0;
    background: #FFFFFF;
}

.section-subtitle {
    text-align: center;
    color: #6B6885;
    margin-bottom: 50px;
    font-size: 1.1rem;
}

.team-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 40px;
}

.team-card {
    text-align: center;
    padding: 30px;
    background: #F8F6FC;
    border-radius: 20px;
    transition: all 0.3s ease;
}

.team-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(107, 63, 160, 0.1);
}

.team-image {
    width: 150px;
    height: 150px;
    margin: 0 auto 20px;
    border-radius: 50%;
    overflow: hidden;
}

.team-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.team-card h3 {
    margin-bottom: 5px;
    color: #4A2A6E;
}

.team-title {
    color: #7EC8E0;
    font-weight: 600;
    margin-bottom: 15px;
}

.team-bio {
    color: #6B6885;
    font-size: 0.9rem;
    margin-bottom: 20px;
    line-height: 1.5;
}

.team-social {
    display: flex;
    justify-content: center;
    gap: 15px;
}

.team-social a {
    color: #6B3FA0;
    font-size: 1.2rem;
    transition: color 0.3s ease;
}

.team-social a:hover {
    color: #7EC8E0;
}

.testimonials-section {
    padding: 80px 0;
    background: linear-gradient(120deg, #F8F6FC 0%, #E8DFF2 100%);
}

.testimonials-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

.testimonial-card {
    background: white;
    padding: 30px;
    border-radius: 20px;
    position: relative;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease;
}

.testimonial-card:hover {
    transform: translateY(-5px);
}

.quote-icon {
    font-size: 3rem;
    color: #7EC8E0;
    opacity: 0.5;
    position: absolute;
    top: 20px;
    left: 20px;
}

.testimonial-card p {
    margin-bottom: 20px;
    line-height: 1.6;
    color: #2D2A3A;
    font-style: italic;
    padding-left: 30px;
}

.testimonial-author strong {
    display: block;
    color: #4A2A6E;
}

.testimonial-author span {
    font-size: 0.85rem;
    color: #6B6885;
}

.cta-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-top: 30px;
}

@media (max-width: 1024px) {
    .impact-grid,
    .testimonials-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .team-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .why-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .mission-vision {
        grid-template-columns: 1fr;
    }
    
    .impact-grid,
    .testimonials-grid,
    .team-grid {
        grid-template-columns: 1fr;
    }
    
    .services-grid {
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
}
</style>

<?php include 'includes/footer.php'; ?>