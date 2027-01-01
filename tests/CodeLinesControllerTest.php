<?php

declare(strict_types=1);

namespace Tests;

use App\Content;
use FilesystemIterator;
use PHPUnit\Framework\Attributes\Test;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * @internal
 */
final class CodeLinesControllerTest extends IntegrationTestCase
{
    #[Test]
    public function renders_line_numbers_and_highlighted_lines(): void
    {
        $this->http
            ->get('/code-lines')
            ->assertOk()
            ->assertSee('<pre title="src/Invoice.php" class="line-numbers" data-line-start="40" data-highlight="3,6-7"')
            ->assertSee('<span class="hl-gutter">40</span>')
            ->assertSee('<span class="hl-line-highlighted"')
            ->assertSee('<pre data-highlight="2"')
            ->assertSee('<span class="hl-gutter">1</span>');
    }

    #[Test]
    public function numbered_examples_do_not_start_or_end_with_a_blank_line(): void
    {
        $found = 0;
        $blank = [];
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(Content::ROOT, FilesystemIterator::SKIP_DOTS)) as $file) {
            $matches = [];
            preg_match_all('/^\{[^\n]*\.line-numbers[^\n]*\}\n(`{3,})[^\n]*\n(.*?)^\1`*$/ms', (string) file_get_contents((string) $file), $matches);
            foreach ($matches[2] as $code) {
                $found++;
                // tempest/highlight drops these lines before it counts, which shifts every number.
                if (str_starts_with($code, "\n") || str_ends_with($code, "\n\n")) {
                    $blank[] = (string) $file;
                }
            }
        }

        $this->assertGreaterThan(0, $found);
        $this->assertSame([], $blank);
    }
}
