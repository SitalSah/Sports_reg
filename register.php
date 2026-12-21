<?php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$age = filter_var($_POST['age'] ?? '', FILTER_VALIDATE_INT);
$gender = trim($_POST['gender'] ?? '');
$sport = trim($_POST['sport'] ?? '');

$allowedGenders = ['Male', 'Female', 'Other', 'Prefer not to say'];
$allowedSports = ['Football', 'Basketball', 'Cricket', 'Badminton', 'Tennis', 'Volleyball', 'KhoKho', 'Kabaddi'];

if (
    $name === '' || $email === '' || $phone === '' ||
    !$age || $age < 1 || $age > 120 ||
    !in_array($gender, $allowedGenders, true) ||
    !in_array($sport, $allowedSports, true)
) {
    http_response_code(400);
    echo json_encode(['message' => 'Please provide valid details in every field.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['message' => 'Please enter a valid email address.']);
    exit;
}

try {
    $statement = $pdo->prepare(
        'INSERT INTO registrations (name, email, phone, age, gender, sport) VALUES (?, ?, ?, ?, ?, ?)'
    );
    $statement->execute([$name, $email, $phone, $age, $gender, $sport]);
    echo json_encode(['message' => 'Registration submitted successfully!']);
} catch (PDOException $error) {
    http_response_code(500);
    echo json_encode(['message' => 'Could not save the registration. Please try again.']);
}