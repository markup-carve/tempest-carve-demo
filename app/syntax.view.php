<x-demo-page title="Carve 0.2 syntax · Tempest Carve" active="syntax" base="../">
  <x-slot name="hero">
      <div class="hero-grid hero-grid-single">
        <div>
          <p class="eyebrow">Late Carve 0.2 additions</p>
          <h1>Name it once.<br><em>Extend it on one line.</em></h1>
          <p class="lede">Snippets, the leaf extension line <code>::name[label]{attrs}</code>, typed metadata blocks and the glued div name <code>:::note</code>, rendered by the configured <code>CarveRenderer</code>.</p>
        </div>
      </div>
  </x-slot>

      <section class="section" id="syntax">
        <div class="section-heading">
          <p class="eyebrow">01 · Source and output</p>
          <h2>One document, four constructs <a class="section-copy-link" href="#syntax" data-copy-section-link aria-label="Copy link to One document, four constructs">#</a></h2>
          <p>This demo does not register a <code>youtube</code> handler, so <code>::youtube[...]</code> shows the fallback div. The <code>---yaml</code>, <code>---toml</code> and <code>---json</code> blocks render nothing.</p>
        </div>
        <div class="output-grid">
          <article class="output-card"><span class="output-label">syntax.crv</span><div class="preformatted">{!! $source !!}</div></article>
          <article class="output-card output-html"><span class="output-label">Rendered</span><div class="carve" id="syntax-output">{!! $html !!}</div></article>
        </div>
      </section>
</x-demo-page>
