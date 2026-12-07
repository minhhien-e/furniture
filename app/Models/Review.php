<?php

require_once __DIR__ . '/../Core/BaseEntity.php';
require_once __DIR__ . '/../Core/Traits/HasName.php';
require_once __DIR__ . '/../Core/Traits/HasImage.php';

class Review extends BaseEntity
{
    use HasName, HasImage;

    protected string $content;
    protected int $rating;

    public function __construct(
        ?int $id = null,
        string $name = '',
        string $content = '',
        string $avatar = '',
        int $rating = 5
    ) {
        parent::__construct($id);
        $this->name = $name;
        $this->content = $content;
        $this->image = $avatar;
        $this->rating = max(1, min(5, $rating));
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getRating(): int
    {
        return $this->rating;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'content' => $this->content,
            'avatar' => $this->image,
            'rating' => $this->rating,
        ];
    }
}
