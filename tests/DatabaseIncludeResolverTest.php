<?php

declare(strict_types=1);

namespace Tests;

use App\ContentSnippetRepository;
use App\DatabaseIncludeResolver;
use MarkupCarve\Carve\Include\IncludeFailure;
use MarkupCarve\Carve\Include\IncludeRequest;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class DatabaseIncludeResolverTest extends TestCase
{
    private DatabaseIncludeResolver $resolver;

    protected function setUp(): void
    {
        $this->resolver = new DatabaseIncludeResolver(new ContentSnippetRepository());
    }

    #[Test]
    public function resolvesRootedAndRelativeSnippets(): void
    {
        $rooted = $this->resolver->resolve(new IncludeRequest('/handbook/overview', 1000));
        $relative = $this->resolver->resolve(new IncludeRequest('details', 1000, from: 'db:handbook/overview'));

        self::assertSame('db:handbook/overview', $rooted->id);
        self::assertStringContainsString('= Database chapter', $rooted->text ?? '');
        self::assertSame('db:handbook/details', $relative->id);
    }

    #[Test]
    public function normalizesPathsAndRejectsEscapes(): void
    {
        $normalized = $this->resolver->resolve(new IncludeRequest('./details', 1000, from: 'db:handbook/overview'));
        $escaped = $this->resolver->resolve(new IncludeRequest('../../outside', 1000, from: 'db:handbook/overview'));

        self::assertSame('db:handbook/details', $normalized->id);
        self::assertSame(IncludeFailure::OutsideRoot, $escaped->failure);
        self::assertSame(IncludeFailure::NotFound, $this->resolver->resolve(new IncludeRequest('/missing', 1000))->failure);
    }

    #[Test]
    public function exposesAStableCacheScope(): void
    {
        self::assertSame(
            $this->resolver->includeCacheKey([]),
            $this->resolver->includeCacheKey([['target' => 'db:handbook/overview', 'resolved' => true]]),
        );
    }
}
