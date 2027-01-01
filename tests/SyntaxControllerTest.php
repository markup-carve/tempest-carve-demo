<?php

declare(strict_types=1);

namespace Tests;

use MarkupCarve\Tempest\CarveRenderer;
use PHPUnit\Framework\Attributes\Test;

/**
 * @internal
 */
final class SyntaxControllerTest extends IntegrationTestCase
{
    #[Test]
    public function renders_the_late_carve_0_2_syntax(): void
    {
        $this->http
            ->get('/syntax')
            ->assertOk()
            ->assertSee('<p data-source-line="7">Carve 0.2.4 is out.</p>')
            ->assertSee('>0.2.4</p>')
            ->assertSee('<div class="ext-badge demo" data-source-line="17">New</div>')
            ->assertSee('<div class="ext-youtube" title="Demo" data-source-line="19">dQw4w9WgXcQ</div>')
            ->assertSee('<aside class="admonition note" aria-label="Note" data-source-line="41">')
            ->assertNotSee('audience: framework users</p>')
            ->assertSee('&quot;astVersion&quot;: &quot;3.0&quot;')
            ->assertSee('&quot;id&quot;: &quot;release-heading&quot;')
            ->assertSee('Code spans preserve the literal text <code>--&gt;</code>, <code>==&gt;</code>');
    }

    #[Test]
    public function formatting_keeps_attributes_on_a_fence_opener(): void
    {
        $carve = $this->container->get(CarveRenderer::class);

        $this->assertSame("{table}\n```csv\nA,B\nC,D\n```\n", $carve->format("```csv {table}\nA,B\nC,D\n```\n"));
    }
}
