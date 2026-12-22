<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\Services\ExportTemplate;

use App\Models\ExportTemplate;
use App\Models\Model;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPDFInstance;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class DynamicPdfExportService
{
    public function __construct(
        private readonly ?ExportTemplateRenderService $renderService = null,
    ) {}

    /**
     * Render PDF dynamically from ExportTemplate DB record or fallback to Blade view.
     *
     * @param  string  $modelCode  Target model code or table name (e.g. 'temple_abbots')
     * @param  array<string, mixed>  $data  Data payload passed into the template/view
     * @param  string  $fallbackView  Fallback Blade view path (e.g. 'pages.admin.temple-abbot.pdf')
     */
    public function render(string $modelCode, array $data, string $fallbackView): DomPDFInstance
    {
        $template = $this->findActiveTemplate($modelCode);

        if ($template && ! empty(trim((string) $template->html_content))) {
            try {
                $renderer = $this->renderService ?? app(ExportTemplateRenderService::class);
                $renderedHtml = $renderer->renderTemplateRecord($template, $data);
                $renderedHtml = $this->ensureUtf8AndFontSupport($renderedHtml);

                return Pdf::loadHTML($renderedHtml)
                    ->setPaper(
                        $template->paper_size ?? 'A4',
                        $template->orientation ?? 'portrait'
                    );
            } catch (\Throwable $exception) {
                Log::warning(sprintf(
                    'DynamicPdfExportService failed rendering DB template for model [%s], template code [%s]. Error: %s. Falling back to view [%s].',
                    $modelCode,
                    $template->id ?? 'N/A',
                    $exception->getMessage(),
                    $fallbackView
                ));
            }
        }

        $fallbackHtml = view($fallbackView, $data)->render();
        $fallbackHtml = $this->ensureUtf8AndFontSupport($fallbackHtml);

        return Pdf::loadHTML($fallbackHtml);
    }

    /**
     * Ensure UTF-8 meta tag and Times New Roman font support for DomPDF Vietnamese rendering.
     */
    protected function ensureUtf8AndFontSupport(string $html): string
    {
        $timesFontPath = storage_path('fonts/times.ttf');
        $timesBdPath = storage_path('fonts/timesbd.ttf');
        $timesIPath = storage_path('fonts/timesi.ttf');
        $timesBiPath = storage_path('fonts/timesbi.ttf');

        $utf8Meta = '<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>';

        $fontCss = "
        <style>
            @font-face {
                font-family: 'Times New Roman';
                font-style: normal;
                font-weight: normal;
                src: url('{$timesFontPath}') format('truetype');
            }
            @font-face {
                font-family: 'Times New Roman';
                font-style: normal;
                font-weight: bold;
                src: url('{$timesBdPath}') format('truetype');
            }
            @font-face {
                font-family: 'Times New Roman';
                font-style: italic;
                font-weight: normal;
                src: url('{$timesIPath}') format('truetype');
            }
            @font-face {
                font-family: 'Times New Roman';
                font-style: italic;
                font-weight: bold;
                src: url('{$timesBiPath}') format('truetype');
            }
            body, table, td, th, div, p, span, h1, h2, h3, h4, h5, h6 {
                font-family: 'Times New Roman', 'DejaVu Serif', serif !important;
            }
        </style>";

        if (stripos($html, '<head>') !== false) {
            $inject = '';
            if (! str_contains($html, 'charset=')) {
                $inject .= $utf8Meta;
            }
            if (! str_contains($html, 'Times New Roman')) {
                $inject .= $fontCss;
            }
            if ($inject !== '') {
                $html = preg_replace('/<head>/i', '<head>'.$inject, $html, 1);
            }
        } else {
            $html = '<!DOCTYPE html><html><head>'.$utf8Meta.$fontCss.'</head><body>'.$html.'</body></html>';
        }

        return $html;
    }

    /**
     * Render PDF and trigger download response.
     *
     * @param  array<string, mixed>  $data
     */
    public function renderAndDownload(string $modelCode, array $data, string $fallbackView, string $filename): Response
    {
        $pdf = $this->render($modelCode, $data, $fallbackView);

        return $pdf->download($filename);
    }

    /**
     * Find active ExportTemplate associated with the model.
     */
    public function findActiveTemplate(string $modelCode): ?ExportTemplate
    {
        if (Schema::hasColumn('export_templates', 'model_type')) {
            $modelClass = str_starts_with($modelCode, 'App\\Models\\')
                ? $modelCode
                : Model::query()->where('table_name', $modelCode)->value('model_name');

            if (is_string($modelClass) && $modelClass !== '') {
                $byType = ExportTemplate::query()
                    ->where('model_type', $modelClass)
                    ->where('is_active', true)
                    ->first();

                if ($byType !== null) {
                    return $byType;
                }
            }
        }

        if (Schema::hasColumn('export_templates', 'model_id')) {
            $model = Model::query()
                ->when(
                    is_numeric($modelCode),
                    static fn ($query) => $query->where('id', (int) $modelCode)->orWhere('table_name', $modelCode),
                    static fn ($query) => $query->where('table_name', $modelCode)
                )
                ->first();

            if ($model !== null) {
                $byModel = ExportTemplate::query()
                    ->where('model_id', $model->id)
                    ->where('is_active', true)
                    ->first();

                if ($byModel !== null) {
                    return $byModel;
                }
            }
        }

        $renderer = $this->renderService ?? app(ExportTemplateRenderService::class);

        return $renderer->findActiveByKeys($modelCode);
    }
}
