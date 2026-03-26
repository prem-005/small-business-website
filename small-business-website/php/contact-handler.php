<?php
header('Content-Type: application/json');

// Require database configuration
require_once 'config.php';

// Enable error reporting for development
ini_set('display_errors', 0);
error_reporting(E_ALL);

$response = array(
    'success' => false,
    'message' => ''
);

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    // Validate input
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $response['message'] = 'All required fields must be filled';
        echo json_encode($response);
        exit;
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Invalid email address';
        echo json_encode($response);
        exit;
    }

    // Validate name (only letters and spaces)
    if (!preg_match('/^[a-zA-Z\s]+$/', $name)) {
        $response['message'] = 'Name should only contain letters and spaces';
        echo json_encode($response);
        exit;
    }

    // Validate minimum lengths
    if (strlen($subject) < 3) {
        $response['message'] = 'Subject must be at least 3 characters';
        echo json_encode($response);
        exit;
    }

    if (strlen($message) < 10) {
        $response['message'] = 'Message must be at least 10 characters';
        echo json_encode($response);
        exit;
    }

    // Sanitize input
    $name = htmlspecialchars($name);
    $email = htmlspecialchars($email);
    $phone = htmlspecialchars($phone);
    $subject = htmlspecialchars($subject);
    $message = htmlspecialchars($message);

    // Prepare SQL statement
    $stmt = $conn->prepare(
        "INSERT INTO contact_messages (name, email, phone, subject, message, submitted_at) 
         VALUES (?, ?, ?, ?, ?, NOW())"
    );

    if (!$stmt) {
        $response['message'] = 'Database error: ' . $conn->error;
        echo json_encode($response);
        exit;
    }

    // Bind parameters
    $stmt->bind_param('sssss', $name, $email, $phone, $subject, $message);

    // Execute statement
    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Message saved successfully';

        // Send confirmation email to user
        $to = $email;
        $email_subject = "We received your message - " . htmlspecialchars_decode($subject);
        $email_body = "Hi " . htmlspecialchars_decode($name) . ",\n\n";
        $email_body .= "Thank you for contacting us. We have received your message and will get back to you soon.\n\n";
        $email_body .= "Best regards,\nYour Business Team";

        $headers = "From: info@yourbusiness.com\r\n";
        $headers .= "Reply-To: info@yourbusiness.com\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        // Send email (commented out - configure your mail server)
        // mail($to, $email_subject, $email_body, $headers);

    } else {
        $response['message'] = 'Error saving message: ' . $stmt->error;
    }

    $stmt->close();
} else {
    $response['message'] = 'Invalid request method';
}

$conn->close();
echo json_encode($response);
?>