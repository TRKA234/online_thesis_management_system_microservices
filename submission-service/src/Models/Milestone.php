<?php

namespace App\Models;

class Milestone
{
    public int $id;
    public int $submission_id;
    public int $milestone_number;
    public string $status;
    public ?string $content;
    public ?string $submitted_at;
    public ?string $reviewed_at;
    public string $created_at;
    public string $updated_at;
    public string $title;
    public string $description;
    public ?string $due_date;
    public string $submission_ticket_number;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? 0;
        $this->submission_id = $data['submission_id'] ?? 0;
        $this->milestone_number = $data['milestone_number'] ?? 0;
        $this->status = $data['status'] ?? 'PENDING';
        $this->content = $data['content'] ?? null;
        $this->submitted_at = $data['submitted_at'] ?? null;
        $this->reviewed_at = $data['reviewed_at'] ?? null;
        $this->created_at = $data['created_at'] ?? '';
        $this->updated_at = $data['updated_at'] ?? '';
        $this->title = $data['title'] ?? '';
        $this->description = $data['description'] ?? '';
        $this->due_date = $data['due_date'] ?? null;
        $this->submission_ticket_number = $data['submission_ticket_number'] ?? '';
    }

    public function toArray(): array
    {
        $titles = [
            1 => 'Proposal Submission',
            2 => 'Literature Review',
            3 => 'Methodology',
            4 => 'Results & Analysis',
            5 => 'Final Thesis'
        ];

        $descriptions = [
            1 => 'Submit thesis proposal with research objectives',
            2 => 'Complete literature review and related work',
            3 => 'Define research methodology and approach',
            4 => 'Present results and data analysis',
            5 => 'Submit final thesis document'
        ];

        return [
            'id' => $this->id,
            'submission_id' => $this->submission_id,
            'milestone_number' => $this->milestone_number,
            'title' => $titles[$this->milestone_number] ?? "Milestone {$this->milestone_number}",
            'description' => $descriptions[$this->milestone_number] ?? '',
            'status' => $this->status,
            'content' => $this->content,
            'submitted_at' => $this->submitted_at,
            'reviewed_at' => $this->reviewed_at,
            'due_date' => $this->due_date,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'submission_ticket_number' => $this->submission_ticket_number,
        ];
    }
}
