<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use ReflectionMethod;
use Tempest\Router\Get;
use Tempest\View\View;
use Tempest\View\ViewRenderer;

/**
 * @internal
 */
final class PageReferencesTest extends IntegrationTestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function pages(): iterable
    {
        foreach ((array) glob(__DIR__ . '/../app/*Controller.php') as $file) {
            $class = 'App\\' . basename((string) $file, '.php');
            self::assertTrue(class_exists($class));
            foreach (new ReflectionMethod($class, '__invoke')->getAttributes(Get::class) as $attribute) {
                $uri = $attribute->newInstance()->uri;
                yield $uri => [$uri];
            }
        }
    }

    #[Test]
    #[DataProvider('pages')]
    public function every_id_is_unique_and_every_reference_has_a_target(string $uri): void
    {
        // The console page runs real commands.
        $this->process->allowRunningActualProcesses();
        $body = $this->http->get($uri)->assertOk()->body;
        $this->assertInstanceOf(View::class, $body);

        $this->assertSame([], PageReferences::problems($this->container->get(ViewRenderer::class)->render($body)));
    }

    /**
     * @return iterable<string, array{string, list<string>}>
     */
    public static function fragments(): iterable
    {
        yield 'duplicate id' => ['<p id="a"></p><p id="a"></p>', ['id "a" occurs 2 times']];
        yield 'link' => ['<p id="a"></p><a href="#a">a</a><a href="#b">b</a>', ['href="#b" has no target']];
        yield 'percent-encoded link' => ['<p id="Über"></p><a href="#%C3%9Cber">a</a>', []];
        yield 'page top and other pages' => ['<a href="#">a</a><a href="other/#b">b</a>', []];
        yield 'label' => ['<input id="a"><label for="a"></label><label for="b"></label>', ['for="b" has no target']];
        yield 'aria-controls' => ['<button aria-controls="b"></button>', ['aria-controls="b" has no target']];
        yield 'aria-labelledby list' => ['<i id="a"></i><p aria-labelledby="a b"></p>', ['aria-labelledby="b" has no target']];
        yield 'escaped source' => ['<pre>&lt;p id="a"&gt;&lt;p id="a"&gt;</pre>', []];
    }

    /**
     * @param list<string> $expected
     */
    #[Test]
    #[DataProvider('fragments')]
    public function the_check_finds_broken_pages(string $html, array $expected): void
    {
        $this->assertSame($expected, PageReferences::problems('<!doctype html><title>x</title>' . $html));
    }
}
