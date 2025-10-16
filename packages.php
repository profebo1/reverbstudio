<?php 
require_once 'config/database.php';
$extra_css = ['packages'];
include 'includes/header.php'; 

// Fetch packages grouped by type
$packages_query = "SELECT * FROM rental_packages WHERE status = 'active' ORDER BY is_featured DESC, package_type, price ASC";
$packages_result = $conn->query($packages_query);

// Group packages by type
$packages_by_type = [];
if ($packages_result && $packages_result->num_rows > 0) {
    while ($package = $packages_result->fetch_assoc()) {
        $packages_by_type[$package['package_type']][] = $package;
    }
}
?>

<!-- Hero Section -->
<section class="page-hero section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1>Rental Packages & Pricing</h1>
                <p class="lead text-white">Tailored packages for every occasion and budget</p>
                <div class="hero-separator">
                    <span class="separator-line"></span>
                    <i class="fas fa-star"></i>
                    <span class="separator-line"></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Packages Section -->
<section class="packages-section section-padding">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2>Choose Your Perfect Package</h2>
                <p class="lead">Comprehensive rental packages designed for your needs</p>
            </div>
        </div>

        <?php 
        $package_type_labels = [
            'combined' => ['title' => 'Combined Packages', 'icon' => 'fa-box-open', 'color' => '#C62828'],
            'studio' => ['title' => 'Studio Packages', 'icon' => 'fa-microphone', 'color' => '#7B1FA2'],
            'equipment' => ['title' => 'Equipment Packages', 'icon' => 'fa-tools', 'color' => '#00796B'],
            'event' => ['title' => 'Event Packages', 'icon' => 'fa-calendar-star', 'color' => '#E64A19']
        ];

        foreach ($packages_by_type as $type => $packages):
            $type_info = $package_type_labels[$type] ?? ['title' => ucfirst($type) . ' Packages', 'icon' => 'fa-box', 'color' => '#666'];
        ?>
        
        <div class="package-category mb-5">
            <div class="category-header mb-4">
                <h3>
                    <i class="fas <?php echo $type_info['icon']; ?> me-2" style="color: <?php echo $type_info['color']; ?>;"></i>
                    <?php echo $type_info['title']; ?>
                </h3>
            </div>
            
            <div class="row">
                <?php foreach ($packages as $package): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="package-card <?php echo $package['is_featured'] == 1 ? 'popular' : ''; ?>">
                        <?php if ($package['is_featured'] == 1): ?>
                        <div class="popular-badge">
                            <i class="fas fa-star"></i> Most Popular
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($package['image_url'])): ?>
                        <div class="package-image">
                            <img src="admin/<?php echo htmlspecialchars($package['image_url']); ?>" alt="<?php echo htmlspecialchars($package['package_name']); ?>">
                        </div>
                        <?php endif; ?>
                        
                        <div class="package-content">
                            <h4><?php echo htmlspecialchars($package['package_name']); ?></h4>
                            
                            <div class="package-price">
                                <span class="price">GH₵ <?php echo number_format($package['price'], 2); ?></span>
                                <?php if ($package['duration']): ?>
                                <span class="duration">/ <?php echo htmlspecialchars($package['duration']); ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($package['description']): ?>
                            <p class="package-description"><?php echo htmlspecialchars($package['description']); ?></p>
                            <?php endif; ?>
                            
                            <?php 
                            // Parse included items from JSON
                            $included_items = json_decode($package['included_items'], true);
                            if ($included_items && is_array($included_items) && count($included_items) > 0): 
                            ?>
                            <div class="package-features">
                                <h5>What's Included:</h5>
                                <ul>
                                    <?php foreach ($included_items as $item): ?>
                                    <li><i class="fas fa-check"></i> <?php echo htmlspecialchars($item); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($package['discount_percentage'] && $package['discount_percentage'] > 0): ?>
                            <div class="package-discount">
                                <span class="badge bg-success">
                                    <i class="fas fa-percent"></i> Save <?php echo $package['discount_percentage']; ?>%
                                </span>
                            </div>
                            <?php endif; ?>
                            
                            <div class="package-actions">
                                <a href="book?package=<?php echo $package['id']; ?>" class="btn btn-primary w-100">
                                    <i class="fas fa-calendar-check me-2"></i>Book This Package
                                </a>
                                <a href="contact?inquiry=package&id=<?php echo $package['id']; ?>" class="btn btn-outline-primary w-100 mt-2">
                                    <i class="fas fa-envelope me-2"></i>Request Quote
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <?php endforeach; ?>
        
        <?php if (empty($packages_by_type)): ?>
        <div class="row">
            <div class="col-12 text-center">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Packages information will be available soon. Please contact us for custom quotes.
                </div>
                <a href="contact" class="btn btn-primary mt-3">
                    <i class="fas fa-phone me-2"></i>Contact Us
                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Custom Package CTA -->
<section class="custom-package-cta section-padding bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2>Need a Custom Package?</h2>
                <p class="lead mb-0">Every event is unique. Let us create a tailored package that perfectly fits your requirements and budget.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="contact?inquiry=custom-package" class="btn btn-primary btn-lg">
                    <i class="fas fa-comments me-2"></i>Get Custom Quote
                </a>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section section-padding">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2>Frequently Asked Questions</h2>
                <p>Common questions about our packages and pricing</p>
            </div>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Can I customize a package?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Absolutely! All our packages can be customized to suit your specific needs. Contact us to discuss your requirements and we'll create a tailored solution.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                What payment methods do you accept?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We accept bank transfers, mobile money (MTN, Vodafone, AirtelTigo), and cash payments. A deposit is required to secure your booking.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                How far in advance should I book?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We recommend booking at least 2-4 weeks in advance, especially for weekends and peak seasons. However, we'll do our best to accommodate last-minute bookings based on availability.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                What is your cancellation policy?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Cancellations made 7+ days before the event receive a full refund minus a 10% processing fee. Cancellations within 7 days are subject to a 50% cancellation fee. No refunds for same-day cancellations.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Do packages include technical support?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! All packages include dedicated technical support throughout your event or session. Our experienced team will be on-site to ensure everything runs smoothly.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

