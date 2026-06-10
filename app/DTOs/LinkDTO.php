<?php

namespace App\DTOs;

class LinkDTO
{
    public function __construct(
        public string $url_full,
        public bool $active,
    ){}

    public function toArray(): array
    {
        return [
            'url_full' => $this->url_full,
            'active' => $this->active,
        ];
    }

    public static function fromData(array $data): self
    {
        return new self(
            url_full: $data['url_full'],
            active: $data['active'] ?? false
        );
    }
}
