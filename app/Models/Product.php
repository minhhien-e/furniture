<?php

require_once __DIR__ . '/../Core/BaseEntity.php';
require_once __DIR__ . '/../Core/Traits/HasName.php';
require_once __DIR__ . '/../Core/Traits/HasImage.php';
require_once __DIR__ . '/../Core/Traits/HasSlug.php';

class Product extends BaseEntity
{
    use HasName, HasImage, HasSlug;

    protected ?int $price;
    protected bool $isPricePublic;
    protected bool $isSale;
    protected int $salePercent;
    protected array $tags;
    protected string $categorySlug;
    protected bool $isFeatured;
    protected array $gallery;
    protected array $shortDescriptions;
    protected array $specs;
    protected array $detailSections;

    public function __construct(
        ?int $id = null,
        string $name = '',
        string $slug = '',
        string $image = '',
        ?int $price = null,
        bool $isPricePublic = false,
        bool $isSale = false,
        int $salePercent = 0,
        array $tags = [],
        string $categorySlug = 'phong-khach',
        bool $isFeatured = false,
        array $gallery = [],
        array $shortDescriptions = [],
        array $specs = [],
        array $detailSections = []
    ) {
        parent::__construct($id);
        $this->name = $name;
        $this->slug = $slug;
        $this->image = $image;
        $this->price = $price;
        $this->isPricePublic = $isPricePublic;
        $this->isSale = $isSale;
        $this->salePercent = max(0, min(100, $salePercent));
        $this->tags = $tags;
        $this->categorySlug = $categorySlug;
        $this->isFeatured = $isFeatured;
        $this->gallery = !empty($gallery) ? $gallery : ($image !== '' ? [$image] : []);
        $this->shortDescriptions = $shortDescriptions;
        $this->specs = $specs;
        $this->detailSections = $detailSections;
    }

    public function getCategorySlug(): string
    {
        return $this->categorySlug;
    }

    public function getPrice(): ?int
    {
        return $this->price;
    }

    public function isPricePublic(): bool
    {
        return $this->isPricePublic;
    }

    public function isSale(): bool
    {
        return $this->isSale && $this->salePercent > 0;
    }

    public function getSalePercent(): int
    {
        return $this->isSale() ? $this->salePercent : 0;
    }

    public function getSalePrice(): ?int
    {
        if ($this->price === null) {
            return null;
        }
        if (!$this->isSale()) {
            return $this->price;
        }

        return (int) round($this->price * (100 - $this->salePercent) / 100);
    }

    public function isFeatured(): bool
    {
        return $this->isFeatured;
    }

    public function getTags(): array
    {
        return $this->tags;
    }

    public function getFormattedPrice(): string
    {
        if (!$this->isPricePublic || $this->price === null) {
            return 'LIÊN HỆ';
        }

        return number_format($this->getSalePrice(), 0, ',', '.') . 'đ';
    }

    public function getFormattedOriginalPrice(): ?string
    {
        if (!$this->isPricePublic || $this->price === null || !$this->isSale()) {
            return null;
        }

        return number_format($this->price, 0, ',', '.') . 'đ';
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'image' => $this->image,
            'price' => $this->price,
            'sale_price' => $this->getSalePrice(),
            'is_price_public' => $this->isPricePublic,
            'formatted_price' => $this->getFormattedPrice(),
            'formatted_original_price' => $this->getFormattedOriginalPrice(),
            'is_sale' => $this->isSale(),
            'sale_percent' => $this->getSalePercent(),
            'discount_percent' => $this->getSalePercent(),
            'tags' => $this->tags,
            'category_slug' => $this->categorySlug,
            'is_featured' => $this->isFeatured,
            'gallery' => $this->gallery,
            'short_descriptions' => $this->shortDescriptions,
            'specs' => $this->specs,
            'detail_sections' => $this->detailSections,
        ];
    }
}
