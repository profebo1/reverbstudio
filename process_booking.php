<?php
session_start();
require_once 'config/database.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Response array
$response = [
    'success' => false,
    'message' => '',
    'booking_id' => null
];

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Get common fields
        $booking_type = isset($_POST['booking_type']) ? trim($_POST['booking_type']) : '';
        $customer_name = isset($_POST['customer_name']) ? trim($_POST['customer_name']) : '';
        $customer_email = isset($_POST['customer_email']) ? trim($_POST['customer_email']) : '';
        $customer_phone = isset($_POST['customer_phone']) ? trim($_POST['customer_phone']) : '';
        $customer_company = isset($_POST['customer_company']) ? trim($_POST['customer_company']) : null;
        
        // Validate common fields
        if (empty($booking_type) || empty($customer_name) || empty($customer_email) || empty($customer_phone)) {
            throw new Exception('Please fill in all required fields.');
        }
        
        // Validate email
        if (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Please provide a valid email address.');
        }
        
        // Collect all form data as JSON
        $request_data = json_encode($_POST);
        
        // Extract specific fields based on booking type
        $requested_date = null;
        $requested_time = null;
        $duration = null;
        
        switch ($booking_type) {
            case 'audio_recording':
            case 'rehearsal':
            case 'tv_production':
            case 'live_streaming':
                $requested_date = isset($_POST['booking_date']) ? $_POST['booking_date'] : 
                                 (isset($_POST['production_date']) ? $_POST['production_date'] : 
                                 (isset($_POST['event_date']) ? $_POST['event_date'] : null));
                $requested_time = isset($_POST['start_time']) ? $_POST['start_time'] : null;
                $duration = isset($_POST['duration']) ? intval($_POST['duration']) : null;
                break;
                
            case 'guest_room':
                $requested_date = isset($_POST['checkin_date']) ? $_POST['checkin_date'] : null;
                $requested_time = null;
                // Calculate nights between check-in and check-out
                if (isset($_POST['checkin_date']) && isset($_POST['checkout_date'])) {
                    $checkin = new DateTime($_POST['checkin_date']);
                    $checkout = new DateTime($_POST['checkout_date']);
                    $duration = $checkin->diff($checkout)->days;
                }
                break;
                
            case 'equipment':
                $requested_date = isset($_POST['rental_start']) ? $_POST['rental_start'] : null;
                $requested_time = null;
                // Calculate days between start and end
                if (isset($_POST['rental_start']) && isset($_POST['rental_end'])) {
                    $start = new DateTime($_POST['rental_start']);
                    $end = new DateTime($_POST['rental_end']);
                    $duration = $start->diff($end)->days;
                }
                break;
        }
        
        // Insert into booking_requests table
        $sql = "INSERT INTO booking_requests 
                (booking_type, customer_name, customer_email, customer_phone, customer_company, 
                request_data, requested_date, requested_time, duration, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
        
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            throw new Exception('Database error: ' . $conn->error);
        }
        
        $stmt->bind_param(
            'ssssssssi',
            $booking_type,
            $customer_name,
            $customer_email,
            $customer_phone,
            $customer_company,
            $request_data,
            $requested_date,
            $requested_time,
            $duration
        );
        
        if ($stmt->execute()) {
            $booking_id = $stmt->insert_id;
            $response['success'] = true;
            $response['booking_id'] = $booking_id;
            $response['message'] = 'Thank you! Your booking request has been submitted successfully. We will contact you shortly to confirm your booking.';
            
            // TODO: Send confirmation email to customer
            // TODO: Send notification to admin
            
        } else {
            throw new Exception('Failed to submit booking request. Please try again.');
        }
        
        $stmt->close();
        
    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    }
    
} else {
    $response['message'] = 'Invalid request method.';
}

// Store message in session and redirect
$_SESSION['booking_message'] = $response['message'];
$_SESSION['booking_success'] = $response['success'];
$_SESSION['booking_id'] = $response['booking_id'];

// Redirect back to booking page
header('Location: book');
exit;

// Close database connection
$conn->close();
?>

