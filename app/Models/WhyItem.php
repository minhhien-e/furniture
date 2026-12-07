<?php

require_once __DIR__ . '/../Core/BaseEntity.php';
require_once __DIR__ . '/../Core/Traits/HasDescription.php';

class WhyItem extends BaseEntity
{
    use HasDescription;

    protected string $number;
    protected string $title;

    public function __construct(
        ?int $id = null,
        string $number = '',
        string $title = '',
        string $description = ''
    ) {
        parent::__construct($id);
        $this->number = $number;
        $this->title = $title;
        $this->description = $description;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'number' => $this->number,
            'title' => $this->title,
            'description' => $this->description,
        ];
    }
}
