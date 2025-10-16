<?php include 'includes/header.php'; ?>

<!-- Hero Carousel Section -->
<section class="hero-carousel">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
        </div>
        
        <div class="carousel-inner">
            <!-- Slide 1 - Main Event Space (Text on Left) -->
            <div class="carousel-item active">
                <div class="hero-slide" style="background-image: url('assets/images/main-event-space.jpg');">
                    <div class="hero-overlay overlay-left"></div>
                    <div class="container h-100">
                        <div class="row h-100 align-items-center">
                            <div class="col-lg-6">
                                <div class="hero-content slide-content-left" data-aos="fade-right">
                                    <h1 class="display-3 fw-bold text-white mb-4">Experience Beyond Production</h1>
                                    <p class="lead text-white mb-4">Welcome to Accra's state-of-the-art multimedia and creative production center, where professional excellence meets creative comfort.</p>
                                    <div class="hero-btns">
                                        <a href="book" class="btn btn-primary btn-lg me-3">Book a Studio</a>
                                        <a href="tour" class="btn btn-outline-light btn-lg">Virtual Tour</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 - Recording Studio (Text on Right) -->
            <div class="carousel-item">
                <div class="hero-slide" style="background-image: url('assets/images/_A9A7543.jpg');">
                    <div class="hero-overlay overlay-right"></div>
                    <div class="container h-100">
                        <div class="row h-100 align-items-center justify-content-end">
                            <div class="col-lg-6">
                                <div class="hero-content slide-content-right" data-aos="fade-left">
                                    <h1 class="display-3 fw-bold text-white mb-4">World-Class Recording Suites</h1>
                                    <p class="lead text-white mb-4">Three professional audio recording suites equipped with industry-standard technology for music, voice-over, and podcast production.</p>
                                    <div class="hero-btns">
                                        <a href="studios" class="btn btn-primary btn-lg me-3">Explore Studios</a>
                                        <a href="book" class="btn btn-outline-light btn-lg">Book Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3 - Live Event (Text on Left) -->
            <div class="carousel-item">
                <div class="hero-slide" style="background-image: url('assets/images/_A9A7604.jpg');">
                    <div class="hero-overlay overlay-left"></div>
                    <div class="container h-100">
                        <div class="row h-100 align-items-center">
                            <div class="col-lg-6">
                                <div class="hero-content slide-content-left" data-aos="fade-right">
                                    <h1 class="display-3 fw-bold text-white mb-4">Host Unforgettable Events</h1>
                                    <p class="lead text-white mb-4">Our 150-200 capacity main studio is perfect for live performances, talk shows, and corporate events with professional sound and lighting.</p>
                                    <div class="hero-btns">
                                        <a href="events" class="btn btn-primary btn-lg me-3">View Events</a>
                                        <a href="book" class="btn btn-outline-light btn-lg">Book Venue</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 4 - Lounge/Facilities (Text on Right) -->
            <div class="carousel-item">
                <div class="hero-slide" style="background-image: url('assets/images/_A9A7494.jpg');">
                    <div class="hero-overlay overlay-right"></div>
                    <div class="container h-100">
                        <div class="row h-100 align-items-center justify-content-end">
                            <div class="col-lg-6">
                                <div class="hero-content slide-content-right" data-aos="fade-left">
                                    <h1 class="display-3 fw-bold text-white mb-4">Comfort Meets Creativity</h1>
                                    <p class="lead text-white mb-4">Furnished guest rooms, modern facilities, and fully serviced kitchens on each floor. Experience production in ultimate comfort.</p>
                                    <div class="hero-btns">
                                        <a href="about" class="btn btn-primary btn-lg me-3">Learn More</a>
                                        <a href="contact" class="btn btn-outline-light btn-lg">Get in Touch</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carousel Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>

