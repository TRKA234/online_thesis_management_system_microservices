<?php

namespace App\Repositories;

use App\Database\Database;
use App\Models\Submission;
use PDO;

class SubmissionRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create(Submission $submission): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO submissions (ticket_number, student_id, title, status)
            VALUES (:ticket_number, :student_id, :title, :status)
        ");

        $stmt->execute([
            ':ticket_number' => $submission->ticket_number,
            ':student_id' => $submission->student_id,
            ':title' => $submission->title,
            ':status' => $submission->status,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function findByTicketNumber(string $ticketNumber): ?Submission
    {
        $stmt = $this->db->prepare("SELECT * FROM submissions WHERE ticket_number = :ticket_number");
        $stmt->execute([':ticket_number' => $ticketNumber]);
        $data = $stmt->fetch();

        return $data ? new Submission($data) : null;
    }

    public function findByStudentId(string $studentId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM submissions WHERE student_id = :student_id ORDER BY created_at DESC");
        $stmt->execute([':student_id' => $studentId]);
        $results = $stmt->fetchAll();

        return array_map(fn($data) => new Submission($data), $results);
    }

    public function findById(int $id): ?Submission
    {
        $stmt = $this->db->prepare("SELECT * FROM submissions WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch();

        return $data ? new Submission($data) : null;
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE submissions SET status = :status WHERE id = :id");
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function getNextTicketNumber(): string
    {
        $year = date('Y');
        $stmt = $this->db->prepare("
            SELECT ticket_number FROM submissions 
            WHERE ticket_number LIKE :pattern 
            ORDER BY ticket_number DESC 
            LIMIT 1
        ");
        $pattern = "SKR/{$year}/%";
        $stmt->execute([':pattern' => $pattern]);
        $lastTicket = $stmt->fetchColumn();

        if ($lastTicket) {
            $parts = explode('/', $lastTicket);
            $lastNumber = (int) $parts[2];
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return sprintf('SKR/%s/%03d', $year, $nextNumber);
    }

    public function findAll(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM submissions ORDER BY created_at DESC");
        $stmt->execute();
        $results = $stmt->fetchAll();

        return array_map(fn($data) => new Submission($data), $results);
    }
}

