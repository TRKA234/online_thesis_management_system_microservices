<?php

namespace App\Controllers;

use App\Services\SubmissionService;

class SubmissionController
{
    private SubmissionService $service;
    private \App\Repositories\SubmissionRepository $submissionRepo;

    public function __construct()
    {
        $this->service = new SubmissionService();
        $this->submissionRepo = new \App\Repositories\SubmissionRepository();
    }

    public function createSubmission($request): array
    {
        $data = json_decode($request, true);

        if (!isset($data['student_id']) || !isset($data['title'])) {
            http_response_code(400);
            return ['error' => 'student_id and title are required'];
        }

        try {
            $submission = $this->service->createSubmission($data['student_id'], $data['title']);
            http_response_code(201);
            return [
                'message' => 'Submission created successfully',
                'data' => $submission->toArray(),
            ];
        } catch (\Exception $e) {
            http_response_code(500);
            return ['error' => $e->getMessage()];
        }
    }

    public function updateMilestone($request, $ticketNumber = null, $milestoneNumber = null): array
    {
        $data = json_decode($request, true);

        // Support both direct call and route parameters
        $submissionId = $data['submission_id'] ?? null;
        $milestoneNum = $data['milestone_number'] ?? $milestoneNumber;

        // If ticket_number is provided, convert to ID
        if ($ticketNumber && !$submissionId) {
            $submission = $this->submissionRepo->findByTicketNumber($ticketNumber);
            if (!$submission) {
                http_response_code(404);
                return ['error' => 'Submission not found'];
            }
            $submissionId = $submission->id;
        }

        if (!$submissionId || !$milestoneNum || !isset($data['content'])) {
            http_response_code(400);
            return ['error' => 'submission_id (or ticket_number), milestone_number, and content are required'];
        }

        $userId = $data['user_id'] ?? 'system';

        try {
            $success = $this->service->updateMilestone(
                $submissionId,
                $milestoneNum,
                $data['content'],
                $userId
            );

            if ($success) {
                http_response_code(200);
                return ['message' => 'Milestone updated successfully'];
            } else {
                http_response_code(500);
                return ['error' => 'Failed to update milestone'];
            }
        } catch (\RuntimeException $e) {
            http_response_code(400);
            return ['error' => $e->getMessage()];
        } catch (\Exception $e) {
            http_response_code(500);
            return ['error' => $e->getMessage()];
        }
    }

    public function reviewMilestone($request, $ticketNumber = null, $milestoneNumber = null): array
    {
        $data = json_decode($request, true);

        // Support both direct call and route parameters
        $submissionId = $data['submission_id'] ?? null;
        $milestoneNum = $data['milestone_number'] ?? $milestoneNumber;

        // If ticket_number is provided, convert to ID
        if ($ticketNumber && !$submissionId) {
            $submission = $this->submissionRepo->findByTicketNumber($ticketNumber);
            if (!$submission) {
                http_response_code(404);
                return ['error' => 'Submission not found'];
            }
            $submissionId = $submission->id;
        }

        if (!$submissionId || !$milestoneNum || !isset($data['status'])) {
            http_response_code(400);
            return ['error' => 'submission_id (or ticket_number), milestone_number, and status are required'];
        }

        $reviewerId = $data['reviewer_id'] ?? 'system';
        $notes = $data['notes'] ?? null;

        try {
            $success = $this->service->reviewMilestone(
                $submissionId,
                $milestoneNum,
                $data['status'],
                $reviewerId,
                $notes
            );

            if ($success) {
                http_response_code(200);
                return ['message' => 'Milestone reviewed successfully'];
            } else {
                http_response_code(500);
                return ['error' => 'Failed to review milestone'];
            }
        } catch (\RuntimeException $e) {
            http_response_code(400);
            return ['error' => $e->getMessage()];
        } catch (\Exception $e) {
            http_response_code(500);
            return ['error' => $e->getMessage()];
        }
    }

    public function getSubmission(string $ticketNumber): array
    {
        try {
            $result = $this->service->getSubmissionWithMilestones($ticketNumber);

            if ($result === null) {
                http_response_code(404);
                return ['error' => 'Submission not found'];
            }

            http_response_code(200);
            return ['data' => $result];
        } catch (\Exception $e) {
            http_response_code(500);
            return ['error' => $e->getMessage()];
        }
    }

    public function getAllSubmissions(): array
    {
        try {
            $result = $this->service->getAllSubmissionsWithMilestones();
            http_response_code(200);
            return ['data' => $result];
        } catch (\Exception $e) {
            http_response_code(500);
            return ['error' => $e->getMessage()];
        }
    }

    public function getAllMilestones(): array
    {
        try {
            $milestones = $this->service->getAllMilestones();
            http_response_code(200);
            return $milestones;
        } catch (\Exception $e) {
            http_response_code(500);
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Get submissions for a specific student ID
     * Validates token and extracts student_id from token
     */
    public function getMySubmissions(?string $studentId = null): array
    {
        try {
            // If student_id is provided directly, use it
            // Otherwise, try to extract from Authorization header
            if ($studentId === null) {
                $studentId = $this->extractStudentIdFromToken();
            }

            if ($studentId === null) {
                http_response_code(401);
                return ['error' => 'Unauthorized: Student ID not found'];
            }

            $result = $this->service->getSubmissionsByStudentId($studentId);
            http_response_code(200);
            return ['data' => $result];
        } catch (\Exception $e) {
            http_response_code(500);
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Extract student_id from JWT token via Auth Service
     */
    private function extractStudentIdFromToken(): ?string
    {
        // Get Authorization header (compatible with all PHP environments)
        $authHeader = null;
        if (function_exists('getallheaders')) {
            $headers = getallheaders();
            $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? null;
        } else {
            // Fallback for environments without getallheaders()
            $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? null;
        }

        if (!$authHeader || !preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return null;
        }

        $token = $matches[1];
        $authServiceUrl = getenv('AUTH_SERVICE_URL') ?: 'http://auth-service:8081';

        // Validate token with Auth Service
        $ch = curl_init("{$authServiceUrl}/api/auth/validate-token");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['token' => $token]));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && $response) {
            $data = json_decode($response, true);
            if (isset($data['valid']) && $data['valid'] === true && isset($data['user']['id'])) {
                return $data['user']['id'];
            }
        }

        return null;
    }
}
