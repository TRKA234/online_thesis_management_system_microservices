<?php

namespace App\Repositories;

use App\Database\Database;
use App\Models\Milestone;
use PDO;

class MilestoneRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create(Milestone $milestone): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO submission_milestones (submission_id, milestone_number, status, content)
            VALUES (:submission_id, :milestone_number, :status, :content)
        ");

        $stmt->execute([
            ':submission_id' => $milestone->submission_id,
            ':milestone_number' => $milestone->milestone_number,
            ':status' => $milestone->status,
            ':content' => $milestone->content,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function findBySubmissionId(int $submissionId): array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM submission_milestones 
            WHERE submission_id = :submission_id 
            ORDER BY milestone_number ASC
        ");
        $stmt->execute([':submission_id' => $submissionId]);
        $results = $stmt->fetchAll();

        return array_map(fn($data) => new Milestone($data), $results);
    }

    public function findBySubmissionAndNumber(int $submissionId, int $milestoneNumber): ?Milestone
    {
        $stmt = $this->db->prepare("
            SELECT * FROM submission_milestones 
            WHERE submission_id = :submission_id AND milestone_number = :milestone_number
        ");
        $stmt->execute([
            ':submission_id' => $submissionId,
            ':milestone_number' => $milestoneNumber,
        ]);
        $data = $stmt->fetch();

        return $data ? new Milestone($data) : null;
    }

    public function updateStatus(int $id, string $status): bool
    {
        $reviewedAt = $status === 'ACC' ? date('Y-m-d H:i:s') : null;
        $stmt = $this->db->prepare("
            UPDATE submission_milestones 
            SET status = :status, reviewed_at = :reviewed_at 
            WHERE id = :id
        ");
        return $stmt->execute([
            ':status' => $status,
            ':reviewed_at' => $reviewedAt,
            ':id' => $id,
        ]);
    }

    public function updateContent(int $id, string $content, string $status = 'SUBMITTED'): bool
    {
        $submittedAt = date('Y-m-d H:i:s');
        $stmt = $this->db->prepare("
            UPDATE submission_milestones 
            SET content = :content, status = :status, submitted_at = :submitted_at 
            WHERE id = :id
        ");
        return $stmt->execute([
            ':content' => $content,
            ':status' => $status,
            ':submitted_at' => $submittedAt,
            ':id' => $id,
        ]);
    }

    public function findAll(): array
    {
        $stmt = $this->db->prepare("
            SELECT sm.*, s.ticket_number as submission_ticket_number
            FROM submission_milestones sm
            JOIN submissions s ON sm.submission_id = s.id
            ORDER BY sm.submission_id ASC, sm.milestone_number ASC
        ");
        $stmt->execute();
        $results = $stmt->fetchAll();

        return array_map(function ($data) {
            $milestone = new Milestone($data);
            $milestone->submission_ticket_number = $data['submission_ticket_number'];
            return $milestone;
        }, $results);
    }

    public function canUpdateMilestone(int $submissionId, int $milestoneNumber): bool
    {
        // Can always update milestone 1
        if ($milestoneNumber === 1) {
            return true;
        }

        // For milestone 2-5, previous milestone must be ACC
        $previousNumber = $milestoneNumber - 1;
        $previousMilestone = $this->findBySubmissionAndNumber($submissionId, $previousNumber);

        return $previousMilestone !== null && $previousMilestone->status === 'ACC';
    }
}
