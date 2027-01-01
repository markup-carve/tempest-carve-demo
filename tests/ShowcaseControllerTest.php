<?php

declare(strict_types=1);

namespace Tests;

use MarkupCarve\Tempest\CarveRenderer;
use PHPUnit\Framework\Attributes\Test;
use Tempest\View\View;
use Tempest\View\ViewRenderer;

/**
 * @internal
 */
final class ShowcaseControllerTest extends IntegrationTestCase
{
    #[Test]
    public function index_is_reachable(): void
    {
        $this->http
            ->get('/')
            ->assertOk()
            ->assertSee('One source.')
            ->assertSee('Publishing profiles')
            ->assertSee('Authoring diagnostics')
            ->assertSee('data-copy-section-link')
            ->assertSee('Copy link to Compose documents from reusable sources')
            ->assertSee('Database-backed includes')
            ->assertSee('Nested database snippet')
            ->assertSee('Nested database snippet</h3>')
            ->assertSee('db:handbook/overview')
            ->assertSee('db:handbook/details')
            ->assertSee('0 warnings')
            ->assertSee('https://markup-carve.github.io/carve/')
            ->assertSee('https://github.com/markup-carve/tempest-carve')
            ->assertSee('data-source-line')
            ->assertSee('# Portable output')
            ->assertSee('L5:C1')
            ->assertNotSee('{{ $');
    }

    #[Test]
    public function index_shows_the_continuation_marker_and_a_csv_table(): void
    {
        $this->http
            ->get('/')
            ->assertOk()
            ->assertSee('<td>Plain text, ANSI</td>')
            ->assertNotSee('<p>+</p>');
    }

    #[Test]
    public function index_shows_braced_alignment_and_a_folded_comment_line(): void
    {
        $this->http
            ->get('/')
            ->assertOk()
            ->assertSee('<th scope="col" style="text-align: right;">Engines</th>')
            ->assertSee('<td style="text-align: center;">new</td>')
            ->assertSee("A comment line between two source lines\nkeeps them in one paragraph.</p>")
            ->assertNotSee('<p data-source-line="35">%%')
            ->assertNotSee('<td>={');
    }

    #[Test]
    public function index_shows_cell_spans_continuation_rows_and_a_tight_commented_list(): void
    {
        $this->http
            ->get('/')
            ->assertOk()
            ->assertSee('<th scope="col" style="text-align: left;">Feature</th>')
            ->assertSee('<td rowspan="2" style="text-align: center;">new</td>')
            ->assertSee('<td colspan="2" style="text-align: left;">Column spans across two columns</td>')
            ->assertSee('a cell note that continues on the next source line</td>')
            ->assertSee('<li>A comment line between two items</li>')
            ->assertNotSee('<td>^</td>');
    }

    #[Test]
    public function index_includes_a_csv_record_range_from_the_database(): void
    {
        $this->http
            ->get('/')
            ->assertOk()
            ->assertSee('db:handbook/targets.csv')
            ->assertSee('<td>Terminal colors</td>')
            ->assertNotSee('<td>Markdown</td>')
            ->assertNotSee('<td>0.1.2</td>');
    }

    #[Test]
    public function index_says_what_each_format_does_with_raw_html(): void
    {
        $carve = $this->container->get(CarveRenderer::class);
        $source = "```=html\n<b>x</b>\n```";

        $this->assertStringContainsString('&lt;b&gt;x&lt;/b&gt;', $carve->render($source));
        $this->assertStringNotContainsString('<b>x</b>', $carve->renderMarkdown($source));
        $this->assertSame("<b>x</b>\n", $carve->renderPlainText($source));
        $this->assertStringContainsString('<b>x</b>', $carve->renderAnsi($source));
        $this->http
            ->get('/')
            ->assertOk()
            ->assertSee('Raw HTML is escaped in HTML and Markdown, and kept as text in plain text and ANSI.');
    }

    #[Test]
    public function index_has_no_duplicate_ids(): void
    {
        $body = $this->http->get('/')->assertOk()->body;
        $this->assertInstanceOf(View::class, $body);
        $html = $this->container->get(ViewRenderer::class)->render($body);

        preg_match_all('/\sid="([^"]+)"/', $html, $matches);
        $this->assertSame([], array_values(array_diff_assoc($matches[1], array_unique($matches[1]))));
    }
}
