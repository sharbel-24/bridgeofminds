<?php
// Bridge of Minds — AJAX contact endpoint (PHP 7.4+, Apache shared hosting)
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed']);
    exit;
}

$TO = 'info@bridgeofminds.com';
$TYPES = ['Branding', 'Marketing', 'Communications', 'PR & Events', 'Other'];

$in = fn($k) => trim(strip_tags((string)($_POST[$k] ?? '')));
$data = [
    'name'    => $in('name'),
    'email'   => $in('email'),
    'phone'   => $in('phone'),
    'type'    => $in('type'),
    'message' => $in('message'),
];

// Honeypot
if (!empty($_POST['website'])) { echo json_encode(['ok' => true]); exit; }

$errors = [];
if (mb_strlen($data['name']) < 2)                         $errors['name'] = 'Please enter your full name.';
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL))    $errors['email'] = 'Please enter a valid email address.';
if ($data['phone'] !== '' && !preg_match('/^[+\d\s().-]{6,20}$/', $data['phone'])) $errors['phone'] = 'Please enter a valid phone number.';
if (!in_array($data['type'], $TYPES, true))               $errors['type'] = 'Please choose a project type.';
if (mb_strlen($data['message']) < 10)                      $errors['message'] = 'Tell us a little more (10+ characters).';

if ($errors) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'errors' => $errors]);
    exit;
}

$subject = 'New enquiry: ' . $data['type'] . ' — ' . $data['name'];
$body = "Name: {$data['name']}\nEmail: {$data['email']}\nPhone: {$data['phone']}\nType: {$data['type']}\n\n{$data['message']}\n";
$headers = "From: Bridge of Minds Website <no-reply@bridgeofminds.com>\r\nReply-To: {$data['email']}\r\nContent-Type: text/plain; charset=UTF-8";

$sent = @mail($TO, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);

if (!$sent) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'We could not send your message. Please email info@bridgeofminds.com.']);
    exit;
}
echo json_encode(['ok' => true, 'message' => 'Thank you. We will be in touch shortly.']);
