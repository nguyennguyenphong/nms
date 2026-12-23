<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\VolunteerTeamMember;

use App\Helpers\DateTimeHelper;
use App\Models\VolunteerTeamMember;
use Illuminate\Database\Eloquent\Builder;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class VolunteerTeamMemberExcelExportService
{
    /**
     * @param  array{search: ?string, sort_by: string, sort_dir: string}  $filters
     */
    public function export(array $filters, ?int $teamId = null): BinaryFileResponse
    {
        $tempBase = tempnam(sys_get_temp_dir(), 'volunteer_members_');
        $filePath = ($tempBase !== false ? $tempBase : sys_get_temp_dir().'/volunteer_members_'.uniqid()).'.xlsx';
        if ($tempBase !== false && file_exists($tempBase)) {
            @unlink($tempBase);
        }

        $writer = new Writer;
        $writer->openToFile($filePath);
        $writer->addRow(Row::fromValues($this->headerRow()));

        $index = 1;
        foreach ($this->buildQuery($filters, $teamId)->cursor() as $member) {
            $writer->addRow(Row::fromValues($this->mapMemberRow($member, $index)));
            $index++;
        }

        $writer->close();

        $filename = 'volunteer-team-members-'.now()->format('Y-m-d-His').'.xlsx';

        return response()
            ->download($filePath, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend(true);
    }

    /**
     * @param  array{search: ?string, sort_by: string, sort_dir: string}  $filters
     * @return Builder<VolunteerTeamMember>
     */
    private function buildQuery(array $filters, ?int $teamId): Builder
    {
        $query = VolunteerTeamMember::query()
            ->with([
                'team:id,team_name',
                'buddhist:id,full_name,dharma_name,volunteer_skills',
            ])
            ->when($teamId !== null && $teamId > 0, static fn (Builder $q) => $q->where('team_id', $teamId));

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $sanitized = str_replace('%', '', mb_strtolower($search));
            $term = "%{$sanitized}%";
            $query->where(static function (Builder $q) use ($term): void {
                $q->whereHas('team', static fn (Builder $t) => $t->whereRaw('LOWER(team_name) like ?', [$term]))
                    ->orWhereHas('buddhist', static function (Builder $b) use ($term): void {
                        $b->whereRaw('LOWER(full_name) like ?', [$term])
                            ->orWhereRaw('LOWER(dharma_name) like ?', [$term]);
                    });
            });
        }

        return $query->orderBy($filters['sort_by'], $filters['sort_dir']);
    }

    /**
     * @return list<string>
     */
    private function headerRow(): array
    {
        return [
            trans('admin.table.index'),
            trans('admin.volunteerTeamMembers.team'),
            trans('admin.volunteerTeamMembers.buddhist'),
            trans('admin.volunteerTeamMembers.dharmaName'),
            trans('admin.volunteerTeamMembers.joinedAt'),
            trans('admin.volunteerTeamMembers.leftAt'),
            trans('admin.volunteerTeamMembers.isActive'),
            trans('admin.volunteerTeamMembers.skills'),
            trans('admin.table.createdAt'),
        ];
    }

    /**
     * @return list<int|string>
     */
    private function mapMemberRow(VolunteerTeamMember $member, int $index): array
    {
        return [
            $index,
            $this->sanitizeCell($member->team?->team_name ?? '—'),
            $this->sanitizeCell($member->buddhist?->full_name ?? '—'),
            $this->sanitizeCell($member->buddhist?->dharma_name ?? '—'),
            DateTimeHelper::formatDate($member->joined_at) ?? '—',
            DateTimeHelper::formatDate($member->left_at) ?? '—',
            $member->is_active ? trans('admin.volunteerTeamMembers.active') : trans('admin.volunteerTeamMembers.inactive'),
            $this->sanitizeCell($member->buddhist?->volunteer_skills ?? '—'),
            DateTimeHelper::formatDateTime($member->created_at) ?? '—',
        ];
    }

    private function sanitizeCell(?string $value): string
    {
        $text = (string) ($value ?? '');
        if ($text !== '' && preg_match('/^[=+\-@\t\r]/', $text) === 1) {
            return "'".$text;
        }

        return $text;
    }
}
