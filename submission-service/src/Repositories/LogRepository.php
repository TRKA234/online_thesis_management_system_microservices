<?php

namespace App\Repositories;

use App\Database\Database;
use PDO;

class LogRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function createLog(
        int $submissionId,
        ?int $milestoneId,
        string $action,
        ?string $oldStatus,
        ?string $newStatus,
        string $changedBy,
        ?string $notes = null
    ): int {
        $stmt = $this->db->prepare("
            INSERT INTO submission_logs 
            (submission_id, milestone_id, action, old_status, new_status, changed_by, notes)
            VALUES (:submission_id, :milestone_id, :action, :old_status, :new_status, :changed_by, :notes)
        ");

        $stmt->execute([
            ':submission_id' => $submissionId,
            ':milestone_id' => $milestoneId,
            ':action' => $action,
            ':old_status' => $oldStatus,
            ':new_status' => $newStatus,
            ':changed_by' => $changedBy,
            ':notes' => $notes,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function getLogsBySubmissionId(int $submissionId): array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM submission_logs 
            WHERE submission_id = :submission_id 
            ORDER BY changed_at DESC
        ");
        $stmt->execute([':submission_id' => $submissionId]);
        return $stmt->fetchAll();
    }
}

