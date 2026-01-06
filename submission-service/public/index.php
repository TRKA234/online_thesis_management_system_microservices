<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Database\Database;
use App\Controllers\SubmissionController;

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Initialize database connection
try {
    Database::getInstance();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Set headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Get request URI and method
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];
$requestBody = file_get_contents('php://input');

// Remove query string
$path = parse_url($requestUri, PHP_URL_PATH);

// Route handling
$controller = new SubmissionController();

// Health check
if ($path === '/health' || $path === '/health/') {
    http_response_code(200);
    echo json_encode(['status' => 'ok']);
    exit;
}

// API routes
if ($path === '/submissions' && $requestMethod === 'GET') {
    echo json_encode($controller->getAllSubmissions());
} elseif ($path === '/submissions' && $requestMethod === 'POST') {
    echo json_encode($controller->createSubmission($requestBody));
} elseif (preg_match('#^/submissions/([^/]+)/milestones/(\d+)$#', $path, $matches) && $requestMethod === 'PUT') {
    $ticketNumber = $matches[1];
    $milestoneNumber = (int) $matches[2];
    $data = json_decode($requestBody, true);
    echo json_encode($controller->updateMilestone(json_encode($data), $ticketNumber, $milestoneNumber));
} elseif (preg_match('#^/submissions/([^/]+)/milestones/(\d+)/review$#', $path, $matches) && $requestMethod === 'POST') {
    $ticketNumber = $matches[1];
    $milestoneNumber = (int) $matches[2];
    $data = json_decode($requestBody, true);
    $data['submission_id'] = $ticketNumber;
    $data['milestone_number'] = $milestoneNumber;
    echo json_encode($controller->reviewMilestone(json_encode($data)));
} elseif (preg_match('#^/submissions/([^/]+)$#', $path, $matches) && $requestMethod === 'GET') {
    $ticketNumber = $matches[1];
    echo json_encode($controller->getSubmission($ticketNumber));
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Route not found']);
}

