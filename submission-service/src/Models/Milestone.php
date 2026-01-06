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

    public function __construct(array $data = [])
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'submission_id' => $this->submission_id,
            'milestone_number' => $this->milestone_number,
            'status' => $this->status,
            'content' => $this->content,
            'submitted_at' => $this->submitted_at,
            'reviewed_at' => $this->reviewed_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

