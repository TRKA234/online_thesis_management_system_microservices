<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Database\Database;
use App\Controllers\SubmissionController;

// Load environment variables (with fallback to system env)
try {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/..');
    $dotenv->load();
} catch (\Exception $e) {
    // If .env file doesn't exist, use environment variables from docker-compose
    // This is fine in Docker environment
}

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

// Debug logging (can be removed in production)
error_log("Submission Service - Method: $requestMethod, Path: $path, Body: $requestBody");

// Route handling
$controller = new SubmissionController();

// Health check
if ($path === '/health' || $path === '/health/') {
    http_response_code(200);
    echo json_encode(['status' => 'ok']);
    exit;
}

// Web UI route
if ($path === '/web' || $path === '/web/') {
    header('Content-Type: text/html');
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Submission Service - Thesis Management</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 20px;
                background-color: #f5f5f5;
            }

            .container {
                max-width: 1200px;
                margin: 0 auto;
                background: white;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            h1 {
                color: #333;
                text-align: center;
            }

            .section {
                margin-bottom: 30px;
            }

            .section h2 {
                color: #555;
                border-bottom: 2px solid #007bff;
                padding-bottom: 5px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 10px;
            }

            th,
            td {
                padding: 12px;
                text-align: left;
                border-bottom: 1px solid #ddd;
            }

            th {
                background-color: #007bff;
                color: white;
            }

            tr:hover {
                background-color: #f8f9fa;
            }

            .status {
                padding: 4px 8px;
                border-radius: 4px;
                font-size: 0.9em;
            }

            .status.pending {
                background-color: #ffc107;
                color: #212529;
            }

            .status.approved {
                background-color: #28a745;
                color: white;
            }

            .status.rejected {
                background-color: #dc3545;
                color: white;
            }

            .status.submitted {
                background-color: #17a2b8;
                color: white;
            }

            .refresh-btn {
                background-color: #007bff;
                color: white;
                padding: 10px 20px;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                margin-bottom: 20px;
            }

            .refresh-btn:hover {
                background-color: #0056b3;
            }
        </style>
    </head>

    <body>
        <div class="container">
            <h1>📄 Submission Service Dashboard</h1>
            <button class="refresh-btn" onclick="loadData()">🔄 Refresh Data</button>

            <div class="section">
                <h2>📋 Submissions</h2>
                <table id="submissionsTable">
                    <thead>
                        <tr>
                            <th>Ticket Number</th>
                            <th>Title</th>
                            <th>Student Name</th>
                            <th>Status</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody id="submissionsBody">
                        <tr>
                            <td colspan="5">Loading...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="section">
                <h2>🎯 Milestones</h2>
                <table id="milestonesTable">
                    <thead>
                        <tr>
                            <th>Submission Ticket</th>
                            <th>Milestone #</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Due Date</th>
                        </tr>
                    </thead>
                    <tbody id="milestonesBody">
                        <tr>
                            <td colspan="6">Loading...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <script>
            async function loadData() {
                try {
                    const response = await fetch('/api/submissions/web/data');
                    const data = await response.json();

                    // Load submissions
                    const submissionsBody = document.getElementById('submissionsBody');
                    submissionsBody.innerHTML = data.submissions.map(sub => `
                        <tr>
                            <td>${sub.ticket_number}</td>
                            <td>${sub.title}</td>
                            <td>${sub.student_name}</td>
                            <td><span class="status ${sub.status.toLowerCase()}">${sub.status}</span></td>
                            <td>${new Date(sub.created_at).toLocaleString()}</td>
                        </tr>
                    `).join('');

                    // Load milestones
                    const milestonesBody = document.getElementById('milestonesBody');
                    milestonesBody.innerHTML = data.milestones.map(ms => `
                        <tr>
                            <td>${ms.submission_ticket_number}</td>
                            <td>${ms.milestone_number}</td>
                            <td>${ms.title}</td>
                            <td>${ms.description || 'N/A'}</td>
                            <td><span class="status ${ms.status.toLowerCase()}">${ms.status}</span></td>
                            <td>${ms.due_date ? new Date(ms.due_date).toLocaleDateString() : 'N/A'}</td>
                        </tr>
                    `).join('');

                } catch (error) {
                    console.error('Error loading data:', error);
                    document.getElementById('submissionsBody').innerHTML = '<tr><td colspan="5">Error loading data</td></tr>';
                    document.getElementById('milestonesBody').innerHTML = '<tr><td colspan="6">Error loading data</td></tr>';
                }
            }

            // Load data on page load
            loadData();
        </script>
    </body>

    </html>
<?php
    exit;
}

// API route for web data
if ($path === '/api/submissions/web/data' && $requestMethod === 'GET') {
    try {
        $submissionsResponse = $controller->getAllSubmissions();
        $submissions = $submissionsResponse['data'] ?? [];
        $milestonesResponse = $controller->getAllMilestones();
        $milestones = $milestonesResponse['data'] ?? $milestonesResponse;

        // Format submissions for web UI
        $formattedSubmissions = [];
        foreach ($submissions as $sub) {
            $formattedSubmissions[] = [
                'ticket_number' => $sub['ticket_number'] ?? '',
                'title' => $sub['title'] ?? '',
                'student_name' => $sub['student_id'] ?? 'Unknown',
                'status' => $sub['status'] ?? 'DRAFT',
                'created_at' => $sub['created_at'] ?? date('Y-m-d H:i:s'),
            ];
        }

        // Format milestones for web UI
        $formattedMilestones = [];
        foreach ($milestones as $ms) {
            $formattedMilestones[] = [
                'submission_ticket_number' => $ms['submission_ticket_number'] ?? '',
                'milestone_number' => $ms['milestone_number'] ?? 0,
                'title' => $ms['title'] ?? '',
                'description' => $ms['description'] ?? '',
                'status' => $ms['status'] ?? 'PENDING',
                'due_date' => $ms['due_date'] ?? null,
            ];
        }

        echo json_encode([
            'submissions' => $formattedSubmissions,
            'milestones' => $formattedMilestones
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch data: ' . $e->getMessage()]);
    }
    exit;
}

// API routes
if ($path === '/submissions' && $requestMethod === 'GET') {
    // Check if Authorization header exists - if yes, return only user's submissions
    $hasAuth = false;
    if (function_exists('getallheaders')) {
        $headers = getallheaders();
        $hasAuth = isset($headers['Authorization']) || isset($headers['authorization']);
    } else {
        // Fallback for environments without getallheaders()
        $hasAuth = isset($_SERVER['HTTP_AUTHORIZATION']) || isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION']);
    }
    
    if ($hasAuth) {
        // Return filtered submissions for logged-in user
        echo json_encode($controller->getMySubmissions());
    } else {
        // Return all submissions (for admin/kaprodi or public access)
        echo json_encode($controller->getAllSubmissions());
    }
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
    echo json_encode($controller->reviewMilestone(json_encode($data), $ticketNumber, $milestoneNumber));
} elseif (preg_match('#^/submissions/([^/]+)$#', $path, $matches) && $requestMethod === 'GET') {
    $ticketNumber = $matches[1];
    echo json_encode($controller->getSubmission($ticketNumber));
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Route not found']);
}
