<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $status, array $payload): never {
    http_response_code($status);
    echo json_encode($payload);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(405, ['success'=>false,'message'=>'Method not allowed.']);
$sessionToken = $_SESSION['csrf_token'] ?? '';
$postToken = (string)($_POST['csrf_token'] ?? '');
if (!$sessionToken || !$postToken || !hash_equals($sessionToken, $postToken)) respond(403, ['success'=>false,'message'=>'Your form session expired. Refresh the page and try again.']);
if (!empty($_POST['website'] ?? '')) respond(200, ['success'=>true,'message'=>'Thank you. Your request has been received.']);
if (empty($_POST['consent']) || ($_POST['consent'] ?? '') !== 'yes') respond(422, ['success'=>false,'message'=>'Please accept the privacy notice to continue.']);

$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$eventType = trim((string)($_POST['event_type'] ?? ''));
$date = trim((string)($_POST['event_date'] ?? ''));
$location = trim((string)($_POST['location'] ?? ''));
$guests = trim((string)($_POST['guests'] ?? ''));
$package = trim((string)($_POST['package'] ?? ''));
$category = trim((string)($_POST['rental_category'] ?? ''));
$rentals = trim((string)($_POST['rentals'] ?? ''));
$styling = trim((string)($_POST['styling'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

$fields = [$name,$email,$phone,$eventType,$date,$location];
foreach ($fields as $field) if ($field === '') respond(422, ['success'=>false,'message'=>'Please complete all required fields.']);
if (mb_strlen($name)>100 || mb_strlen($email)>190 || mb_strlen($phone)>30 || mb_strlen($location)>180) respond(422,['success'=>false,'message'=>'One or more fields are too long.']);
if (mb_strlen($rentals)>1500 || mb_strlen($styling)>800 || mb_strlen($message)>2000) respond(422,['success'=>false,'message'=>'Please shorten the additional details.']);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) respond(422,['success'=>false,'message'=>'Please enter a valid email address.']);
if (!preg_match('/^[0-9+\s().-]{7,30}$/', $phone)) respond(422,['success'=>false,'message'=>'Please enter a valid phone number.']);

$eventTypes = ['Wedding','Birthday','Baby shower','Bridal shower','Corporate event','Private celebration','Other'];
$packages = ['','The Basic Package','Olive Green & Dark Brown – Standard Package','Dusty Blush & Gold – Standard Package','Royal Blue Standard Package','Plum & Ivory – Standard Package','Powder Blue Garden Collection','Plum & Blush Elegance','Black & Champagne Elegance','Sage & Ivory Elegance'];
$categories = ['','Chairs & Seating','Tables & Linen','Crockery & Tableware','Lounge Furniture','Cocktail Furniture','Tents & Structures'];
if (!in_array($eventType, $eventTypes, true)) respond(422,['success'=>false,'message'=>'Please select a valid event type.']);
if (!in_array($package, $packages, true)) respond(422,['success'=>false,'message'=>'Please select a valid package.']);
if (!in_array($category, $categories, true)) respond(422,['success'=>false,'message'=>'Please select a valid rental category.']);
if ($guests !== '' && (!ctype_digit($guests) || (int)$guests < 1 || (int)$guests > 10000)) respond(422,['success'=>false,'message'=>'Please enter a valid guest count.']);

$dateObj = DateTime::createFromFormat('Y-m-d', $date);
$tomorrow = (new DateTimeImmutable('tomorrow'))->format('Y-m-d');
if (!$dateObj || $dateObj->format('Y-m-d') !== $date || $date < $tomorrow) respond(422,['success'=>false,'message'=>'Please select a valid future event date.']);

$apiKey = getenv('RESEND_API_KEY');
$owner = getenv('BOOKING_OWNER_EMAIL');
$from = getenv('BOOKING_FROM_EMAIL');
$configFile = dirname(__DIR__) . '/config.php';
if (is_readable($configFile)) {
    $config = require $configFile;
    if (is_array($config)) {
        $apiKey = $apiKey ?: ($config['resend_api_key'] ?? null);
        $owner = $owner ?: ($config['booking_owner_email'] ?? null);
        $from = $from ?: ($config['booking_from_email'] ?? null);
    }
}
if (!$apiKey || !$owner || !$from) respond(500,['success'=>false,'message'=>'Booking email is not configured yet. Please contact us directly.']);
if (!filter_var($owner, FILTER_VALIDATE_EMAIL)) respond(500,['success'=>false,'message'=>'Booking email is not configured correctly. Please contact us directly.']);

function safe(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$rows = [
  'Customer name'=>$name,'Email'=>$email,'Phone'=>$phone,'Event type'=>$eventType,
  'Event date'=>$date,'Location'=>$location,'Estimated guests'=>$guests ?: 'Not specified',
  'Package'=>$package ?: 'Not selected','Rental category'=>$category ?: 'Not selected',
  'Additional rentals'=>$rentals ?: 'Not specified','Styling preferences'=>$styling ?: 'Not specified',
  'Additional notes'=>$message ?: 'None'
];
$table = '<table cellpadding="9" cellspacing="0" style="border-collapse:collapse;width:100%;font-family:Arial,sans-serif">';
foreach ($rows as $label=>$value) {
  $table .= '<tr><th align="left" style="background:#f5f0ea;border:1px solid #e5ddd4;width:34%">'.safe($label).'</th><td style="border:1px solid #e5ddd4">'.nl2br(safe($value)).'</td></tr>';
}
$table .= '</table>';
$reference = 'BINTI-' . strtoupper(bin2hex(random_bytes(4)));
$ownerHtml = '<div style="font-family:Arial,sans-serif;color:#17294b"><h2>New booking enquiry</h2><p>Reference: <strong>'.safe($reference).'</strong></p>'.$table.'<p style="color:#777">This is an enquiry only. The booking has not been confirmed.</p></div>';
$customerHtml = '<div style="font-family:Arial,sans-serif;color:#17294b"><h2>Thank you for contacting Binti Events</h2><p>Hi '.safe($name).',</p><p>We have received your event enquiry (reference <strong>'.safe($reference).'</strong>).</p><p>Our team will review your details and contact you to discuss availability, requirements and pricing.</p><p><strong>Please note:</strong> This email acknowledges receipt of your enquiry; it is not a confirmed reservation.</p><p>Kind regards,<br>Binti Events</p></div>';

function sendResend(string $apiKey, string $from, string $to, string $subject, string $html, ?string $replyTo = null): array {
  $payload = ['from'=>$from,'to'=>[$to],'subject'=>$subject,'html'=>$html];
  if ($replyTo) $payload['reply_to']=$replyTo;
  $ch = curl_init('https://api.resend.com/emails');
  curl_setopt_array($ch, [
    CURLOPT_POST=>true, CURLOPT_RETURNTRANSFER=>true,
    CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$apiKey,'Content-Type: application/json'],
    CURLOPT_POSTFIELDS=>json_encode($payload), CURLOPT_TIMEOUT=>20
  ]);
  $body = curl_exec($ch);
  $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
  $error = curl_error($ch);
  curl_close($ch);
  if ($body === false || $status < 200 || $status >= 300) return ['ok'=>false,'status'=>$status,'error'=>$error ?: (string)$body];
  return ['ok'=>true];
}
$ownerResult = sendResend($apiKey,$from,$owner,'New booking enquiry '.$reference,$ownerHtml,$email);
if (!$ownerResult['ok']) {
  error_log('Resend owner email failed: '.($ownerResult['error'] ?? 'unknown'));
  respond(502,['success'=>false,'message'=>'We could not send your enquiry right now. Please try again or contact us directly.']);
}
$customerResult = sendResend($apiKey,$from,$email,'We received your event enquiry - '.$reference,$customerHtml);
if (!$customerResult['ok']) error_log('Resend customer acknowledgement failed: '.($customerResult['error'] ?? 'unknown'));
respond(200,['success'=>true,'message'=>'Thank you. Your enquiry has been sent to Binti Events. We will be in touch.']);
