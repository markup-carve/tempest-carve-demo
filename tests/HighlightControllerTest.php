<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\Attributes\Test;

/**
 * @internal
 */
final class HighlightControllerTest extends IntegrationTestCase
{
    #[Test]
    public function shows_highlighted_source_next_to_its_output(): void
    {
        $this->http
            ->get('/highlight')
            ->assertOk()
            ->assertSee('<span class="hl-keyword">= Carve 0.2</span>')
            ->assertSee('<span class="hl-generic">{_underline_}</span>')
            ->assertSee('<span class="hl-comment">::: tip</span>')
            ->assertSee('<span class="hl-variable">carve-php</span><span class="hl-operator">,</span>')
            ->assertSee('<span class="hl-value">[x]</span>')
            ->assertSee('<mark>highlight</mark>')
            ->assertSee('aria-current="page"');
    }

    #[Test]
    public function showcase_links_to_the_page(): void
    {
        $this->http
            ->get('/')
            ->assertOk()
            ->assertSee('class="link-card" href="highlight/"');
    }
}
