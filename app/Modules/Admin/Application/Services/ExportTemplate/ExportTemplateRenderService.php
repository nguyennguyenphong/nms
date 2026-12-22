<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\ExportTemplate;

use App\Models\ExportTemplate;
use App\Modules\Admin\Domain\Exceptions\UnsafeExportTemplateException;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ExportTemplateRenderService
{
    public const UNSAFE_DIRECTIVE_PATTERN = '/@php\b|@inject\b|<\?php|<\?=/i';

    public function assertSafeTemplate(string $html): void
    {
        if (preg_match(self::UNSAFE_DIRECTIVE_PATTERN, $html) === 1) {
            throw UnsafeExportTemplateException::unsafeDirectiveDetected();
        }
    }

    /**
     * @param  string|array<int, string>  $keys
     */
    public function findActiveByKeys(string|array $keys): ?ExportTemplate
    {
        $candidates = $this->buildSlugCandidates(is_array($keys) ? $keys : [$keys]);

        if ($candidates === []) {
            return null;
        }

        return ExportTemplate::query()
            ->where('is_active', true)
            ->whereIn('slug', $candidates)
            ->whereRaw("TRIM(COALESCE(html_content, '')) <> ''")
            ->orderByRaw('CASE '.implode(' ', array_map(
                static fn (string $slug, int $index): string => 'WHEN slug = ? THEN '.$index,
                $candidates,
                array_keys($candidates),
            )).' ELSE '.count($candidates).' END', $candidates)
            ->first();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function renderTemplateRecord(ExportTemplate $template, array $data): string
    {
        $css = trim((string) ($template->css_content ?? ''));
        $styleBlock = $css !== '' ? '<style>'.$css.'</style>' : '';
        $htmlWithCss = $styleBlock.(string) $template->html_content;

        $this->assertSafeTemplate($htmlWithCss);

        return Blade::render($htmlWithCss, $data);
    }

    /**
     * Render HTML from active ExportTemplate record first, falling back to hardcoded Blade view.
     *
     * @param  string|array<int, string>  $templateKey
     * @param  array<string, mixed>  $data
     */
    public function renderHtml(string|array $templateKey, array $data, string $fallbackView): string
    {
        $template = $this->findActiveByKeys($templateKey);

        if ($template !== null) {
            try {
                return $this->renderTemplateRecord($template, $data);
            } catch (\Throwable $exception) {
                Log::warning(sprintf(
                    'ExportTemplateRenderService failed rendering DB template [%s] (id: %s). Error: %s. Falling back to [%s].',
                    implode(',', is_array($templateKey) ? $templateKey : [$templateKey]),
                    (string) $template->id,
                    $exception->getMessage(),
                    $fallbackView
                ));
            }
        }

        return view($fallbackView, $data)->render();
    }

    /**
     * @param  array<int, string>  $keys
     * @return array<int, string>
     */
    private function buildSlugCandidates(array $keys): array
    {
        $candidates = [];

        foreach ($keys as $key) {
            $trimmed = trim($key);
            if ($trimmed === '') {
                continue;
            }

            $candidates[] = Str::slug(str_replace('.', '-', $trimmed));
            $candidates[] = $trimmed;

            if (str_contains($trimmed, '.')) {
                $short = Str::afterLast($trimmed, '.');
                if ($short !== '') {
                    $candidates[] = Str::slug($short);
                }
            }
        }

        return array_values(array_unique(array_filter($candidates)));
    }
}
