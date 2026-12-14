<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\ViewModels\VolunteerAssignment;

use App\Modules\Admin\Domain\Entities\VolunteerAssignment as VolunteerAssignmentEntity;
use App\Modules\Admin\Presentation\ViewModels\BaseViewModel;

class VolunteerAssignmentViewModel extends BaseViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly int $teamId,
        public readonly ?int $eventId,
        public readonly int $buddhistId,
        public readonly string $taskDescription,
        public readonly string $shiftStart,
        public readonly string $shiftEnd,
        public readonly string $status,
        public readonly ?string $deletedAt,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?int $createdBy,
        public readonly ?int $updatedBy,
        public readonly ?string $createdName,
        public readonly ?string $updatedName,
    ) {}

    public static function fromEntity(VolunteerAssignmentEntity $entity): self
    {
        return new self(
            id: $entity->getId(),
            teamId: $entity->getTeamId(),
            eventId: $entity->getEventId(),
            buddhistId: $entity->getBuddhistId(),
            taskDescription: $entity->getTaskDescription(),
            shiftStart: $entity->getShiftStart()?->toDateTimeString() ?? '',
            shiftEnd: $entity->getShiftEnd()?->toDateTimeString() ?? '',
            status: $entity->getStatus(),
            deletedAt: $entity->getDeletedAt()?->toDateTimeString(),
            createdAt: $entity->getCreatedAt()->toDateTimeString(),
            updatedAt: $entity->getUpdatedAt()->toDateTimeString(),
            createdBy: $entity->getCreatedBy(),
            updatedBy: $entity->getUpdatedBy(),
            createdName: $entity->getCreatedName(),
            updatedName: $entity->getUpdatedName(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'team_id' => $this->teamId,
            'event_id' => $this->eventId,
            'buddhist_id' => $this->buddhistId,
            'task_description' => $this->taskDescription,
            'shift_start' => self::formatNullableDatetime($this->shiftStart),
            'shift_end' => self::formatNullableDatetime($this->shiftEnd),
            'status' => $this->status,
            'deleted_at' => self::formatNullableDatetime($this->deletedAt),
            'created_at' => self::formatNullableDatetime($this->createdAt),
            'updated_at' => self::formatNullableDatetime($this->updatedAt),
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_name' => $this->createdName,
            'updated_name' => $this->updatedName,
        ];
    }
}
