<?php

namespace App\Modules\Admin\Presentation\ViewModels\VolunteerAssignment;

class VolunteerAssignmentViewModel
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?int $team_id,
        public readonly ?int $event_id,
        public readonly ?int $buddhist_id,
        public readonly ?string $task_description,
        public readonly ?string $shift_start,
        public readonly ?string $shift_end,
        public readonly ?string $status,
        public readonly ?string $deleted_at,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
        public readonly ?int $created_by,
        public readonly ?int $updated_by,
        public readonly ?string $created_name,
        public readonly ?string $updated_name,
    ) {}

    public static function fromEntity($entity): self
    {
        return new self(
            id: $entity->getId(),
            team_id: $entity->getTeamId(),
            event_id: $entity->getEventId(),
            buddhist_id: $entity->getBuddhistId(),
            task_description: $entity->getTaskDescription(),
            shift_start: $entity->getShiftStart()?->toDateTimeString(),
            shift_end: $entity->getShiftEnd()?->toDateTimeString(),
            status: $entity->getStatus(),
            deleted_at: $entity->getDeletedAt()?->toDateTimeString(),
            created_at: $entity->getCreatedAt()?->toDateTimeString(),
            updated_at: $entity->getUpdatedAt()?->toDateTimeString(),
            created_by: $entity->getCreatedBy(),
            updated_by: $entity->getUpdatedBy(),
            created_name: $entity->getCreatedName(),
            updated_name: $entity->getUpdatedName(),
        );
    }
}
