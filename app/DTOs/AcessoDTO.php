<?php

namespace App\DTOs;

class AcessoDTO
{
    public function __construct(
        public string $user_agent,
        public string $ip,
        public int $link_id,
    )
    {}

    public static function fromData(array $data): self
    {
        return new self(
            user_agent: $data['user_agent'],
            ip: $data['ip'],
            link_id: $data['link_id']
        );
    }

    public function toArray(): array
    {
        return [
            'user_agent' => $this->user_agent,
            'ip' => $this->ip,
            'link_id' => $this->link_id,
        ];
    }
}
