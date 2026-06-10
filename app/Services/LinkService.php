<?php

namespace App\Services;

use App\DTOs\LinkDTO;
use App\Models\Link;
use Random\Randomizer;

class LinkService
{
    public function list(int $perPage = 10, ?string $search = null)
    {
        $query = Link::query();

        if ($search) {
            $query->where('url_full', 'like', "%{$search}%");
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function create(LinkDTO $dto): Link
    {
        $data = $dto->toArray();

        $data['url_short'] = $this->makeHash();
        return Link::create($data);
    }

    public function update(Link $link, array $data): bool
    {
        return $link->update($data);
    }

    public function delete(Link $link): ?bool
    {
        return $link->delete();
    }

    private function makeHash(int $length = 10): string
    {
        $random = new Randomizer();
        $characters = '0123456789abcdefghijklmnopqrstuvwxyz';

        return $random->getBytesFromString($characters, $length);
    }
}
