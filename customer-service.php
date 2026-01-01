<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Service - ASF Sanitary Fitting</title>
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<style>
    /* Enhanced Customer Service Page Styles */
.customer-service-page {
    background: #f8f9fa;
}

/* Hero Section */
.customer-service-hero {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
    padding: 3rem 1rem;
    text-align: center;
}

.hero-content h1 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    font-weight: 700;
    color: white;
}

.hero-content p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
    opacity: 0.9;
    color: white;
}

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 2rem;
    margin-top: 2rem;
}

.stat {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.stat-number {
    font-size: 2.2rem;
    font-weight: 700;
    color: white !important;
}

.stat-label {
    font-size: 0.9rem;
    opacity: 0.8;
    margin-top: 0.5rem;
    color: white !important;
}

/* Quick Help Section */
.quick-help {
    padding: 3rem 1rem;
    text-align: center;
}

.quick-help h2 {
    color: #333;
    margin-bottom: 2rem;
    font-size: 2rem;
}

.help-categories {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    max-width: 800px;
    margin: 0 auto;
}

.help-category {
    background: white;
    padding: 1.5rem 0.5rem;
    border-radius: 10px;
    text-decoration: none;
    color: #333;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
}

.help-category:hover {
    border-color: #007bff;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,123,255,0.15);
}

.help-category i {
    font-size: 1.8rem;
    color: #007bff;
}

.help-category span {
    font-weight: 600;
    font-size: 0.9rem;
    text-align: center;
}

/* Contact Methods Grid */
.contact-methods-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
    margin: 3rem 1rem;
}

.contact-method-card {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
    border-top: 4px solid #007bff;
}

.method-icon {
    width: 70px;
    height: 70px;
    background: #007bff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    color: white !important;
    font-size: 1.8rem;
}

.method-icon.whatsapp {
    background: #25D366;
}

.contact-method-card h3 {
    color: #333;
    margin-bottom: 1rem;
    font-size: 1.3rem;
}

.contact-method-card p {
    color: #666;
    margin-bottom: 1.5rem;
}

.address-details {
    text-align: left;
    margin-bottom: 1.5rem;
}

.address-line {
    margin-bottom: 0.5rem;
    padding: 0.5rem;
    background: #f8f9fa;
    border-radius: 5px;
    font-size: 0.9rem;
}

.phone-numbers, .email-addresses {
    text-align: left;
    margin-bottom: 1.5rem;
}

.phone-number, .email-address {
    margin-bottom: 0.5rem;
    padding: 0.5rem;
    background: #f8f9fa;
    border-radius: 5px;
    font-size: 0.9rem;
}

.business-hours {
    text-align: left;
    font-size: 0.9rem;
    color: #666;
    margin-bottom: 1.5rem;
}

/* Support Form */
.support-form-section {
    margin: 3rem 1rem;
}

.support-form-container {
    background: white;
    border-radius: 10px;
    padding: 2.5rem;
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
}

.form-header {
    text-align: center;
    margin-bottom: 2.5rem;
}

.form-header h2 {
    color: #333;
    margin-bottom: 1rem;
    font-size: 2rem;
}

.form-section {
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #eee;
}

.form-section h4 {
    color: #333;
    margin-bottom: 1.5rem;
    font-size: 1.2rem;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: #333;
    font-weight: 600;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 0.75rem;
    border: 2px solid #e9ecef;
    border-radius: 5px;
    font-size: 1rem;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #007bff;
}

.form-group small {
    color: #666;
    font-size: 0.85rem;
    margin-top: 0.5rem;
    display: block;
}

.form-actions {
    text-align: center;
    margin-top: 2rem;
}

.btn {
    display: inline-block;
    padding: 0.75rem 1.5rem;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 1rem;
    cursor: pointer;
    text-decoration: none;
    transition: background-color 0.3s ease;
}

.btn:hover {
    background: #0056b3;
}

.btn-outline {
    background: transparent;
    border: 2px solid #007bff;
    color: #007bff;
}

.btn-outline:hover {
    background: #007bff;
    color: white;
}

.btn-large {
    padding: 1rem 2rem;
    font-size: 1.1rem;
}

.form-note {
    color: #666;
    margin-top: 1rem;
    font-size: 0.9rem;
}

/* Support Resources */
.support-resources {
    margin: 3rem 1rem;
    text-align: center;
}

.support-resources h2 {
    color: #333;
    margin-bottom: 2.5rem;
    font-size: 2rem;
}

.resources-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.5rem;
}

