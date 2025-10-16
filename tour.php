<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="page-hero section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1>Virtual Tour</h1>
                <p class="lead text-white">Experience our world-class facilities virtually</p>
                <div class="hero-separator">
                    <span class="separator-line"></span>
                    <i class="fas fa-vr-cardboard"></i>
                    <span class="separator-line"></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tour Navigation -->
<section class="tour-navigation section-padding pt-4">
    <div class="container">
        <div class="tour-nav">
            <button class="tour-nav-btn active" data-target="main-studio">
                <i class="fas fa-music"></i>
                <span>Main Studio</span>
            </button>
            <button class="tour-nav-btn" data-target="recording-suite-a">
                <i class="fas fa-microphone-alt"></i>
                <span>Suite A</span>
            </button>
            <button class="tour-nav-btn" data-target="recording-suite-b">
                <i class="fas fa-sliders-h"></i>
                <span>Suite B</span>
            </button>
            <button class="tour-nav-btn" data-target="lounge">
                <i class="fas fa-couch"></i>
                <span>Lounge</span>
            </button>
            <button class="tour-nav-btn" data-target="facilities">
                <i class="fas fa-coffee"></i>
                <span>Facilities</span>
            </button>
        </div>
    </div>
</section>

<!-- Virtual Tour Viewer -->
<section class="tour-viewer section-padding pt-4">
    <div class="container">
        <div class="tour-container">
            <!-- Main Studio View -->
            <div class="tour-view active" id="main-studio">
                <div class="tour-frame">
                    <iframe 
                        src="virtual-tour/main-studio.html" 
                        frameborder="0" 
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="tour-info">
                    <h2>Main Performance Studio</h2>
                    <p>Our flagship studio space designed for live performances and recordings.</p>
                    <ul class="feature-list">
                        <li><i class="fas fa-users"></i> Capacity: 150-200 guests</li>
                        <li><i class="fas fa-vector-square"></i> Area: 2,500 sq ft</li>
                        <li><i class="fas fa-music"></i> Professional sound system</li>
                        <li><i class="fas fa-lightbulb"></i> Stage lighting</li>
                    </ul>
                    <a href="book" class="btn btn-primary mt-3">Book This Space</a>
                </div>
            </div>

            <!-- Recording Suite A View -->
            <div class="tour-view" id="recording-suite-a">
                <div class="tour-frame">
                    <iframe 
                        src="virtual-tour/suite-a.html" 
                        frameborder="0" 
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="tour-info">
                    <h2>Recording Suite A</h2>
                    <p>Professional recording environment with state-of-the-art equipment.</p>
                    <ul class="feature-list">
                        <li><i class="fas fa-sliders-h"></i> SSL Console</li>
                        <li><i class="fas fa-drum"></i> Isolated drum room</li>
                        <li><i class="fas fa-microphone-alt"></i> Premium microphones</li>
                        <li><i class="fas fa-headphones"></i> Multiple monitoring zones</li>
                    </ul>
                    <a href="book" class="btn btn-primary mt-3">Book This Space</a>
                </div>
            </div>

            <!-- Recording Suite B View -->
            <div class="tour-view" id="recording-suite-b">
                <div class="tour-frame">
                    <iframe 
                        src="virtual-tour/suite-b.html" 
                        frameborder="0" 
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="tour-info">
                    <h2>Recording Suite B</h2>
                    <p>Specialized suite for vocal recording and podcast production.</p>
                    <ul class="feature-list">
                        <li><i class="fas fa-microphone"></i> Vocal booth</li>
                        <li><i class="fas fa-podcast"></i> Podcast setup</li>
                        <li><i class="fas fa-broadcast-tower"></i> Streaming capability</li>
                        <li><i class="fas fa-laptop"></i> Digital workstation</li>
                    </ul>
                    <a href="book" class="btn btn-primary mt-3">Book This Space</a>
                </div>
            </div>

            <!-- Lounge View -->
            <div class="tour-view" id="lounge">
                <div class="tour-frame">
                    <iframe 
                        src="virtual-tour/lounge.html" 
                        frameborder="0" 
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="tour-info">
                    <h2>Guest Lounge</h2>
                    <p>Comfortable relaxation area for clients and guests.</p>
                    <ul class="feature-list">
                        <li><i class="fas fa-wifi"></i> High-speed WiFi</li>
                        <li><i class="fas fa-coffee"></i> Refreshment station</li>
                        <li><i class="fas fa-couch"></i> Comfortable seating</li>
                        <li><i class="fas fa-tv"></i> Entertainment system</li>
                    </ul>
                </div>
            </div>

            <!-- Facilities View -->
            <div class="tour-view" id="facilities">
                <div class="tour-frame">
                    <iframe 
                        src="virtual-tour/facilities.html" 
                        frameborder="0" 
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="tour-info">
                    <h2>Additional Facilities</h2>
                    <p>Supporting amenities for your comfort and convenience.</p>
                    <ul class="feature-list">
                        <li><i class="fas fa-utensils"></i> Kitchen facilities</li>
                        <li><i class="fas fa-restroom"></i> Modern restrooms</li>
                        <li><i class="fas fa-parking"></i> Parking space</li>
                        <li><i class="fas fa-wheelchair"></i> Accessible facilities</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tour Instructions -->
<section class="tour-instructions section-padding bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2>Navigation Instructions</h2>
                <p class="lead">How to use the virtual tour</p>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-lg-3 col-md-6">
                <div class="instruction-card">
                    <div class="instruction-icon">
                        <i class="fas fa-mouse"></i>
                    </div>
                    <h3>Mouse Control</h3>
                    <p>Click and drag to look around the space</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="instruction-card">
                    <div class="instruction-icon">
                        <i class="fas fa-arrows-alt"></i>
                    </div>
                    <h3>Navigation</h3>
                    <p>Use arrow keys or click hotspots to move</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="instruction-card">
                    <div class="instruction-icon">
                        <i class="fas fa-search-plus"></i>
                    </div>
                    <h3>Zoom</h3>
                    <p>Scroll to zoom in and out of the view</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="instruction-card">
                    <div class="instruction-icon">
                        <i class="fas fa-expand"></i>
                    </div>
                    <h3>Fullscreen</h3>
                    <p>Click the fullscreen button for larger view</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Book a Visit CTA -->
<section class="tour-cta section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2>Experience It In Person</h2>
                <p class="lead">Book a visit to our studios or schedule a guided tour</p>
                <div class="cta-buttons mt-4">
                    <a href="book" class="btn btn-primary btn-lg mx-2">Book Now</a>
                    <a href="contact" class="btn btn-outline-primary btn-lg mx-2">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tour Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tour navigation
    const tourBtns = document.querySelectorAll('.tour-nav-btn');
    const tourViews = document.querySelectorAll('.tour-view');

    tourBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active class from all buttons and views
            tourBtns.forEach(b => b.classList.remove('active'));
            tourViews.forEach(v => v.classList.remove('active'));

            // Add active class to clicked button and corresponding view
            btn.classList.add('active');
            document.getElementById(btn.dataset.target).classList.add('active');
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>

