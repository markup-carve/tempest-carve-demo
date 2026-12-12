<?php

declare(strict_types=1);

namespace App;

use MarkupCarve\Carve\Include\IncludeFailure;
use MarkupCarve\Carve\Include\IncludeRequest;
use MarkupCarve\Carve\Include\IncludeResolver;
use MarkupCarve\Carve\Include\IncludeResponse;
use MarkupCarve\Tempest\IncludeCacheKeyProvider;

final readonly class DatabaseIncludeResolver implements IncludeResolver, IncludeCacheKeyProvider
{
    public function __construct(
        private ContentSnippetRepository $snippets,
    ) {}

    public function resolve(IncludeRequest $request): IncludeResponse
    {
        $slug = $this->resolveSlug($request->path, $request->from);
        if ($slug === null) {
            return new IncludeResponse(failure: IncludeFailure::OutsideRoot);
        }
        $snippet = $this->snippets->find($slug);

        return $snippet === null
            ? new IncludeResponse(failure: IncludeFailure::NotFound)
            : new IncludeResponse(text: $snippet['body'], id: 'db:' . $slug);
    }

    public function includeCacheKey(array $dependencies): string
    {
        return 'sqlite-demo:' . $this->snippets->revisionKey();
    }

    private function resolveSlug(string $path, ?string $includingPath): ?string
    {
        $rooted = str_starts_with($path, '/');
        $parent = '';
        if (! $rooted && $includingPath !== null) {
            $id = str_starts_with($includingPath, 'db:') ? substr($includingPath, 3) : $includingPath;
            $parent = dirname($id);
        }

        $segments = explode('/', ($rooted || $parent === '.' ? '' : $parent . '/') . ltrim($path, '/'));
        $normalized = [];
        foreach ($segments as $segment) {
            if ($segment === '' || $segment === '.') {
                continue;
            }
            if ($segment === '..') {
                if ($normalized === []) {
                    return null;
                }
                array_pop($normalized);
                continue;
            }
            $normalized[] = $segment;
        }

        return $normalized === [] ? null : implode('/', $normalized);
    }
}
