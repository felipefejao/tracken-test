<?php

namespace App\Services;

use App\DTOs\AcessoDTO;
use App\DTOs\LinkDTO;
use App\Models\Acesso;

class AcessoService
{
    public function count(int $id): Acesso
    {
        return Acesso::where('link_id', $id)->count()->count();
    }

    public function last(int $id): Acesso
    {
        $acesso = Acesso::where('link_id', $id)->latest()->first();
        return $acesso;
    }

    public function increment(AcessoDTO $dto): Acesso
    {
        $acesso = $dto->toArray();

        return Acesso::create([
           'ip' => $acesso['ip'],
           'user_agent' => $acesso['user_agent'],
           'link_id' => $acesso['link_id'],
        ]);
    }


}
