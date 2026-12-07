<?php

require_once __DIR__ . '/../Core/BaseEntity.php';
require_once __DIR__ . '/../Core/Traits/HasName.php';
require_once __DIR__ . '/../Core/Traits/HasImage.php';
require_once __DIR__ . '/../Core/Traits/HasDescription.php';
require_once __DIR__ . '/../Core/Traits/HasSlug.php';

class Category extends BaseEntity
{
    use HasName, HasImage, HasDescription, HasSlug;

    protected string $bannerImage;

    public function __construct(
        ?int $id = null,
        string $name = '',
        string $slug = '',
        string $image = '',
        string $description = '',
        string $bannerImage = ''
    ) {
        parent::__construct($id);
        $this->name = $name;
        $this->slug = $slug;
        $this->image = $image;
        $this->description = $description;
        $this->bannerImage = $bannerImage !== '' ? $bannerImage : $image;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'image' => $this->image,
            'description' => $this->description,
            'banner_image' => $this->bannerImage,
        ];
    }
}
