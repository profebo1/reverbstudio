<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="page-hero section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1>Our Gallery</h1>
                <p class="lead text-white">Take a visual tour of our world-class facilities</p>
                <div class="hero-separator">
                    <span class="separator-line"></span>
                    <i class="fas fa-camera"></i>
                    <span class="separator-line"></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Filter -->
<section class="gallery-filter section-padding pt-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="filter-buttons text-center">
                    <button class="filter-btn active" data-filter="all">All</button>
                    <button class="filter-btn" data-filter="studios">Studios</button>
                    <button class="filter-btn" data-filter="equipment">Equipment</button>
                    <button class="filter-btn" data-filter="events">Events</button>
                    <button class="filter-btn" data-filter="facilities">Facilities</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Grid -->
<section class="gallery-grid section-padding pt-4">
    <div class="container">
        <div class="row g-4">
            <!-- Main Event Space - Featured -->
            <div class="col-lg-12 gallery-item" data-category="studios">
                <div class="gallery-card featured-gallery-item">
                    <img src="assets/images/main-event-space.jpg" alt="Main Event Space with Reverb Branding">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Main Event Space</h3>
                            <p>150-200 seat capacity performance venue with LED screens and professional lighting</p>
                            <a href="assets/images/main-event-space.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Studio Interior -->
            <div class="col-lg-6 gallery-item" data-category="studios">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7468.jpg" alt="Main Performance Studio">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Studio Interior</h3>
                            <p>Professional acoustics and setup</p>
                            <a href="assets/images/_A9A7468.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Live Event -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="events">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7604.jpg" alt="Live Performance">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Live Event</h3>
                            <p>Full audience experience</p>
                            <a href="assets/images/_A9A7604.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recording Suite A -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="studios">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7543.jpg" alt="Recording Suite A">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Recording Suite A</h3>
                            <p>Professional control room</p>
                            <a href="assets/images/_A9A7543.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Event Audience - Colorful -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="events">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7748.jpg" alt="Event Audience">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Event Moments</h3>
                            <p>Vibrant atmosphere and energy</p>
                            <a href="assets/images/_A9A7748.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recording Suite B -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="studios">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7560.jpg" alt="Recording Suite B">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Recording Suite B</h3>
                            <p>Production workspace with keyboards</p>
                            <a href="assets/images/_A9A7560.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lounge Area -->
            <div class="col-lg-6 col-md-6 gallery-item" data-category="facilities">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7494.jpg" alt="Guest Lounge">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Guest Lounge</h3>
                            <p>Comfortable relaxation space</p>
                            <a href="assets/images/_A9A7494.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reverb Branding -->
            <div class="col-lg-6 col-md-6 gallery-item" data-category="facilities">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7425.jpg" alt="Reverb Studios Branding">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Reverb Studios</h3>
                            <p>Our signature branding</p>
                            <a href="assets/images/_A9A7425.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Exterior with People - Colorful -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="facilities">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7875.jpg" alt="Studio Exterior">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Studio Exterior</h3>
                            <p>Welcome to Reverb</p>
                            <a href="assets/images/_A9A7875.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Studios -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="studios">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7469.jpg" alt="Studio Space">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Studio Space</h3>
                            <p>Versatile recording environment</p>
                            <a href="assets/images/_A9A7469.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- More Studios -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="studios">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7544.jpg" alt="Control Setup">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Control Setup</h3>
                            <p>Professional mixing environment</p>
                            <a href="assets/images/_A9A7544.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Live Recording Session -->
            <div class="col-lg-6 col-md-6 gallery-item" data-category="events">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7598.jpg" alt="Live Recording">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Live Recording Session</h3>
                            <p>Professional event coverage</p>
                            <a href="assets/images/_A9A7598.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Facilities - Corridor -->
            <div class="col-lg-3 col-md-6 gallery-item" data-category="facilities">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7421.jpg" alt="Corridor">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Interior Design</h3>
                            <p>Modern studio hallways</p>
                            <a href="assets/images/_A9A7421.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- More Lounge -->
            <div class="col-lg-3 col-md-6 gallery-item" data-category="facilities">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7493.jpg" alt="Lounge Space">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Client Lounge</h3>
                            <p>Relaxation area</p>
                            <a href="assets/images/_A9A7493.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance Photo -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="events">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7595.jpg" alt="Performance">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Live Performance</h3>
                            <p>On stage moments</p>
                            <a href="assets/images/_A9A7595.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Studio Equipment -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="studios">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7561.jpg" alt="Studio Equipment">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Studio Equipment</h3>
                            <p>Professional gear</p>
                            <a href="assets/images/_A9A7561.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Event Night -->
            <div class="col-lg-4 col-md-6 gallery-item" data-category="events">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7600.jpg" alt="Event Night">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Event Night</h3>
                            <p>Memorable performances</p>
                            <a href="assets/images/_A9A7600.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Another Event Shot -->
            <div class="col-lg-6 col-md-6 gallery-item" data-category="events">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7602.jpg" alt="Event Atmosphere">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Event Atmosphere</h3>
                            <p>Dynamic event coverage</p>
                            <a href="assets/images/_A9A7602.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- More Studio Equipment -->
            <div class="col-lg-3 col-md-6 gallery-item" data-category="studios">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7562.jpg" alt="Production Tools">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Production Tools</h3>
                            <p>Premium equipment</p>
                            <a href="assets/images/_A9A7562.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- More Studio Views -->
            <div class="col-lg-3 col-md-6 gallery-item" data-category="studios">
                <div class="gallery-card">
                    <img src="assets/images/_A9A7545.jpg" alt="Studio Setup">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <h3>Studio Setup</h3>
                            <p>Recording configurations</p>
                            <a href="assets/images/_A9A7545.jpg" class="gallery-popup">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Virtual Tour CTA -->
<section class="virtual-tour-cta section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2>Experience More</h2>
                <p class="lead">Take a virtual tour of our facilities</p>
                <div class="cta-buttons mt-4">
                    <a href="tour" class="btn btn-primary btn-lg mx-2">Start Virtual Tour</a>
                    <a href="book" class="btn btn-outline-primary btn-lg mx-2">Book a Visit</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-body p-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <img src="" class="img-fluid" alt="">
            </div>
        </div>
    </div>
</div>

<!-- Gallery Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const filterBtns = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            btn.classList.add('active');

            const filter = btn.getAttribute('data-filter');

            galleryItems.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-category') === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    // Lightbox functionality
    const galleryLinks = document.querySelectorAll('.gallery-popup');
    const modal = new bootstrap.Modal(document.getElementById('galleryModal'));
    const modalImg = document.querySelector('#galleryModal img');

    galleryLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            modalImg.src = link.getAttribute('href');
            modal.show();
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
