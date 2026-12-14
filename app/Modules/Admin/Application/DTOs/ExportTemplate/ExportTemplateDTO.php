<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\DTOs\ExportTemplate;

use App\Modules\Admin\Application\DTOs\Shared\BaseDTO;

/**
 * Data transfer object for ExportTemplate operations.
 */
class ExportTemplateDTO extends BaseDTO
{
    /**
     * @param  array<int|string, mixed>  $variables
     */
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?string $slug,
        public readonly string $type,
        public readonly ?string $description,
        public readonly string $htmlContent,
        public readonly ?string $cssContent,
        public readonly array $variables,
        public readonly string $orientation,
        public readonly string $paperSize,
        public readonly bool $isActive,
        public readonly ?int $modelId,
        public readonly ?int $updatedBy
    ) {}

    /**
     * Build the DTO for the update workflow.
     *
     * @param  array<string, mixed>  $data
     */
    public static function forUpdate(array $data, int $id, ?int $userId): self
    {
        $variables = $data['variables'] ?? [];
        if (is_string($variables)) {
            $variables = json_decode($variables, true) ?? [];
        }

        $htmlContent = str_replace("\r\n", "\n", (string) ($data['html_content'] ?? ''));

        return new self(
            id: $id,
            name: trim((string) ($data['name'] ?? '')),
            slug: isset($data['slug']) ? self::normalizeMultilineText((string) $data['slug']) : null,
            type: (string) ($data['type'] ?? 'other'),
            description: isset($data['description']) ? self::normalizeMultilineText((string) $data['description']) : null,
            htmlContent: $htmlContent,
            cssContent: isset($data['css_content']) ? self::normalizeMultilineText((string) $data['css_content']) : null,
            variables: $variables,
            orientation: (string) ($data['orientation'] ?? 'portrait'),
            paperSize: (string) ($data['paper_size'] ?? 'A4'),
            isActive: self::parseBool($data['is_active'] ?? null, true),
            modelId: self::parsePositiveInt($data['model_id'] ?? null),
            updatedBy: $userId,
        );
    }

    private static function normalizeMultilineText(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = str_replace("\r\n", "\n", $value);

        return trim($normalized) === '' ? null : $normalized;
    }
}
