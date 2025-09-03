<?php
// Test email functionality for ofemo.uk
// Remove this file after testing

$to = 'connect@ofemo.uk';
$subject = 'Test Email from ofemo.uk Server';
$message = '
<html>
<head>
    <title>Test Email</title>
</head>
<body>
    <h2>Email Test Successful!</h2>
    <p>This is a test email from your ofemo.uk server.</p>
    <p><strong>Server:</strong> ' . $_SERVER['SERVER_NAME'] . '</p>
    <p><strong>PHP Version:</strong> ' . phpversion() . '</p>
    <p><strong>Timestamp:</strong> ' . date('Y-m-d H:i:s T') . '</p>
    <p>If you receive this email, your server email configuration is working correctly.</p>
</body>
</html>
';

$headers = array(
    'MIME-Version: 1.0',
    'Content-type: text/html; charset=UTF-8',
    'From: Test Email <noreply@ofemo.uk>',
    'X-Mailer: PHP/' . phpversion()
);

if (mail($to, $subject, $message, implode("\r\n", $headers))) {
    echo '<h2>✅ Email sent successfully!</h2>';
    echo '<p>Check your inbox at connect@ofemo.uk</p>';
    echo '<p><strong>Note:</strong> Delete this test file (test-email.php) after confirming email works.</p>';
} else {
    echo '<h2>❌ Email failed to send</h2>';
    echo '<p>Please check your server email configuration.</p>';
    echo '<p>Contact your hosting provider if the issue persists.</p>';
}

echo '<hr>';
echo '<h3>Server Information:</h3>';
echo '<p><strong>Server:</strong> ' . $_SERVER['SERVER_NAME'] . '</p>';
echo '<p><strong>PHP Version:</strong> ' . phpversion() . '</p>';
echo '<p><strong>Mail Function:</strong> ' . (function_exists('mail') ? 'Available' : 'Not Available') . '</p>';
?>
