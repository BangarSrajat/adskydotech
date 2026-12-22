<?php
header('Content-Type: application/json');

$servername = "m8lc.your-database.de";
$username   = "rackno_0";
$password   = "m2[L8A@bhX9E";
$dbname     = "rackno_db0";

$firstName  = trim($_POST['first_name'] ?? '');
$lastName   = trim($_POST['last_name'] ?? '');
$email      = trim($_POST['email'] ?? '');
$loanAmount = trim($_POST['loan_amount'] ?? '');
$formSource = trim($_POST['form_source'] ?? 'popup_form');

if (empty($firstName) || empty($lastName) || empty($email) || empty($loanAmount)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

try {
    $pdo = new PDO(
        "mysql:host=$servername;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->prepare("INSERT INTO loan_leads (first_name, last_name, email, loan_amount, form_source) VALUES (:first_name, :last_name, :email, :loan_amount, :form_source)");
    $stmt->execute([
        ':first_name'  => $firstName,
        ':last_name'   => $lastName,
        ':email'       => $email,
        ':loan_amount' => $loanAmount,
        ':form_source' => $formSource
    ]);

    echo json_encode(['success' => true, 'message' => 'Your loan request has been submitted successfully!']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}