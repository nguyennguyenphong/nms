<?php

namespace App\Modules\Admin\Application\DTOs\ExportTemplate;

class ExportTemplateDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly ?string $slug,
        public readonly string $type,
        public readonly ?string $description,
        public readonly string $html_content,
        public readonly ?string $css_content,
        public readonly array $variables,
        public readonly string $orientation,
        public readonly string $paper_size,
        public readonly bool $is_active,
        public readonly ?int $model_id,
        public readonly ?int $updated_by
    ) {}

    public static function forUpdate(array $data, int $id, ?int $userId): self
    {
        $variables = $data['variables'] ?? [];
        if (is_string($variables)) {
            $variables = json_decode($variables, true) ?? [];
        }

        $normalizeText = function (?string $val): ?string {
            if ($val === null) {
                return null;
            }
            $val = str_replace("\r\n", "\n", $val);

            return trim($val) === '' ? null : $val;
        };

        $htmlContent = str_replace("\r\n", "\n", (string) ($data['html_content'] ?? ''));

        return new self(
            id: $id,
            name: trim((string) ($data['name'] ?? '')),
            slug: isset($data['slug']) ? $normalizeText((string) $data['slug']) : null,
            type: (string) ($data['type'] ?? 'other'),
            description: isset($data['description']) ? $normalizeText((string) $data['description']) : null,
            html_content: $htmlContent,
            css_content: isset($data['css_content']) ? $normalizeText((string) $data['css_content']) : null,
            variables: $variables,
            orientation: (string) ($data['orientation'] ?? 'portrait'),
            paper_size: (string) ($data['paper_size'] ?? 'A4'),
            is_active: (bool) ($data['is_active'] ?? true),
            model_id: ! empty($data['model_id']) ? (int) $data['model_id'] : null,
            updated_by: $userId
        );
    }
}
