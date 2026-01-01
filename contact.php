<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - ASF Sanitary Fittings | Get in Touch</title>
    <meta name="description"
        content="Contact ASF Sanitary Fittings for premium bathroom products. Get expert advice, request quotes, or visit our location. We're here to help with all your sanitary fitting needs.">
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
    </noscript>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="icon" href="assets/icons/favicon.ico" type="image/x-icon">

    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ContactPage",
        "name": "Contact ASF Sanitary Fittings",
        "description": "Contact page for ASF Sanitary Fittings premium bathroom products",
        "url": "https://asfsanitaryfittings.com/contact.html",
        "publisher": {
            "@type": "Organization",
            "name": "ASF Sanitary Fittings",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "GT Road",
                "addressLocality": "Gujranwala",
                "addressRegion": "Punjab",
                "postalCode": "52250",
                "addressCountry": "PK"
            },
            "telephone": "+92-309-1211451",
            "email": "asfsanitaryfitting2000@gmail.com"
        }
    }
    </script>
    <style>
        
    </style>
</head>

<body>
    <?php
    include 'header.php'
        ?>

    <!-- Page Header -->
    <section class="page-header bg-deep text-white">
        <div class="container">
            <div class="page-header-content">
                <h1 class="page-title" style="color: white !important;">Contact Us</h1>
                <nav class="breadcrumbs">
                    <a href="index.html">Home</a> &raquo; <span>Contact Us</span>
                </nav>
            </div>
        </div>
    </section>

    <!-- Contact Intro -->
    <section class="contact-intro py-5">
        <div class="container">
            <div class="section-header text-center">
                <h2 class="section-title">Get In Touch</h2>
                <p class="section-subtitle">We're here to help you find the perfect sanitary fittings for your bathroom. Reach out to us for expert advice, quotes, or any questions about our products.</p>
            </div>
        </div>
    </section>

    <!-- Contact Methods -->
