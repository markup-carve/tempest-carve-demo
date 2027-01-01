<?php

declare(strict_types=1);

namespace Tests;

use Dom\Element;
use Dom\HTMLDocument;
use PHPUnit\Framework\Attributes\Test;
use Tempest\View\View;
use Tempest\View\ViewRenderer;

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
    public function the_legend_lists_exactly_the_classes_the_samples_use(): void
    {
        $body = $this->http->get('/highlight')->assertOk()->body;
        $this->assertInstanceOf(View::class, $body);
        $document = HTMLDocument::createFromString($this->container->get(ViewRenderer::class)->render($body), LIBXML_NOERROR);

        $this->assertSame(
            $this->tokenClasses($document, '.output-source code.language-carve span'),
            $this->tokenClasses($document, '.token-legend span'),
        );
    }

    /**
     * @return list<string>
     */
    private function tokenClasses(HTMLDocument $document, string $selector): array
    {
        $classes = [];
        foreach ($document->querySelectorAll($selector) as $span) {
            $classes[] = $span instanceof Element ? (string) $span->getAttribute('class') : '';
        }
        $classes = array_filter($classes, static fn (string $class): bool => str_starts_with($class, 'hl-') && $class !== 'hl-injection');
        $classes = array_values(array_unique($classes));
        sort($classes);

        return $classes;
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
