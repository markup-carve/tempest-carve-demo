<x-demo-page title="Carve 0.2.1 syntax · Tempest Carve" active="syntax" base="../">
  <x-slot name="hero">
      <div class="hero-grid hero-grid-single">
        <div>
          <p class="eyebrow">Carve 0.2.1 syntax and typed trees</p>
          <h1>Name it once.<br><em>Extend it on one line.</em></h1>
          <p class="lede">Snippets, leaf extension lines, typed metadata, smart punctuation and a contract 3.0 tree, rendered by the released <code>CarveRenderer</code>.</p>
        </div>
      </div>
  </x-slot>

      <section class="section" id="syntax">
        <div class="section-heading">
          <p class="eyebrow">01 · Source and output</p>
          <h2>One document, five constructs <a class="section-copy-link" href="#syntax" data-copy-section-link aria-label="Copy link to One document, five constructs">#</a></h2>
          <p>This demo does not register a <code>youtube</code> handler, so <code>::youtube[...]</code> shows the fallback div. The <code>---yaml</code>, <code>---toml</code> and <code>---json</code> blocks render nothing.</p>
        </div>
        <div class="output-grid">
          <article class="output-card"><span class="output-label">syntax.crv</span><div class="preformatted">{!! $source !!}</div></article>
          <article class="output-card output-html"><span class="output-label">Rendered</span><div class="carve" id="syntax-output">{!! $html !!}</div></article>
        </div>
      </section>
      <section class="section" id="ast">
        <div class="section-heading">
          <p class="eyebrow">02 · Typed tree</p>
          <h2>AST contract 3.0 <a class="section-copy-link" href="#ast" data-copy-section-link aria-label="Copy link to AST contract 3.0">#</a></h2>
          <p>Readonly nodes carry optional core <code>id</code> fields. The example assigns stable IDs with <code>withId()</code>, then serializes the tree with <code>Carve::encodeTree()</code>.</p>
        </div>
        <article class="output-card"><span class="output-label">Encoded document</span><div class="preformatted" id="ast-output">{!! $ast !!}</div></article>
      </section>
</x-demo-page>