<section class="contact-methods bg-light-blue py-5">
    <div class="container">
        <div class="contact-methods-grid">
            <div class="contact-method">
                <div class="method-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <h3>Call Us</h3>
                <p>Speak directly with our experts</p>
                <a href="tel:+923091211451" class="method-link">0309-1211451</a>
                <div class="method-hours">
                    <small>Mon-Sat: 9AM-7PM | Sun: Closed</small>
                </div>
            </div>

            <div class="contact-method">
                <div class="method-icon whatsapp">
                    <i class="fab fa-whatsapp"></i>
                </div>
                <h3>WhatsApp Us</h3>
                <p>Chat directly with our experts</p>
                <a href="https://wa.me/923080267588" class="method-link">+92-308-0267588</a>
                <div class="method-hours">
                    <small>Mon-Sat: 9AM-7PM | Sun: Closed</small>
                </div>
            </div>

            <div class="contact-method email-card">
                <div class="method-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3>Email Us</h3>
                <p>Send us your inquiries Directly</p>
                <div class="email-link-container">
                    <a href="mailto:asfsanitaryfitting2000@gmail.com" class="method-link email-link">
                        Click to Email
                    </a>
                </div>
                <div class="method-response">
                    <small>Response within 24 hours</small>
                </div>
            </div>

            <div class="contact-method">
                <div class="method-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3>Visit Us</h3>
                <p>Come see our products</p>
                <address class="method-address">
                    GT Road<br>
                    Gujranwala, Pakistan
                </address>
                <div class="method-hours">
                    <small>Showroom hours same as above</small>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Contact Form & Info -->
    <section class="contact-main py-5">
        <div class="container">
            <div class="contact-layout">
                <!-- Contact Form -->
                <div class="contact-form-section">
                    <h2 class="form-title">Send Us a Message</h2>
                    <p class="form-subtitle">Fill out the form below and we'll get back to you as soon as possible.</p>

                    <form class="contact-form" id="contact-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" required>
                                <div class="error-message" id="name-error"></div>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required>
                                <div class="error-message" id="email-error"></div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone">
                                <div class="error-message" id="phone-error"></div>
                            </div>
                            <div class="form-group">
                                <label for="subject">Subject *</label>
                                <select id="subject" name="subject" required>
                                    <option value="">Select a subject</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="product">Product Information</option>
                                    <option value="quote">Request a Quote</option>
                                    <option value="wholesale">Wholesale Inquiry</option>
                                    <option value="distributor">Distributor Opportunity</option>
                                    <option value="technical">Technical Support</option>
                                    <option value="other">Other</option>
                                </select>
                                <div class="error-message" id="subject-error"></div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" rows="6"
                                placeholder="Tell us about your project or inquiry..." required></textarea>
                            <div class="error-message" id="message-error"></div>
                        </div>

                        <div class="form-submit">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane"></i> Send Message
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Contact Info -->
                <div class="contact-info-section">
                    <div class="contact-info-card">
                        <h3>Contact Information</h3>

                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="info-content">
                                <h4>Our Location</h4>
                                <p>GT Road<br>Gujranwala, Pakistan</p>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="info-content">
                                <h4>Phone Number</h4>
                                <p>Main: 0309-1211451</p>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="info-content">
                                <h4>Email Address</h4>
                                <p>asfsanitaryfitting2000@gmail.com</p>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="info-content">
                                <h4>Business Hours</h4>
                                <p>Monday - Saturday: 9:00 AM - 7:00 PM<br>Sunday: Closed</p>
                            </div>
                        </div>

                        <div class="emergency-contact">
                            <div class="emergency-icon">
                                <i class="fas fa-building"></i>
                            </div>
                            <div class="emergency-content">
                                <h4>About ASF Sanitary Fittings</h4>
                                <p>
                                    <strong>Established in 1985</strong><br>
                                    Leading sanitary fittings brand in Pakistan with 40+ years of excellence
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container-fluid">
            <div class="map-container">
                <!-- Google Maps Embed -->
                <div class="map-embed">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3396.536296312987!2d74.1822369753586!3d31.70866833817948!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3918e2c38dd3731d%3A0x4f5991b2f1a7e3f4!2sGT%20Road%2C%20Gujranwala%2C%20Punjab%2C%20Pakistan!5e0!3m2!1sen!2s!4v1690000000000!5m2!1sen!2s"
                        width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade" title="ASF Sanitary Fittings Location Map">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Preview -->
    <section class="faq-preview bg-gray-light py-5">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-subtitle">Quick answers to common questions</p>
            </div>
            <div class="faq-accordion">
                <div class="faq-item">
                    <button class="faq-question">
                        Do you offer installation services?
                    </button>
                    <div class="faq-answer">
                        <p>While we primarily focus on manufacturing and supplying high-quality sanitary fittings, we can recommend trusted installation professionals in your area. Our products come with clear installation guidelines.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        What is your warranty policy?
                    </button>
                    <div class="faq-answer">
                        <p>All our products are manufactured to the highest quality standards. We offer warranty against manufacturing defects. Please contact us for specific warranty details on different product categories.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Do you ship internationally?
                    </button>
                    <div class="faq-answer">
                        <p>Yes, we supply our products to both local and international markets. We're currently looking for worldwide distributors who desire the best products and services for their customers.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        Can I get a bulk discount?
                    </button>
                    <div class="faq-answer">
                        <p>Yes, we offer competitive pricing for bulk orders and wholesale customers. We provide special pricing for contractors, dealers, and commercial projects. Contact our sales team for custom quotes.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        What products do you offer?
                    </button>
                    <div class="faq-answer">
                        <p>Our current product line includes bathroom accessories like Wall Shower, Tub Mixer, Basin Mixer, Sink Mixer, and other premium sanitary fittings designed to improve your lifestyle.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question">
                        How can I become a distributor?
                    </button>
                    <div class="faq-answer">
                        <p>We're actively seeking worldwide distributors who are dedicated to establishing a strong reputation in the market. Contact us through the form above to discuss distributor opportunities and requirements.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <?php
    include 'footer.php'
        ?>

    <script src="assets/js/app.js"></script>
    <script>
        // Contact form handling
        document.addEventListener('DOMContentLoaded', function () {
            const contactForm = document.getElementById('contact-form');

            if (contactForm) {
                contactForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    if (validateContactForm()) {
                        // Simulate form submission
                        const submitBtn = contactForm.querySelector('button[type="submit"]');
                        const originalText = submitBtn.innerHTML;

                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
                        submitBtn.disabled = true;

                        setTimeout(() => {
                            // Show success message
                            showFormMessage('Thank you for your message! We\'ll get back to you within 24 hours.', 'success');
                            contactForm.reset();
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        }, 2000);
                    }
                });
            }
        });

        function validateContactForm() {
            let isValid = true;
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const subject = document.getElementById('subject');
            const message = document.getElementById('message');

            // Clear previous errors
            clearFormErrors();

            // Name validation
            if (!name.value.trim()) {
                showFieldError('name', 'Please enter your full name');
                isValid = false;
            }

            // Email validation
            if (!email.value.trim()) {
                showFieldError('email', 'Please enter your email address');
                isValid = false;
            } else if (!isValidEmail(email.value)) {
                showFieldError('email', 'Please enter a valid email address');
                isValid = false;
            }

            // Subject validation
            if (!subject.value) {
                showFieldError('subject', 'Please select a subject');
                isValid = false;
            }

            // Message validation
            if (!message.value.trim()) {
                showFieldError('message', 'Please enter your message');
                isValid = false;
            } else if (message.value.trim().length < 10) {
                showFieldError('message', 'Message must be at least 10 characters long');
                isValid = false;
            }

            return isValid;
        }

        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        function showFieldError(fieldId, message) {
            const field = document.getElementById(fieldId);
            const errorElement = document.getElementById(fieldId + '-error');

            field.classList.add('error');
            errorElement.textContent = message;
        }

        function clearFormErrors() {
            const errorElements = document.querySelectorAll('.error-message');
            const errorFields = document.querySelectorAll('.form-group input.error, .form-group select.error, .form-group textarea.error');

            errorElements.forEach(element => {
                element.textContent = '';
            });

            errorFields.forEach(field => {
                field.classList.remove('error');
            });
        }

        function showFormMessage(message, type) {
            // Create toast message
            const toast = document.createElement('div');
            toast.className = `form-toast form-toast-${type}`;
            toast.innerHTML = `
                <div class="toast-content">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                    <span>${message}</span>
                </div>
            `;

            document.body.appendChild(toast);

            setTimeout(() => {
                toast.classList.add('show');
            }, 100);

            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => {
                    document.body.removeChild(toast);
                }, 300);
            }, 5000);
        }
    </script>
</body>

</html>