<!-- Services Section -->
<section class="services-area section-padding">
    <div class="container">
        <div class="section-title text-center">
            <h2>Our Services</h2>
            <p>Experience excellence in every aspect of your creative journey</p>
        </div>
        
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="service-card audio-production">
                    <div class="service-icon">
                        <i class="fas fa-microphone-alt"></i>
                    </div>
                    <h3 class="service-title">Audio Production</h3>
                    <p class="service-description">Professional recording suites equipped with industry-standard technology for music, voice-over, and podcast production.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="service-card video-production">
                    <div class="service-icon">
                        <i class="fas fa-film"></i>
                    </div>
                    <h3 class="service-title">Video Production</h3>
                    <p class="service-description">Complete video production services with live editing capabilities and post-production facilities.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="service-card live-events">
                    <div class="service-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="service-title">Live Events</h3>
                    <p class="service-description">Spacious main studio perfect for live audience recordings, talk shows, and musical performances.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section section-padding">
    <div class="container">
        <div class="section-title text-center mb-5">
            <h2>What Our Clients Say</h2>
            <p>Hear from the artists, creators, and event organizers who trust Reverb Studios</p>
        </div>
        
        <?php
        // Fetch featured testimonials
        $testimonials_query = "SELECT * FROM testimonials WHERE status = 'approved' AND is_featured = 1 ORDER BY created_at DESC LIMIT 4";
        $testimonials_result = $conn->query($testimonials_query);
        ?>
        
        <div class="row">
            <?php if ($testimonials_result && $testimonials_result->num_rows > 0):
                while ($testimonial = $testimonials_result->fetch_assoc()): ?>
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="testimonial-card">
                    <div class="testimonial-rating mb-3">
                        <?php for ($i = 0; $i < 5; $i++): ?>
                            <i class="fas fa-star<?php echo $i < $testimonial['rating'] ? '' : '-o'; ?> text-warning"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="testimonial-text">"<?php echo htmlspecialchars($testimonial['testimonial_text']); ?>"</p>
                    <div class="testimonial-author">
                        <?php if (!empty($testimonial['client_photo'])): ?>
                            <img src="admin/<?php echo htmlspecialchars($testimonial['client_photo']); ?>" alt="<?php echo htmlspecialchars($testimonial['client_name']); ?>">
                        <?php else: ?>
                            <div class="author-placeholder">
                                <i class="fas fa-user"></i>
                            </div>
                        <?php endif; ?>
                        <div class="author-info">
                            <h5><?php echo htmlspecialchars($testimonial['client_name']); ?></h5>
                            <p>
                                <?php echo htmlspecialchars($testimonial['client_position']); ?>
                                <?php if (!empty($testimonial['client_company'])): ?>
                                    <span class="text-muted">at <?php echo htmlspecialchars($testimonial['client_company']); ?></span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile;
            else: ?>
            <div class="col-12 text-center">
                <p class="text-muted">No testimonials available at the moment.</p>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="about#testimonials" class="btn btn-outline-primary">View All Testimonials</a>
        </div>
    </div>
</section>

<!-- Featured Studios -->
<section class="studios-area section-padding bg-light">
    <div class="container">
        <div class="section-title text-center">
            <h2>Our Studios</h2>
            <p>Choose from our range of professional studios</p>
        </div>
        
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="studio-item">
                    <img src="assets/images/studio-a.jpg" alt="Studio A">
                    <div class="studio-content">
                        <h3>Studio A</h3>
                        <p>Professional recording studio with live room</p>
                        <a href="studios#studio-a" class="btn btn-outline-primary">Learn More</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="studio-item">
                    <img src="assets/images/studio-b.jpg" alt="Studio B">
                    <div class="studio-content">
                        <h3>Studio B</h3>
                        <p>Mixing and mastering suite</p>
                        <a href="studios#studio-b" class="btn btn-outline-primary">Learn More</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="studio-item">
                    <img src="assets/images/studio-c.jpg" alt="Event Space">
                    <div class="studio-content">
                        <h3>Event Space</h3>
                        <p>Multipurpose venue for performances and events</p>
                        <a href="studios#event-space" class="btn btn-outline-primary">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-area section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="cta-content">
                    <h2>Ready to Create Something Amazing?</h2>
                    <p>Book your session now and bring your vision to life</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="cta-btn text-lg-end">
                    <a href="book" class="btn btn-primary">Book Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
