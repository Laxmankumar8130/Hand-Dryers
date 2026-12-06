<?php
// submit_enquiry.php — Public endpoint to store B2B quotation inquiries into MySQL
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

require_once __DIR__ . '/config/db.php';

if (!isset($pdo) || !$pdo) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection unavailable. Please try again later.']);
    exit;
}

$fullName = trim($_POST['full_name'] ?? '');
$company  = trim($_POST['company'] ?? '');
$mobile   = trim($_POST['mobile'] ?? '');
$email    = trim($_POST['email'] ?? '');
$product  = trim($_POST['product'] ?? '');
$quantity = trim($_POST['quantity'] ?? '');
$industry = trim($_POST['industry'] ?? 'Corporate Office');
$message  = trim($_POST['message'] ?? '');

if (mb_strlen($fullName) < 3) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please enter your full name (minimum 3 characters).']);
    exit;
}

if (empty($company)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please enter your company or organization name.']);
    exit;
}

if (mb_strlen($mobile) < 8) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please enter a valid mobile number.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please enter a valid business email address.']);
    exit;
}

if (empty($product) || empty($quantity)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please select both a product model and estimated quantity.']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO `inquiries` (`full_name`, `company`, `mobile`, `email`, `product`, `quantity`, `industry`, `message`, `status`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'New')");
    $stmt->execute([$fullName, $company, $mobile, $email, $product, $quantity, $industry ?: 'Corporate Office', $message]);
    $newId = (int)$pdo->lastInsertId();

    echo json_encode([
        'success' => true,
        'inquiry_id' => $newId,
        'message' => 'Quotation request submitted successfully!'
    ]);
} catch (Exception $e) {
    error_log('Enquiry insert failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not save inquiry right now. Please try again.']);
}
