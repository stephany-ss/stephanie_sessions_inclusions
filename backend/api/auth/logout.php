<?php
/*
if (!defined('BASE_PATH')) {
  define('BASE_PATH', dirname(__DIR__, 3));
}

require_once BASE_PATH . '/backend/helpers/sessions.php';
require_once BASE_PATH . '/backend/helpers/helpers.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  respondError('Method not allowed', 405);
}

logoutUser();

jsonResponse([
  'success' => true,
  'message' => 'Logout successful'
]);
*/

$path = dirname(__DIR__, 3);
if (!defined('BASE_PATH')) {
  define('BASE_PATH', $path);
}

require_once BASE_PATH . '/backend/helpers/sessions.php';
require_once BASE_PATH . '/backend/helpers/helpers.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
if ($method == 'POST') {
  logoutUser();
  $response = [
    'success' => true,
    'message' => 'Logout successful'
  ];
  jsonResponse($response);
} else {
  respondError('Method not allowed', 405);
}
