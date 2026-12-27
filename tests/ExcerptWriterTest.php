<?php

declare(strict_types=1);

namespace Tests;

use App\Carve\ExcerptWriter;
use MarkupCarve\Carve\Carve;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class ExcerptWriterTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function sources(): iterable
    {
        yield 'unused snippet definition' => ['{$x}: hidden' . "\n\nVisible.", 'Visible.'];
        yield 'snippet in its place' => ['{$x}: Fox' . "\n\n" . 'A {{ $x }} jumps.', 'A Fox jumps.'];
        yield 'list items' => ["- red\n- blue", '- red - blue'];
        yield 'table cells' => ['| 12 | 34 |', '12 | 34'];
        yield 'code block' => ["```php\necho 1;\n```", 'echo 1;'];
        yield 'long text' => [str_repeat('word ', 30), str_repeat('word ', 15) . 'word…'];
    }

    #[Test]
    #[DataProvider('sources')]
    public function shortens_the_plain_export(string $source, string $expected): void
    {
        $this->assertSame($expected, new ExcerptWriter()->write(Carve::parse($source)));
    }
}
