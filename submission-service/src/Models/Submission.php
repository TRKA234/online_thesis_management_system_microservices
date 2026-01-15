<?php

namespace App\Models;

class Submission
{
    public int $id;
    public string $ticket_number;
    public string $student_id;
    public string $title;
    public string $status;
    public string $created_at;
    public string $updated_at;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? 0;
        $this->ticket_number = $data['ticket_number'] ?? '';
        $this->student_id = $data['student_id'] ?? '';
        $this->title = $data['title'] ?? '';
        $this->status = $data['status'] ?? 'DRAFT';
        $this->created_at = $data['created_at'] ?? '';
        $this->updated_at = $data['updated_at'] ?? '';
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'ticket_number' => $this->ticket_number,
            'student_id' => $this->student_id,
            'title' => $this->title,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
