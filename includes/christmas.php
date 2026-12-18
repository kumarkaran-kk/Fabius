<?php // Homepage-only seasonal component; controlled by $christmasEnabled in index.php. ?>
<aside class="fabius-christmas" aria-label="Christmas at Fabius">
  <canvas class="christmas-snow" aria-hidden="true"></canvas>
  <section class="christmas-note" id="christmas-note" aria-labelledby="christmas-title" hidden>
    <button class="christmas-close" type="button" aria-label="Close Christmas greeting">&#215;</button>
    <span class="christmas-kicker">The festive season</span>
    <svg class="christmas-tree" viewBox="0 0 100 112" fill="none" aria-hidden="true"><path d="M50 9v13M44 15h12M50 24 29 49h13L22 73h17L15 98h70L61 73h17L58 49h13L50 24ZM50 98v10" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/><path d="m33 69 33 14M37 48l24 10M27 88l35 10" stroke="currentColor" stroke-opacity=".45"/><circle cx="46" cy="55" r="2" fill="currentColor"/><circle cx="57" cy="76" r="2" fill="currentColor"/><circle cx="38" cy="87" r="2" fill="currentColor"/></svg>
    <h2 id="christmas-title">A little wonder.<br>A timeless Christmas.</h2>
    <p>Wishing you moments of warmth, joy and togetherness. Merry Christmas, from the House of FABIUS.</p>
    <a class="christmas-explore" href="#collections">Discover the collections</a>
    <button class="christmas-snow-toggle" type="button" aria-pressed="false">Pause snowfall</button>
  </section>
  <button class="christmas-ornament" type="button" aria-expanded="false" aria-controls="christmas-note" aria-label="Open Christmas wishes from Fabius">
    <svg viewBox="0 0 56 74" fill="none" aria-hidden="true"><path d="M28 0v15M23 15h10v6H23z" stroke="currentColor" stroke-width="1.2"/><circle cx="28" cy="43" r="22" stroke="currentColor" stroke-width="1.2"/><circle cx="28" cy="43" r="18" stroke="currentColor" stroke-opacity=".3"/><path d="m28 29 3.5 10.5L42 43l-10.5 3.5L28 57l-3.5-10.5L14 43l10.5-3.5L28 29Z" stroke="currentColor"/><path d="M17 25c2-3 5-4 8-4" stroke="#fff" stroke-opacity=".5" stroke-linecap="round"/></svg>
    <span>Christmas<br>at FABIUS</span>
  </button>
</aside>
