<?php

declare(strict_types=1);

namespace App\Carve;

use MarkupCarve\Carve\Ast\Node;
use MarkupCarve\Carve\Ast\Node\Document;
use MarkupCarve\Carve\Ast\Node\Section;
use MarkupCarve\Carve\Carve;
use MarkupCarve\Carve\Options;
use MarkupCarve\Carve\Output\OutputWriter;

/**
 * A host `text` writer: `renderPlainText()` uses it instead of the engine's `plain` export.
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
        $text = trim((string) preg_replace('/\s+/', ' ', implode(' ', $this->blocks($tree))));

        return mb_strlen($text) > $this->limit ? rtrim(mb_substr($text, 0, $this->limit - 1)) . '…' : $text;
    }

    /**
     * @return list<string>
     */
    private function blocks(Document|Section $node): array
    {
        $texts = [];
        foreach ($node->children as $child) {
            if ($child instanceof Section) {
                array_push($texts, ...$this->blocks($child));
            } elseif ($child instanceof Node) {
                $texts[] = Carve::plainText($child);
            }
        }

        return $texts;
    }
}
