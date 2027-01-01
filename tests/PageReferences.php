<?php

declare(strict_types=1);

namespace Tests;

use Dom\Element;
use Dom\HTMLDocument;

/**
 * Finds ids that a page has twice and references that lead to no element of the page.
 */
final readonly class PageReferences
{
    private const array ID_REFERENCES = [
        'aria-activedescendant',
        'aria-controls',
        'aria-describedby',
        'aria-details',
        'aria-errormessage',
        'aria-flowto',
        'aria-labelledby',
        'aria-owns',
        'for',
        'form',
        'headers',
        'itemref',
        'list',
    ];

    /**
     * @return list<string>
     */
    public static function problems(string $html): array
    {
        $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
        $ids = self::values($document, 'id');

        $problems = [];
        foreach (array_filter(array_count_values($ids), static fn (int $count): bool => $count > 1) as $id => $count) {
            $problems[] = sprintf('id "%s" occurs %d times', $id, $count);
        }
        foreach (self::values($document, 'href') as $href) {
            if (! str_starts_with($href, '#')) {
                continue;
            }
            $fragment = substr($href, 1);
            if ($fragment !== '' && ! in_array($fragment, $ids, true) && ! in_array(rawurldecode($fragment), $ids, true)) {
                $problems[] = sprintf('href="%s" has no target', $href);
            }
        }
        foreach (self::ID_REFERENCES as $attribute) {
            foreach (self::values($document, $attribute) as $value) {
                foreach (array_diff(preg_split('/\s+/', $value, flags: PREG_SPLIT_NO_EMPTY) ?: [], $ids) as $token) {
                    $problems[] = sprintf('%s="%s" has no target', $attribute, $token);
                }
            }
        }

        return $problems;
    }

    /**
     * @return list<string>
     */
    private static function values(HTMLDocument $document, string $attribute): array
    {
        $values = [];
        foreach ($document->querySelectorAll(sprintf('[%s]', $attribute)) as $element) {
            $values[] = $element instanceof Element ? (string) $element->getAttribute($attribute) : '';
        }

        return $values;
    }
}
