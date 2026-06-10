<?php

namespace App\Http\Controllers\api;

use App\DTOs\LinkDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLinkRequest;
use App\Models\Link;
use App\Services\LinkService;
use Illuminate\Http\Request;

class LinkController extends Controller
{
    public function __construct(protected LinkService $linkService)
    {}

    public function index(Request $request)
    {
        return response()->json($this->linkService->list(10, $request->query('search')));
    }

    public function store(StoreLinkRequest $request)
    {
        $validated = $request->validated();

        $dto = LinkDTO::fromData($validated);

        $link = $this->linkService->create($dto);

        return response()->json($link, 201);
    }

    public function show(Link $link)
    {
        return response()->json($link);
    }

    public function update(StoreLinkRequest $request, Link $link)
    {
        $validated = $request->validated();

        $this->linkService->update($link, $validated);

        return response()->json($link);
    }

    public function destroy(Link $link)
    {
        $this->linkService->delete($link);

        return response()->json(null, 204);
    }
}
