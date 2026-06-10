<?php

namespace App\Http\Controllers;

use App\DTOs\AcessoDTO;
use App\DTOs\LinkDTO;
use App\Http\Requests\StoreLinkRequest;
use App\Models\Link;
use App\Services\AcessoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LinkController extends Controller
{
    public function __construct(protected AcessoService $acessoService)
    {}

    public function redirect(string $link_hash): RedirectResponse
    {
        $link = Link::where('url_short', $link_hash)->first();
        if (!$link || !$link->active) {
            abort(404);
        }

        $dto = AcessoDTO::fromData([
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'link_id' => $link->id,
        ]);

        $this->acessoService->increment($dto);

        return redirect()->away($link->url_full);
    }
}
