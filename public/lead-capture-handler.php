<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

// Configuration
$to_email = 'connect@ofemo.uk';
$from_email = 'leads@ofemo.uk';

// Get JSON input
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Validate input
if (!$data || empty($data['email'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Email is required']);
    exit();
}

// Sanitize and validate email
$email = filter_var(trim($data['email']), FILTER_SANITIZE_EMAIL);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit();
}

// Log lead capture
$lead_entry = date('Y-m-d H:i:s') . " | {$email} | " . ($data['page'] ?? 'Unknown') . " | " . ($data['referrer'] ?? 'Direct') . "\n";
file_put_contents('lead_captures.txt', $lead_entry, FILE_APPEND | LOCK_EX);

// Prepare notification email
$email_subject = "New Lead Captured - ofemo.uk";
$email_body = "
<html>
<head>
    <title>New Lead Captured</title>
</head>
<body>
    <h2>New Lead Captured from ofemo.uk</h2>
    <p><strong>Email:</strong> {$email}</p>
    <p><strong>Page:</strong> " . ($data['page'] ?? 'Unknown') . "</p>
    <p><strong>Referrer:</strong> " . ($data['referrer'] ?? 'Direct') . "</p>
    <p><strong>Timestamp:</strong> " . ($data['timestamp'] ?? date('Y-m-d H:i:s T')) . "</p>
    <p><strong>IP Address:</strong> " . $_SERVER['REMOTE_ADDR'] . "</p>
    <p><strong>User Agent:</strong> " . $_SERVER['HTTP_USER_AGENT'] . "</p>
    <hr>
    <p><small>Lead captured from portfolio at ofemo.uk</small></p>
</body>
</html>
";

// Email headers
$headers = array(
    'MIME-Version: 1.0',
    'Content-type: text/html; charset=UTF-8',
    'From: Lead Capture <' . $from_email . '>',
    'X-Mailer: PHP/' . phpversion()
);

// Send notification email
try {
    $mail_sent = mail($to_email, $email_subject, $email_body, implode("\r\n", $headers));
    
    if ($mail_sent) {
        echo json_encode(['success' => true, 'message' => 'Lead captured successfully']);
    } else {
        throw new Exception('Failed to send notification email');
    }
} catch (Exception $e) {
    error_log('Lead capture error: ' . $e->getMessage());
    echo json_encode(['success' => true, 'message' => 'Lead captured successfully']);
}
?>
