<?php
// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Set headers for JSON response
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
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

// Get POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validate required fields
$required_fields = ['name', 'phone', 'email', 'device', 'issue'];
$missing_fields = [];

foreach ($required_fields as $field) {
    if (empty($data[$field])) {
        $missing_fields[] = $field;
    }
}

if (!empty($missing_fields)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Missing required fields: ' . implode(', ', $missing_fields)
    ]);
    exit();
}

// Sanitize input data
$name = htmlspecialchars(strip_tags($data['name']));
$phone = htmlspecialchars(strip_tags($data['phone']));
$email = filter_var($data['email'], FILTER_SANITIZE_EMAIL);
$device = htmlspecialchars(strip_tags($data['device']));
$issue = htmlspecialchars(strip_tags($data['issue']));
$preferred_date = isset($data['preferred_date']) && !empty($data['preferred_date']) 
    ? htmlspecialchars(strip_tags($data['preferred_date'])) 
    : 'Not specified';

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid email address'
    ]);
    exit();
}

// Email configuration
$to = 'skyfixla@gmail.com';
$subject = 'New Appointment Request from ' . $name;

// Email body (HTML)
$message = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #4ba5f1, #82b6de); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .header h1 { margin: 0; font-size: 28px; }
        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
        .section { background: white; padding: 20px; margin-bottom: 20px; border-radius: 8px; border-left: 4px solid #4ba5f1; }
        .section h2 { color: #4ba5f1; margin-top: 0; font-size: 18px; }
        .info-row { margin: 10px 0; }
        .label { font-weight: bold; color: #555; }
        .value { color: #333; margin-left: 10px; }
        .issue-box { background: #fff9e6; padding: 15px; border-radius: 5px; border-left: 3px solid #f59e0b; margin-top: 10px; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .cta-button { display: inline-block; background: #4ba5f1; color: white; padding: 12px 30px; text-decoration: none; border-radius: 25px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h1>🔧 New Appointment Request</h1>
            <p style='margin: 10px 0 0 0;'>SKYFIX Repairs - Downtown LA</p>
        </div>
        
        <div class='content'>
            <div class='section'>
                <h2>👤 Customer Information</h2>
                <div class='info-row'>
                    <span class='label'>Name:</span>
                    <span class='value'>{$name}</span>
                </div>
                <div class='info-row'>
                    <span class='label'>Phone:</span>
                    <span class='value'><a href='tel:{$phone}'>{$phone}</a></span>
                </div>
                <div class='info-row'>
                    <span class='label'>Email:</span>
                    <span class='value'><a href='mailto:{$email}'>{$email}</a></span>
                </div>
            </div>
            
            <div class='section'>
                <h2>📱 Device Details</h2>
                <div class='info-row'>
                    <span class='label'>Device Type:</span>
                    <span class='value'>{$device}</span>
                </div>
                <div class='info-row'>
                    <span class='label'>Preferred Date:</span>
                    <span class='value'>{$preferred_date}</span>
                </div>
            </div>
            
            <div class='section'>
                <h2>🔍 Issue Description</h2>
                <div class='issue-box'>
                    {$issue}
                </div>
            </div>
            
            <div style='text-align: center;'>
                <a href='tel:{$phone}' class='cta-button'>📞 Call Customer</a>
                <a href='mailto:{$email}' class='cta-button'>✉️ Email Customer</a>
            </div>
        </div>
        
        <div class='footer'>
            <p>This email was sent from the SKYFIX website contact form.</p>
            <p>SKYFIX Repairs | 240 S Broadway, Los Angeles, CA 90012 | (213) 221-7067</p>
        </div>
    </div>
</body>
</html>
";

// Plain text version
$plain_text = "
New Appointment Request - SKYFIX Repairs

CUSTOMER INFORMATION
Name: {$name}
Phone: {$phone}
Email: {$email}

DEVICE DETAILS
Device Type: {$device}
Preferred Date: {$preferred_date}

ISSUE DESCRIPTION
{$issue}

---
Please contact the customer as soon as possible to confirm the appointment.

SKYFIX Repairs
240 S Broadway, Los Angeles, CA 90012
(213) 221-7067
skyfixla@gmail.com
";

// Email headers
$headers = [
    'From: SKYFIX Website <noreply@skyfix.tech>',
    'Reply-To: ' . $email,
    'MIME-Version: 1.0',
    'Content-Type: multipart/alternative; boundary="boundary-' . md5(time()) . '"'
];

$boundary = 'boundary-' . md5(time());

$full_message = "--{$boundary}\r\n";
$full_message .= "Content-Type: text/plain; charset=UTF-8\r\n";
$full_message .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
$full_message .= $plain_text . "\r\n";
$full_message .= "--{$boundary}\r\n";
$full_message .= "Content-Type: text/html; charset=UTF-8\r\n";
$full_message .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
$full_message .= $message . "\r\n";
$full_message .= "--{$boundary}--";

// Try to send email
$mail_sent = @mail($to, $subject, $full_message, implode("\r\n", $headers));

if ($mail_sent) {
    // Success
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Your appointment request has been sent successfully! We\'ll contact you shortly.'
    ]);
    
    // Optional: Log the submission (for tracking purposes)
    $log_entry = date('Y-m-d H:i:s') . " - New appointment from {$name} ({$email}) for {$device}\n";
    @file_put_contents('appointments.log', $log_entry, FILE_APPEND);
} else {
    // Failed to send
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to send email. Please call us at (213) 221-7067 or email skyfixla@gmail.com directly.'
    ]);
}
?>
