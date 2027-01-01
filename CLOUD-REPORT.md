# Report

Base: `origin/main` at `0af3376`. Branch: `cloud/b18-tempest`. PHP 8.5.14 from conda-forge, because the container only has 8.3, and Node 22.24.

**The branch is not green.** One existing assertion fails after the update and needs a decision, see "Open" number 1.

## What changed

1. `fix: update the locked PHP and JavaScript dependencies`. `composer update` and `npm update` inside the existing ranges, 33 PHP packages. carve-php 0.2.3 to 0.2.4, tempest-carve 0.2.1 to 0.2.3, tempest-highlight-carve 0.2.3 to 0.2.4. The README names these versions.
   Three expectations in `ExtensionsControllerTest` changed: C2-X-071 gives mermaid and graphviz `role="img"` and `aria-label`, C2-H-016 gives every block `data-source-line`.
2. `fix: list the current token classes in the highlight legend`. The legend listed `hl-operator`, which the package no longer writes. New test: the legend lists exactly the classes of the samples. It failed before the fix.
3. `fix: say that plain text keeps raw HTML as text`. The showcase said that plain text omits raw HTML. With the `article` profile of the demo it now stays as text (C2-H-163, C2-H-165). New test, failed before the fix.
4. `test: check every page for duplicate ids and broken references`. No page changed, see "Did not match".
5. `test: keep blank lines off the edges of numbered examples`. No content changed; the demo has no such example. It failed with a blank first line added to `content/code-lines.crv` by hand.

## Changelog lines

- Update the locked dependencies, with carve-php 0.2.4, tempest-carve 0.2.3 and tempest-highlight-carve 0.2.4.
- The highlight page lists the token classes that tempest-highlight-carve 0.2.4 writes.
- The showcase says that plain text keeps raw HTML as text.

## Audits

- `npm audit`: 0 before, 0 after.
- `composer audit --locked`: 17 advisories in 8 packages before, 2 after, both in `nette/php-generator` 4.2.3: GHSA-gf66-crvh-w4mc (high, fixed in 4.2.7) and GHSA-mp5c-9gfw-hcpj (medium, fixed in 4.2.5).
  `tempest/framework` v3.21.0, the newest release, requires exactly 4.2.3 and blocks the fix.
- Also held back by `tempest/framework`, without an advisory: `rector/rector` (exactly 2.5.8) and `voku/portable-ascii` (`^2.0.3`, newest is a new major). Vite 8 and Guzzle 8 are new majors and stay out.

## Page comparison, before and after the update

`php tempest static:generate --crawl` on the base and after the update, then `diff -r` over the 7 pages. `/`, `/authoring`, `/code-lines` and `/syntax` did not change through the update.

| Page | Difference | Cause |
|---|---|---|
| `/extensions` | `data-source-line` on the three diagram fences | tempest-carve 0.2.3 and carve-php 0.2.4 keep fence attributes; C2-H-016 |
| `/extensions` | `role="img"` and `aria-label` on mermaid and graphviz | tempest-carve 0.2.3; C2-X-071 |
| `/extensions` | the plain text export shows the raw HTML block as text | tempest-carve 0.2.3 applies the profile to every export; C2-H-165 |
| `/highlight` | smart punctuation and CSV separators use `hl-property`, was `hl-operator` | tempest-highlight-carve 0.2.4, named in its changelog |
| `/highlight` | an `hl-injection` span around the CSV body | tempest-highlight-carve 0.2.4; the demo has no style for it |
| `/console` | `carve:convert` of `import.html` also prints `import-element-mapped  HTML article read as a div` | tempest-carve 0.2.3 reports import losses on standard error |

Commits 2 and 3 then change the legend on `/highlight` and one sentence on `/`.

## Did not match the task

- tempest-carve 0.2.4 does not exist. The newest release on Packagist is 0.2.3, which requires carve-php 0.2.4.
- Duplicate ids do not reproduce. All 7 pages have no duplicate id and no reference without a target, before and after the update. The base avoids them with `headingIds: 'off'` in the four profile cards. So no page got a prefix.
- The prefix option is not reachable through the package. carve-php has `idPrefix` (C2-H-223), but `CarveConfig` and `CarveRenderer` of tempest-carve 0.2.3, and its `main` branch, do not pass it on.
- Issue 36 reproduces on the released packages and is not fixed there, see below.

