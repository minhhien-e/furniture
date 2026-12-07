<?php

require_once __DIR__ . '/../Core/BaseEntity.php';
require_once __DIR__ . '/../Core/Traits/HasImage.php';
require_once __DIR__ . '/../Core/Traits/HasDescription.php';
require_once __DIR__ . '/../Core/Traits/HasSlug.php';

class News extends BaseEntity
{
    use HasImage, HasDescription, HasSlug;

    protected string $title;

    public function __construct(
        ?int $id = null,
        string $title = '',
        string $slug = '',
        string $image = '',
        string $description = ''
    ) {
        parent::__construct($id);
        $this->title = $title;
        $this->slug = $slug;
        $this->image = $image;
        $this->description = $description;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'image' => $this->image,
            'description' => $this->description,
        ];
    }
}
