<?php include 'includes/header.php'; ?>

<!-- Alert Messages -->
<?php if (isset($_SESSION['booking_message'])): ?>
<div class="alert-container">
    <div class="alert alert-<?php echo $_SESSION['booking_success'] ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
        <i class="fas fa-<?php echo $_SESSION['booking_success'] ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
        <strong><?php echo $_SESSION['booking_success'] ? 'Success!' : 'Error!'; ?></strong>
        <?php echo htmlspecialchars($_SESSION['booking_message']); ?>
        <?php if (isset($_SESSION['booking_id']) && $_SESSION['booking_id']): ?>
            <br><small>Booking Reference: #<?php echo $_SESSION['booking_id']; ?></small>
        <?php endif; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
<?php 
    unset($_SESSION['booking_message']);
    unset($_SESSION['booking_success']);
    unset($_SESSION['booking_id']);
endif; 
?>

<!-- Hero Section -->
<section class="page-hero section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1>Book Now</h1>
                <p class="lead text-white">Reserve your studio space or equipment</p>
                <div class="hero-separator">
                    <span class="separator-line"></span>
                    <i class="fas fa-calendar-check"></i>
                    <span class="separator-line"></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Booking Tabs -->
<section class="booking-section section-padding">
    <div class="container">
        <div class="booking-tabs">
            <ul class="nav nav-tabs booking-nav" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#studios" type="button">
                        <i class="fas fa-microphone-alt"></i>
                        <span>Audio Recording Studio</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#rehearsal" type="button">
                        <i class="fas fa-drum"></i>
                        <span>Rehearsal Venue</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tv-production" type="button">
                        <i class="fas fa-video"></i>
                        <span>TV Production Setup</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#live-streaming" type="button">
                        <i class="fas fa-broadcast-tower"></i>
                        <span>Live Streaming</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#guest-rooms" type="button">
                        <i class="fas fa-bed"></i>
                        <span>Guest Room</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#equipment" type="button">
                        <i class="fas fa-tools"></i>
                        <span>Equipment Rental</span>
                    </button>
                </li>
            </ul>

            <div class="tab-content booking-content">
                <!-- Audio Recording Studio Tab -->
                <div class="tab-pane fade show active" id="studios">
                    <form id="studioBookingForm" class="booking-form" action="process_booking.php" method="POST">
                        <input type="hidden" name="booking_type" value="audio_recording">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Select Studio</label>
                                    <select class="form-control" name="studio_id" required>
                                        <option value="">Choose a studio</option>
                                        <option value="1">Recording Suite A - Full Equipment</option>
                                        <option value="2">Recording Suite B - Standard</option>
                                        <option value="3">Recording Suite C - Budget Friendly</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Session Type</label>
                                    <select class="form-control" name="session_type" required>
                                        <option value="">Select session type</option>
                                        <option value="recording">Audio Recording</option>
                                        <option value="mixing">Mixing & Mastering</option>
                                        <option value="podcast">Podcast Recording</option>
                                        <option value="voiceover">Voice-over Session</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="date" class="form-control" name="booking_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Start Time</label>
                                    <input type="time" class="form-control" name="start_time" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Duration (hours)</label>
                                    <input type="number" class="form-control" name="duration" min="1" max="24" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Number of Participants</label>
                                    <input type="number" class="form-control" name="participants" min="1" max="20" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Audio Engineer Required?</label>
                            <div class="form-check">
                                <input type="radio" class="form-check-input" name="engineer_required" value="yes" id="engineer_yes">
                                <label class="form-check-label" for="engineer_yes">Yes - Include Audio Engineer</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" class="form-check-input" name="engineer_required" value="no" id="engineer_no" checked>
                                <label class="form-check-label" for="engineer_no">No - Self-Service</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Additional Requirements</label>
                            <textarea class="form-control" name="requirements" rows="3" placeholder="Specific equipment, instruments, or setup requirements..."></textarea>
                        </div>

                        <!-- Contact Information -->
                        <div class="contact-information mt-4">
                            <h3>Contact Information</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input type="text" class="form-control" name="customer_name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email Address</label>
                                        <input type="email" class="form-control" name="customer_email" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="tel" class="form-control" name="customer_phone" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Company/Organization (Optional)</label>
                                        <input type="text" class="form-control" name="customer_company">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Terms and Submit -->
                        <div class="booking-footer mt-4">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="terms-studio" required>
                                <label class="form-check-label" for="terms-studio">
                                    I agree to the <a href="#" target="_blank">terms and conditions</a>
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Submit Booking Request
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Rehearsal Venue Tab -->
                <div class="tab-pane fade" id="rehearsal">
                    <form id="rehearsalBookingForm" class="booking-form" action="process_booking.php" method="POST">
                        <input type="hidden" name="booking_type" value="rehearsal">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Rehearsal Space</label>
                                    <select class="form-control" name="space_id" required>
                                        <option value="">Choose a space</option>
                                        <option value="1">Main Rehearsal Hall</option>
                                        <option value="2">Private Rehearsal Room</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="date" class="form-control" name="booking_date" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Start Time</label>
                                    <input type="time" class="form-control" name="start_time" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Duration (hours)</label>
                                    <input type="number" class="form-control" name="duration" min="1" max="12" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Band/Group Size</label>
                                    <input type="number" class="form-control" name="group_size" min="1" max="20" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Rehearsal Type</label>
                                    <select class="form-control" name="rehearsal_type">
                                        <option value="band">Band Rehearsal</option>
                                        <option value="dance">Dance/Choreography</option>
                                        <option value="theater">Theater/Drama</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Equipment Needed</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="equipment_needed[]" value="drums">
                                        <label class="form-check-label">Drum Kit</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="equipment_needed[]" value="amps">
                                        <label class="form-check-label">Amplifiers</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="equipment_needed[]" value="pa_system">
                                        <label class="form-check-label">PA System</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="equipment_needed[]" value="keyboards">
                                        <label class="form-check-label">Keyboards/Synths</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Special Instructions</label>
                            <textarea class="form-control" name="instructions" rows="3" placeholder="Any specific setup requirements or notes..."></textarea>
                        </div>

                        <!-- Contact Information -->
                        <div class="contact-information mt-4">
                            <h3>Contact Information</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input type="text" class="form-control" name="customer_name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email Address</label>
                                        <input type="email" class="form-control" name="customer_email" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="tel" class="form-control" name="customer_phone" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Company/Organization (Optional)</label>
                                        <input type="text" class="form-control" name="customer_company">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Terms and Submit -->
                        <div class="booking-footer mt-4">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="terms-rehearsal" required>
                                <label class="form-check-label" for="terms-rehearsal">
                                    I agree to the <a href="#" target="_blank">terms and conditions</a>
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Submit Booking Request
                            </button>
                        </div>
                    </form>
                </div>

                <!-- TV Production Setup Tab -->
                <div class="tab-pane fade" id="tv-production">
                    <form id="tvProductionForm" class="booking-form" action="process_booking.php" method="POST">
                        <input type="hidden" name="booking_type" value="tv_production">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Production Type</label>
                                    <select class="form-control" name="production_type" required>
                                        <option value="">Select production type</option>
                                        <option value="talk_show">Talk Show</option>
                                        <option value="interview">Interview/Feature</option>
                                        <option value="music_video">Music Video</option>
                                        <option value="commercial">Commercial/Ad</option>
                                        <option value="documentary">Documentary</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Audience Size</label>
                                    <select class="form-control" name="audience_size">
                                        <option value="none">No Audience</option>
                                        <option value="small">Small (1-50)</option>
                                        <option value="medium">Medium (51-100)</option>
                                        <option value="large">Large (101-200)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Production Date</label>
                                    <input type="date" class="form-control" name="production_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Setup/Prep Time Required (hours)</label>
                                    <input type="number" class="form-control" name="prep_time" min="1" max="8" value="2" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Recording Start Time</label>
                                    <input type="time" class="form-control" name="start_time" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Recording Duration (hours)</label>
                                    <input type="number" class="form-control" name="duration" min="1" max="12" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Production Services Required</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="services[]" value="multi_camera">
                                        <label class="form-check-label">Multi-Camera Setup</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="services[]" value="lighting">
                                        <label class="form-check-label">Professional Lighting</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="services[]" value="sound">
                                        <label class="form-check-label">Audio Recording</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="services[]" value="green_screen">
                                        <label class="form-check-label">Green Screen</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="services[]" value="editing">
                                        <label class="form-check-label">Post-Production Editing</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="services[]" value="crew">
                                        <label class="form-check-label">Production Crew</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Production Details</label>
                            <textarea class="form-control" name="production_details" rows="4" placeholder="Describe your production concept, cast size, special requirements..."></textarea>
                        </div>

                        <!-- Contact Information -->
                        <div class="contact-information mt-4">
                            <h3>Contact Information</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input type="text" class="form-control" name="customer_name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email Address</label>
                                        <input type="email" class="form-control" name="customer_email" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="tel" class="form-control" name="customer_phone" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Company/Organization (Optional)</label>
                                        <input type="text" class="form-control" name="customer_company">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Terms and Submit -->
                        <div class="booking-footer mt-4">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="terms-tv" required>
                                <label class="form-check-label" for="terms-tv">
                                    I agree to the <a href="#" target="_blank">terms and conditions</a>
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Submit Booking Request
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Live Streaming Tab -->
                <div class="tab-pane fade" id="live-streaming">
                    <form id="liveStreamingForm" class="booking-form" action="process_booking.php" method="POST">
                        <input type="hidden" name="booking_type" value="live_streaming">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Stream Type</label>
                                    <select class="form-control" name="stream_type" required>
                                        <option value="">Select stream type</option>
                                        <option value="concert">Concert/Live Performance</option>
                                        <option value="conference">Conference/Seminar</option>
                                        <option value="worship">Church/Worship Service</option>
                                        <option value="webinar">Webinar/Training</option>
                                        <option value="sports">Sports Event</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Platform</label>
                                    <select class="form-control" name="platform" multiple>
                                        <option value="youtube">YouTube</option>
                                        <option value="facebook">Facebook Live</option>
                                        <option value="instagram">Instagram Live</option>
                                        <option value="twitch">Twitch</option>
                                        <option value="custom">Custom RTMP</option>
                                    </select>
                                    <small class="text-muted">Hold Ctrl to select multiple</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Event Date</label>
                                    <input type="date" class="form-control" name="event_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Start Time</label>
                                    <input type="time" class="form-control" name="start_time" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Stream Duration (hours)</label>
                                    <input type="number" class="form-control" name="duration" min="1" max="12" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Expected Viewers</label>
                                    <input type="number" class="form-control" name="expected_viewers" placeholder="Estimated online audience">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Streaming Services</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="stream_services[]" value="multi_camera">
                                        <label class="form-check-label">Multi-Camera Stream</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="stream_services[]" value="graphics">
                                        <label class="form-check-label">Live Graphics/Overlays</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="stream_services[]" value="recording">
                                        <label class="form-check-label">Record Stream Archive</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="stream_services[]" value="technician">
                                        <label class="form-check-label">Live Stream Technician</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Event Description</label>
                            <textarea class="form-control" name="event_description" rows="3" placeholder="Describe your event and any special streaming requirements..."></textarea>
                        </div>

                        <!-- Contact Information -->
                        <div class="contact-information mt-4">
                            <h3>Contact Information</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input type="text" class="form-control" name="customer_name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email Address</label>
                                        <input type="email" class="form-control" name="customer_email" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="tel" class="form-control" name="customer_phone" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Company/Organization (Optional)</label>
                                        <input type="text" class="form-control" name="customer_company">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Terms and Submit -->
                        <div class="booking-footer mt-4">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="terms-streaming" required>
                                <label class="form-check-label" for="terms-streaming">
                                    I agree to the <a href="#" target="_blank">terms and conditions</a>
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Submit Booking Request
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Guest Rooms Tab -->
                <div class="tab-pane fade" id="guest-rooms">
                    <form id="guestRoomForm" class="booking-form" action="process_booking.php" method="POST">
                        <input type="hidden" name="booking_type" value="guest_room">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Room Type</label>
                                    <select class="form-control" name="room_type" required>
                                        <option value="">Select room type</option>
                                        <option value="single">Single Room</option>
                                        <option value="double">Double Room</option>
                                        <option value="suite">Suite</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Number of Rooms</label>
                                    <input type="number" class="form-control" name="room_count" min="1" max="5" value="1" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Check-in Date</label>
                                    <input type="date" class="form-control" name="checkin_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Check-out Date</label>
                                    <input type="date" class="form-control" name="checkout_date" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Number of Guests</label>
                                    <input type="number" class="form-control" name="guest_count" min="1" max="10" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Purpose of Stay</label>
                                    <select class="form-control" name="stay_purpose">
                                        <option value="recording">Recording Session</option>
                                        <option value="production">Production Work</option>
                                        <option value="event">Event Preparation</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Additional Services</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="room_services[]" value="breakfast">
                                        <label class="form-check-label">Breakfast Included</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="room_services[]" value="wifi">
                                        <label class="form-check-label">High-Speed WiFi</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="room_services[]" value="laundry">
                                        <label class="form-check-label">Laundry Service</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="room_services[]" value="transport">
                                        <label class="form-check-label">Airport Transfer</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Special Requests</label>
                            <textarea class="form-control" name="special_requests" rows="3" placeholder="Any dietary restrictions, accessibility needs, or other preferences..."></textarea>
                        </div>

                        <!-- Contact Information -->
                        <div class="contact-information mt-4">
                            <h3>Contact Information</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input type="text" class="form-control" name="customer_name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email Address</label>
                                        <input type="email" class="form-control" name="customer_email" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="tel" class="form-control" name="customer_phone" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Company/Organization (Optional)</label>
                                        <input type="text" class="form-control" name="customer_company">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Terms and Submit -->
                        <div class="booking-footer mt-4">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="terms-room" required>
                                <label class="form-check-label" for="terms-room">
                                    I agree to the <a href="#" target="_blank">terms and conditions</a>
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Submit Booking Request
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Equipment Tab -->
                <div class="tab-pane fade" id="equipment">
                    <form id="equipmentRentalForm" class="booking-form" action="process_booking.php" method="POST">
                        <input type="hidden" name="booking_type" value="equipment">
                        
                        <p class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Browse our <a href="equipment" class="alert-link">equipment catalogue</a> to see available items. Contact us for specific equipment requests and availability.
                        </p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Equipment Category</label>
                                    <select class="form-control" name="equipment_category" required>
                                        <option value="">Select category</option>
                                        <option value="microphones">Microphones</option>
                                        <option value="instruments">Instruments (Guitars, Keyboards, Drums)</option>
                                        <option value="audio">Audio Interfaces & Processors</option>
                                        <option value="amplifiers">Amplifiers</option>
                                        <option value="pa_systems">PA Systems & Speakers</option>
                                        <option value="video">Video Equipment</option>
                                        <option value="lighting">Lighting Equipment</option>
                                        <option value="accessories">Cables & Accessories</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Rental Purpose</label>
                                    <select class="form-control" name="rental_purpose">
                                        <option value="recording">Recording Session</option>
                                        <option value="live_event">Live Event/Performance</option>
                                        <option value="rehearsal">Rehearsal</option>
                                        <option value="production">Video Production</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Rental Start Date</label>
                                    <input type="date" class="form-control" name="rental_start" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Rental End Date</label>
                                    <input type="date" class="form-control" name="rental_end" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Pickup/Delivery</label>
                                    <select class="form-control" name="delivery_option" required>
                                        <option value="pickup">Self Pickup</option>
                                        <option value="delivery">Delivery Required</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Delivery Address (if applicable)</label>
                                    <input type="text" class="form-control" name="delivery_address" placeholder="Enter delivery address">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Specific Equipment Needed</label>
                            <textarea class="form-control" name="equipment_details" rows="4" required placeholder="List specific equipment items you need (e.g., Neumann U87 microphone, Roland RD-2000 keyboard, etc.)"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Security Deposit</label>
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="deposit_accept" required>
                                <label class="form-check-label" for="deposit_accept">
                                    I understand that a security deposit is required for equipment rental and will be refunded after equipment return in good condition.
                                </label>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="contact-information mt-4">
                            <h3>Contact Information</h3>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input type="text" class="form-control" name="customer_name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email Address</label>
                                        <input type="email" class="form-control" name="customer_email" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="tel" class="form-control" name="customer_phone" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Company/Organization (Optional)</label>
                                        <input type="text" class="form-control" name="customer_company">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Terms and Submit -->
                        <div class="booking-footer mt-4">
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="terms-equipment" required>
                                <label class="form-check-label" for="terms-equipment">
                                    I agree to the <a href="#" target="_blank">terms and conditions</a>
                                </label>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Submit Booking Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Booking Information -->
<section class="booking-info section-padding bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <h3>Booking Information</h3>
                    <ul>
                        <li>24-hour advance booking required</li>
                        <li>50% deposit to confirm booking</li>
                        <li>Flexible rescheduling options</li>
                        <li>Professional support included</li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>What's Included</h3>
                    <ul>
                        <li>Technical assistance</li>
                        <li>Basic equipment setup</li>
                        <li>Climate controlled environment</li>
                        <li>Free parking</li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h3>Need Help?</h3>
                    <ul>
                        <li>Call: +233 24 9915774</li>
                        <li>Email: bookings@reverbstudios.com.gh</li>
                        <li>Available 24/7</li>
                        <li>Quick response guaranteed</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
// Auto-dismiss alert after 8 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alertContainer = document.querySelector('.alert-container');
    if (alertContainer) {
        // Scroll to top smoothly
        window.scrollTo({ top: 0, behavior: 'smooth' });
        
        // Auto dismiss after 8 seconds
        setTimeout(function() {
            const alert = alertContainer.querySelector('.alert');
            if (alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 8000);
    }
});
</script>

