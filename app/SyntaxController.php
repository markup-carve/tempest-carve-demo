<?php

declare(strict_types=1);

namespace App;

use LogicException;
use MarkupCarve\Carve\Ast\Node\Heading;
use MarkupCarve\Carve\Ast\Node\Paragraph;
use MarkupCarve\Carve\Carve;
use MarkupCarve\Tempest\CarveRenderer;
use Tempest\Router\Get;
use Tempest\Router\StaticPage;
use Tempest\View\View;

use function Tempest\View\view;

final readonly class SyntaxController
{
    public function __construct(
        private CarveRenderer $carve,
    ) {}

    #[Get(uri: '/syntax')]
    #[StaticPage]
    public function __invoke(): View
    {
        $source = Content::read('syntax.crv');
        $tree = Carve::parse("= Release 0.2.1\n\nA *typed* tree.", positions: false);
        [$heading, $paragraph] = $tree->children;
        if (! $heading instanceof Heading || ! $paragraph instanceof Paragraph) {
            throw new LogicException('The AST example must contain a heading and a paragraph.');
        }
        $ast = Carve::encodeTree($tree->withId('release-document')->withChildren([
            $heading->withId('release-heading'),
            $paragraph->withId('release-paragraph'),
        ]));

        return view(
            'syntax.view.php',
            source: htmlspecialchars($source, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
            html: $this->carve->render($source),
            ast: htmlspecialchars($this->prettyJson($ast), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
        );
    }

    private function prettyJson(string $json): string
    {
        $result = '';
        $depth = 0;
        $quoted = false;
        $escaped = false;
        for ($index = 0, $length = strlen($json); $index < $length; $index++) {
            $char = $json[$index];
            if ($quoted) {
                $result .= $char;
                if ($escaped) {
                    $escaped = false;
                } elseif ($char === '\\') {
                    $escaped = true;
                } elseif ($char === '"') {
                    $quoted = false;
                }

                continue;
            }
            if ($char === '"') {
                $quoted = true;
                $result .= $char;
            } elseif ($char === '{' || $char === '[') {
                $result .= $char . "\n" . str_repeat('    ', max(0, ++$depth));
            } elseif ($char === '}' || $char === ']') {
                $result .= "\n" . str_repeat('    ', max(0, --$depth)) . $char;
            } elseif ($char === ',') {
                $result .= ",\n" . str_repeat('    ', max(0, $depth));
            } elseif ($char === ':') {
                $result .= ': ';
            } else {
                $result .= $char;
            }
        }

        return $result;
    }
}
