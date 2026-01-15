<?php

namespace App\Services;

use App\Models\Milestone;
use App\Models\Submission;
use App\Repositories\LogRepository;
use App\Repositories\MilestoneRepository;
use App\Repositories\SubmissionRepository;

class SubmissionService
{
    private SubmissionRepository $submissionRepo;
    private MilestoneRepository $milestoneRepo;
    private LogRepository $logRepo;

    public function __construct()
    {
        $this->submissionRepo = new SubmissionRepository();
        $this->milestoneRepo = new MilestoneRepository();
        $this->logRepo = new LogRepository();
    }

    public function createSubmission(string $studentId, string $title): Submission
    {
        $ticketNumber = $this->submissionRepo->getNextTicketNumber();

        $submission = new Submission([
            'ticket_number' => $ticketNumber,
            'student_id' => $studentId,
            'title' => $title,
            'status' => 'DRAFT',
        ]);

        $submissionId = $this->submissionRepo->create($submission);
        $submission->id = $submissionId;

        // Create initial milestones
        for ($i = 1; $i <= 5; $i++) {
            $milestone = new Milestone([
                'submission_id' => $submissionId,
                'milestone_number' => $i,
                'status' => 'PENDING',
                'content' => null,
            ]);
            $this->milestoneRepo->create($milestone);
        }

        // Log creation
        $this->logRepo->createLog(
            $submissionId,
            null,
            'SUBMISSION_CREATED',
            null,
            'DRAFT',
            $studentId,
            "Submission created with ticket number: {$ticketNumber}"
        );

        return $submission;
    }

    public function updateMilestone(
        int $submissionId,
        int $milestoneNumber,
        string $content,
        string $userId
    ): bool {
        $submission = $this->submissionRepo->findById($submissionId);
        if (!$submission) {
            throw new \RuntimeException("Submission not found");
        }

        // Check if milestone can be updated
        if (!$this->milestoneRepo->canUpdateMilestone($submissionId, $milestoneNumber)) {
            throw new \RuntimeException(
                "Cannot update milestone {$milestoneNumber}. Previous milestone must be ACC."
            );
        }

        $milestone = $this->milestoneRepo->findBySubmissionAndNumber($submissionId, $milestoneNumber);
        if (!$milestone) {
            throw new \RuntimeException("Milestone not found");
        }

        $oldStatus = $milestone->status;
        $success = $this->milestoneRepo->updateContent($milestone->id, $content);

        if ($success) {
            // Log the update
            $this->logRepo->createLog(
                $submissionId,
                $milestone->id,
                'MILESTONE_UPDATED',
                $oldStatus,
                'SUBMITTED',
                $userId,
                "Milestone {$milestoneNumber} content updated"
            );
        }

        return $success;
    }

    public function reviewMilestone(
        int $submissionId,
        int $milestoneNumber,
        string $status,
        string $reviewerId,
        ?string $notes = null
    ): bool {
        $milestone = $this->milestoneRepo->findBySubmissionAndNumber($submissionId, $milestoneNumber);
        if (!$milestone) {
            throw new \RuntimeException("Milestone not found");
        }

        $oldStatus = $milestone->status;
        $success = $this->milestoneRepo->updateStatus($milestone->id, $status);

        if ($success) {
            // Log the review
            $this->logRepo->createLog(
                $submissionId,
                $milestone->id,
                'MILESTONE_REVIEWED',
                $oldStatus,
                $status,
                $reviewerId,
                $notes
            );
        }

        return $success;
    }

    public function getSubmissionWithMilestones(string $ticketNumber): ?array
    {
        $submission = $this->submissionRepo->findByTicketNumber($ticketNumber);
        if (!$submission) {
            return null;
        }

        $milestones = $this->milestoneRepo->findBySubmissionId($submission->id);
        $logs = $this->logRepo->getLogsBySubmissionId($submission->id);

        return [
            'submission' => $submission->toArray(),
            'milestones' => array_map(fn($m) => $m->toArray(), $milestones),
            'logs' => $logs,
        ];
    }

    public function getAllSubmissionsWithMilestones(): array
    {
        $submissions = $this->submissionRepo->findAll();
        $result = [];

        foreach ($submissions as $submission) {
            $milestones = $this->milestoneRepo->findBySubmissionId($submission->id);
            $result[] = [
                'id' => $submission->id,
                'ticket_number' => $submission->ticket_number,
                'student_id' => $submission->student_id,
                'title' => $submission->title,
                'status' => $submission->status,
                'milestones' => array_map(fn($m) => $m->toArray(), $milestones),
                'created_at' => $submission->created_at,
                'updated_at' => $submission->updated_at,
            ];
        }

        return $result;
    }

    public function getAllMilestones(): array
    {
        $milestones = $this->milestoneRepo->findAll();
        return array_map(fn($m) => $m->toArray(), $milestones);
    }

    public function getSubmissionsByStudentId(string $studentId): array
    {
        $submissions = $this->submissionRepo->findByStudentId($studentId);
        $result = [];

        foreach ($submissions as $submission) {
            $milestones = $this->milestoneRepo->findBySubmissionId($submission->id);
            $result[] = [
                'id' => $submission->id,
                'ticket_number' => $submission->ticket_number,
                'student_id' => $submission->student_id,
                'title' => $submission->title,
                'status' => $submission->status,
                'milestones' => array_map(fn($m) => $m->toArray(), $milestones),
                'created_at' => $submission->created_at,
                'updated_at' => $submission->updated_at,
            ];
        }

        return $result;
    }
}
