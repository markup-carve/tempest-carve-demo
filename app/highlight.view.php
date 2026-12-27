<x-demo-page title="Carve highlighting · Tempest Carve" active="highlight" base="../">
  <x-slot name="hero">
      <div class="hero-grid hero-grid-single">
        <div>
          <p class="eyebrow">Carve source in tempest/highlight</p>
          <h1>Show the source.<br><em>Color it on the server.</em></h1>
          <p class="lede"><a href="https://github.com/markup-carve/tempest-highlight-carve"><code>markup-carve/tempest-highlight-carve</code></a> adds the <code>carve</code> language to <code>tempest/highlight</code>. Each sample shows the highlighted source next to its rendered output.</p>
        </div>
      </div>
  </x-slot>

      <section class="section" id="overview">
        <div class="section-heading">
          <p class="eyebrow">01 · Overview</p>
          <h2>A short document <a class="section-copy-link" href="#overview" data-copy-section-link aria-label="Copy link to A short document">#</a></h2>
          <p>Headings, emphasis, links, tasks, comments and footnotes each get a token.</p>
        </div>
        <div class="output-grid">
          <article class="output-card output-source"><span class="output-label">overview.crv</span><div class="carve">{!! $overview['source'] !!}</div></article>
          <article class="output-card output-html"><span class="output-label">Rendered</span><div class="carve">{!! $overview['html'] !!}</div></article>
        </div>
      </section>

      <section class="section" id="inline">
        <div class="section-heading">
          <p class="eyebrow">02 · Inline</p>
          <h2>Inside a paragraph <a class="section-copy-link" href="#inline" data-copy-section-link aria-label="Copy link to Inside a paragraph">#</a></h2>
          <p>Emphasis forms, insertions and deletions, code, links, mentions and smart punctuation.</p>
        </div>
        <div class="output-grid">
          <article class="output-card output-source"><span class="output-label">inline.crv</span><div class="carve">{!! $inline['source'] !!}</div></article>
          <article class="output-card output-html"><span class="output-label">Rendered</span><div class="carve">{!! $inline['html'] !!}</div></article>
        </div>
      </section>

      <section class="section" id="blocks">
        <div class="section-heading">
          <p class="eyebrow">03 · Blocks</p>
          <h2>Around the text <a class="section-copy-link" href="#blocks" data-copy-section-link aria-label="Copy link to Around the text">#</a></h2>
          <p>Quotes, attribute lines, divs, code fences, lists and thematic breaks. The body of a code fence gets the unstyled <code>carve-code</code> class.</p>
        </div>
        <div class="output-grid">
          <article class="output-card output-source"><span class="output-label">blocks.crv</span><div class="carve">{!! $blocks['source'] !!}</div></article>
          <article class="output-card output-html"><span class="output-label">Rendered</span><div class="carve">{!! $blocks['html'] !!}</div></article>
        </div>
      </section>

      <section class="section" id="data">
        <div class="section-heading">
          <p class="eyebrow">04 · Data</p>
          <h2>Tables and CSV <a class="section-copy-link" href="#data" data-copy-section-link aria-label="Copy link to Tables and CSV">#</a></h2>
          <p>Table cells mark their borders and alignment. CSV and TSV fences color fields and separators.</p>
        </div>
        <div class="output-grid">
          <article class="output-card output-source"><span class="output-label">data.crv</span><div class="carve">{!! $data['source'] !!}</div></article>
          <article class="output-card output-html"><span class="output-label">Rendered</span><div class="carve">{!! $data['html'] !!}</div></article>
        </div>
      </section>

      <section class="section" id="tokens">
        <div class="section-heading">
          <p class="eyebrow">05 · Theme</p>
          <h2>Token classes <a class="section-copy-link" href="#tokens" data-copy-section-link aria-label="Copy link to Token classes">#</a></h2>
          <p>Any <code>tempest/highlight</code> theme works. Add a rule for <code>.hl-operator</code> if your theme has none.</p>
        </div>
        <div class="carve"><pre class="token-legend"><code><span class="hl-keyword">hl-keyword    </span>Headings, task states and leaf extension names
<span class="hl-generic">hl-generic    </span>Emphasis, strong and other inline marks
<span class="hl-type">hl-type       </span>Links, images and footnotes
<span class="hl-value">hl-value      </span>Inline code and math
<span class="hl-variable">hl-variable   </span>Mentions, ids and CSV fields
<span class="hl-property">hl-property   </span>List, quote, table and caption markers
<span class="hl-attribute">hl-attribute  </span>Attribute blocks, insertions and deletions
<span class="hl-operator">hl-operator   </span>Smart punctuation and CSV separators
<span class="hl-comment">hl-comment    </span>Comments, fences and div openers</code></pre></div>
      </section>
</x-demo-page>
