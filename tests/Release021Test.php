<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\Attributes\Test;

/**
 * @internal
 */
final class Release021Test extends IntegrationTestCase
{
    #[Test]
    public function highlightsCarveSourceWithTheReleasedHighlighter(): void
    {
        $this->http
            ->get('/code-lines')
            ->assertOk()
            ->assertSee('<code class="language-carve"><span class="hl-keyword">= Highlighted Carve</span>')
            ->assertSee('tempest-highlight-carve 0.2.1');
    }
}
