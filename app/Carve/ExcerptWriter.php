<?php

declare(strict_types=1);

namespace App\Carve;

use MarkupCarve\Carve\Ast\Node\Document;
use MarkupCarve\Carve\Carve;
use MarkupCarve\Carve\Options;
use MarkupCarve\Carve\Output\OutputWriter;

/**
 * A host `text` writer: `renderPlainText()` then returns the engine's `plain` export, shortened to one line.
 */
final readonly class ExcerptWriter implements OutputWriter
{
    public function __construct(
        private int $limit = 80,
    ) {}

    public function target(): string
    {
        return 'text';
    }

    public function write(Document $tree, ?Options $options = null): string
    {
        $options ??= Options::defaults();
        // The plain export rejects the HTML-only options of the renderer.
        $plain = Carve::writeTo('plain', $tree, new Options(
            smartTypography: $options->smartTypography,
            urlPolicy: $options->urlPolicy,
        ));
        $text = trim((string) preg_replace('/\s+/u', ' ', $plain));

        return mb_strlen($text) > $this->limit ? rtrim(mb_substr($text, 0, $this->limit - 1)) . '…' : $text;
    }
}
