<?php

declare(strict_types=1);

namespace App;

use MarkupCarve\Tempest\CarveRenderer;
use MarkupCarve\TempestHighlight\CarveLanguage;
use Tempest\Highlight\Highlighter;
use Tempest\Router\Get;
use Tempest\Router\StaticPage;
use Tempest\View\View;

use function Tempest\View\view;

final readonly class HighlightController
{
    public function __construct(
        private CarveRenderer $carve,
    ) {}

    #[Get(uri: '/highlight')]
    #[StaticPage]
    public function __invoke(): View
    {
        return view(
            'highlight.view.php',
            overview: $this->sample('overview'),
            inline: $this->sample('inline'),
            blocks: $this->sample('blocks'),
            data: $this->sample('data'),
        );
    }

    /**
     * @return array{source: string, html: string}
     */
    private function sample(string $name): array
    {
        $source = Content::read(sprintf('highlight/%s.crv', $name));
        $highlighter = new Highlighter()->addLanguage(new CarveLanguage());

        return [
            // Built here because a Tempest view prints expressions inside <pre> literally.
            'source' => sprintf('<pre><code class="language-carve">%s</code></pre>', $highlighter->parse(rtrim($source), 'carve')),
            'html' => $this->carve->render($source),
        ];
    }
}
