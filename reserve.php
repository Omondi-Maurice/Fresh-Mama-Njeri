<?php
// Handles reservation requests from the website form.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../html/index.html#reserve');
    exit;
}
function clean($value) { return trim((string)$value); }
$name = clean($_POST['customer_name'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$email = clean($_POST['email'] ?? '');
$date = clean($_POST['reservation_date'] ?? '');
$time = clean($_POST['reservation_time'] ?? '');
$guests = filter_var($_POST['guests'] ?? '', FILTER_VALIDATE_INT);
$requests = clean($_POST['special_requests'] ?? '');
$errors = [];
if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $errors[] = 'Please provide a name between 2 and 100 characters.';
if (!preg_match('/^[0-9+()\s-]{9,20}$/', $phone) || strlen(preg_replace('/\D/', '', $phone)) < 9) $errors[] = 'Please provide a valid phone number.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please provide a valid email address.';
if (!$date || $date < date('Y-m-d')) $errors[] = 'Reservation date must be today or later.';
if (!$time || !preg_match('/^\d{2}:\d{2}$/', $time)) $errors[] = 'Please select a reservation time.';
if (!$guests || $guests < 1 || $guests > 8) $errors[] = 'Please select between 1 and 8 guests.';
if (mb_strlen($requests) > 500) $errors[] = 'Special requests must be 500 characters or fewer.';
if ($errors) { showPage('Please check your details', $errors, false); exit; }
require __DIR__ . '/db_connect.php';
try {
    $stmt = $pdo->prepare('INSERT INTO reservations (customer_name, phone, email, reservation_date, reservation_time, guests, special_requests) VALUES (:name, :phone, :email, :date, :time, :guests, :requests)');
    $stmt->execute([':name'=>$name, ':phone'=>$phone, ':email'=>$email, ':date'=>$date, ':time'=>$time, ':guests'=>$guests, ':requests'=>$requests ?: null]);
    showPage('Reservation request received!', ['Thank you, ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '. Your request has been saved. The restaurant will contact you to confirm availability.'], true);
} catch (PDOException $e) {
    showPage('Something went wrong', ['We could not save your request just now. Please try again or contact the restaurant directly.'], false);
}
function showPage($title, $messages, $success) {
    $color = $success ? '#344a38' : '#b34d2d';
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . htmlspecialchars($title) . '</title><style>body{margin:0;background:#f8f5ee;font:16px Arial,sans-serif;color:#28251f}.box{max-width:560px;margin:12vh auto;background:#fff;padding:36px;border:1px solid #e8e0d5;border-top:5px solid ' . $color . '}h1{font-family:Georgia,serif}li{margin:10px 0;line-height:1.5}.btn{display:inline-block;margin-top:20px;background:#b34d2d;color:white;text-decoration:none;padding:12px 18px}</style></head><body><main class="box"><h1>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h1><ul>';
    foreach ($messages as $message) echo '<li>' . $message . '</li>';
    echo '</ul><a class="btn" href="../html/index.html">Return to website</a></main></body></html>';
}
