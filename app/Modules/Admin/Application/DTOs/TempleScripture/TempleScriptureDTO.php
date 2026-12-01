<?php

namespace App\Modules\Admin\Application\DTOs\TempleScripture;

/** Data transfer object for TempleScripture operations. */
class TempleScriptureDTO
{
    public function __construct(
        public readonly int $category_id,
        public readonly string $title,
        public readonly ?string $slug,
        public readonly ?string $author,
        public readonly ?string $translator,
        public readonly string $summary,
        public readonly ?string $content,
        public readonly ?string $pdf_url,
        public readonly ?int $pdf_file_size,
        public readonly ?int $pdf_page_count,
        public readonly ?string $epub_url,
        public readonly ?string $cover_image,
        public readonly bool $is_featured,
        public readonly bool $is_public,
        public readonly ?bool $is_downloaded,
        public readonly ?int $updated_by,
        public readonly ?int $created_by = null,
        public readonly ?string $category_name = null,
        public readonly ?int $id = null,
        public readonly ?int $version = null,
        private readonly string $operation = 'create'
    ) {}

    /** Build the DTO for the create workflow. */
    public static function forCreate(array $data, ?int $userId): self
    {
        return new self(
            category_id: (int) $data['category_id'],
            title: (string) $data['title'],
            slug: isset($data['slug']) && trim((string) $data['slug']) !== '' ? (string) $data['slug'] : null,
            author: $data['author'] ?? null,
            translator: $data['translator'] ?? null,
            summary: (string) ($data['summary'] ?? ''),
            content: $data['content'] ?? null,
            pdf_url: $data['pdf_url'] ?? null,
            pdf_file_size: ! empty($data['pdf_file_size']) ? (int) $data['pdf_file_size'] : null,
            pdf_page_count: ! empty($data['pdf_page_count']) ? (int) $data['pdf_page_count'] : null,
            epub_url: $data['epub_url'] ?? null,
            cover_image: $data['cover_image'] ?? null,
            is_featured: isset($data['is_featured']) ? (bool) $data['is_featured'] : false,
            is_public: isset($data['is_public']) ? (bool) $data['is_public'] : true,
            is_downloaded: isset($data['is_downloaded']) ? (bool) $data['is_downloaded'] : null,
            created_by: $userId,
            updated_by: $userId,
            category_name: $data['category_name'] ?? null,
            id: null, operation: 'create');
    }

    /** Build the DTO for the update workflow. */
    public static function forUpdate(array $data, int $id, ?int $userId): self
    {
        return new self(
            id: $id,
            category_id: (int) $data['category_id'],
            title: (string) $data['title'],
            slug: isset($data['slug']) && trim((string) $data['slug']) !== '' ? (string) $data['slug'] : null,
            author: $data['author'] ?? null,
            translator: $data['translator'] ?? null,
            summary: (string) ($data['summary'] ?? ''),
            content: $data['content'] ?? null,
            pdf_url: $data['pdf_url'] ?? null,
            pdf_file_size: ! empty($data['pdf_file_size']) ? (int) $data['pdf_file_size'] : null,
            pdf_page_count: ! empty($data['pdf_page_count']) ? (int) $data['pdf_page_count'] : null,
            epub_url: $data['epub_url'] ?? null,
            cover_image: $data['cover_image'] ?? null,
            is_featured: isset($data['is_featured']) ? (bool) $data['is_featured'] : false,
            is_public: isset($data['is_public']) ? (bool) $data['is_public'] : true,
            is_downloaded: isset($data['is_downloaded']) ? (bool) $data['is_downloaded'] : null,
            version: (int) ($data['version'] ?? 1),
            updated_by: $userId,
            category_name: $data['category_name'] ?? null, operation: 'update');
    }

    public function toArray(): array
    {
        return [
            'category_id' => $this->category_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'author' => $this->author,
            'translator' => $this->translator,
            'summary' => $this->summary,
            'content' => $this->content,
            'pdf_url' => $this->pdf_url,
            'pdf_file_size' => $this->pdf_file_size,
            'pdf_page_count' => $this->pdf_page_count,
            'epub_url' => $this->epub_url,
            'cover_image' => $this->cover_image,
            'is_featured' => $this->is_featured,
            'is_public' => $this->is_public,
            'is_downloaded' => $this->is_downloaded,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'category_name' => $this->category_name,
        ];
    }
}
