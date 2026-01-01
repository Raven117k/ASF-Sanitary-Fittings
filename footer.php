<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <!-- Company Info -->
            <div class="footer-section">
                <div class="footer-logo">
                    <a href="index.html" class="logo">
                        <span class="logo-accent">ASF</span><span style="color:white !important;">Sanitary Fitting</span>
                    </a>
                </div>
                <p class="footer-description">
                    Leading sanitary fittings brand in Pakistan since 1985. Premium bathroom products crafted for durability, style, and exceptional performance. Your trusted partner for quality sanitary solutions.
                </p>
                <div class="footer-contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>GT Road, Gujranwala, Pakistan</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>0309-1211451</span>
                    </div>
                    <div class="contact-item">
                        <i class="fab fa-whatsapp"></i>
                        <span><a href="https://wa.me/923080267588">+92-308-0267588</a></span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>asfsanitaryfitting2000@gmail.com</span>
                    </div>
                </div>
            </div>
            <!-- Quick Links -->
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="index.html">Home</a></li>
                    <li><a href="products.html">All Products</a></li>
                    <li><a href="products.html?category=bathroom">Bathroom Fixtures</a></li>
                    <li><a href="products.html?category=kitchen">Kitchen Sinks</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </div>

            <!-- Customer Service -->
            <div class="footer-section">
                <h3>Customer Service</h3>
                <ul class="footer-links">
                    <li><a href="customer-service.html">Help Center</a></li>
                    <li><a href="customer-service.html#shipping">Shipping Info</a></li>
                    <li><a href="customer-service.html#returns">Returns & Exchanges</a></li>
                    <li><a href="customer-service.html#warranty">Warranty</a></li>
                    <li><a href="customer-service.html#installation">Installation Guide</a></li>
                    <li><a href="customer-service.html#faq">FAQ</a></li>
                </ul>
            </div>

            <!-- Business Hours & Social -->
            <div class="footer-section">
                <h3>Business Hours</h3>
                <div class="hours-item">
                    <span>Monday - Saturday:</span>
                    <span>9:00 AM - 7:00 PM</span>
                </div>
                <div class="hours-item">
                    <span>Sunday:</span>
                    <span>Closed</span>
                </div>
                
                <div class="footer-about">
                    <h4>About ASF</h4>
                    <p>Established in 1985 • ISO 9001 Certified • 40+ Years Experience</p>
                </div>
                
                <div class="social-links">
                    <a href="#" class="social-link" aria-label="Follow us on Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Follow us on Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Follow us on Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Visit our YouTube channel">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="footer-bottom-content">
                <div class="copyright">
                    <p style="text-align:center;">&copy; 2024 ASF Sanitary Fittings. All rights reserved. | Established 1985</p>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="assets/js/app.js"></script>
<script src="/assets/js/bootstrap.bundle.min.js"></script>
<script>
    // Load featured products on home page
    document.addEventListener('DOMContentLoaded', function () {
        const featuredProducts = products.filter(p => p.featured).slice(0, 6);
        const productsGrid = document.getElementById('featured-products');

        if (productsGrid && featuredProducts.length > 0) {
            productsGrid.innerHTML = '';
            featuredProducts.forEach(product => {
                const productFilter = new ProductFilter();
                const card = productFilter.createProductCard(product);
                productsGrid.appendChild(card);
            });
        }
    });
</script>
</body>
</html>