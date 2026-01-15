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
}
