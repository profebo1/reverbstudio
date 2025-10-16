<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="page-hero section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1>Contact Us</h1>
                <p class="lead text-white">Get in touch with our team</p>
                <div class="hero-separator">
                    <span class="separator-line"></span>
                    <i class="fas fa-envelope"></i>
                    <span class="separator-line"></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Information -->
<section class="contact-info-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="contact-info-card">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3>Location</h3>
                    <p>Reverb Studios<br>Accra, Ghana</p>
                    <a href="#map" class="btn btn-outline-primary btn-sm mt-3">View Map</a>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="contact-info-card">
                    <div class="info-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h3>Phone</h3>
                    <p>+233 24 9915774<br>+233 24 4187777</p>
                    <a href="tel:+233249915774" class="btn btn-outline-primary btn-sm mt-3">Call Now</a>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="contact-info-card">
                    <div class="info-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Hours</h3>
                    <p>Open 24/7<br>For Bookings</p>
                    <a href="book" class="btn btn-outline-primary btn-sm mt-3">Book Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="contact-form-section section-padding bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="contact-content">
                    <h2>Let's Talk</h2>
                    <p class="lead">We'd love to hear from you</p>
                    <p>Whether you're interested in booking our facilities, have questions about our services, or want to discuss your project, we're here to help.</p>
                    
                    <div class="contact-features mt-4">
                        <h3>Why Choose Us</h3>
                        <ul class="feature-list">
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Professional studio facilities</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Expert technical support</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>State-of-the-art equipment</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Flexible booking options</span>
                            </li>
                        </ul>
                    </div>

                    <div class="social-links mt-4">
                        <h3>Follow Us</h3>
                        <div class="social-icons">
                            <a href="#" class="social-icon" title="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="social-icon" title="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="social-icon" title="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="social-icon" title="LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="social-icon" title="YouTube">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="contact-form-wrapper">
                    <form id="contactForm" class="contact-form" action="process_contact.php" method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Your Name</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone">
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <select class="form-control" id="subject" name="subject" required>
                                <option value="">Select a subject</option>
                                <option value="booking">Studio Booking</option>
                                <option value="equipment">Equipment Rental</option>
                                <option value="events">Event Hosting</option>
                                <option value="general">General Inquiry</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="message">Your Message</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section id="map" class="map-section">
    <div class="container-fluid p-0">
        <div class="map-container">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3970.5233686792425!2d-0.1870825!3d5.6037465!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNcKwMzYnMTMuNSJOIDDCsDExJzEzLjUiVw!5e0!3m2!1sen!2sgh!4v1635789012345!5m2!1sen!2sgh" 
                width="100%" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
    </div>
</section>

<!-- Quick Links -->
<section class="quick-links section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2>Quick Links</h2>
                <p class="lead">Find what you're looking for</p>
                <div class="quick-link-buttons mt-4">
                    <a href="studios" class="btn btn-outline-primary m-2">Our Studios</a>
                    <a href="equipment" class="btn btn-outline-primary m-2">Equipment Rental</a>
                    <a href="events" class="btn btn-outline-primary m-2">Events</a>
                    <a href="gallery" class="btn btn-outline-primary m-2">Gallery</a>
                    <a href="book" class="btn btn-primary m-2">Book Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

