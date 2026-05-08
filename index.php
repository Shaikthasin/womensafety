<?php
require_once 'config/config.php';
$page_title = 'Home';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Custom CSS for Homepage -->
<style>
    /* Hero Section Animation */
    .hero-section {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #dc3545 0%, #a71d2a 100%);
    }
    
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
    background-size: cover;
    opacity: 0.3;
    pointer-events: none;
    animation: slideUp 20s linear infinite;
    z-index: 0;
    bottom: -50px;
}
    
    @keyframes slideUp {
        0% { transform: translateY(0); opacity: 0.3; }
        50% { transform: translateY(-20px); opacity: 0.5; }
        100% { transform: translateY(0); opacity: 0.3; }
    }
    
    .hero-section .container {
        position: relative;
        z-index: 1;
    }
    
    /* Floating Animation for Shield Icon */
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }
    
    .hero-section .fa-shield-alt {
        animation: float 3s ease-in-out infinite;
        filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2));
    }
    
    /* Feature Cards */
    .feature-card {
        transition: all 0.3s ease;
        border-radius: 15px;
        overflow: hidden;
        cursor: pointer;
        position: relative;
        z-index: 1;
    }
    
    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, #dc3545, #a71d2a);
        opacity: 0;
        transition: all 0.3s ease;
        z-index: -1;
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(220,53,69,0.2);
    }
    
    .feature-card:hover::before {
        opacity: 1;
    }
    
    .feature-card:hover .card-body {
        color: white;
    }
    
    .feature-card:hover i {
        transform: scale(1.1);
    }
    
    .feature-card i {
        transition: all 0.3s ease;
    }
    
    /* Stats Section */
    .stats-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 60px 0;
    }
    
    .stat-box {
        text-align: center;
        padding: 30px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .stat-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .stat-box i {
        font-size: 3rem;
        margin-bottom: 15px;
    }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 10px 0;
        color: #dc3545;
    }
    
    /* Testimonials Section */
    .testimonial-section {
        background: white;
        padding: 60px 0;
    }
    
    .testimonial-card {
        background: #f8f9fa;
        border-radius: 20px;
        padding: 30px;
        margin: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        position: relative;
    }
    
    .testimonial-card::before {
        content: '"';
        position: absolute;
        top: 20px;
        left: 20px;
        font-size: 4rem;
        color: rgba(220,53,69,0.1);
        font-family: serif;
    }
    
    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }
    
    .testimonial-text {
        font-size: 1rem;
        line-height: 1.6;
        margin-bottom: 20px;
        color: #555;
    }
    
    .testimonial-author {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .testimonial-author img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
    }
    
    .testimonial-author h6 {
        margin: 0;
        color: #333;
    }
    
    .testimonial-author p {
        margin: 0;
        font-size: 0.85rem;
        color: #dc3545;
    }
    
    /* Emergency Numbers Section */
    .emergency-numbers {
        background: #1a1a2e;
        color: white;
        padding: 40px 0;
    }
    
    .emergency-number-item {
        text-align: center;
        padding: 20px;
        border-radius: 15px;
        background: rgba(255,255,255,0.1);
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .emergency-number-item:hover {
        background: rgba(220,53,69,0.8);
        transform: scale(1.05);
    }
    
    .emergency-number-item i {
        font-size: 2.5rem;
        margin-bottom: 10px;
    }
    
    .emergency-number {
        font-size: 1.5rem;
        font-weight: bold;
        margin: 10px 0;
    }
    
    /* CTA Section */
    .cta-section {
        background: linear-gradient(135deg, #dc3545 0%, #a71d2a 100%);
        padding: 60px 0;
        text-align: center;
        color: white;
    }
    
    .cta-section h2 {
        font-size: 2.5rem;
        margin-bottom: 20px;
    }
    
    .cta-buttons .btn {
        margin: 10px;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
    }
    
    .btn-light-custom {
        background: white;
        color: #dc3545;
        border: none;
    }
    
    .btn-light-custom:hover {
        background: #f8f9fa;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .btn-outline-light-custom {
        border: 2px solid white;
        color: white;
        background: transparent;
    }
    
    .btn-outline-light-custom:hover {
        background: white;
        color: #dc3545;
        transform: translateY(-2px);
    }
    
    /* Animation Classes */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-on-scroll {
        animation: fadeInUp 0.6s ease-out;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .hero-section h1 {
            font-size: 2rem;
        }
        
        .stat-number {
            font-size: 1.8rem;
        }
        
        .testimonial-card {
            margin: 10px;
        }
        
        .emergency-number {
            font-size: 1.2rem;
        }
    }
</style>

<!-- Hero Section -->
<section class="hero-section text-white py-5">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4 animate__animated animate__fadeInLeft">
                    <i class="fas fa-shield-alt me-2"></i>Your Safety, Our Priority
                </h1>
                <p class="lead mb-4 animate__animated animate__fadeInLeft animate__delay-1s">
                    24/7 Emergency Response & Protection System for Women. One tap can save a life.
                </p>
                <div class="animate__animated animate__fadeInUp animate__delay-2s">
                    <?php if(!isLoggedIn()): ?>
                        <a href="auth/register.php" class="btn btn-light btn-lg me-3">
                            <i class="fas fa-user-plus me-2"></i>Get Started
                        </a>
                        <a href="auth/login.php" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </a>
                    <?php else: ?>
                        <a href="user/dashboard.php" class="btn btn-light btn-lg">
                            <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-shield-alt fa-8x"></i>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<div class="container my-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Why Choose Us?</h2>
        <p class="text-muted">Empowering women with cutting-edge safety technology</p>
    </div>
    <div class="row text-center g-4">
        <div class="col-md-4">
            <div class="card feature-card h-100 shadow border-0">
                <div class="card-body p-4">
                    <i class="fas fa-bell fa-3x text-danger mb-3"></i>
                    <h3>Instant SOS</h3>
                    <p class="text-muted">One-tap emergency alert with automatic location sharing to police and trusted contacts.</p>
                    <small class="text-danger">⚡ Response time: &lt; 5 seconds</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card feature-card h-100 shadow border-0">
                <div class="card-body p-4">
                    <i class="fas fa-map-marker-alt fa-3x text-danger mb-3"></i>
                    <h3>Live Tracking</h3>
                    <p class="text-muted">Real-time location sharing with family and friends. Know your loved ones are safe.</p>
                    <small class="text-danger">📍 Share live location 24/7</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card feature-card h-100 shadow border-0">
                <div class="card-body p-4">
                    <i class="fas fa-shield-alt fa-3x text-danger mb-3"></i>
                    <h3>Safe Zones</h3>
                    <p class="text-muted">Find nearest police stations, hospitals, and safe shelters in your area instantly.</p>
                    <small class="text-danger">🏥 5000+ verified locations</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="stat-box">
                    <i class="fas fa-users text-danger"></i>
                    <div class="stat-number counter">10,000+</div>
                    <p class="text-muted">Active Users</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <i class="fas fa-bell text-danger"></i>
                    <div class="stat-number counter">5,000+</div>
                    <p class="text-muted">SOS Alerts Responded</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <i class="fas fa-map-marked-alt text-danger"></i>
                    <div class="stat-number counter">2,000+</div>
                    <p class="text-muted">Safe Zones Mapped</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-box">
                    <i class="fas fa-check-circle text-danger"></i>
                    <div class="stat-number counter">98%</div>
                    <p class="text-muted">Response Rate</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonial-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">What Our Users Say</h2>
            <p class="text-muted">Trusted by thousands of women across India</p>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="testimonial-card">
                    <p class="testimonial-text">"This app saved my life! When I was in danger, the SOS alert reached police within seconds. Highly recommend to every woman."</p>
                    <div class="testimonial-author">
                        <div class="avatar-placeholder bg-danger text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                        <div>
                            <h6>Priya Singh</h6>
                            <p>Delhi</p>
                            <div class="text-warning">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card">
                    <p class="testimonial-text">"The live location sharing feature gives me peace of mind. My family always knows where I am. Best safety app ever!"</p>
                    <div class="testimonial-author">
                        <div class="avatar-placeholder bg-danger text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                        <div>
                            <h6>Neha Sharma</h6>
                            <p>Mumbai</p>
                            <div class="text-warning">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card">
                    <p class="testimonial-text">"Very responsive customer support. The app is easy to use and the safety tips are very helpful. Must-have for every woman."</p>
                    <div class="testimonial-author">
                        <div class="avatar-placeholder bg-danger text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                        <div>
                            <h6>Ritu Verma</h6>
                            <p>Lucknow</p>
                            <div class="text-warning">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Emergency Numbers Section -->
<section class="emergency-numbers">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">24/7 Emergency Helplines</h2>
            <p class="text-light">Save these numbers - They could save your life</p>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="emergency-number-item" onclick="window.location.href='tel:100'">
                    <i class="fas fa-shield-alt"></i>
                    <div class="emergency-number">100</div>
                    <p>Police Emergency</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="emergency-number-item" onclick="window.location.href='tel:1091'">
                    <i class="fas fa-female"></i>
                    <div class="emergency-number">1091</div>
                    <p>Women Helpline</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="emergency-number-item" onclick="window.location.href='tel:102'">
                    <i class="fas fa-ambulance"></i>
                    <div class="emergency-number">102</div>
                    <p>Ambulance</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="emergency-number-item" onclick="window.location.href='tel:1098'">
                    <i class="fas fa-hand-holding-heart"></i>
                    <div class="emergency-number">1098</div>
                    <p>Child Helpline</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2>Ready to Stay Safe?</h2>
        <p class="lead mb-4">Join thousands of women who trust us for their safety</p>
        <div class="cta-buttons">
            <?php if(!isLoggedIn()): ?>
                <a href="auth/register.php" class="btn btn-light-custom btn-lg">
                    <i class="fas fa-user-plus me-2"></i>Sign Up Now - It's Free
                </a>
                <a href="auth/login.php" class="btn btn-outline-light-custom btn-lg">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </a>
            <?php else: ?>
                <a href="user/dashboard.php" class="btn btn-light-custom btn-lg">
                    <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Add Counter Animation Script -->
<script>
// Counter Animation
document.addEventListener('DOMContentLoaded', function() {
    const counters = document.querySelectorAll('.counter');
    const speed = 200;
    
    const animateCounter = (counter) => {
        const target = parseInt(counter.innerText.replace(/[^0-9]/g, ''));
        let count = 0;
        const updateCount = () => {
            const increment = target / speed;
            if(count < target) {
                count = Math.ceil(count + increment);
                if(counter.innerText.includes('+')) {
                    counter.innerText = count.toLocaleString() + '+';
                } else if(counter.innerText.includes('%')) {
                    counter.innerText = count + '%';
                } else {
                    counter.innerText = count.toLocaleString();
                }
                setTimeout(updateCount, 20);
            } else {
                counter.innerText = target.toLocaleString() + (counter.innerText.includes('+') ? '+' : counter.innerText.includes('%') ? '%' : '');
            }
        };
        updateCount();
    };
    
    // Intersection Observer for counters
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    });
    
    counters.forEach(counter => observer.observe(counter));
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if(target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
    
    // Animate on scroll for cards
    const cards = document.querySelectorAll('.feature-card, .stat-box, .testimonial-card');
    const cardObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                entry.target.classList.add('animate-on-scroll');
                cardObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });
    
    cards.forEach(card => cardObserver.observe(card));
});
</script>

<?php include 'includes/footer.php'; ?>