.resource-card {
    background: white;
    padding: 2rem 1.5rem;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.resource-card i {
    font-size: 2.5rem;
    color: #007bff;
    margin-bottom: 1.5rem;
}

.resource-card h4 {
    color: #333;
    margin-bottom: 1rem;
    font-size: 1.2rem;
}

.resource-card p {
    color: #666;
    margin-bottom: 1.5rem;
}

.resource-link {
    color: #007bff;
    text-decoration: none;
    font-weight: 600;
}

/* Mobile Responsive */
@media (max-width: 1024px) {
    .help-categories {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .resources-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .customer-service-hero {
        padding: 2rem 1rem;
    }
    
    .hero-content h1 {
        font-size: 2rem;
    }
    
    .hero-content p {
        font-size: 1.1rem;
    }
    
    .hero-stats {
        gap: 1.5rem;
    }
    
    .stat-number {
        font-size: 1.8rem;
    }
    
    .contact-methods-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .support-form-container {
        padding: 2rem 1.5rem;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }
}

@media (max-width: 480px) {
    .help-categories {
        grid-template-columns: 1fr;
    }
    
    .resources-grid {
        grid-template-columns: 1fr;
    }
    
    .hero-stats {
        flex-direction: column;
        gap: 1rem;
    }
    
    .quick-help,
    .contact-methods-grid,
    .support-form-section,
    .support-resources {
        margin-left: 0.5rem;
        margin-right: 0.5rem;
    }
    
    .contact-method-card,
    .support-form-container,
    .resource-card {
        padding: 1.5rem;
    }
    
    .method-icon {
        width: 60px;
        height: 60px;
        font-size: 1.5rem;
    }
}
</style>

<body>

    <!-- Import Header -->
    <?php include 'header.php'; ?>

    <!-- Customer Service Main Content -->
    <main class="customer-service-page">
        <!-- Hero Section -->
        <section class="customer-service-hero">
            <div class="container">
                <div class="hero-content">
                    <h1>We're Here to Help</h1>
                    <p>Quality customer support for all your sanitary fitting needs</p>
                    <div class="hero-stats">
                        <div class="stat">
                            <span class="stat-number">40+</span>
                            <span class="stat-label">Years Experience</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">100%</span>
                            <span class="stat-label">Quality</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">50+</span>
                            <span class="stat-label">Products</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="container">
            <!-- Quick Help Section -->
            <section class="quick-help">
                <h2>How can we help you today?</h2>
                <div class="help-categories">
                    <a href="#ordering" class="help-category">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Ordering & Payments</span>
                    </a>
                    <a href="#shipping" class="help-category">
                        <i class="fas fa-shipping-fast"></i>
                        <span>Shipping & Delivery</span>
                    </a>
                    <a href="#returns" class="help-category">
                        <i class="fas fa-exchange-alt"></i>
                        <span>Returns & Refunds</span>
                    </a>
                    <a href="#installation" class="help-category">
                        <i class="fas fa-tools"></i>
                        <span>Installation Support</span>
                    </a>
                    <a href="#warranty" class="help-category">
                        <i class="fas fa-certificate"></i>
                        <span>Warranty Claims</span>
                    </a>
                    <a href="#technical" class="help-category">
                        <i class="fas fa-cogs"></i>
                        <span>Technical Support</span>
                    </a>
                </div>
            </section>

            <!-- Contact Methods Grid -->
            <section class="contact-methods-grid">
                <div class="contact-method-card address-support">
                    <div class="method-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3>Visit Our Location</h3>
                    <p>Come see our products at our facility</p>
                    <div class="address-details">
                        <div class="address-line">
                            <strong>ASF Sanitary Fittings</strong><br>
                            GT Road<br>
                            Gujranwala, Pakistan
                        </div>
                    </div>
                    <button class="btn btn-primary" onclick="window.open('https://maps.google.com/?q=GT+Road+Gujranwala+Pakistan', '_blank')">Get Directions</button>
                </div>

                <div class="contact-method-card phone-support">
                    <div class="method-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h3>Phone Support</h3>
                    <p>Speak directly with our experts</p>
                    <div class="phone-numbers">
                        <div class="phone-number">
                            <strong>Main Line:</strong> 0309-1211451
                        </div>
                    </div>
                    <div class="business-hours">
                        <strong>Business Hours:</strong><br>
                        Monday - Saturday: 9:00 AM - 7:00 PM<br>
                        Sunday: Closed
                    </div>
                </div>

                <div class="contact-method-card email-support">
                    <div class="method-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3>Email Support</h3>
                    <p>Send us your detailed inquiries</p>
                    <div class="email-addresses">
                        <div class="email-address">
                            <strong>Email:</strong> asfsanitaryfitting2000@gmail.com
                        </div>
                    </div>
                    <button class="btn btn-outline" onclick="window.location.href='mailto:asfsanitaryfitting2000@gmail.com'">Send Email</button>
                </div>
            </section>

            <!-- WhatsApp Support Card -->
            <section style="margin: 2rem 1rem;">
                <div class="contact-method-card" style="max-width: 400px; margin: 0 auto;">
                    <div class="method-icon whatsapp">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <h3>WhatsApp Support</h3>
                    <p>Chat directly with our team</p>
                    <div class="phone-numbers">
                        <div class="phone-number">
                            <strong>WhatsApp:</strong>+92-308-0267588
                        </div>
                    </div>
                    <button class="btn" style="background: #25D366;" onclick="window.open('https://wa.me/923080267588', '_blank')">
                        <i class="fab fa-whatsapp"></i> Start Chat
                    </button>
                </div>
            </section>

            <!-- Support Form Section -->
            <section class="support-form-section">
                <div class="support-form-container">
                    <div class="form-header">
                        <h2>Need More Help?</h2>
                        <p>Send us a detailed message and we'll get back to you as soon as possible</p>
                    </div>

                    <form class="support-form">
                        <div class="form-section">
                            <h4>Contact Information</h4>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="fullName">Full Name *</label>
                                    <input type="text" id="fullName" name="fullName" required>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email Address *</label>
                                    <input type="email" id="email" name="email" required>
                                </div>
                                <div class="form-group">
                                    <label for="phone">Phone Number *</label>
                                    <input type="tel" id="phone" name="phone" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h4>Issue Details</h4>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="issueType">Issue Type *</label>
                                    <select id="issueType" name="issueType" required>
                                        <option value="">Select an issue type</option>
                                        <option value="ordering">Ordering & Payment</option>
                                        <option value="shipping">Shipping & Delivery</option>
                                        <option value="returns">Returns & Refunds</option>
                                        <option value="technical">Technical Support</option>
                                        <option value="installation">Installation Help</option>
                                        <option value="warranty">Warranty Claim</option>
                                        <option value="distributor">Distributor Inquiry</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="orderNumber">Order Number (if applicable)</label>
                                    <input type="text" id="orderNumber" name="orderNumber">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="subject">Subject *</label>
                                <input type="text" id="subject" name="subject" required>
                            </div>

                            <div class="form-group">
                                <label for="description">Description *</label>
                                <textarea id="description" name="description" rows="6" placeholder="Please describe your issue in detail..." required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="attachments">Attachments (optional)</label>
                                <input type="file" id="attachments" name="attachments" multiple accept="image/*,.pdf,.doc,.docx">
                                <small>You can upload images, PDFs, or documents to help us understand your issue better</small>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary btn-large">
                                <i class="fas fa-paper-plane"></i>
                                Send Support Request
                            </button>
                            <p class="form-note">We typically respond within 24 hours during business hours</p>
                        </div>
                    </form>
                </div>
            </section>

            <!-- Support Resources -->
            <section class="support-resources">
                <h2>Additional Resources</h2>
                <div class="resources-grid">
                    <div class="resource-card">
                        <i class="fas fa-book"></i>
                        <h4>Product Manuals</h4>
                        <p>Download installation guides and user manuals for all our products</p>
                        <a href="#" class="resource-link">Browse Manuals →</a>
                    </div>
                    <div class="resource-card">
                        <i class="fas fa-video"></i>
                        <h4>Video Tutorials</h4>
                        <p>Step-by-step installation and maintenance video guides</p>
                        <a href="#" class="resource-link">Watch Videos →</a>
                    </div>
                    <div class="resource-card">
                        <i class="fas fa-map-marker-alt"></i>
                        <h4>Find Installer</h4>
                        <p>Locate certified installers in your area</p>
                        <a href="#" class="resource-link">Find Installers →</a>
                    </div>
                    <div class="resource-card">
                        <i class="fas fa-file-alt"></i>
                        <h4>Warranty Information</h4>
                        <p>Detailed warranty terms and claim process</p>
                        <a href="#" class="resource-link">View Warranty →</a>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- Import Footer -->
    <?php include 'footer.php'; ?>

    <script>
        // Form handling
        document.addEventListener('DOMContentLoaded', function() {
            const supportForm = document.querySelector('.support-form');
            if (supportForm) {
                supportForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;

                    // Simulate form submission
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
                    submitBtn.disabled = true;

                    setTimeout(() => {
                        alert('Thank you! Your support request has been submitted. We will get back to you within 24 hours.');
                        this.reset();
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }, 2000);
                });
            }

            // Smooth scroll for help categories
            document.querySelectorAll('.help-category').forEach(category => {
                category.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        targetElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>

</body>

</html>