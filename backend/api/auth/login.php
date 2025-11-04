<?php

if (!defined('BASE_PATH')) {
  $path = dirname(__DIR__, 3);
  define('BASE_PATH', $path);
}

require_once BASE_PATH . '/backend/helpers/sessions.php';
require_once BASE_PATH . '/backend/helpers/helpers.php';
require_once BASE_PATH . '/backend/db.php';
require_once BASE_PATH . '/backend/models/User.php';
require_once BASE_PATH . '/backend/models/Cart.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'POST') {
  respondError('Method not allowed', 405);
}

$data = getJsonInput();

if (!isset($data['email']) || !isset($data['password'])) {
  respondError('Email and password are required');
}

$email = trim($data['email']);
$password = $data['password'];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  respondError('Invalid email format');
}

try {
  $pdo = require BASE_PATH . '/backend/db.php';

  $user = User::verifyPassword($pdo, $email, $password);
  if (!$user) {
    respondError('Invalid email or password', 401);
  }

  $userId = $user['id'];
  $userEmail = $user['email'];
  $firstName = $user['first_name'];
  $lastName = $user['last_name'];

  loginUser($userId, $userEmail, $firstName, $lastName);

  $cartId = Cart::getActiveCart($pdo, $userId);
  $cartCount = Cart::getItemCount($pdo, $cartId);

  $response = [
    'success' => true,
    'message' => 'Login successful',
    'user' => [
      'id' => $userId,
      'email' => $userEmail,
      'first_name' => $firstName,
      'last_name' => $lastName,
      'full_name' => $firstName . ' ' . $lastName
    ],
    'cart_count' => $cartCount
  ];

  jsonResponse($response);
} catch (Exception $error) {
  respondError('Login failed: ' . $error->getMessage(), 500);
}