## Issue 36: the owner is tempest/highlight

`content.crv`:

````
{.line-numbers data-line-start=40 data-highlight=2}
```php

echo 1;
echo 2;
```
````

`php tempest carve:render content.crv`, same output before and after the update:

```html
<pre class="line-numbers" data-line-start="40" data-highlight="2" data-source-line="1"><code class="language-php"><span class="hl-gutter">40</span><span class="hl-keyword">echo</span> 1;
<span class="hl-line-highlighted" style="display:inline-block;width:100%;background:rgb(255 213 0 / 18%)"><span class="hl-gutter">41</span><span class="hl-keyword">echo</span> 2;</span></code></pre>
```

`GutterInjection::parse` calls `trim($content, "\n")`. That line is in 2.30.0, the newest release, and on the main branch of tempest/highlight. It also drops several blank lines at the end. Removing only the last line break there would fix it. Nothing in this repository causes it.

## Boxes of issue 35

- Update `composer.lock`: done.
- Run `composer audit --locked`: done, two advisories stay, blocked by `tempest/framework`.
- Compare the example pages: done, table above.

## Open

1. `HighlightControllerTest::shows_highlighted_source_next_to_its_output` line 27 expects `<span class="hl-operator">,</span>`. tempest-highlight-carve 0.2.4 writes `hl-property` on purpose. Neither the task nor the Carve spec names this class, so the expectation is unchanged and the test fails. With `hl-property` in that line, tried and reverted, all 49 tests pass.
2. Upstream, carve-php: `Name::Plantuml` without a `language` writes no `role` and no `aria-label`, against C2-X-071. Repro: render a `plantuml` fence with `new CarveConfig(extensions: [Name::Plantuml])`; the output is `<pre class="plantuml">`. The cause is `Name::plantumlFence()`.
3. Upstream, tempest-carve: pass `idPrefix` on.
4. Upstream, tempest/highlight: the line numbers of issue 36. Not reported from here.
5. Some page texts still say 0.2.3: the title and sample of `/syntax`, a heading in `content/showcase.crv` and the package table in `content/code-lines.crv`. Existing tests expect some of them, so they stay. The stylesheet link names carve-css 0.2.1; 0.2.3 is tagged.

## Tests and checks

| Command | Result |
|---|---|
| `composer github:test` | 49 tests, 195 assertions, 1 failure (Open 1). Base: 31 tests, 158 assertions, all passed |
| `composer github:fmt`, `composer github:lint` | no issues |
| `composer github:analyse` | exit 0, one help note in `ShowcaseControllerTest` that the base has too |
| `node --test tests/js/*.test.mjs` | 7 passed |
| `npm ci`, `npm run build` | passed |
| `php tempest static:generate --crawl` | 7 pages |
| `composer validate --strict` | valid |

Not run: the GitHub workflows, and the pages in a browser. The comparison covers HTML only.

## Files of the spec repository

1,321 `.crv` and `.md` files of the spec repository at `1699cd0`, with the renderer of the demo, before and after. `spec/0.2/UPGRADING.md` was left out for its size. No change in this repository affects these outputs; every difference comes from the updated packages.

- HTML: 682 files differ. In 680 only the highlight spans differ, in 2 only the diagram attributes. With these removed, the HTML is equal.
- Lint: 74 files differ only by the new rule `markdown-table-separator-row`. In 12 more, columns now count code points.
- Formatted source: 42 files differ. In the lines I looked at, the first two of each file, carve-php 0.2.4 mostly adds a backslash before literal HTML tags and tildes. I did not check every line.

Render time, best of 8, two runs each, one after the other:

| Input | Before | After |
|---|---|---|
| ordinary document, 129 KB | 380 and 388 ms | 404 and 401 ms |
| input of issue 36, repeated to 128 KB | 169 and 169 ms | 167 and 170 ms |

The ordinary document takes about 3 to 6 % longer with the new packages. No function of this repository changed.

BLOCKED - one test still expects the old hl-operator class, and the rules do not allow changing that expectation
