<?php 
require_once 'config/database.php';

// Fetch all equipment from database (show all statuses on frontend)
$equipment_query = "SELECT * FROM equipment ORDER BY category, name";
$equipment_result = $conn->query($equipment_query);
$equipment_items = [];

// Check for query errors
if (!$equipment_result) {
    error_log("Equipment query failed: " . $conn->error);
} else {
    while ($row = $equipment_result->fetch_assoc()) {
        $equipment_items[] = $row;
    }
}

// Debug: Log the count
error_log("Equipment items found: " . count($equipment_items));

// Group equipment by category
$equipment_by_category = [];
foreach ($equipment_items as $item) {
    $category = strtolower(str_replace(' ', '-', $item['category']));
    if (!isset($equipment_by_category[$category])) {
        $equipment_by_category[$category] = [];
    }
    $equipment_by_category[$category][] = $item;
}

// Get category counts
$category_counts = [];
foreach ($equipment_by_category as $cat => $items) {
    $category_counts[$cat] = count($items);
}

include 'includes/header.php'; 
?>

<!-- Hero Section -->
<section class="page-hero section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1>Professional Equipment Rental</h1>
                <p class="lead text-white">Industry-standard gear for your creative projects</p>
                <div class="hero-separator">
                    <span class="separator-line"></span>
                    <i class="fas fa-gear"></i>
                    <span class="separator-line"></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Introduction -->
<section class="equipment-intro section-padding bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <h2>State-of-the-Art Equipment</h2>
                <p class="lead">At Reverb Studios, we provide access to a comprehensive range of professional audio, video, and production equipment. Whether you're recording, performing, or producing, we have the gear you need.</p>
            </div>
        </div>
    </div>
</section>

<!-- Equipment Categories -->
<section class="equipment-categories section-padding">
    <div class="container">
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8 text-center">
                <h2>Our Equipment Categories</h2>
                <p>Professional-grade equipment available for your projects</p>
            </div>
        </div>
        <div class="row">
            <?php 
            // Define equipment categories with descriptions
            $equipment_categories = [
                [
                    'name' => 'Microphones',
                    'icon' => 'fa-microphone-alt',
                    'description' => 'Industry-standard condenser, dynamic, and ribbon microphones for studio and live applications'
                ],
                [
                    'name' => 'Audio Interfaces',
                    'icon' => 'fa-broadcast-tower',
                    'description' => 'High-quality audio interfaces with multiple inputs and pristine preamps'
                ],
                [
                    'name' => 'Keyboards & Synthesizers',
                    'icon' => 'fa-keyboard',
                    'description' => 'Professional stage pianos, synthesizers, and MIDI controllers'
                ],
                [
                    'name' => 'Guitars & Basses',
                    'icon' => 'fa-guitar',
                    'description' => 'Electric and acoustic guitars, bass guitars, and accessories'
                ],
                [
                    'name' => 'Drums & Percussion',
                    'icon' => 'fa-drum',
                    'description' => 'Acoustic drum kits, electronic drums, and percussion instruments'
                ],
                [
                    'name' => 'Amplifiers',
                    'icon' => 'fa-bullhorn',
                    'description' => 'Guitar amps, bass amps, and keyboard amplification systems'
                ],
                [
                    'name' => 'Mixers & Processors',
                    'icon' => 'fa-sliders-h',
                    'description' => 'Digital and analog mixers, compressors, EQs, and effects processors'
                ],
                [
                    'name' => 'PA Systems',
                    'icon' => 'fa-volume-up',
                    'description' => 'Complete PA systems, speakers, monitors, and sound reinforcement gear'
                ],
                [
                    'name' => 'Video Equipment',
                    'icon' => 'fa-video',
                    'description' => 'Professional cameras, lighting systems, and video production gear'
                ],
                [
                    'name' => 'Cables & Accessories',
                    'icon' => 'fa-plug',
                    'description' => 'XLR cables, instrument cables, adapters, stands, and accessories'
                ],
                [
                    'name' => 'Recording Software',
                    'icon' => 'fa-laptop',
                    'description' => 'Pro Tools, Logic Pro, Ableton Live, and industry-standard DAWs'
                ],
                [
                    'name' => 'Studio Monitors',
                    'icon' => 'fa-desktop',
                    'description' => 'Professional studio monitors and headphones for accurate monitoring'
                ]
            ];
            
            foreach ($equipment_categories as $category): ?>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas <?php echo $category['icon']; ?>"></i>
                    </div>
                    <h3><?php echo $category['name']; ?></h3>
                    <p><?php echo $category['description']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Equipment Brands -->
<section class="equipment-brands section-padding bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2>Industry-Leading Brands</h2>
                <p>We stock equipment from the world's most trusted manufacturers</p>
            </div>
        </div>
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-10">
                <div class="brands-grid">
                    <div class="brand-item">Neumann</div>
                    <div class="brand-item">Shure</div>
                    <div class="brand-item">Sennheiser</div>
                    <div class="brand-item">Roland</div>
                    <div class="brand-item">Yamaha</div>
                    <div class="brand-item">Gibson</div>
                    <div class="brand-item">Fender</div>
                    <div class="brand-item">SSL</div>
                    <div class="brand-item">Focusrite</div>
                    <div class="brand-item">PreSonus</div>
                    <div class="brand-item">Universal Audio</div>
                    <div class="brand-item">Behringer</div>
                    <div class="brand-item">AKG</div>
                    <div class="brand-item">Audio-Technica</div>
                    <div class="brand-item">JBL</div>
                    <div class="brand-item">Sony</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Rental Information -->
<section class="rental-info section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2>Rental Information</h2>
                <p class="lead">Everything you need to know about renting our equipment</p>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-lg-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3>Requirements</h3>
                    <ul>
                        <li>Valid ID</li>
                        <li>Security deposit</li>
                        <li>Signed rental agreement</li>
                        <li>Proof of insurance (for high-value items)</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Rental Period</h3>
                    <ul>
                        <li>Minimum: 24 hours</li>
                        <li>Weekly rates available</li>
                        <li>Flexible return times</li>
                        <li>Extended rental discounts</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Protection</h3>
                    <ul>
                        <li>Equipment insurance available</li>
                        <li>Damage protection plans</li>
                        <li>Technical support included</li>
                        <li>24/7 assistance</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Rental CTA -->
<section class="cta-section section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2>Ready to Rent?</h2>
                <p class="lead">Book your equipment now or contact us for custom packages</p>
                <div class="cta-buttons mt-4">
                    <a href="book" class="btn btn-primary btn-lg mx-2">Rent Equipment</a>
                    <a href="contact" class="btn btn-outline-primary btn-lg mx-2">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
